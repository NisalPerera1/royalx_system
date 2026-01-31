@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

                {{-- ===== Header ===== --}}
                <div class="nk-block-head nk-block-head-sm mb-4">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">📊 Loan Management Dashboard</h3>
                        </div>
                    </div>
                </div>

{{-- ===== Time-based Loan Cards ===== --}}
<div class="row gy-4 mb-4">

    <!-- Today’s Loans -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-primary text-white rounded-circle p-3 me-3">
                    <i class="fas fa-wallet"></i>
                </div>
                <h6 class="text-muted mb-0">Today’s Loans</h6>
            </div>
            <h4 class="fw-bold mb-1">Rs. {{ number_format($dailyLoanAmount, 2) }}</h4>
            <small class="text-success">{{ $dailyLoanCount }} issued</small>
        </div>
    </div>

    <!-- This Week -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-success text-white rounded-circle p-3 me-3">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <h6 class="text-muted mb-0">This Week</h6>
            </div>
            <h4 class="fw-bold mb-1">Rs. {{ number_format($weeklyLoanAmount, 2) }}</h4>
            <small class="text-info">{{ $weeklyLoanCount }} issued</small>
        </div>
    </div>

    <!-- This Month -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-warning text-white rounded-circle p-3 me-3">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h6 class="text-muted mb-0">This Month</h6>
            </div>
            <h4 class="fw-bold mb-1">Rs. {{ number_format($monthlyLoanAmount, 2) }}</h4>
            <small class="text-warning">{{ $monthlyLoanCount }} issued</small>
        </div>
    </div>

    <!-- This Year -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-danger text-white rounded-circle p-3 me-3">
                    <i class="fas fa-calendar"></i>
                </div>
                <h6 class="text-muted mb-0">This Year</h6>
            </div>
            <h4 class="fw-bold mb-1">Rs. {{ number_format($yearlyLoanAmount, 2) }}</h4>
            <small class="text-danger">{{ $yearlyLoanCount }} issued</small>
        </div>
    </div>

