@extends('layouts.admin_includes.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Loan Repayment Report</h2>
        <span class="text-sm text-gray-500">Report Date: {{ $today->format('Y-m-d') }}</span>
    </div>

   {{-- Pie Chart --}}
<div class="bg-white shadow rounded-xl p-4 mb-6">
    <h3 class="text-base font-semibold text-gray-700 mb-3">Overall Repayments</h3>
    <div class="flex items-center justify-center">
        <div class="w-[360px] h-[360px] md:w-[300px] md:h-[300px]">
            <canvas id="repaymentChart"></canvas>
        </div>
    </div>
</div>


    {{-- Loan Table --}}
    <div class="bg-white shadow rounded-xl p-4">
        <h3 class="text-base font-semibold text-gray-700 mb-4">Loan Details</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="px-3 py-2 text-left">Loan #</th>
                        <th class="px-3 py-2 text-left">Start Date</th>
                        <th class="px-3 py-2 text-left">Scheme</th>
                        <th class="px-3 py-2 text-left">Expected Inst.</th>
                        <th class="px-3 py-2 text-left">Expected Amt</th>
                        <th class="px-3 py-2 text-left">Paid Inst.</th>
                        <th class="px-3 py-2 text-left">Received Amt</th>
                        <th class="px-3 py-2 text-center">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-gray-700">
                    @foreach($reportData as $loan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2">{{ $loan['loan_number'] }}</td>
                            <td class="px-3 py-2">{{ $loan['start_date'] }}</td>
                            <td class="px-3 py-2">{{ $loan['scheme'] }}</td>
                            <td class="px-3 py-2">{{ $loan['expected_count'] }} / {{ $loan['installments_total'] }}</td>
                            <td class="px-3 py-2 text-yellow-700">{{ number_format($loan['expected_amount'], 2) }}</td>
                            <td class="px-3 py-2">{{ $loan['installments_paid'] }} / {{ $loan['installments_total'] }}</td>
                            <td class="px-3 py-2 text-green-700">{{ number_format($loan['received_amount'], 2) }}</td>
                            <td class="px-3 py-2 text-center">
                                <button 
                                    class="text-xs px-2 py-1 rounded bg-blue-600 text-white hover:bg-blue-700"
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#loan{{ $loop->index }}" style="background: #17176b;">
                                    View
                                </button>
                            </td>
                        </tr>
                        <tr class="collapse bg-gray-50" id="loan{{ $loop->index }}">
                            <td colspan="8" class="p-2">
                                <table class="w-full text-xs border border-gray-200 rounded">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-2 py-1 text-left">#</th>
                                            <th class="px-2 py-1 text-left">Due Date</th>
                                            <th class="px-2 py-1 text-left">Amount Due</th>
                                            <th class="px-2 py-1 text-left">Amount Paid</th>
                                            <th class="px-2 py-1 text-left">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($loan['repayments'] as $r)
                                            <tr>
                                                <td class="px-2 py-1">{{ $r['installment_no'] }}</td>
                                                <td class="px-2 py-1">{{ \Carbon\Carbon::parse($r['due_date'])->format('Y-m-d') }}</td>
                                                <td class="px-2 py-1">{{ number_format($r['amount_due'], 2) }}</td>
                                                <td class="px-2 py-1">{{ number_format($r['amount_paid'], 2) }}</td>
                                                <td class="px-2 py-1">
                                                    @if($r['amount_paid'] >= $r['amount_due'])
                                                        <span class="px-2 py-0.5 text-[10px] rounded bg-green-100 text-green-700">Paid</span>
                                                    @elseif($r['amount_paid'] > 0)
                                                        <span class="px-2 py-0.5 text-[10px] rounded bg-yellow-100 text-yellow-700">Partial</span>
                                                    @else
                                                        <span class="px-2 py-0.5 text-[10px] rounded bg-red-100 text-red-700">Unpaid</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('repaymentChart').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Pending', 'Overdue'],
            datasets: [{
                data: [45000, 20000, 12000], // replace with dynamic values
                backgroundColor: ['#1cc88a','#36b9cc','#e74a3b'],
                borderWidth: 2,
                borderColor: '#fff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        font: { size: 14 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: Rs. ${context.raw.toLocaleString()}`;
                        }
                    }
                }
            },
            cutout: '65%' // modern doughnut effect
        }
    });
</script>
@endsection
