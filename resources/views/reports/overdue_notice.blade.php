@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <h4>Overdue Notice</h4>
    <p>Date: {{ now()->toFormattedDateString() }}</p>
    <p>Dear {{ $loan->client->name }},</p>

    <p>This is to remind you that your loan (Loan No: {{ $loan->loan_number }}) is overdue.</p>
    <p>Outstanding Amount: {{ number_format($loan->outstanding_balance,2) }}</p>
    <p>Due Date: {{ $loan->due_date }}</p>

    <p>Please clear the dues immediately to avoid penalties and further legal action.</p>

    <p>Regards,<br>Loan Recovery Team</p>
</div>
@endsection
