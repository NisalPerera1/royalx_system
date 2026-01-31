<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Loan;
use App\Models\Client;
use App\Models\Repayment;
use App\Models\LoanPayment;


class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    

public function index()
{
    $today = Carbon::today();
    $startOfWeek  = Carbon::now()->startOfWeek();
    $startOfMonth = Carbon::now()->startOfMonth();
    $startOfYear  = Carbon::now()->startOfYear();

    // --- Loan Totals ---
    $dailyLoanAmount = Loan::whereDate('created_at', $today)->sum('loan_amount');
    $dailyLoanCount  = Loan::whereDate('created_at', $today)->count();

    $weeklyLoanAmount = Loan::whereBetween('created_at', [$startOfWeek, now()])->sum('loan_amount');
    $weeklyLoanCount  = Loan::whereBetween('created_at', [$startOfWeek, now()])->count();

    $monthlyLoanAmount = Loan::whereBetween('created_at', [$startOfMonth, now()])->sum('loan_amount');
    $monthlyLoanCount  = Loan::whereBetween('created_at', [$startOfMonth, now()])->count();

    $yearlyLoanAmount = Loan::whereYear('created_at', now()->year)->sum('loan_amount');
    $yearlyLoanCount  = Loan::whereYear('created_at', now()->year)->count();

    // --- Active / Completed / Total Loans ---
    $activeLoanCount     = Loan::where('loan_status', 'active')->count();
    $activeLoanAmount    = Loan::where('loan_status', 'active')->sum('loan_amount');

    $completedLoanCount  = Loan::where('loan_status', 'completed')->count();
    $completedLoanAmount = Loan::where('loan_status', 'completed')->sum('loan_amount');

    $totalLoanCount      = Loan::count();
    $totalLoanAmount     = Loan::sum('loan_amount');

    // --- Loan Chart (Last 30 Days) ---
    $loanChartData = Loan::selectRaw('DATE(disbursement_date) as date, SUM(loan_amount) as total')
        ->where('disbursement_date', '>=', $today->copy()->subDays(29))
        ->groupBy('date')
        ->orderBy('date')
        ->pluck('total', 'date');

    // --- Loan Status Breakdown ---
    $statusBreakdown = Loan::selectRaw('loan_status, COUNT(*) as count')
        ->groupBy('loan_status')
        ->pluck('count', 'loan_status');

    // --- Repayment Chart (Last 30 Days) ---
    $dateRange = collect(range(0, 29))->map(fn($i) => $today->copy()->subDays(29)->addDays($i)->format('Y-m-d'));
    $repaymentsByDay = Repayment::whereDate('payment_date', '>=', $today->copy()->subDays(29))
        ->selectRaw('DATE(payment_date) as d, SUM(amount_paid) as total')
        ->groupBy('d')
        ->pluck('total', 'd');

    $repaymentChartData = $dateRange->mapWithKeys(fn($d) => [
        $d => (float) ($repaymentsByDay[$d] ?? 0),
    ]);

    // --- Recent Loans ---
    $recentLoans = Loan::with('client')->latest()->take(5)->get();

    // --- All Loans Report Data ---
    $allLoans = Loan::with('repayments')->get();

    $reportData = $allLoans->map(function ($loan) use ($today) {

        $startDate = $loan->disbursement_date 
                    ? Carbon::parse($loan->disbursement_date) 
                    : Carbon::parse($loan->first_installment_date);

        $intervalDays = match(strtolower($loan->repayment_scheme)) {
            'daily'     => 1,
            'weekly'    => 7,
            'biweekly'  => 14,
            'monthly'   => 30,
            default     => 30,
        };

        $daysPassed = $startDate->diffInDays($today);
        $expectedInstallmentsCount = intdiv($daysPassed, $intervalDays) + 1;

        if ($expectedInstallmentsCount > $loan->number_of_installments) {
            $expectedInstallmentsCount = $loan->number_of_installments;
        }

        $expectedAmount = $expectedInstallmentsCount * $loan->installment_amount;
        $receivedAmount = $loan->repayments->sum('amount_paid') ?? 0;
        $paidInstallments = $loan->repayments->where('amount_paid', '>', 0)->count() ?? 0;

        return [
            'loan_number'        => $loan->loan_number,
            'loan_amount'        => $loan->loan_amount,
            'start_date'         => $startDate->format('Y-m-d'),
            'scheme'             => ucfirst($loan->repayment_scheme),
            'installments_total' => $loan->number_of_installments,
            'expected_count'     => $expectedInstallmentsCount,
            'expected_amount'    => $expectedAmount,
            'installments_paid'  => $paidInstallments,
            'received_amount'    => $receivedAmount,
            'repayments'         => $loan->repayments->map(function ($r) {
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

    return view('home', compact(
        'dailyLoanAmount', 'dailyLoanCount',
        'weeklyLoanAmount', 'weeklyLoanCount',
        'monthlyLoanAmount', 'monthlyLoanCount',
        'yearlyLoanAmount', 'yearlyLoanCount',
        'activeLoanAmount', 'activeLoanCount',
        'completedLoanAmount', 'completedLoanCount',
        'totalLoanAmount', 'totalLoanCount',
        'loanChartData', 'statusBreakdown',
        'repaymentChartData', 'recentLoans',
        'reportData', 'today'
    ));
}


    public function chat_index()
    {
        return view('chat-bot-support.index');
    }


    public function getResponse(Request $request)
    {
        $query = $request->input('query');
        $apiKey = env('OPENAI_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant for students.'],
                ['role' => 'user', 'content' => $query],
            ],
            'max_tokens' => 150,
            'temperature' => 0.7,
        ]);

        // Log the response for debugging
        \Log::info($response->json());

        // Check for errors in the response and handle accordingly
        $gptResponse = $response->json();

        if (!isset($gptResponse['choices']) || empty($gptResponse['choices'])) {
            return response()->json(['response' => 'Sorry, I could not process your request.']);
        }

        $botResponse = $gptResponse['choices'][0]['message']['content'] ?? 'I am unable to answer your question at this time.';

        return response()->json(['response' => $botResponse]);
    }


}