</div>




                {{-- ===== Loan Trends + Status Pie Chart ===== --}}
                <div class="row gy-4 mt-3">
                    <div class="col-lg-7 col-md-12">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-body">
                                <h6 class="title mb-2">📈 Loan Trends (Last 30 Days)</h6>
                                <div id="loanTrends"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 col-md-10">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-body">
                                <h6 class="title mb-2">📊 Loan Status Overview</h6>
                                <div id="loanStatusPieChart"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===== Target vs Received Pie Chart ===== --}}
                <div class="row gy-4 mt-4">
                    <div class="col-lg-5 col-md-12">
                        <div class="card shadow-sm border-0 rounded-3 h-100 p-3">
                            <h6 class="mb-3">📊 Target vs Received (Active Loans)</h6>
                            <canvas id="repaymentChart" height="180"></canvas>
                            <div class="mt-3">
                                <span class="badge bg-success p-4 me-2">
                                    Received: Rs. {{ number_format($reportData->sum('received_amount'), 2) }}
                                </span>
                                <span class="badge bg-warning p-4">
                                    Expected: Rs. {{ number_format($reportData->sum('expected_amount'), 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Repayment Trends Line Chart --}}
                    <div class="col-lg-7 col-md-12">
                        <div class="card shadow-sm border-0 rounded-3 h-100">
                            <div class="card-body d-flex flex-column">
                                <h6 class="title mb-2">💵 Repayment Trends (Last 30 Days)</h6>
                                <div id="repaymentLineChart" style="flex: 1 1 auto; min-height: 350px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                
{{-- ===== Status-based Loan Cards ===== --}}
<div class="row gy-4 mb-4">

    <!-- Active Loans -->
    <div class="col-md-4" style="margin: 40px 0 0 0;">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-info text-white rounded-circle p-3 me-3">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h6 class="text-muted mb-0">Active Loans</h6>
            </div>
            <h3 class="fw-bold mb-1">Rs. {{ number_format($activeLoanAmount, 2) }}</h3>
            <small class="text-info">{{ $activeLoanCount }} active</small>
        </div>
    </div>

    <!-- Completed Loans -->
    <div class="col-md-4" style="margin: 40px 0 0 0;">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-success text-white rounded-circle p-3 me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h6 class="text-muted mb-0">Completed Loans</h6>
            </div>
            <h3 class="fw-bold mb-1">Rs. {{ number_format($completedLoanAmount, 2) }}</h3>
            <small class="text-success">{{ $completedLoanCount }} completed</small>
        </div>
    </div>

    <!-- Total Loans -->
    <div class="col-md-4" style="margin: 40px 0 0 0;">
        <div class="card shadow-sm border-0 rounded-3 p-3 hover-card">
            <div class="d-flex align-items-center mb-2">
                <div class="icon bg-warning text-white rounded-circle p-3 me-3">
                    <i class="fas fa-coins"></i>
                </div>
                <h6 class="text-muted mb-0">Total Loans</h6>
            </div>
            <h3 class="fw-bold mb-1">Rs. {{ number_format($totalLoanAmount, 2) }}</h3>
            <small class="text-warning">{{ $totalLoanCount }} loans</small>
        </div>
    </div>

</div>


                {{-- ===== Loan Details Table ===== --}}
                <div class="card shadow-sm border-0 rounded-3 mt-4">
                    <div class="card-body p-4">
                        <h6 class="title mb-3">📝 Loan Details & Repayment Status</h6>
                        <div class="overflow-x-auto">
                            <table class="text-sm border-collapse" style="width: -webkit-fill-available;">
                                <thead class="bg-gray-100 text-gray-600">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Loan #</th>
                                        <th class="px-4 py-2 text-left">Scheme</th>
                                        <th class="px-4 py-2 text-left">Amount</th>
                                        <th class="px-4 py-2 text-left">Start Date</th>
                                        <th class="px-4 py-2 text-left">Expected Inst.</th>
                                        <th class="px-4 py-2 text-left">Expected Amt</th>
                                        <th class="px-4 py-2 text-left">Paid Inst.</th>
                                        <th class="px-4 py-2 text-left">Received Amt</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-gray-700">
                                    @foreach($reportData as $loan)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2">{{ $loan['loan_number'] ?? '-' }}</td>
                                            <td class="px-4 py-2">{{ $loan['scheme'] ?? '-' }}</td>
                                            <td class="px-4 py-2">Rs. {{ number_format($loan['total_loan'] ?? $loan['loan_amount'] ?? 0, 2) }}</td>
                                            <td class="px-4 py-2">{{ $loan['start_date'] ?? '-' }}</td>
                                            <td class="px-4 py-2">{{ $loan['expected_count'] ?? 0 }} / {{ $loan['installments_total'] ?? 0 }}</td>
                                            <td class="px-4 py-2 text-yellow-700">{{ number_format($loan['expected_amount'] ?? 0, 2) }}</td>
                                            <td class="px-4 py-2">{{ $loan['installments_paid'] ?? 0 }} / {{ $loan['installments_total'] ?? 0 }}</td>
                                            <td class="px-4 py-2 text-green-700">{{ number_format($loan['received_amount'] ?? 0, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div> {{-- nk-content-body --}}
        </div> {{-- nk-content-inner --}}
    </div> {{-- container-fluid --}}
</div> {{-- nk-content --}}
@endsection

@section('scripts')
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ===== Target vs Received Pie Chart =====
    const ctxPie = document.getElementById('repaymentChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Expected Amount', 'Received Amount'],
            datasets: [{
                data: [
                    {{ $reportData->sum('expected_amount') }},
                    {{ $reportData->sum('received_amount') }}
                ],
                backgroundColor: ['#f59e0b', '#10b981'],
                borderWidth: 1,
                borderColor: '#fff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 12 } } }
            }
        }
    });

    // ===== Loan Trends =====
    new ApexCharts(document.querySelector("#loanTrends"), {
        chart: { type: 'area', height: 300, toolbar: { show: false }},
        series: [{ name: 'Loans Issued', data: {!! json_encode($loanChartData->values() ?? []) !!} }],
        xaxis: { categories: {!! json_encode($loanChartData->keys() ?? []) !!} },
        stroke: { curve: 'smooth', width: 3 },
        colors: ['#6576ff'],
        markers: { size: 5 },
        tooltip: { y: { formatter: val => "Rs. " + val.toLocaleString() } },
        fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1, stops: [0,90,100] }}
    }).render();

    // ===== Loan Status Donut =====
    new ApexCharts(document.querySelector("#loanStatusPieChart"), {
        chart: { type: 'donut', height: 310 },
        series: {!! json_encode($statusBreakdown->values() ?? []) !!},
        labels: {!! json_encode($statusBreakdown->keys() ?? []) !!},
        colors: ['#8b8b8bff', '#FFC107', '#3f36f4ff', '#138e33ff'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true }
    }).render();

    // ===== Repayment Trends Line Chart =====
    new ApexCharts(document.querySelector("#repaymentLineChart"), {
        chart: { type: 'line', height: 500, toolbar: { show: false }},
        series: [{ name: 'Repayments', data: {!! json_encode(($repaymentChartData->values() ?? collect([]))->toArray()) !!} }],
        xaxis: { categories: {!! json_encode(($repaymentChartData->keys() ?? collect([]))->toArray()) !!} },
        stroke: { curve: 'smooth', width: 3 },
        colors: ['#28a745'],
        markers: { size: 4 },
        tooltip: { y: { formatter: val => "Rs. " + val.toLocaleString() } }
    }).render();
});
</script>

<style>
.hover-card { transition: all 0.3s ease-in-out; }
.hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
.icon { font-size: 20px; }
</style>
@endsection
