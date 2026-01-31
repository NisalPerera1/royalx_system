<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Repayment;
use App\Models\Client;
use App\Models\Notification;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Carbon\Carbon;
use PDF;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use SimpleSoftwareIO\QrCode\Backends\ImageBackEnd\ImageBackEnd; // Add this

class RepaymentController extends Controller
{
    // ----------------- List Loans with Repayment Summary -----------------
    public function index(Request $request)
    {
        $clients = Client::all();

        if ($request->ajax()) {
            $loans = Loan::with(['client','repayments'])->latest()->get();

            return DataTables::of($loans)
                ->addColumn('client', fn($loan) => $loan->client->client_name)
                ->addColumn('loan_number', fn($loan) => $loan->loan_number)
                ->addColumn('loan_amount', fn($loan) => number_format($loan->loan_amount,2))
                ->addColumn('total_due', fn($loan) => number_format($loan->totalRepayable,2))
                ->addColumn('total_paid', fn($loan) => number_format($loan->repayments->sum('amount_paid'),2))
                ->addColumn('remaining', fn($loan) => number_format(max($loan->totalRepayable - $loan->repayments->sum('amount_paid'),0),2))
                ->addColumn('status', fn($loan) => $this->formatStatus($loan))
                ->addColumn('is_late', fn($loan) => $loan->repayments->where('is_late',1)->count() ? '<span class="badge bg-danger">Yes</span>' : '<span class="badge bg-success">No</span>')
                ->addColumn('crib_flagged', fn($loan) => $loan->client->crib_flagged ? '<span class="badge bg-warning text-dark">CRIB</span>' : '<span class="badge bg-success">Normal</span>')
                ->addColumn('action', fn($loan) => '<a href="'.route('repayments.create',$loan->id).'" class="btn btn-sm btn-success">New +</a>')
                ->rawColumns(['status','is_late','crib_flagged','action'])
                ->make(true);
        }

        $loans = Loan::with('client')->get();
        return view('repayment.index', compact('loans','clients'));
    }

    // ----------------- Show Repayment Form -----------------
    public function create($loanId)
    {
        $loan = Loan::with(['client','repayments'])->findOrFail($loanId);

        $lastRepayment = $loan->repayments()->latest('installment_no')->first();
        $nextDueDate = $lastRepayment 
            ? Carbon::parse($lastRepayment->due_date)->addWeeks(1)->format('Y-m-d') 
            : Carbon::parse($loan->disbursement_date)->format('Y-m-d');

        return view('repayment.create', compact('loan','nextDueDate'));
    }

