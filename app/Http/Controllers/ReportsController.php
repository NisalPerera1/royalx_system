<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use PDF;
use GuzzleHttp\Client as HttpClient;
use Barryvdh\Snappy\Facades\SnappyPdf;

use Spatie\Browsershot\Browsershot;
class ReportsController extends Controller
{
    // Show reports dashboard
    public function index()
    {
        return view('reports.index');
    }

    // Active Loans Report
public function activeLoans()
{
    $loans = Loan::with('client','repayments')
        ->where('loan_status', 'active')
        ->get();

    // Loan amounts and client names as plain arrays
    $loanAmounts = $loans->pluck('loan_amount')->toArray();
    $clientNames = $loans->pluck('client.name')->toArray();

    // Status counts as plain array
    $statusCounts = [
        'Paid' => $loans->where('status', 'Paid')->count(),
        'Partial' => $loans->where('status', 'Partial')->count(),
        'Pending' => $loans->whereNotIn('status', ['Paid','Partial'])->count()
    ];

    return view('reports.active_loans', compact(
        'loans','loanAmounts','clientNames','statusCounts'
    ));
}


    // Overdue Loans Report
    public function overdueLoans()
    {
        $today = Carbon::today();
        $loans = Loan::where('due_date', '<', $today)
                     ->where('loan_status', '!=', 'closed')
                     ->get();

        return view('reports.overdue_loans', compact('loans'));
    }

    // Disbursed Loans Report (this month)
    public function disbursedLoans()
    {
        $loans = Loan::whereMonth('application_date', Carbon::now()->month)
                     ->whereYear('application_date', Carbon::now()->year)
                     ->get();

        return view('reports.disbursed_loans', compact('loans'));
    }

    // Client Wise Loan Summary
    public function clientSummary()
    {
        $clients = Client::with('loans')->get();
        return view('reports.client_summary', compact('clients'));
    }

    // Collection Report (Payments received this month)
    public function collections()
    {
        $payments = Payment::whereMonth('payment_date', Carbon::now()->month)
                           ->whereYear('payment_date', Carbon::now()->year)
                           ->get();

        return view('reports.collections', compact('payments'));
    }


// -------------------- DOCUMENTS --------------------
public function loanApproval($loan_id)
{
    $loan = Loan::with('client')->findOrFail($loan_id);
    return view('reports.documents.loan_approval', compact('loan'));
}

public function repaymentSchedule($loan_id)
{
    $loan = Loan::with('client', 'installments')->findOrFail($loan_id);
    return view('reports.documents.repayment_schedule', compact('loan'));
}

public function overdueNotice($loan_id)
{
    $loan = Loan::with('client')->findOrFail($loan_id);
    return view('reports.overdue_notice', compact('loan'));
}

public function settlementLetter($loan_id)
{
    $loan = Loan::with('client')->findOrFail($loan_id);
    return view('reports.documents.settlement_letter', compact('loan'));
}

public function rescheduleLetter($loan_id)
{
    $loan = Loan::with('client')->findOrFail($loan_id);
    return view('reports.documents.reschedule_letter', compact('loan'));
}

public function loanRepayments()
    {
        $today = Carbon::today();
        $loans = Loan::with('repayments')->get();

        $reportData = $loans->map(function ($loan) use ($today) {
            $startDate = $loan->disbursement_date 
                        ? Carbon::parse($loan->disbursement_date) 
                        : Carbon::parse($loan->first_installment_date);

            // figure out interval from repayment scheme
            $intervalDays = match(strtolower($loan->repayment_scheme)) {
                'daily'     => 1,
                'weekly'    => 7,
                'biweekly'  => 14,
                'monthly'   => 30,
                default     => 30, // fallback monthly
            };

            // calculate how many installments should have been due up to today
            $daysPassed = $startDate->diffInDays($today);
            $expectedInstallmentsCount = intdiv($daysPassed, $intervalDays) + 1;

            if ($expectedInstallmentsCount > $loan->number_of_installments) {
                $expectedInstallmentsCount = $loan->number_of_installments;
            }

            $expectedAmount = $expectedInstallmentsCount * $loan->installment_amount;

            // actual paid installments
            $paidInstallments = $loan->repayments->where('amount_paid', '>', 0)->count();
            $receivedAmount   = $loan->repayments->sum('amount_paid');

            return [
                'loan_number'              => $loan->loan_number,
                'loan_amount'              => $loan->loan_amount,
                'start_date'               => $startDate->format('Y-m-d'),
                'scheme'                   => ucfirst($loan->repayment_scheme),
                'installments_total'       => $loan->number_of_installments,
                'expected_count'           => $expectedInstallmentsCount,
                'expected_amount'          => $expectedAmount,
                'installments_paid'        => $paidInstallments,
                'received_amount'          => $receivedAmount,
                'repayments'               => $loan->repayments->map(function ($r) {
                    return [
                        'installment_no' => $r->installment_no,
                        'due_date'       => $r->due_date,
                        'amount_due'     => $r->amount_due,
                        'amount_paid'    => $r->amount_paid,
                        'status'         => $r->status,
                    ];
                }),
            ];
        });

        return view('reports.loan_repayments', compact('reportData', 'today'));
    }
public function repaymentsOverTime()
{
    $repayments = \App\Models\Repayment::selectRaw('DATE(payment_date) as date, SUM(amount_paid) as total')
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    $dates = $repayments->pluck('date')->toArray();
    $totals = $repayments->pluck('total')->toArray();

    return view('reports.repayments_over_time', compact('dates', 'totals'));
}

 public function loanAgreement_sinhala($id)
    {
        $loan = Loan::with('client')->findOrFail($id);
        $client = $loan->client;

        // ✅ Load Blade view instead of keeping huge HTML in controller
        $pdf = SnappyPdf::loadView('loan.loan_agreement_sinhala', compact('loan', 'client'))
            ->setOption('encoding', 'UTF-8')
            ->setOption('margin-top', 15)
            ->setOption('margin-bottom', 15)
            ->setOption('margin-left', 10)
            ->setOption('margin-right', 10)
            ->setOption('default-header', false)
            ->setOption('disable-smart-shrinking', true)
            ->setOption('zoom', 1.0);

        // Stream the PDF inline in browser
        return $pdf->inline("Loan_Agreement_{$client->id}.pdf");
    }

}
