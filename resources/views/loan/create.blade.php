@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-4">
            <div class="nk-block-between align-items-center">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title fw-bold text-primary">➕ Add New Loan</h3>
                </div>
                <div class="nk-block-head-content">
                    <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <em class="icon ni ni-arrow-left"></em> Back to Loans
                    </a>
                </div>
            </div>
        </div>

        <!-- Loan Form -->
        <form id="loanForm" action="{{ route('loan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-fill mb-3" id="loanTabs" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-loan">Loan Details</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-collateral">Collateral & Guarantor</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-fees">Fees & Penalties</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-credit">Credit Method</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-extra">Extra Details</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-documents">Documents</a></li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content border rounded shadow-sm p-3">

                <!-- Loan Details -->
                <div class="tab-pane fade show active" id="tab-loan">
                    <div class="row g-3">
                        <!-- Loan Number -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="loan_number" class="form-control" placeholder="RXLN-0001">
                                <label>Loan Number</label>
                                <small class="text-muted">Leave empty to auto-generate</small>
                            </div>
                        </div>
                        <!-- Client -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="client_id" id="client_id" class="form-select select2" required>
                                    <option value="">Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->client_name }} - {{ $client->client_referral_code }}</option>
                                    @endforeach
                                </select>
                                <label>Client <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Bank Details -->
                        <div class="col-md-6 bank-details-section" style="display:none;">
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="bank_name" readonly>
                                <label>Bank Name</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="branch" readonly>
                                <label>Branch</label>
                            </div>
                            <div class="form-floating mb-2">
                                <input type="text" class="form-control" id="account_number" readonly>
                                <label>Account Number</label>
                            </div>
                        </div>
                        <!-- Loan Type -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="loan_type" class="form-select select2" required>
                                    <option value="NORMAL">Normal</option>
                                    <option value="SPECIAL">Special</option>
                                </select>
                                <label>Loan Type <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Interest Calculation Method -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="interest_calculation_method" class="form-select" required>
                                    <option value="FLAT">Flat</option>
                                    <option value="REDUCING_BALANCE">Reducing Balance</option>
                                </select>
                                <label>Interest Calculation Method <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Loan Amount -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="loan_amount" id="loan_amount" class="form-control" required>
                                <label>Loan Amount <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Interest Rate -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="interest_rate" id="interest_rate" class="form-control" required>
                                <label>Interest Rate (%) <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Repayment Scheme -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="repayment_scheme" id="repayment_scheme" class="form-select select2" required>
                                    <option value="DAILY">Daily</option>
                                    <option value="WEEKLY">Weekly</option>
                                    <option value="BIWEEKLY">Bi-Weekly</option>
                                    <option value="MONTHLY">Monthly</option>
                                </select>
                                <label>Repayment Scheme <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Number of Installments -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" name="number_of_installments" id="number_of_installments" class="form-control" required>
                                <label>Number of Installments <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Installment Amount -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="installment_amount" id="installment_amount" class="form-control" readonly>
                                <label>Installment Amount</label>
                            </div>
                        </div>
                        <!-- Liable Amount -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="liable_amount" id="liable_amount" class="form-control" readonly>
                                <label>Liable Amount</label>
                            </div>
                        </div>
                        <!-- Outstanding Balance -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="outstanding_balance" id="outstanding_balance" class="form-control" readonly>
                                <label>Outstanding Balance</label>
                            </div>
                        </div>
                        <!-- Application Date -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="application_date" id="application_date" class="form-control" required>
                                <label>Application Date <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <!-- Due Date -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="due_date" id="due_date" class="form-control" readonly>
                                <label>Completetion Date</label>
                            </div>
                        </div>
                        <!-- Next Review Date -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="next_review_date" class="form-control">
                                <label>Next Review Date</label>
                            </div>
                        </div>
                        <!-- Loan Purpose -->
                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="loan_purpose" class="form-control" placeholder="Purpose"></textarea>
                                <label>Loan Purpose</label>
                            </div>
                        </div>
                        <!-- Special Note -->
                        <div class="col-md-12">
                            <div class="form-floating">
                                <textarea name="special_note" class="form-control" placeholder="Special Note"></textarea>
                                <label>Special Note</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Collateral -->
                <div class="tab-pane fade" id="tab-collateral">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="collateral_type" class="form-control"><label>Collateral Type</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="collateral_value" class="form-control"><label>Collateral Value</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><select name="guarantor_id[]" class="form-select select2" multiple>@foreach($guarantors as $guarantor)<option value="{{ $guarantor->id }}">{{ $guarantor->guarantor_full_name }}</option>@endforeach</select><label>Guarantor(s)</label></div></div>
                    </div>
                </div>

                <!-- Fees -->
                <div class="tab-pane fade" id="tab-fees">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="penalty_amount" class="form-control"><label>Penalty Amount</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="service_fee" class="form-control"><label>Service Fee</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="processing_fee" class="form-control"><label>Processing Fee</label></div></div>
                    </div>
                </div>

                <!-- Credit -->
                <div class="tab-pane fade" id="tab-credit">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="disbursement_method" id="credit_method" class="form-select">
                                    <option value="">Select Method</option>
                                    <option value="CASH">Cash</option>
                                    <option value="CHEQUE">Cheque</option>
                                    <option value="BANK_TRANSFER">Bank Transfer</option>
                                </select>
                                <label>Credit Method</label>
                            </div>
                        </div>
                        <!-- Cheque Details -->
                        <div id="cheque_details" class="row g-3 mt-2" style="display:none;">
                            <div class="col-md-4"><div class="form-floating"><input type="text" name="cheque_number" class="form-control"><label>Cheque Number</label></div></div>
                            <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="cheque_amount" class="form-control"><label>Cheque Amount</label></div></div>
                            <div class="col-md-4"><div class="form-floating"><input type="date" name="cheque_date" class="form-control"><label>Cheque Date</label></div></div>
                        </div>
                        <!-- Bank Transfer -->
                        <div id="bank_transfer_details" class="row g-3 mt-2" style="display:none;">
                            <div class="col-md-4"><div class="form-floating"><input type="text" id="client_account_number" name="account_number" class="form-control" readonly><label>Account Number</label></div></div>
                            <div class="col-md-4"><div class="form-floating"><input type="text" id="client_bank" name="bank_name" class="form-control" readonly><label>Bank Name</label></div></div>
                            <div class="col-md-4"><div class="form-floating"><input type="text" id="client_branch" name="branch_name" class="form-control" readonly><label>Branch</label></div></div>
                        </div>
                    </div>
                </div>

                <!-- Extra -->
                <div class="tab-pane fade" id="tab-extra">
                    <div class="row g-3">
                        <div class="col-md-12"><div class="form-floating"><textarea name="notes" class="form-control" placeholder="Notes"></textarea><label>Notes</label></div></div>
                        <div class="col-md-6"><div class="form-floating"><input type="number" name="grace_period_days" class="form-control"><label>Grace Period (days)</label></div></div>
                        <div class="col-md-6"><div class="form-floating"><input type="number" name="client_credit_score" class="form-control"><label>Client Credit Score</label></div></div>
                        <div class="col-md-6 d-flex align-items-center"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="allow_partial_payments" value="1" id="allow_partial_payments"><label class="form-check-label" for="allow_partial_payments">Allow Partial Payments</label></div></div>
                        <div class="col-md-6 d-flex align-items-center"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="auto_sms" value="1" id="auto_sms" checked><label class="form-check-label" for="auto_sms">Enable Auto SMS</label></div></div>
                    </div>
                </div>

                <!-- Documents -->
                <div class="tab-pane fade" id="tab-documents">
                    <input type="file" name="documents[]" class="form-control" multiple>
                    <small class="text-muted">Upload agreements, ID proofs, collateral docs, etc.</small>
                </div>
            </div>

            <!-- Submit -->
            <div class="mt-4">
                <button type="submit" class="btn btn-lg btn-primary">💾 Save Loan</button>
                <a href="{{ route('loan.index') }}" class="btn btn-lg btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div id="toast-container"></div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){

    function showToast(message, type='success'){
        let toast = $('<div class="toast ' + type + '">' + message + '</div>');
        $('#toast-container').append(toast);
        setTimeout(()=>toast.addClass('show'), 100);
        setTimeout(()=>{ toast.removeClass('show'); setTimeout(()=>toast.remove(),500); }, 4000);
    }

    // Loan calculations
    function recalcLoanDetails(){
        let amount = parseFloat($('#loan_amount').val()) || 0;
        let rate = parseFloat($('#interest_rate').val()) || 0;
        let installments = parseInt($('#number_of_installments').val()) || 1;
        let scheme = $('#repayment_scheme').val();
        let appDate = $('#application_date').val();

        let liable = amount + (amount * (rate / 100));
        let installmentAmount = (liable / installments).toFixed(2);

        $('#liable_amount').val(liable.toFixed(2));
        $('#installment_amount').val(installmentAmount);
        $('#outstanding_balance').val(liable.toFixed(2));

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
            $('#due_date').val(date.toISOString().split('T')[0]);
        }
    }

    $('#loan_amount, #interest_rate, #number_of_installments, #repayment_scheme, #application_date')
        .on('input change', recalcLoanDetails);

    // AJAX submit
    $('#loanForm').on('submit', function(e){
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
                $('#loanForm button[type="submit"]').prop('disabled', true).text('Saving...');
            },

            success: function(res){
                if(res.status==='success'){
                    showToast(res.message,'success');
                    $('#loanForm')[0].reset();
                    if(res.redirect) setTimeout(()=>window.location.href=res.redirect,1500);
                } else {
                    showToast('Unexpected response','error');
                }
            },

            error: function(xhr){
                if(xhr.status===422){
                    let errors = xhr.responseJSON.errors;
                    $('.text-danger').remove();
                    $('.is-invalid').removeClass('is-invalid');
                    $.each(errors,function(k,msgs){
                        let input = $('[name="'+k+'"]');
                        if(input.length){
                            input.addClass('is-invalid');
                            input.after('<span class="text-danger">'+msgs[0]+'</span>');
                        }
                    });
                    showToast('Please fix the errors in the form','error');
                } else {
                    showToast('Something went wrong','error');
                    console.log(xhr.responseText);
                }
            },

            complete: function(){
                $('#loanForm button[type="submit"]').prop('disabled', false).text('💾 Save Loan');
            }
        });
    });

    // BANK TRANSFER logic
    function fetchClientBankDetails(){
        let clientId = $('#client_id').val();
        if(clientId){
            $.get('/client/' + clientId + '/account-info', function(res){
                $('#client_account_number').val(res.client_account_number || '');
                $('#client_bank').val(res.client_bank || '');
                $('#client_branch').val(res.client_branch || '');
            });
        } else {
            $('#account_number, #bank_name, #branch_name').val('');
        }
    }

    function togglePaymentFields(){
        let method = $('#credit_method').val();
        if(method === 'CHEQUE'){
            $('#cheque_details').show();
            $('#bank_transfer_details').hide();
        } else if(method === 'BANK_TRANSFER'){
            $('#cheque_details').hide();
            $('#bank_transfer_details').show();
            fetchClientBankDetails();
        } else {
            $('#cheque_details, #bank_transfer_details').hide();
        }
    }

    $('#credit_method').on('change', togglePaymentFields);
    $('#client_id').on('change', function(){
        if($('#credit_method').val() === 'BANK_TRANSFER'){
            fetchClientBankDetails();
        }
    });

});
</script>

<style>
#toast-container { position: fixed; bottom: 20px; right: 20px; z-index:9999; }
.toast { min-width: 250px; padding: 15px 25px; border-radius: 8px; margin-top:10px; font-weight: 500;
         border-left: 6px solid; box-shadow:0 4px 6px rgba(0,0,0,0.2); opacity:0; transform:translateX(100%); transition: all 0.5s ease; }
.toast.show { opacity:1; transform:translateX(0); }
.toast.success { background:#d1fae5; color:#065f46; border-color:#10b981; }
.toast.error { background:#fee2e2; color:#991b1b; border-color:#ef4444; }
.is-invalid { border-color: #e3342f; }
</style>
@endsection
