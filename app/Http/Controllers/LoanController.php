<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\Client;
use App\Models\Guarantor;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use PDF;
use GuzzleHttp\Client as HttpClient;
use Spatie\Browsershot\Browsershot;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Loan::with(['client', 'guarantors', 'repayments'])->latest()->get();

            return DataTables::of($data)
                ->setRowId(fn($loan) => $loan->id)
                ->addColumn('client_name', fn($loan) => $loan->client->client_name ?? 'N/A')
                ->addColumn('amount', fn($loan) => number_format($loan->loan_amount, 2))
                ->addColumn('interest', fn($loan) => number_format($loan->liable_amount - $loan->loan_amount, 2))
                ->addColumn('term', fn($loan) => $loan->number_of_installments . ' installments')
                ->addColumn('loan_status', function ($loan) {
                    return match ($loan->loan_status) {
                        'DRAFT'     => '<span class="badge bg-secondary">Draft</span>',
                        'PENDING'   => '<span class="badge bg-warning text-dark">Pending</span>',
                        'APPROVED'  => '<span class="badge bg-success">Approved</span>',
                        'DISBURSED' => '<span class="badge bg-info">Disbursed</span>',
                        'ACTIVE'    => '<span class="badge bg-info">Active</span>',
                        'COMPLETED' => '<span class="badge bg-primary">Completed</span>',
                        'DEFAULTED' => '<span class="badge bg-danger">Defaulted</span>',
                        'REJECTED'  => '<span class="badge bg-dark">Rejected</span>',
                        default     => '<span class="badge bg-dark">Unknown</span>',
                    };
                })
                ->addColumn('guarantors', fn($loan) => $loan->guarantors->pluck('guarantor_full_name')->implode(', ') ?: 'None')
                ->addColumn('action', fn($loan) => view('loan.includes.actions', [
                    'model' => $loan,
                    'isFullyPaid' => $loan->is_fully_paid
                ]))
                ->rawColumns(['loan_status', 'action'])
                ->addIndexColumn()
                ->make(true);
        }

        $clients = Client::all();
        return view('loan.index', compact('clients'));
    }

    public function create()
    {
        $clients = Client::all();
        $guarantors = Guarantor::all();
        $users = User::all();
        return view('loan.create', compact('clients', 'guarantors', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_number' => 'nullable|string|max:255|unique:loans,loan_number',
            'client_id' => 'required|uuid|exists:clients,id',
            'loan_type' => 'required|in:NORMAL,SPECIAL',
            'interest_calculation_method' => 'required|in:FLAT,REDUCING_BALANCE',
            'loan_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'repayment_scheme' => 'required|in:DAILY,WEEKLY,BIWEEKLY,MONTHLY',
            'number_of_installments' => 'required|integer|min:1',
            'application_date' => 'required|date',
            'approval_date' => 'nullable|date',
            'approved_by' => 'nullable|uuid|exists:users,id',
            'disbursement_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'next_review_date' => 'nullable|date',
            'loan_status' => 'nullable|in:DRAFT,PENDING,APPROVED,DISBURSED,ACTIVE,COMPLETED,DEFAULTED,REJECTED',
            'outstanding_balance' => 'required|numeric|min:0',
            'total_paid' => 'nullable|numeric|min:0',
            'total_penalty_accrued' => 'nullable|numeric|min:0',
            'total_fees_collected' => 'nullable|numeric|min:0',
            'disbursement_method' => 'required|in:BANK_TRANSFER,CHEQUE,CASH',
            'cheque_number' => 'nullable|string|max:255',
            'cheque_amount' => 'nullable|numeric|min:0',
            'loan_officer' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'loan_purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'special_note' => 'nullable|string',
            'auto_sms' => 'nullable|boolean',
            'collateral_type' => 'nullable|string|max:255',
            'collateral_value' => 'nullable|numeric|min:0',
            'guarantor_id' => 'nullable|array',
            'guarantor_id.*' => 'uuid|exists:guarantors,id',
            'penalty_amount' => 'nullable|numeric|min:0',
            'service_fee' => 'nullable|numeric|min:0',
            'processing_fee' => 'nullable|numeric|min:0',
            'is_rescheduled' => 'nullable|boolean',
            'rescheduled_date' => 'nullable|date',
            'client_credit_score' => 'nullable|integer|min:0',
            'last_payment_date' => 'nullable|date',
            'days_overdue' => 'nullable|integer|min:0',
            'grace_period_days' => 'nullable|integer|min:0',
            'documents' => 'nullable|array',
            'documents.*' => 'file|max:5120',
            'branch_id' => 'nullable|uuid|exists:branches,id',
            'region' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:10',
            'allow_partial_payments' => 'nullable|boolean',
            'created_by' => 'nullable|uuid|exists:users,id',
            'updated_by' => 'nullable|uuid|exists:users,id',
            'last_updated' => 'nullable|date',
            'liable_amount' => 'required|numeric|min:0',
            'installment_amount' => 'required|numeric|min:0',
        ]);

        $guarantorIds = $validated['guarantor_id'] ?? [];
        unset($validated['guarantor_id']);

        if (empty($validated['loan_number'])) {
            $lastLoan = Loan::orderBy('created_at','desc')->first();
            $nextNumber = $lastLoan ? intval(substr($lastLoan->loan_number,5)) + 1 : 1;
            $validated['loan_number'] = 'RXLN-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        $validated['auto_sms'] = $request->has('auto_sms') ? 1 : 0;
        $validated['allow_partial_payments'] = $request->has('allow_partial_payments') ? 1 : 0;
        $validated['is_rescheduled'] = $request->has('is_rescheduled') ? 1 : 0;

        $validated['liable_amount'] = $request->liable_amount;
        $validated['installment_amount'] = $request->installment_amount;
        $validated['outstanding_balance'] = $request->outstanding_balance;

        $validated['loan_status'] = $validated['loan_status'] ?? 'DRAFT';
        $validated['total_paid'] = $validated['total_paid'] ?? 0;
        $validated['id'] = Str::uuid();

        if($request->hasFile('documents')){
            $docs = [];
            foreach($request->file('documents') as $file){
                $docs[] = $file->store('loans/documents','public');
            }
            $validated['documents'] = json_encode($docs);
        }

        $loan = Loan::create($validated);

        if(!empty($guarantorIds)){
            foreach($guarantorIds as $guarantorId){
                $loan->guarantors()->attach([
                    $guarantorId => [
                        'client_id' => $validated['client_id'],
                        'id' => Str::uuid(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Loan saved successfully!',
            'redirect' => route('loan.index'),
            'data' => $loan
        ]);
    }

    public function edit($id)
    {
        $loan = Loan::with('guarantors')->findOrFail($id);
        $clients = Client::all();
        $guarantors = Guarantor::all();
        $users = User::all();
        return view('loan.edit', compact('loan', 'clients', 'guarantors', 'users'));
    }




public function update(Request $request, $id)
{
    $loan = Loan::findOrFail($id);

    // Validation
    $validated = $request->validate([
        'edit_loan_number' => 'nullable|string|max:255|unique:loans,loan_number,'.$loan->id,
        'edit_client_id' => 'required|uuid',
        'edit_loan_type' => 'required|string',
        'edit_interest_calculation_method' => 'required|string',
        'edit_loan_amount' => 'required|numeric',
        'edit_interest_rate' => 'required|numeric',
        'edit_repayment_scheme' => 'required|string',
        'edit_number_of_installments' => 'required|integer',
        'edit_application_date' => 'required|date',
        'edit_next_review_date' => 'nullable|date',
        'edit_loan_purpose' => 'nullable|string',
        'edit_special_note' => 'nullable|string',
        'edit_collateral_type' => 'nullable|string',
        'edit_collateral_value' => 'nullable|numeric',
        'edit_guarantor_id' => 'nullable|array',
        'edit_penalty_amount' => 'nullable|numeric',
        'edit_service_fee' => 'nullable|numeric',
        'edit_processing_fee' => 'nullable|numeric',
        'edit_disbursement_method' => 'nullable|string',
        'edit_cheque_number' => 'nullable|string',
        'edit_cheque_amount' => 'nullable|numeric',
        'edit_cheque_date' => 'nullable|date',
        'edit_account_number' => 'nullable|string',
        'edit_bank_name' => 'nullable|string',
        'edit_branch_name' => 'nullable|string',
        'edit_notes' => 'nullable|string',
        'edit_grace_period_days' => 'nullable|integer',
        'edit_client_credit_score' => 'nullable|integer',
        'edit_allow_partial_payments' => 'nullable|boolean',
        'edit_auto_sms' => 'nullable|boolean',
        'edit_documents.*' => 'nullable|file|max:5120', // 5MB
    ]);

    // Map fields with prefix
    $loan->loan_number = $request->edit_loan_number;
    $loan->client_id = $request->edit_client_id;
    $loan->loan_type = $request->edit_loan_type;
    $loan->interest_calculation_method = $request->edit_interest_calculation_method;
    $loan->loan_amount = $request->edit_loan_amount;
    $loan->interest_rate = $request->edit_interest_rate;
    $loan->repayment_scheme = $request->edit_repayment_scheme;
    $loan->number_of_installments = $request->edit_number_of_installments;

    // Recalculate amounts
    $liable = $request->edit_loan_amount + ($request->edit_loan_amount * ($request->edit_interest_rate / 100));
    $loan->liable_amount = $liable;
    $loan->installment_amount = $liable / max(1, $request->edit_number_of_installments);
    $loan->outstanding_balance = $liable;

    $loan->application_date = $request->edit_application_date;
    $loan->due_date = $this->calculateDueDate($request->edit_application_date, $request->edit_number_of_installments, $request->edit_repayment_scheme);
    $loan->next_review_date = $request->edit_next_review_date;
    $loan->loan_purpose = $request->edit_loan_purpose;
    $loan->special_note = $request->edit_special_note;

    $loan->collateral_type = $request->edit_collateral_type;
    $loan->collateral_value = $request->edit_collateral_value;

    $loan->penalty_amount = $request->edit_penalty_amount;
    $loan->service_fee = $request->edit_service_fee;
    $loan->processing_fee = $request->edit_processing_fee;

    $loan->disbursement_method = $request->edit_disbursement_method;
    $loan->cheque_number = $request->edit_cheque_number;
    $loan->cheque_amount = $request->edit_cheque_amount;
    $loan->cheque_date = $request->edit_cheque_date;
    // $loan->account_number = $request->edit_account_number;
    // $loan->bank_name = $request->edit_bank_name;
    // $loan->branch = $request->edit_branch_name;

    $loan->notes = $request->edit_notes;
    $loan->grace_period_days = $request->edit_grace_period_days;
    $loan->client_credit_score = $request->edit_client_credit_score;
    $loan->allow_partial_payments = $request->has('edit_allow_partial_payments') ? 1 : 0;
    $loan->auto_sms = $request->has('edit_auto_sms') ? 1 : 0;

    $loan->save();

    // Update guarantors (pivot table)
    if($request->has('edit_guarantor_id')){
        $loan->guarantors()->sync($request->edit_guarantor_id);
    }

    // Handle documents
    if($request->hasFile('edit_documents')){
        foreach($request->file('edit_documents') as $file){
            $path = $file->store('loans', 'public');
            $loan->documents()->create(['file_path' => $path]);
        }
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Loan updated successfully!',
        'redirect' => route('loan.index')
    ]);
}

// Helper function for due date calculation
private function calculateDueDate($startDate, $installments, $scheme){
    $date = new \DateTime($startDate);
    switch($scheme){
        case 'DAILY': $date->modify("+{$installments} days"); break;
        case 'WEEKLY': $date->modify("+".($installments*7)." days"); break;
        case 'BIWEEKLY': $date->modify("+".($installments*14)." days"); break;
        case 'MONTHLY': $date->modify("+".($installments*30)." days"); break;
    }
    return $date->format('Y-m-d');
}


public function approve(Request $request, $id)
{
    $loan = Loan::findOrFail($id);

    if ($loan->loan_status != 'DRAFT') {
        return back()->withErrors(['loan_status' => 'Only draft loans can be approved.']);
    }

    // ✅ Get dates from request instead of using now()
    $approvalDate = $request->input('approval_date');
    $disbursementDate = $request->input('disbursement_date');

    if (!$approvalDate || !$disbursementDate) {
        return back()->withErrors(['dates' => 'Approval date and Disbursement date are required.']);
    }

    // Calculate due_date based on repayment scheme
    $dueDate = Carbon::parse($disbursementDate);
    switch ($loan->repayment_scheme) {
        case 'DAILY': 
            $dueDate->addDays($loan->number_of_installments); 
            break;
        case 'WEEKLY': 
            $dueDate->addWeeks($loan->number_of_installments); 
            break;
        case 'BIWEEKLY': 
            $dueDate->addWeeks(2 * $loan->number_of_installments); 
            break;
        case 'MONTHLY': 
            $dueDate->addMonths($loan->number_of_installments); 
            break;
    }

    // Update loan details
    $loan->approval_date = $approvalDate;
    $loan->disbursement_date = $disbursementDate;
    $loan->due_date = $dueDate->toDateString();
    $loan->loan_status = 'APPROVED';
    $loan->approved_by = auth()->id();
    $loan->save();

    // Send SMS via InfoBip (unchanged)
    try {
        $clientPhone = $loan->client->client_contact ?? null;

        if ($clientPhone) {
            $http = new HttpClient(['base_uri' => env('INFOBIP_BASE_URL')]);
            $response = $http->post('/sms/2/text/advanced', [
                'headers' => [
                    'Authorization' => 'App ' . env('INFOBIP_API_KEY'),
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ],
                'json' => [
                    'messages' => [
                        [
                            'destinations' => [['to' => $clientPhone]],
                            'from' => env('INFOBIP_SENDER'),
                            'text' => "Dear {$loan->client->client_name}, your loan #{$loan->loan_number} has been approved. Disbursement Date: {$loan->disbursement_date}, Due Date: {$loan->due_date}."
                        ]
                    ]
                ]
            ]);

            \Log::info('SMS sent: ' . $response->getBody());
        }
    } catch (\Exception $e) {
        \Log::error("SMS sending failed: " . $e->getMessage());
    }

    return redirect()->route('loan.index')->with('success','Loan approved successfully & SMS sent!');
}

    public function view_loan($id)
    {
        $loan = Loan::with(['client','guarantors','repayments'])->findOrFail($id);
        return view('loan.loan_details', compact('loan'));
    }

    public function delete(Request $request)
    {
        $loan = Loan::findOrFail($request->delete_id);
        $loan->delete();
        return response()->json(['message'=>'Loan deleted successfully!']);
    }

    public function showApprovalForm(Loan $loan)
    {
        return view('loan.approve', compact('loan'));
    }

    public function Documents($loanId)
    {
        $loan = Loan::with(['client','guarantors'])->findOrFail($loanId);

        $clientDocs = [
            'NIC Front' => $loan->client->client_nic_front_image,
            'NIC Back' => $loan->client->client_nic_back_image,
            'Loan Application' => $loan->client->client_loan_application,
            'ID Proof' => $loan->client->client_id_proof_file,
        ];

        $guarantorDocs = [];
        foreach ($loan->guarantors as $g) {
            $guarantorDocs[] = [
                'Name' => $g->guarantor_full_name,
                'NIC Front' => $g->guarantor_nic_front_image,
                'NIC Back' => $g->guarantor_nic_back_image,
                'ID Proof' => $g->guarantor_id_proof_file,
                'Salary Slip' => $g->guarantor_salary_slip_file,
                'Bank Statement' => $g->guarantor_bank_statement_file,
                'Photo' => $g->guarantor_photo,
            ];
        }

        return view('loan.documents', compact('loan','clientDocs','guarantorDocs'));
    }

    public function documentsPdf($loanId)
    {
        $loan = Loan::with(['client','guarantors'])->findOrFail($loanId);

        $clientDocs = [
            'NIC Front' => $loan->client->client_nic_front_image,
            'NIC Back' => $loan->client->client_nic_back_image,
            'Loan Application' => $loan->client->client_loan_application,
            'ID Proof' => $loan->client->client_id_proof_file,
        ];

        $guarantorDocs = [];
        foreach ($loan->guarantors as $g) {
            $guarantorDocs[] = [
                'Name' => $g->guarantor_full_name,
                'NIC Front' => $g->guarantor_nic_front_image,
                'NIC Back' => $g->guarantor_nic_back_image,
                'ID Proof' => $g->guarantor_id_proof_file,
                'Salary Slip' => $g->guarantor_salary_slip_file,
                'Bank Statement' => $g->guarantor_bank_statement_file,
                'Photo' => $g->guarantor_photo,
            ];
        }

        $pdf = PDF::loadView('loan.documents_pdf', compact('loan','clientDocs','guarantorDocs'));
        return $pdf->download('loan_'.$loan->loan_number.'_documents.pdf');
    }

    public function addPaymentForm($loanId)
    {
        $loan = Loan::with('client')->findOrFail($loanId);
        return view('loan.add-payment', compact('loan'));
    }

// Store loan payment
public function storePayment(Request $request, $loanId)
{
    $loan = Loan::with('client')->findOrFail($loanId);

    $validated = $request->validate([
        'bank' => 'required|string|max:100',
        'branch' => 'nullable|string|max:100',
        'account_number' => 'nullable|string|max:50',
        'paid_date' => 'required|date',
        'paid_by' => 'nullable|string|max:255',
        'amount' => 'required|numeric|min:0',
        'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    if ($request->hasFile('document')) {
        $validated['document'] = $request->file('document')->store('loan_payments', 'public');
    }

    $validated['loan_id'] = $loan->id;
    $validated['client_id'] = $loan->client_id;

    LoanPayment::create($validated);

    // Redirect to the loan's payment list page
    return redirect()->route('loan.index', $loanId)
                     ->with('success', 'Payment added successfully!');
}


public function listPayments($loanId)
{
    
    $loan = Loan::with(['client', 'payments'])->findOrFail($loanId);

    return view('loan.add-payment', compact('loan'));
}


public function loanAgreement_English($id)
{
    // Fetch the loan with the related client
    $loan = Loan::with('client')->findOrFail($id);

    $data = [
        'loan'   => $loan,
        'client' => $loan->client,
    ];

    // Load the Blade view and generate PDF
    $pdf = PDF::loadView('loan.loan_agreement', $data)
              ->setPaper('A4', 'portrait');
            
    // Stream the PDF to browser
    return $pdf->stream('Loan_Agreement_'.$loan->id.'.pdf');
}



}

