@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <h4>Overdue Loans Report</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Loan Number</th>
                <th>Client</th>
                <th>Loan Amount</th>
                <th>Outstanding</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td>{{ $loan->loan_number }}</td>
                <td>{{ $loan->client->name }}</td>
                <td>{{ number_format($loan->loan_amount,2) }}</td>
                <td>{{ number_format($loan->outstanding_balance,2) }}</td>
                <td>{{ $loan->due_date }}</td>
                <td><span class="badge bg-danger">Overdue</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No overdue loans found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
