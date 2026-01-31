@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-3">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">Add New Guarantor</h3>
                </div>
                <div class="nk-block-head-content">
                    <a href="{{ route('guarantor.index') }}" class="btn btn-secondary">
                        <em class="icon ni ni-arrow-left"></em>
                        <span>Back to Guarantors</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Guarantor Form -->
        <form id="guarantorForm" action="{{ route('guarantor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Personal Details -->
            <div class="card mb-4 shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">Personal Details</div>
                <div class="card-body">
                    <div class="row g-3">

                        <!-- Relationship -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="guarantor_relationship_to_client" class="form-control" placeholder="Relationship">
                                <label>Relationship to Client</label>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap border p-3 rounded" style="gap: 3rem !important;">
                                <div class="form-check"><input class="form-check-input" type="radio" name="guarantor_title" value="Mr"><label class="form-check-label">Mr</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="guarantor_title" value="Mrs"><label class="form-check-label">Mrs</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="guarantor_title" value="Ms"><label class="form-check-label">Ms</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="guarantor_title" value="Other"><label class="form-check-label">Other</label></div>
                            </div>
                        </div>

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="guarantor_full_name" class="form-control" placeholder="Full Name" required>
                                <label>Full Name <span class="text-danger">*</span></label>

                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="date" name="guarantor_date_of_birth" class="form-control">
                                <label>Date of Birth</label>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="guarantor_gender" class="form-select">
                                    <option value="">Select</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                                <label>Gender</label>
                            </div>
                        </div>

                        <!-- Civil Status -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="guarantor_civil_status" class="form-select">
                                    <option value="">Select</option>
                                    <option>Single</option>
                                    <option>Married</option>
                                    <option>Divorced</option>
                                    <option>Widowed</option>
                                </select>
                                <label>Civil Status</label>
                            </div>
                        </div>

                        <!-- Nationality -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="guarantor_nationality" class="form-select">
                                    <option value="">Select</option>
                                    <option>Sri Lankan</option>
                                    <option>Other</option>
                                </select>
                                <label>Nationality</label>
                            </div>
                        </div>

                        <!-- NIC & Passport -->
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_nic_number" class="form-control" placeholder="NIC Number"><label>NIC Number <span class="text-danger">*</span></label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_passport_number" class="form-control" placeholder="Passport Number"><label>Passport Number</label></div></div>

                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card mb-4 shadow-sm border-info">
                <div class="card-header bg-info text-white fw-bold">Contact Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><div class="form-floating"><textarea name="guarantor_address" class="form-control"></textarea><label>Permanent Address</label></div></div>
                        <div class="col-md-6"><div class="form-floating"><textarea name="guarantor_residential_address" class="form-control"></textarea><label>Residential Address</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_contact_number" class="form-control" placeholder="Contact Number"><label>Contact Number</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="email" name="guarantor_email" class="form-control" placeholder="Email"><label>Email</label></div></div>
                    </div>
                </div>
            </div>

            <!-- Employment -->
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning text-dark fw-bold">Employment Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><select name="guarantor_employment_type" class="form-select"><option value="">Select</option><option>Salaried</option><option>Self-Employed</option></select><label>Employment Type</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_profession" class="form-control" placeholder="Profession"><label>Profession</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_employer_name" class="form-control" placeholder="Employer Name"><label>Employer Name</label></div></div>
                        <div class="col-md-6"><div class="form-floating"><textarea name="guarantor_employer_address" class="form-control"></textarea><label>Employer Address</label></div></div>
                        <div class="col-md-3"><div class="form-floating"><input type="text" name="guarantor_position" class="form-control" placeholder="Position"><label>Position</label></div></div>
                        <div class="col-md-3"><div class="form-floating"><select name="guarantor_employment_status" class="form-select"><option value="">Select</option><option>Permanent</option><option>Contract</option><option>Probation</option></select><label>Status</label></div></div>
                    </div>
                </div>
            </div>

            <!-- Financial -->
            <div class="card mb-4 shadow-sm border-danger">
                <div class="card-header bg-danger text-white fw-bold">Financial Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="guarantor_basic_salary" class="form-control" placeholder="Basic Salary"><label>Basic Salary</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="guarantor_allowances" class="form-control" placeholder="Allowances"><label>Allowances</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_other_income_sources" class="form-control" placeholder="Other Income"><label>Other Income Sources</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_existing_loans" class="form-control" placeholder="Existing Loans"><label>Existing Loans</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_existing_loan_amount" class="form-control" placeholder="Loan Amount"><label>Existing Loan Amount</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_credit_cards" class="form-control" placeholder="Credit Cards"><label>Credit Cards <span class="text-danger">*</span></label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_monthly_obligations" class="form-control" placeholder="Monthly Obligations"><label>Monthly Obligations</label></div></div>
                    </div>
                </div>
            </div>

            <!-- Bank Info -->
            <div class="card mb-4 shadow-sm border-success">
                <div class="card-header bg-success text-white fw-bold">Bank Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_bank_name" class="form-control" placeholder="Bank"><label>Bank</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_branch" class="form-control" placeholder="Branch"><label>Branch</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="guarantor_account_number" class="form-control" placeholder="Account Number"><label>Account Number</label></div></div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card mb-4 shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white fw-bold">Identification Documents</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3"><label class="form-label">NIC Front</label><input type="file" name="guarantor_nic_front_image" class="form-control" accept="image/*"></div>
                        <div class="col-md-3"><label class="form-label">NIC Back</label><input type="file" name="guarantor_nic_back_image" class="form-control" accept="image/*"></div>
                        <div class="col-md-3"><label class="form-label">ID / Br File</label><input type="file" name="guarantor_id_proof_file" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Photo</label><input type="file" name="guarantor_photo" class="form-control" accept="image/*"></div>
                        <div class="col-md-3"><label class="form-label">Salary Slip</label><input type="file" name="guarantor_salary_slip_file" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Bank Statement</label><input type="file" name="guarantor_bank_statement_file" class="form-control"></div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mb-5">
                <button type="submit" class="btn btn-primary">Save Guarantor</button>
                <a href="{{ route('guarantor.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<!-- Toast -->
