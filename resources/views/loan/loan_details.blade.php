@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="bi bi-cash-coin text-primary me-2"></i> Loan Details</h2>
                <p class="text-muted mb-0">Full breakdown of loan, client, guarantors, fees & repayments</p>
            </div>
            <a href="{{ route('loan.index') }}" class="btn btn-light border shadow-sm rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Back to Loans
            </a>
        </div>

        <!-- Quick Loan Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-4 text-center">
                    <h6 class="text-muted">Loan Amount</h6>
                    <h4 class="fw-bold text-primary">Rs. {{ number_format($loan->loan_amount,2) }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-4 text-center">
                    <h6 class="text-muted">Outstanding</h6>
                    <h4 class="fw-bold text-danger">Rs. {{ number_format($loan->outstanding_balance,2) }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-4 text-center">
                    <h6 class="text-muted">Installments</h6>
                    <h4 class="fw-bold text-info">{{ $loan->number_of_installments }}</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-3 p-3 text-center">
                    <h6 class="text-muted">Status</h6>
                    @if($loan->status == 'completed')
<span class="badge bg-success d-flex justify-content-center align-items-center px-3 py-2 fs-6">
                    @elseif($loan->status == 'defaulted')
                        <span class="badge bg-danger justify-content-center align-items-center px-3 py-2 fs-6">
                            Defaulted</span>
                    @else
                        <span class="badge bg-warning justify-content-center align-items-center px-3 py-2 fs-6">
                            Ongoing</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Loan Information -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-file-text me-2"></i> Loan Information
            </div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <p><strong>Loan Number:</strong> {{ $loan->loan_number }}</p>
                    <p><strong>Loan Type:</strong> <span class="badge bg-info">{{ $loan->loan_type }}</span></p>
                    <p><strong>Interest Rate:</strong> {{ $loan->interest_rate }}%</p>
                    <p><strong>Repayment Scheme:</strong> {{ $loan->repayment_scheme }}</p>
                    <p><strong>Interest Method:</strong> {{ $loan->interest_calculation_method }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Installment Amount:</strong> {{ number_format($loan->installment_amount,2) }}</p>
                    <p><strong>Liable Amount:</strong> {{ number_format($loan->liable_amount,2) }}</p>
                    <p><strong>Application Date:</strong> {{ $loan->application_date }}</p>
                    <p><strong>Due Date:</strong> {{ $loan->due_date }}</p>
                    <p><strong>Next Review Date:</strong> {{ $loan->next_review_date }}</p>
                </div>
                <div class="col-md-12 mt-3">
                    <p><strong>Loan Purpose:</strong> {{ $loan->loan_purpose ?? '-' }}</p>
                    <p><strong>Special Note:</strong> {{ $loan->special_note ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Client Information -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-secondary text-white fw-bold">
                <i class="bi bi-person-lines-fill me-2"></i> Client Information
            </div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $loan->client->client_name }}</p>
                    <p><strong>Email:</strong> {{ $loan->client->client_email }}</p>
                    <p><strong>Phone:</strong> {{ $loan->client->client_contact }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Credit Score:</strong> {{ $loan->client_credit_score ?? '-' }}</p>
                    <p><strong>Bank:</strong> {{ $loan->client->client_bank ?? '-' }} | Branch: {{ $loan->client->client_branch ?? '-' }}</p>
                    <p><strong>Account Number:</strong> {{ $loan->client->client_account_number ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Guarantors -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-people-fill me-2"></i> Guarantors
            </div>
            <div class="card-body">
                @if($loan->guarantors->isEmpty())
                    <p class="text-muted">No guarantors assigned.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($loan->guarantors as $guarantor)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $guarantor->guarantor_full_name }}
                                <span class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $guarantor->guarantor_phone }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Fees & Penalties -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="bi bi-currency-exchange me-2"></i> Fees & Penalties
            </div>
            <div class="card-body row g-3">
                <div class="col-md-4"><p><strong>Penalty Amount:</strong> {{ number_format($loan->penalty_amount,2) }}</p></div>
                <div class="col-md-4"><p><strong>Service Fee:</strong> {{ number_format($loan->service_fee,2) }}</p></div>
                <div class="col-md-4"><p><strong>Processing Fee:</strong> {{ number_format($loan->processing_fee,2) }}</p></div>
            </div>
        </div>


    </div>
</div>
@endsection
