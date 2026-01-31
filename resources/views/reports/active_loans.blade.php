@extends('layouts.admin_includes.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📊 Active Loans</h2>
        <span class="text-sm text-gray-500">Report Date: {{ now()->format('Y-m-d') }}</span>
    </div>

    {{-- Chart Section --}}
    <div class="bg-white shadow rounded-xl p-4 mb-6">
        <h6 class="mb-3 font-semibold text-gray-700">Loan Status Distribution</h6>
        <div style="min-height:350px;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    {{-- DataTable --}}
    <div class="bg-white shadow rounded-xl p-4">
        <table id="activeLoansTable" class="table table-striped table-bordered w-full">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th>Loan Number</th>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Interest (%)</th>
                    <th>Start Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td>{{ $loan->loan_number }}</td>
                    <td>{{ $loan->client->client_name ?? 'Unknown' }}</td>
                    <td>Rs. {{ number_format($loan->loan_amount, 2) }}</td>
                    <td>{{ $loan->interest_rate }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->loan_disburment_date)->addDay()->format('Y-m-d') }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->loan_status ?? 'Pending' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500">No active loans found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection

@push('scripts')
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function () {
    // Initialize DataTable
    $('#activeLoansTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        pageLength: 10,
        responsive: true
    });

    // Loan Status Distribution Chart
    const statusCounts = {!! json_encode($loans->groupBy('loan_status')->map->count()) !!};

    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusCounts),
            datasets: [{
                data: Object.values(statusCounts),
                backgroundColor: ['#1cc88a','#facc15','#e74a3b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            },
            cutout: '60%'
        }
    });
});
</script>
@endpush
