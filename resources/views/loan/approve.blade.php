@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-4">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">
                        Approve Loan <span class="badge bg-info">{{ $loan->loan_number }}</span>
                    </h3>
                </div>
                <div class="nk-block-head-content">
                    <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary">
                        <em class="icon ni ni-arrow-left"></em>
                        <span>Back to Loans</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Approval Form -->
        <form action="{{ route('loan.approve.submit', $loan) }}" method="POST">
            @csrf
            <div class="card shadow-sm border-success mb-4">
                <div class="card-header bg-success text-white fw-bold">Approval Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Loan Number -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Loan Number</label>
                            <input type="text" class="form-control" value="{{ $loan->loan_number }}" readonly>
                        </div>

                        <!-- Client -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Client</label>
                            <input type="text" class="form-control" value="{{ $loan->client->client_name }}" readonly>
                        </div>

                        <!-- Current Status -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Current Status</label>
                            <input type="text" class="form-control text-white bg-{{ $loan->loan_status == 'DRAFT' ? 'secondary' : ($loan->loan_status == 'APPROVED' ? 'success' : 'warning') }}" value="{{ $loan->loan_status }}" readonly>
                        </div>

                        <!-- Approval Date -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Approval Date <span class="text-danger">*</span></label>
                            <input type="date" name="approval_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Disbursement Date -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Disbursement Date <span class="text-danger">*</span></label>
                            <input type="date" name="disbursement_date" class="form-control" value="{{ $loan->disbursement_date ?? date('Y-m-d') }}" required>
                        </div>

                        <!-- Due Date (read-only preview) -->
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label">Expected Due Date</label>
                            <input type="text" class="form-control" value="{{ $loan->due_date ?? 'Will be calculated' }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success" style="
    padding: 15px;
">
                    <em class="icon ni ni-check-circle"></em> Approve Loan
                </button>
                <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary" style="
    padding: 15px;
">
                    <em class="icon ni ni-cross-circle"></em> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
