@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-4">
            <div class="nk-block-between align-items-center">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title fw-bold text-primary">✏️ Edit Loan</h3>
                </div>
                <div class="nk-block-head-content">
                    <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <em class="icon ni ni-arrow-left"></em> Back to Loans
                    </a>
                </div>
            </div>
        </div>

        <form id="editLoanForm" action="{{ route('loan.update', $loan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-fill mb-3" id="editLoanTabs" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-loan">Loan Details</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-collateral">Collateral & Guarantor</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-fees">Fees & Penalties</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-credit">Credit Method</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-extra">Extra Details</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-documents">Documents</a></li>
            </ul>

            <div class="tab-content border rounded shadow-sm p-3 mb-5">

                <!-- Loan Details Tab -->
                <div class="tab-pane fade show active" id="tab-loan">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_loan_number" class="form-control" placeholder="RXLN-0001" value="{{ $loan->loan_number }}">
                                <label>Loan Number</label>
                                <small class="text-muted">Leave empty to auto-generate</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_id" id="edit_client_id" class="form-select select2" required>
                                    <option value="">Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" @if($loan->client_id==$client->id) selected @endif>{{ $client->client_name }}</option>
                                    @endforeach
                                </select>
                                <label>Client <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-6 bank-details-section" style="display:none;">
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="edit_bank_name" readonly value="{{ $loan->bank_name }}">
                                <label>Bank Name</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="edit_branch" readonly value="{{ $loan->branch }}">
                                <label>Branch</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="edit_account_number" readonly value="{{ $loan->account_number }}">
                                <label>Account Number</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_loan_type" class="form-select select2" required>
                                    <option value="NORMAL" @if($loan->loan_type=='NORMAL') selected @endif>Normal</option>
                                    <option value="SPECIAL" @if($loan->loan_type=='SPECIAL') selected @endif>Special</option>
                                </select>
                                <label>Loan Type <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_interest_calculation_method" class="form-select" required>
                                    <option value="FLAT" @if($loan->interest_calculation_method=='FLAT') selected @endif>Flat</option>
                                    <option value="REDUCING_BALANCE" @if($loan->interest_calculation_method=='REDUCING_BALANCE') selected @endif>Reducing Balance</option>
                                </select>
                                <label>Interest Calculation Method <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_loan_amount" id="edit_loan_amount" class="form-control" value="{{ $loan->loan_amount }}" required>
                                <label>Loan Amount <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_interest_rate" id="edit_interest_rate" class="form-control" value="{{ $loan->interest_rate }}" required>
                                <label>Interest Rate (%) <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_repayment_scheme" id="edit_repayment_scheme" class="form-select select2" required>
                                    <option value="DAILY" @if($loan->repayment_scheme=='DAILY') selected @endif>Daily</option>
                                    <option value="WEEKLY" @if($loan->repayment_scheme=='WEEKLY') selected @endif>Weekly</option>
                                    <option value="BIWEEKLY" @if($loan->repayment_scheme=='BIWEEKLY') selected @endif>Bi-Weekly</option>
                                    <option value="MONTHLY" @if($loan->repayment_scheme=='MONTHLY') selected @endif>Monthly</option>
                                </select>
                                <label>Repayment Scheme <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" name="edit_number_of_installments" id="edit_number_of_installments" class="form-control" value="{{ $loan->number_of_installments }}" required>
                                <label>Number of Installments <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_installment_amount" id="edit_installment_amount" class="form-control" value="{{ $loan->installment_amount }}" readonly>
                                <label>Installment Amount</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_liable_amount" id="edit_liable_amount" class="form-control" value="{{ $loan->liable_amount }}" readonly>
                                <label>Liable Amount</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_outstanding_balance" id="edit_outstanding_balance" class="form-control" value="{{ $loan->outstanding_balance }}" readonly>
                                <label>Outstanding Balance</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="edit_application_date" id="edit_application_date" class="form-control" value="{{ $loan->application_date }}" required>
                                <label>Application Date <span class="text-danger">*</span></label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="edit_due_date" id="edit_due_date" class="form-control" value="{{ $loan->due_date }}" readonly>
                                <label>Due Date</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="edit_next_review_date" class="form-control" value="{{ $loan->next_review_date }}">
                                <label>Next Review Date</label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="edit_loan_purpose" class="form-control" placeholder="Purpose">{{ $loan->loan_purpose }}</textarea>
                                <label>Loan Purpose</label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="edit_special_note" class="form-control" placeholder="Special Note">{{ $loan->special_note }}</textarea>
                                <label>Special Note</label>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Collateral & Guarantor Tab -->
                <div class="tab-pane fade" id="tab-collateral">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_collateral_type" class="form-control" value="{{ $loan->collateral_type }}">
                                <label>Collateral Type</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_collateral_value" class="form-control" value="{{ $loan->collateral_value }}">
                                <label>Collateral Value</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_guarantor_id[]" class="form-select select2" multiple>
                                    @foreach($guarantors as $guarantor)
                                        <option value="{{ $guarantor->id }}" @if(in_array($guarantor->id,$loan->guarantors->pluck('id')->toArray())) selected @endif>{{ $guarantor->guarantor_full_name }}</option>
                                    @endforeach
                                </select>
                                <label>Guarantor(s)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fees & Penalties Tab -->
                <div class="tab-pane fade" id="tab-fees">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_penalty_amount" class="form-control" value="{{ $loan->penalty_amount }}">
                                <label>Penalty Amount</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_service_fee" class="form-control" value="{{ $loan->service_fee }}">
                                <label>Service Fee</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_processing_fee" class="form-control" value="{{ $loan->processing_fee }}">
                                <label>Processing Fee</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Credit Method Tab -->
                <div class="tab-pane fade" id="tab-credit">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_disbursement_method" id="edit_credit_method" class="form-select">
                                    <option value="">Select Method</option>
                                    <option value="CASH" @if($loan->disbursement_method=='CASH') selected @endif>Cash</option>
                                    <option value="CHEQUE" @if($loan->disbursement_method=='CHEQUE') selected @endif>Cheque</option>
                                    <option value="BANK_TRANSFER" @if($loan->disbursement_method=='BANK_TRANSFER') selected @endif>Bank Transfer</option>
                                </select>
                                <label>Credit Method</label>
                            </div>
                        </div>

                        <!-- Cheque Details -->
                        <div id="edit_cheque_details" class="row g-3 mt-2" style="display:{{ $loan->disbursement_method=='CHEQUE'?'flex':'none' }}">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" name="edit_cheque_number" class="form-control" value="{{ $loan->cheque_number }}">
                                    <label>Cheque Number</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="number" step="0.01" name="edit_cheque_amount" class="form-control" value="{{ $loan->cheque_amount }}">
                                    <label>Cheque Amount</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="date" name="edit_cheque_date" class="form-control" value="{{ $loan->cheque_date }}">
                                    <label>Cheque Date</label>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Transfer -->
                        <div id="edit_bank_transfer_details" class="row g-3 mt-2" style="display:{{ $loan->disbursement_method=='BANK_TRANSFER'?'flex':'none' }}">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" id="edit_client_account_number" name="edit_account_number" class="form-control" readonly value="{{ $loan->account_number }}">
                                    <label>Account Number</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" id="edit_client_bank" name="edit_bank_name" class="form-control" readonly value="{{ $loan->bank_name }}">
                                    <label>Bank Name</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" id="edit_client_branch" name="edit_branch_name" class="form-control" readonly value="{{ $loan->branch }}">
                                    <label>Branch</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extra Details Tab -->
                <div class="tab-pane fade" id="tab-extra">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="edit_notes" class="form-control" placeholder="Notes">{{ $loan->notes }}</textarea>
                                <label>Notes</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="number" name="edit_grace_period_days" class="form-control" value="{{ $loan->grace_period_days }}">
                                <label>Grace Period (days)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="number" name="edit_client_credit_score" class="form-control" value="{{ $loan->client_credit_score }}">
                                <label>Client Credit Score</label>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="edit_allow_partial_payments" value="1" id="edit_allow_partial_payments" {{ $loan->allow_partial_payments ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_allow_partial_payments">Allow Partial Payments</label>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="edit_auto_sms" value="1" id="edit_auto_sms" {{ $loan->auto_sms ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_auto_sms">Enable Auto SMS</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Tab -->
                <div class="tab-pane fade" id="tab-documents">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <input type="file" name="edit_documents[]" class="form-control" multiple>
                            <small class="text-muted">Upload agreements, ID proofs, collateral docs, etc.</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Submit Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-lg btn-primary">💾 Update Loan</button>
                <a href="{{ route('loan.index') }}" class="btn btn-lg btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div id="toast-container" style="position: fixed; bottom: 20px; left: 75%; z-index: 1080;"></div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){

    // ----------- Bootstrap Toast Function -----------
    function showToast(message, type='success'){
        let bgClass = type === 'success' ? 'bg-success text-white' : 'bg-danger text-white';
        let toastId = 'toast-' + Date.now();
        let toastHtml = `
            <div id="${toastId}" class="toast ${bgClass}" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        $('#toast-container').append(toastHtml);
        let toastEl = new bootstrap.Toast(document.getElementById(toastId), { delay: 4000 });
        toastEl.show();
    }

    // ----------- Loan Recalculation -----------
    function recalcLoanDetails(){
        let amount = parseFloat($('#edit_loan_amount').val()) || 0;
        let rate = parseFloat($('#edit_interest_rate').val()) || 0;
        let installments = parseInt($('#edit_number_of_installments').val()) || 1;
        let scheme = $('#edit_repayment_scheme').val();
        let appDate = $('#edit_application_date').val();

        let liable = amount + (amount * (rate / 100));
        let installmentAmount = (liable / installments).toFixed(2);

        $('#edit_liable_amount').val(liable.toFixed(2));
        $('#edit_installment_amount').val(installmentAmount);
        $('#edit_outstanding_balance').val(liable.toFixed(2));

        if(appDate){
            let totalDuration = 0;
            switch(scheme){
                case 'DAILY': totalDuration = installments; break;
                case 'WEEKLY': totalDuration = installments * 7; break;
                case 'BIWEEKLY': totalDuration = installments * 14; break;
                case 'MONTHLY': totalDuration = installments * 30; break;
            }
            let date = new Date(appDate);
            date.setDate(date.getDate() + totalDuration);
            $('#edit_due_date').val(date.toISOString().split('T')[0]);
        }
    }

    $('#edit_loan_amount, #edit_interest_rate, #edit_number_of_installments, #edit_repayment_scheme, #edit_application_date')
        .on('input change', recalcLoanDetails);

    // ----------- AJAX Form Submission -----------
    $('#editLoanForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

            beforeSend: function(){
                $('#editLoanForm button[type="submit"]').prop('disabled', true).text('Updating...');
            },

            success: function(res){
                if(res.status === 'success'){
                    showToast(res.message, 'success');
                    if(res.redirect) setTimeout(()=>window.location.href=res.redirect, 1500);
                } else {
                    showToast('Unexpected response', 'error');
                }
            },

            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    $('.text-danger').remove();
                    $('.is-invalid').removeClass('is-invalid');
                    $.each(errors,function(k,msgs){
                        let input = $('[name="'+k+'"]');
                        if(input.length){
                            input.addClass('is-invalid');
                            input.after('<span class="text-danger">'+msgs[0]+'</span>');
                        }
                        showToast(msgs[0], 'error');
                    });
                } else {
                    showToast('Something went wrong', 'error');
                    console.log(xhr.responseText);
                }
            },

            complete: function(){
                $('#editLoanForm button[type="submit"]').prop('disabled', false).text('💾 Update Loan');
            }
        });
    });

    // ----------- Client Bank Details Fetch -----------
    function fetchClientBankDetails(){
        let clientId = $('#edit_client_id').val();
        if(clientId){
            $.get('/client/' + clientId + '/account-info', function(res){
                $('#edit_client_account_number').val(res.client_account_number || '');
                $('#edit_client_bank').val(res.client_bank || '');
                $('#edit_client_branch').val(res.client_branch || '');
            });
        } else {
            $('#edit_client_account_number, #edit_client_bank, #edit_client_branch').val('');
        }
    }

    // ----------- Toggle Payment Fields -----------
    function togglePaymentFields(){
        let method = $('#edit_credit_method').val();
        if(method === 'CHEQUE'){
            $('#edit_cheque_details').show();
            $('#edit_bank_transfer_details').hide();
        } else if(method === 'BANK_TRANSFER'){
            $('#edit_cheque_details').hide();
            $('#edit_bank_transfer_details').show();
            fetchClientBankDetails();
        } else {
            $('#edit_cheque_details, #edit_bank_transfer_details').hide();
        }
    }

    $('#edit_credit_method').on('change', togglePaymentFields);
    $('#edit_client_id').on('change', function(){
        if($('#edit_credit_method').val() === 'BANK_TRANSFER'){
            fetchClientBankDetails();
        }
    });

    // ----------- Initialize on Page Load -----------
    recalcLoanDetails();
    togglePaymentFields();

});
</script>
@endsection
