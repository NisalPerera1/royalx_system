@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Crib Management</h3>
                        </div>
                    </div>
                </div>

        <div class="card card-preview">
            <div class="card-inner">
                <table class="datatable-init table">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Loan Number</th>
                            <th>Missed Payments (Due Dates)</th>
                            <th>Total Missed</th>
                            <th>Outstanding Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                            @foreach($client->loans as $loan)
                                @php
                                    // Missed payments: either overdue installments or no repayment yet
                                    $missed = $loan->repayments
                                                  ->where('due_date','<', now())
                                                  ->filter(fn($p) => ($p->amount_paid ?? 0) < ($p->expected_amount ?? 0));

                                    // Include first installment if no repayments exist and due date passed
                                    if ($loan->repayments->count() === 0 && $loan->due_date < now()) {
                                        $missed = collect([ (object)[
                                            'due_date' => $loan->due_date,
                                            'amount_paid' => 0,
                                            'expected_amount' => $loan->installment_amount ?? $loan->loan_amount
                                        ]]);
                                    }

                                    $outstanding = ($loan->loan_amount + ($loan->loan_amount * $loan->interest_rate / 100)) - $loan->repayments->sum('amount_paid');
                                @endphp
                                @if($missed->count() > 0)
                                    <tr>
                                        <td>{{ $client->client_full_name }}</td>
                                        <td>{{ $loan->loan_number }}</td>
                                        <td>
                                            @foreach($missed as $payment)
                                                {{ $payment->due_date }}<br>
                                            @endforeach
                                        </td>
                                        <td>{{ $missed->count() }}</td>
                                        <td>{{ number_format($outstanding,2) }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
