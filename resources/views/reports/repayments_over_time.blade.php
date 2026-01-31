@extends('layouts.admin_includes.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            📊 Repayments Over Time
        </h2>

        {{-- Filter Buttons --}}
        <div class="flex gap-2">
            <button class="filter-btn px-4 py-2 text-sm rounded-xl bg-gray-100 text-gray-700 hover:bg-blue-100 active"
                    data-days="7">Last 7 Days</button>
            <button class="filter-btn px-4 py-2 text-sm rounded-xl bg-gray-100 text-gray-700 hover:bg-blue-100"
                    data-days="30">Last 30 Days</button>
            <button class="filter-btn px-4 py-2 text-sm rounded-xl bg-gray-100 text-gray-700 hover:bg-blue-100"
                    data-days="90">Last 90 Days</button>
        </div>
    </div>

    {{-- Chart Card --}}
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="text-lg font-semibold text-gray-700">Repayment Trend</h4>
            <span class="text-sm text-gray-500">Dynamic & Interactive</span>
        </div>
        <div class="h-96">
            <canvas id="repaymentsChart"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('repaymentsChart').getContext('2d');

    // Gradient Background
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0,115,183,0.35)');
    gradient.addColorStop(1, 'rgba(0,115,183,0)');

    const repaymentsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($dates),
            datasets: [{
                label: 'Total Repayments',
                data: @json($totals),
                fill: true,
                borderColor: '#0073b7',
                backgroundColor: gradient,
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#0073b7',
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#005f99'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { color: '#374151', font: { size: 14 } }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: '#1f2937',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 10
                }
            },
            scales: {
                x: {
                    title: { display: true, text: 'Date', color: '#374151' },
                    ticks: { color: '#6b7280' },
                    grid: { color: '#f3f4f6' }
                },
                y: {
                    title: { display: true, text: 'Amount (LKR)', color: '#374151' },
                    ticks: { color: '#6b7280' },
                    grid: { color: '#f3f4f6' },
                    beginAtZero: true
                }
            }
        }
    });

    // Filter Buttons (dummy UI, backend needs filtering)
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('bg-blue-600', 'text-white', 'active'));
            this.classList.add('bg-blue-600', 'text-white');

            let days = this.getAttribute('data-days');
            alert("TODO: Fetch data for last " + days + " days from backend 🔄");
            // You can use AJAX or add routes like /reports/repayments-over-time?days=30
        });
    });
</script>
@endsection
