<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    /*
    |--------------------------------------------------------------------------
    | Clients
    |--------------------------------------------------------------------------
    */
    Route::prefix('clients')->group(function () {
        Route::get('/', [App\Http\Controllers\ClientController::class, 'index'])->name('client.index');
        Route::get('/new', [App\Http\Controllers\ClientController::class, 'create'])->name('client.create');
        Route::post('/', [App\Http\Controllers\ClientController::class, 'store'])->name('client.store');
        Route::get('/{id}/edit', [App\Http\Controllers\ClientController::class, 'edit'])->name('client.edit');
        Route::put('/{id}', [App\Http\Controllers\ClientController::class, 'update'])->name('client.update');
        Route::post('/delete', [App\Http\Controllers\ClientController::class, 'delete'])->name('client.delete');
        Route::get('/{id}/print-id', [App\Http\Controllers\ClientController::class,'printId'])->name('clients.print-id');
        Route::get('/{id}/summary', [App\Http\Controllers\ClientController::class, 'clientSummary'])->name('clients.summary');
        Route::get('/{id}/account-info', [App\Http\Controllers\ClientController::class, 'getAccountInfo']);
        Route::get('/{id}/view', [App\Http\Controllers\ClientController::class, 'viewClient'])->name('client.view');
        Route::get('/{id}/confirmation', [App\Http\Controllers\ClientController::class, 'downloadConfirmation'])->name('client.download_confirmation');
        Route::get('/{id}/receipt', [App\Http\Controllers\ClientController::class, 'downloadReceipt'])->name('client.download_receipt');
    });

    /*
    |--------------------------------------------------------------------------
    | Loans
    |--------------------------------------------------------------------------
    */
    Route::prefix('loans')->group(function () {
        Route::get('/', [App\Http\Controllers\LoanController::class, 'index'])->name('loan.index');
        Route::get('/new', [App\Http\Controllers\LoanController::class, 'create'])->name('loan.create');
        Route::post('/', [App\Http\Controllers\LoanController::class, 'store'])->name('loan.store');
        Route::get('/{id}', [App\Http\Controllers\LoanController::class, 'view_loan'])->name('loan.view_loan');
        Route::get('/{id}/edit', [App\Http\Controllers\LoanController::class, 'edit'])->name('loan.edit');
        Route::put('/{id}', [App\Http\Controllers\LoanController::class, 'update'])->name('loan.update');
        Route::post('/delete', [App\Http\Controllers\LoanController::class, 'delete'])->name('loan.delete');
        Route::get('/{loan}/approve', [App\Http\Controllers\LoanController::class, 'showApprovalForm'])->name('loan.approve');
        Route::post('/{loan}/approve', [App\Http\Controllers\LoanController::class, 'approve'])->name('loan.approve.submit');
        Route::get('/{loan}/documents', [App\Http\Controllers\LoanController::class, 'documents'])->name('loan.documents');
        Route::get('/{loan}/documents/pdf', [App\Http\Controllers\LoanController::class, 'documentsPdf'])->name('loan.documents.pdf');
        Route::get('/{loan}/payments', [App\Http\Controllers\LoanController::class, 'listPayments'])->name('loan.payments');
        Route::get('/{loan}/payments/add', [App\Http\Controllers\LoanController::class, 'addPaymentForm'])->name('loan.addPayment');
        Route::post('/{loan}/payments', [App\Http\Controllers\LoanController::class, 'storePayment'])->name('loan.storePayment');
        Route::get('/{loan}/agreement', [App\Http\Controllers\LoanController::class, 'loanAgreement_English'])->name('loan.agreement');
        Route::get('/{loan}/agreement/pdf', [App\Http\Controllers\ReportsController::class, 'loanAgreement_sinhala'])->name('loan.agreement.pdf');

    });

    /*
    |--------------------------------------------------------------------------
    | Repayments
    |--------------------------------------------------------------------------
    */
    Route::prefix('repayments')->group(function () {
        Route::get('/', [App\Http\Controllers\RepaymentController::class, 'index'])->name('repayment.index');
        Route::get('/create/{loan}', [App\Http\Controllers\RepaymentController::class, 'create'])->name('repayments.create');
        Route::post('/', [App\Http\Controllers\RepaymentController::class, 'store'])->name('repayment.store');
        Route::put('/{id}', [App\Http\Controllers\RepaymentController::class, 'update'])->name('repayment.update');
        Route::post('/delete', [App\Http\Controllers\RepaymentController::class, 'delete'])->name('repayment.delete');
        Route::get('/history/{loan}', [App\Http\Controllers\RepaymentController::class, 'history'])->name('repayment.history');
        Route::get('/by-client/{client}', [App\Http\Controllers\RepaymentController::class, 'getByClient']);
        Route::get('/by-loan/{loan}', [App\Http\Controllers\RepaymentController::class, 'getByLoan']);
        Route::get('/{repayment}/receipt', [App\Http\Controllers\RepaymentController::class, 'download_installement_Receipt'])->name('repayment.download_receipt');
    });

    /*
    |--------------------------------------------------------------------------
    | Expenses
    |--------------------------------------------------------------------------
    */
    Route::prefix('expenses')->group(function () {
        Route::get('/', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expense.index');
        Route::post('/', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expense.store');
        Route::put('/{id}', [App\Http\Controllers\ExpenseController::class, 'update'])->name('expense.update');
        Route::post('/delete', [App\Http\Controllers\ExpenseController::class, 'delete'])->name('expense.delete');
    });

    /*
    |--------------------------------------------------------------------------
    | Guarantors
    |--------------------------------------------------------------------------
    */
    Route::prefix('guarantors')->group(function () {
        Route::get('/', [App\Http\Controllers\GuarantorController::class, 'index'])->name('guarantor.index');
        Route::post('/', [App\Http\Controllers\GuarantorController::class, 'store'])->name('guarantor.store');
        Route::put('/{id}', [App\Http\Controllers\GuarantorController::class, 'update'])->name('guarantor.update');
        Route::post('/delete', [App\Http\Controllers\GuarantorController::class, 'delete'])->name('guarantor.delete');
        Route::get('/{id}/summary', [App\Http\Controllers\GuarantorController::class, 'guarantorSummary'])->name('guarantor.summary');
        Route::get('/new', [App\Http\Controllers\GuarantorController::class, 'create'])->name('guarantor.create');
        Route::get('/{id}/edit', [App\Http\Controllers\GuarantorController::class, 'edit'])->name('guarantor.edit');
        Route::get('/{id}/view', [App\Http\Controllers\GuarantorController::class, 'view'])->name('guarantor.view');
        Route::get('/assign/{client}', [App\Http\Controllers\GuarantorController::class, 'assignForm'])->name('guarantor.assign.form');
        Route::post('/assign/{client}', [App\Http\Controllers\GuarantorController::class, 'assignStore'])->name('guarantor.assign.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports')->group(function () {
        Route::get('/', [App\Http\Controllers\ReportsController::class, 'index'])->name('reports.index');
        Route::get('/active-loans', [App\Http\Controllers\ReportsController::class, 'activeLoans'])->name('reports.active');
        Route::get('/overdue-loans', [App\Http\Controllers\ReportsController::class, 'overdueLoans'])->name('reports.overdue');
        Route::get('/disbursed-loans', [App\Http\Controllers\ReportsController::class, 'disbursedLoans'])->name('reports.disbursed');
        Route::get('/client-summary', [App\Http\Controllers\ReportsController::class, 'clientSummary'])->name('reports.client_summary');
        Route::get('/collections', [App\Http\Controllers\ReportsController::class, 'collections'])->name('reports.collections');
        Route::get('/loan-repayments', [App\Http\Controllers\ReportsController::class, 'loanRepayments'])->name('reports.loan.repayments');
        Route::get('/documents/loan-approval/{loan}', [App\Http\Controllers\ReportsController::class, 'loanApproval'])->name('reports.documents.loan_approval');
        Route::get('/documents/repayment-schedule/{loan}', [App\Http\Controllers\ReportsController::class, 'repaymentSchedule'])->name('reports.documents.repayment_schedule');
        Route::get('/documents/overdue-notice/{loan}', [App\Http\Controllers\ReportsController::class, 'overdueNotice'])->name('reports.documents.overdue_notice');
        Route::get('/documents/settlement-letter/{loan}', [App\Http\Controllers\ReportsController::class, 'settlementLetter'])->name('reports.documents.settlement_letter');
        Route::get('/documents/reschedule-letter/{loan}', [App\Http\Controllers\ReportsController::class, 'rescheduleLetter'])->name('reports.documents.reschedule_letter');
        Route::get('/repayments-over-time', [App\Http\Controllers\ReportsController::class, 'repaymentsOverTime'])->name('reports.repayments_over_time');
    });

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read/{id}', [App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');

    /*
    |--------------------------------------------------------------------------
    | Investment Module
    |--------------------------------------------------------------------------
    */
    Route::prefix('investments')->group(function () {
        // Investors
        Route::get('/investors', [App\Http\Controllers\InvestorController::class, 'index'])->name('investor.index');
        Route::get('/investors/create', [App\Http\Controllers\InvestorController::class, 'create'])->name('investor.create');
        Route::post('/investors', [App\Http\Controllers\InvestorController::class, 'store'])->name('investor.store');
        Route::get('/investors/{id}/edit', [App\Http\Controllers\InvestorController::class, 'edit'])->name('investor.edit');
        Route::put('/investors/{id}', [App\Http\Controllers\InvestorController::class, 'update'])->name('investor.update');
        Route::delete('/investors/{id}', [App\Http\Controllers\InvestorController::class, 'destroy'])->name('investor.destroy');

        // Investment Plans
        Route::get('/plans', [App\Http\Controllers\InvestmentPlanController::class, 'index'])->name('investment_plans.index');
        Route::get('/plans/create', [App\Http\Controllers\InvestmentPlanController::class, 'create'])->name('investment_plans.create');
        Route::post('/plans', [App\Http\Controllers\InvestmentPlanController::class, 'store'])->name('investment_plans.store');
        Route::get('/plans/{id}/edit', [App\Http\Controllers\InvestmentPlanController::class, 'edit'])->name('investment_plans.edit');
        Route::put('/plans/{id}', [App\Http\Controllers\InvestmentPlanController::class, 'update'])->name('investment_plans.update');
        Route::delete('/plans/{id}', [App\Http\Controllers\InvestmentPlanController::class, 'destroy'])->name('investment_plans.destroy');

        // Profits
        Route::get('/profits', [App\Http\Controllers\ProfitController::class, 'index'])->name('profits.index');
        Route::get('/profits/create', [App\Http\Controllers\ProfitController::class, 'create'])->name('profits.create');
        Route::post('/profits', [App\Http\Controllers\ProfitController::class, 'store'])->name('profits.store');
        Route::get('/profits/{id}/edit', [App\Http\Controllers\ProfitController::class, 'edit'])->name('profits.edit');
        Route::put('/profits/{id}', [App\Http\Controllers\ProfitController::class, 'update'])->name('profits.update');
        Route::delete('/profits/{id}', [App\Http\Controllers\ProfitController::class, 'destroy'])->name('profits.destroy');

        // Withdrawals
        Route::get('/withdrawals', [App\Http\Controllers\WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/create', [App\Http\Controllers\WithdrawalController::class, 'create'])->name('withdrawals.create');
        Route::post('/withdrawals', [App\Http\Controllers\WithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::get('/withdrawals/{id}/edit', [App\Http\Controllers\WithdrawalController::class, 'edit'])->name('withdrawals.edit');
        Route::put('/withdrawals/{id}', [App\Http\Controllers\WithdrawalController::class, 'update'])->name('withdrawals.update');
        Route::delete('/withdrawals/{id}', [App\Http\Controllers\WithdrawalController::class, 'destroy'])->name('withdrawals.destroy');

        // Investment Reports
        Route::get('/reports', [App\Http\Controllers\InvestmentReportController::class, 'index'])->name('investment_reports.index');
        Route::get('/reports/export/{type}', [App\Http\Controllers\InvestmentReportController::class, 'export'])->name('investment_reports.export');
    });

});
