@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

                <!-- Page Title -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="nk-block-title fw-bold mb-0">📊 Reports Dashboard</h3>
                    <span class="text-muted">Quick access to loan insights & summaries</span>
                </div>

                <!-- Report Cards Grid -->
                <div class="row g-4">

                    <!-- Active Loans -->
                    <div class="col-md-4">
                        <a href="{{ route('reports.active') }}" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 hover-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="icon bg-primary text-white rounded-circle p-3 me-3">
                                        <i class="fas fa-bolt fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">Active Loans</h5>
                                        <small class="text-muted">View all currently active loans</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Overdue Loans -->
                    <div class="col-md-4">
                        <a href="{{ route('reports.overdue') }}" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 hover-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="icon bg-danger text-white rounded-circle p-3 me-3">
                                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">Overdue Loans</h5>
                                        <small class="text-muted">Check overdue and pending payments</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Disbursed Loans -->
                    <div class="col-md-4">
                        <a href="{{ route('reports.repayments_over_time') }}" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 hover-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="icon bg-success text-white rounded-circle p-3 me-3">
                                        <i class="fas fa-hand-holding-usd fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">Total Repayemtns</h5>
                                        <small class="text-muted">Track loans that have been disbursed</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Client Loan Summary -->
                    <div class="col-md-4">
                        <a href="{{ route('reports.client_summary') }}" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 hover-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="icon bg-info text-white rounded-circle p-3 me-3">
                                        <i class="fas fa-users fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">Client Loan Summary</h5>
                                        <small class="text-muted">Overview of clients and their loans</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Collections Report -->
                    <div class="col-md-4">
                        <a href="{{ route('reports.loan.repayments') }}" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 hover-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="icon bg-warning text-white rounded-circle p-3 me-3">
                                        <i class="fas fa-chart-line fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-semibold mb-1">Collections Report</h5>
                                        <small class="text-muted">Detailed breakdown of repayments</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extra Styling -->
<style>
    .hover-card {
        transition: all 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
</style>
@endsection
