@php
use Carbon\Carbon;

$repaymentSchemeMap = [
    'DAILY' => 'days',
    'WEEKLY' => 'weeks',
    'BIWEEKLY' => 'weeks',
    'MONTHLY' => 'months'
];

$repaymentIncrement = $loan->repayment_scheme === 'BIWEEKLY' ? 2 : 1;
@endphp

@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

                {{-- Page Header --}}
                <div class="nk-block-head nk-block-head-sm mb-4">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">
                                💵 Record Payment for Loan #{{ $loan->loan_number }}
                            </h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="{{ route('repayment.index') }}" class="btn btn-danger">
                                <em class="icon ni ni-arrow-left"></em>
                                <span>Back to Loans</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Loan & Client Card --}}
                <div class="card card-bordered mb-4">
                    <div class="card-inner">
                        <div class="row">
                            {{-- Client Info --}}
                            <div class="col-md-4">
                                <h6 class="mb-2">Client Information</h6>
                                <p><strong>Name:</strong> {{ $loan->client->client_name }}</p>
                                <p><strong>Email:</strong> {{ $loan->client->client_email ?? '-' }}</p>
                                <p><strong>Phone:</strong> {{ $loan->client->client_contact ?? '-' }}</p>
                                <p><strong>CRIB Status:</strong>
                                    @if($loan->client->crib_flagged)
                                        <span class="badge bg-warning text-dark">Flagged</span>
                                    @else
                                        <span class="badge bg-success">Normal</span>
                                    @endif
                                </p>
                            </div>

                            {{-- Loan Info --}}
                            <div class="col-md-4">
                                <h6 class="mb-2">Loan Information</h6>
                                <p><strong>Loan Amount:</strong> Rs. {{ number_format($loan->loan_amount,2) }}</p>
                                <p><strong>Total Repayable:</strong> Rs. {{ number_format($loan->totalRepayable,2) }}</p>
                                <p><strong>Installment Amount:</strong> Rs. {{ number_format($loan->installment_amount ?? 0,2) }}</p>
                                <p><strong>Number of Installments:</strong> {{ $loan->number_of_installments ?? 0 }}</p>
                                <p><strong>Repayment Scheme:</strong> {{ ucfirst(strtolower($loan->repayment_scheme)) }}</p>
                            </div>

                            {{-- Payment Status --}}
                            <div class="col-md-4">
                                <h6 class="mb-2">Payment Status</h6>
                                @php
                                    $totalPaid = $loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount'); // include penalties for display
                                    $remaining = max($loan->totalRepayable - $loan->repayments->sum('amount_paid'), 0); // only installment affects remaining
                                    $progress = $loan->totalRepayable > 0 ? ($loan->repayments->sum('amount_paid') / $loan->totalRepayable) * 100 : 0;
                                @endphp
                                <p><strong>Total Paid:</strong> Rs. {{ number_format($totalPaid,2) }}</p>
                                <p><strong>Outstanding Balance:</strong> Rs. {{ number_format($remaining,2) }}</p>
                                <p><strong>Status:</strong>
                                    @if($remaining <= 0)
                                        <span class="badge bg-success">Fully Paid</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Ongoing</span>
                                    @endif
                                </p>
                                <div class="progress mt-2" style="height: 20px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ $progress }}%;"
                                         aria-valuenow="{{ $loan->repayments->sum('amount_paid') }}"
                                         aria-valuemin="0"
                                         aria-valuemax="{{ $loan->totalRepayable }}">
                                        {{ round($progress) }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Record New Payment --}}
                <div class="card card-bordered mb-4">
                    <div class="card-inner">
                        <h6 class="mb-3">Record New Payment</h6>
                        <form id="repaymentForm">
                            @csrf
                            <input type="hidden" name="loan_id" value="{{ $loan->id }}">
                            <input type="hidden" name="reference_number" id="reference_number">

                            @php
                                $nextInstallmentNo = $loan->repayments->count() + 1;
                                $nextDueDate = Carbon::parse($loan->disbursement_date)
                                    ->add($repaymentSchemeMap[$loan->repayment_scheme], $nextInstallmentNo * $repaymentIncrement);
                            @endphp

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Next Due Date</label>
                                    <input type="date" class="form-control" id="due_date"
                                           value="{{ $nextDueDate->format('Y-m-d') }}" readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Payment Date</label>
                                    <input type="date" class="form-control" name="payment_date" id="payment_date" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Amount Paid</label>
                                    <input type="number" step="0.01" class="form-control" name="amount_paid" id="amount_paid" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Payment Method</label>
                                    <select class="form-select" name="payment_method">
                                        <option value="CASH">Cash</option>
                                        <option value="CHEQUE">Cheque</option>
                                        <option value="BANK_TRANSFER">Bank Transfer</option>
                                    </select>
                                </div>

                                <input type="hidden" id="penalty_per_day" value="{{ $loan->penalty_amount }}">

                                <div class="col-md-3 mt-2">
                                    <label class="form-label">Penalty</label>
                                    <input type="text" id="penalty_amount" name="penalty_amount" class="form-control" >
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-label">Notes</label>
                                    <textarea class="form-control" name="notes" rows="2"></textarea>
                                </div>

                                <div class="col-md-3 mt-4 d-flex align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_late" value="1" id="is_late">
                                        <label class="form-check-label" for="is_late">Late Payment?</label>
                                    </div>
                                </div>

                                <div class="col-md-3 mt-4">
                                    <label class="form-label">Reference Number</label>
                                    <input type="text" class="form-control bg-light text-dark" id="display_reference" readonly>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Record Payment</button>
                            </div>

                            <p class="mt-2"><strong>Remaining Balance:</strong> Rs. <span id="remaining_balance">{{ number_format($remaining,2) }}</span></p>
                        </form>
                    </div>
                </div>

                {{-- Installment Schedule --}}
                <div class="card card-bordered mb-4">
                    <div class="card-inner">
                        <h6 class="mb-3">Installment Schedule</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Due Date</th>
                                    <th>Paid Date</th>
                                    <th>Total Paid (incl. Penalty)</th>
                                    <th>Penalty</th>
                                    <th>Ref</th>
                                    <th>Status</th>
                                    <th>Receipt</th>

                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $baseDate = Carbon::parse($loan->disbursement_date);
                                    for($i=1; $i<=$loan->number_of_installments; $i++):
                                        $installmentDue = (clone $baseDate)->add($repaymentSchemeMap[$loan->repayment_scheme], $i * $repaymentIncrement);
                                        $repayment = $loan->repayments->where('installment_no', $i)->first();
                                @endphp
                                <tr class="{{ ($repayment?->is_late ?? false) ? 'table-danger' : '' }}">
                                    <td>{{ $i }}</td>
                                    <td>{{ $installmentDue->format('d M Y') }}</td>
                                    <td>{{ $repayment?->payment_date ? Carbon::parse($repayment->payment_date)->format('d M Y') : '-' }}</td>
                                    <td>
                                        @if($repayment)
                                            Rs. {{ number_format($repayment->amount_paid + $repayment->penalty_amount, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $repayment?->penalty_amount ? 'Rs. '.number_format($repayment->penalty_amount,2) : '-' }}</td>
                                    <td>{{ $repayment?->reference_number ?? '-' }}</td>
                                    <td>
                                        @if(($repayment?->status ?? 'pending')==='paid') 
                                            <span class="badge bg-success">Paid</span>
                                        @elseif(($repayment?->status ?? 'pending')==='missed') 
                                            <span class="badge bg-danger">Missed</span>
                                        @else 
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    

<td>
    @if($repayment && ($repayment->status ?? '') === 'paid')
        <a href="{{ route('repayment.download_receipt', $repayment->id) }}" 
           class="btn btn-sm btn-primary" target="_blank">
            <em class="icon ni ni-download"></em> Receipt
        </a>
    @else
        -
    @endif
</td>




                                </tr>
                                @php endfor; @endphp
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div> {{-- nk-content-body --}}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let installmentAmount = {{ $loan->installment_amount ?? 0 }};
    let clientInitials = "{{ strtoupper(substr($loan->client->client_name,0,2)) }}";
    let loanNumber = "{{ $loan->loan_number }}";
    let penaltyPerDay = {{ $loan->penalty_amount ?? 0 }};
    let totalRepayable = {{ $loan->totalRepayable }};
    let totalPaid = {{ $loan->repayments->sum('amount_paid') ?? 0 }};

    // Default installment amount
    $('#amount_paid').val(installmentAmount.toFixed(2));

    // Generate reference number
    function generateReference() {
        let now = new Date();
        let timestamp = now.getFullYear().toString()
                        + (now.getMonth()+1).toString().padStart(2,'0')
                        + now.getDate().toString().padStart(2,'0')
                        + now.getHours().toString().padStart(2,'0')
                        + now.getMinutes().toString().padStart(2,'0')
                        + now.getSeconds().toString().padStart(2,'0');
        let ref = clientInitials + '-' + loanNumber + '-' + timestamp;
        $('#reference_number').val(ref);
        $('#display_reference').val(ref);
    }
    generateReference();

    // Penalty calculation
    function updatePenalty(){
        let due = new Date($('#due_date').val());
        let payment = new Date($('#payment_date').val());
        let diffDays = Math.floor((payment - due) / (1000*60*60*24));
        diffDays = Math.max(diffDays, 0);

        let penalty = diffDays * penaltyPerDay;
        $('#penalty_amount').val(penalty.toFixed(2));
        $('#is_late').prop('checked', diffDays > 0);
    }

    $('#payment_date, #due_date').on('change', updatePenalty);

    // Update remaining balance and progress bar dynamically
    function updateRemaining(installmentNow = 0){
        totalPaid += parseFloat(installmentNow);
        let remaining = Math.max(totalRepayable - totalPaid, 0);
        $('#remaining_balance').text(remaining.toFixed(2));

        let progress = totalRepayable > 0 ? (totalPaid / totalRepayable) * 100 : 0;
        $('.progress-bar').css('width', progress + '%').attr('aria-valuenow', totalPaid).text(Math.round(progress)+'%');
    }

    // Submit form via AJAX
    $('#repaymentForm').submit(function(e){
        e.preventDefault();
        generateReference();
        updatePenalty();

        $.ajax({
            type:'POST',
            url:"{{ route('repayment.store') }}",
            data:$(this).serialize(),
            success:function(res){
                NioApp.Toast(res.message,'success',{position:'bottom-right'});

                let installmentPaid = parseFloat($('#amount_paid').val());
                updateRemaining(installmentPaid);

                setTimeout(()=> location.reload(), 800);
            },
            error:function(err){
                if(err.status===422){
                    $.each(err.responseJSON.errors,function(i,error){
                        NioApp.Toast(error,'error',{position:'bottom-right'});
                    });
                } else {
                    NioApp.Toast('Server error','error',{position:'bottom-right'});
                }
            }
        });
    });
});
</script>
@endsection