    // ----------------- Store Repayment -----------------
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_method' => 'nullable|in:CASH,CHEQUE,BANK_TRANSFER',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'penalty_amount' => 'nullable|numeric|min:0'
        ]);

        $loan = Loan::with('repayments')->findOrFail($request->loan_id);

        $paymentDate = Carbon::parse($request->payment_date);
        $dueDate = $request->due_date ? Carbon::parse($request->due_date) : Carbon::parse($loan->disbursement_date);

        // Calculate late days and penalty
        $diffDays = max($paymentDate->diffInDays($dueDate, false), 0);
        $penalty = $request->penalty_amount ?? ($diffDays > 0 ? $diffDays * $loan->penalty_amount : 0);

        // Calculate installment part
        $totalPaid = $loan->repayments->sum('amount_paid');
        $remainingPrincipal = max($loan->totalRepayable - $totalPaid, 0);
        $installmentPart = max(min($request->amount_paid - $penalty, $remainingPrincipal), 0);

        $repaymentNumber = $loan->repayments()->count() + 1;

        $repayment = Repayment::create([
            'id' => Str::uuid(),
            'loan_id' => $loan->id,
            'installment_no' => $repaymentNumber,
            'due_date' => $dueDate,
            'payment_date' => $paymentDate,
            'amount_due' => $installmentPart,
            'amount_paid' => $installmentPart + $penalty,
            'penalty_amount' => $penalty,
            'status' => 'paid',
            'payment_method' => $request->payment_method,
            'reference_number' => $request->reference_number,
            'is_late' => $diffDays > 0,
            'crib_flagged' => false,
            'notes' => $request->notes
        ]);

       


        // Update loan status
        $loan->refresh();
        $loan->loan_status = $loan->repayments->sum('amount_paid') >= $loan->totalRepayable 
            ? Loan::STATUS_COMPLETED 
            : Loan::STATUS_ACTIVE;
        $loan->save();

        // Check CRIB: 2 consecutive missed payments
        $missedCount = $loan->repayments()->where('status','missed')->orderBy('payment_date','desc')->take(2)->count();
        if($missedCount >= 2){
            $loan->client->update(['crib_flagged'=>true]);
            $repayment->update(['crib_flagged'=>true]);
        }


 // Create Notification
    Notification::create([
        'notif_user_id' => auth()->id(), // or $loan->client_id if you want to notify client
        'notif_type' => 'PaymentDone',
        'notif_title' => 'Repayment Received',
        'notif_message' => 'Your installment for Loan #'.$loan->id.' has been successfully processed.',
        'notif_link' => route('repayments.create', $loan->id),
        'notif_is_read' => false
    ]);



        return response()->json(['status'=>true,'message'=>'Repayment recorded successfully']);
    }

    // ----------------- Repayment History -----------------
    public function history($loanId)
    {
        $repayments = Repayment::where('loan_id',$loanId)->orderBy('payment_date');

        return DataTables::of($repayments)
            ->addIndexColumn()
            ->editColumn('amount_paid', fn($r) => number_format($r->amount_paid,2))
            ->editColumn('status', fn($r) => match($r->status){
                'paid'=>'<span class="badge bg-success">Paid</span>',
                'missed'=>'<span class="badge bg-danger">Missed</span>',
                default => '<span class="badge bg-warning text-dark">Pending</span>'
            })
            ->editColumn('is_late', fn($r) => $r->is_late ? '<span class="badge bg-danger">Yes</span>' : '<span class="badge bg-success">No</span>')
            ->editColumn('crib_flagged', fn($r) => $r->crib_flagged ? '<span class="badge bg-danger">Flagged</span>' : '<span class="badge bg-secondary">Normal</span>')
            ->rawColumns(['status','is_late','crib_flagged'])
            ->make(true);
    }

    // ----------------- Fetch Repayments by Loan -----------------
    public function getByLoan($loanId)
    {
        $repayments = Repayment::where('loan_id',$loanId)->orderBy('payment_date')
            ->get(['installment_no','payment_date','amount_due','amount_paid','status','is_late','crib_flagged']);
        return response()->json($repayments);
    }

    // ----------------- Fetch Repayments by Client -----------------
    public function getByClient($clientId)
    {
        $repayments = Repayment::whereHas('loan', fn($q)=>$q->where('client_id',$clientId))
            ->orderBy('payment_date')
            ->get(['installment_no','payment_date','amount_due','amount_paid','status','is_late','crib_flagged']);
        return response()->json($repayments);
    }

    // ----------------- Helper: Format Loan Status -----------------
   private function formatStatus(Loan $loan): string
{
    // If loan is in draft
    if ($loan->loan_status === 'DRAFT') {
        return '<span class="badge bg-secondary">Draft</span>';
    }

    $totalPaid = (float) $loan->repayments->sum('amount_paid');
    $totalDue = (float) $loan->totalRepayable;

    if ($totalDue <= 0) {
        return '<span class="badge bg-secondary">No Amount</span>';
    }

    return $totalPaid >= $totalDue
        ? '<span class="badge bg-success">Fully Paid</span>'
        : '<span class="badge bg-warning text-dark">Ongoing</span>';
}


    

    public function download_installement_Receipt(Repayment $repayment)
{
    $loan = $repayment->loan;
    $client = $loan->client;

    $pdf = PDF::loadView('repayment.installement_receipt', [
        'repayment' => $repayment,
        'loan' => $loan,
        'client' => $client
    ]);

    return $pdf->stream("Receipt_{$repayment->installment_no}_Loan_{$loan->loan_number}.pdf");
}







}