<div id="toast-container"></div>

<style>
/* Toast container for all toasts */
#toast-container {
    position: fixed;
    bottom: 20px !important;
    left: 73%;
        z-index: 9999;
}

/* Base toast style */
.toast {
    min-width: 250px;
    padding: 15px 25px;
    border-radius: 8px;
    color: #fff !important;
    margin-top: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.5s ease;
        left: 20px !important; /* bottom-right */

}

/* Show animation */
.toast.show {
    opacity: 1;
    transform: translateX(0);

}

/* Success toast: green */
.toast.success {
    background-color: #0abd5dff;
}

/* Error toast: red */
.toast.error {
    background-color: #e53e3e;

}
</style>


@endsection

@section('scripts')
<script type="text/javascript">
$(document).ready(function () {
    function showToast(message, type = 'success') {
        var toast = $('<div class="toast ' + type + '">' + message + '</div>');
        $('#toast-container').append(toast);
        setTimeout(() => toast.addClass('show'), 100);
        setTimeout(() => { toast.removeClass('show'); setTimeout(() => toast.remove(), 500); }, 4000);
    }

    $('#guarantorForm').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (response) {
                if (response.status === 'success') {
                    showToast(response.message, 'success');
                    setTimeout(() => window.location.href = response.redirect, 1500);
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $('.text-danger').remove();
                    $.each(errors, function (key, messages) {
                        var input = $('[name="' + key + '"]');
                        if (input.length) input.after('<span class="text-danger">' + messages[0] + '</span>');
                    });
                    showToast('Please fix the errors in the form.', 'error');
                } else {
                    showToast('Something went wrong!', 'error');
                    console.log(xhr.responseText);
                }
            }
        });
    });
});
</script>
@endsection
