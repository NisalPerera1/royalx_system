@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-3">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">Add New Client</h3>
                </div>
                <div class="nk-block-head-content">
                    <a href="{{ route('client.index') }}" class="btn btn-secondary">
                        <em class="icon ni ni-arrow-left"></em>
                        <span>Back to Clients</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Client Form -->
        <form id="clientForm" action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Application Details -->
            <div class="card mb-4 shadow-sm border-primary" >
                <div class="card-header bg-primary text-white fw-bold">Application Details</div>
                <div class="card-body">
                    <div class="row g-3">

<!-- Top-right corner: Client Image Upload -->
<div class="d-flex justify-content-end mb-3">
    <div class="text-center">
        <label class="form-label fw-bold">Client Image</label>
        <input type="file" id="clientImageInput" name="client_image" class="form-control" accept="image/*">
        <img id="clientImagePreview" src="#" alt="Image Preview" class="img-fluid mt-2" style="max-width: 150px; display: none; border-radius: 8px; border: 1px solid #ddd;">
    </div>
</div>



                        <!-- Customer Type -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Customer Type</label>
                            <div class="d-flex flex-wrap  border p-3 rounded" style="gap: 3rem !important;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_application_type" value="Existing customer with borrowings">
                                    <label class="form-check-label">Existing With Borrowings</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_application_type" value="Existing customer without borrowings">
                                    <label class="form-check-label">Existing Without Borrowings</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_application_type" value="New Customer">
                                    <label class="form-check-label">New Client</label>
                                </div>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Title</label>
                            <div class="d-flex flex-wrap border p-3 rounded" style="gap: 3rem !important;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_title" value="Mr">
                                    <label class="form-check-label">Mr</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_title" value="Mrs">
                                    <label class="form-check-label">Mrs</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_title" value="Ms">
                                    <label class="form-check-label">Ms</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="client_title" value="Other">
                                    <label class="form-check-label">Other</label>
                                </div>
                            </div>
                        </div>

                        <!-- Full Name & Initials -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="client_full_name" class="form-control" placeholder="Full Name" required>
                                <label>Full Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="client_name" class="form-control" placeholder="Name with Initials" required>
                                <label>Name With Initials</label>
                            </div>
                        </div>

                        <!-- Civil Status -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="client_civil_status" class="form-select">
                                    <option value="">Select</option>
                                    <option>Single</option>
                                    <option>Married</option>
                                    <option>Divorced</option>
                                    <option>Widowed</option>
                                </select>
                                <label>Civil Status</label>
                            </div>
                        </div>

                        <!-- DOB -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="client_date_of_birth" class="form-control" placeholder="Date of Birth">
                                <label>Date of Birth</label>
                            </div>
                        </div>

                       <!-- Nationality -->
<div class="col-md-4">
    <div class="form-floating">
        <select name="client_nationality" id="clientNationality" class="form-select">
            <option value="">Select</option>
            <option value="Sri Lankan">Sri Lankan</option>
            <option value="Non Sri Lankan">Non Sri Lankan</option>
        </select>
        <label>Nationality</label>
    </div>
</div>


                        <!-- NIC & Passport -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_nic_no" class="form-control" placeholder="NIC Number">
                                <label>NIC Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_passport_no" class="form-control" placeholder="Passport Number">
                                <label>Passport Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="client_residence_visa_expiry" class="form-control" placeholder="Visa Expiry">
                                <label>Residence Visa Expiry</label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>



            <!-- Contact Info -->
            <div class="card mb-4 shadow-sm border-info">
                <div class="card-header bg-info text-white fw-bold">Contact Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="client_permanent_address" class="form-control" placeholder="Permanent Address"></textarea>
                                <label>Permanent Address</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="client_residential_address" class="form-control" placeholder="Residential Address"></textarea>
                                <label>Residential Address</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_contact" class="form-control" placeholder="Contact Number">
                                <label>Contact Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="email" name="client_email" class="form-control" placeholder="Email">
                                <label>Email</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
<!-- Overseas Contact Details (Hidden by default) -->
<div id="overseasContactGroup" class="card mb-4 shadow-sm border-secondary" style="display: none;">
    <div class="card-header bg-secondary text-white fw-bold">Overseas Contact Details</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="client_overseas_contact_name" class="form-control" placeholder="Contact Name">
                    <label>Overseas Contact Name</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="client_overseas_contact_relationship" class="form-control" placeholder="Relationship">
                    <label>Relationship</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="client_overseas_contact_mobile" class="form-control" placeholder="Mobile Number">
                    <label>Overseas Mobile Number</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="client_overseas_contact_residence" class="form-control" placeholder="Residence Number">
                    <label>Overseas Residence Number</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <input type="text" name="client_overseas_contact_office" class="form-control" placeholder="Office Number">
                    <label>Overseas Office Number</label>
                </div>
            </div>
        </div>
    </div>
</div>



            <!-- Account Number Info -->
            <div class="card mb-4 shadow-sm border-success">
                <div class="card-header bg-success text-white fw-bold">Account Number Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="client_bank" class="form-select">
                                    <option value="">Select Bank</option>
                                    <option>Bank of Ceylon</option>
                                    <option>People's Bank</option>
                                    <option>Sampath Bank</option>
                                    <option>Hatton National Bank</option>
                                    <option>Commercial Bank of Ceylon</option>
                                    <option>National Savings Bank</option>
                                    <option>DFCC Bank</option>
                                    <option>Pan Asia Bank</option>
                                    <option>Cargills Bank</option>
                                    <option>Union Bank of Colombo</option>
                                    <option>NDB Bank</option>
                                    <option>Axis Bank</option>
                                </select>
                                <label>Bank</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_branch" class="form-control" placeholder="Branch">
                                <label>Branch</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_account_number" class="form-control" placeholder="Account Number">
                                <label>Bank Account Number</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Details -->
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning text-dark fw-bold">Employment Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="client_employment_type" class="form-select">
                                    <option value="">Select</option>
                                    <option>Salaried</option>
                                    <option>Salaried Professional</option>
                                    <option>Self Employed Professional</option>
                                </select>
                                <label>Employment Type</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_profession" class="form-control" placeholder="Profession">
                                <label>Profession</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="client_employer_name" class="form-control" placeholder="Employer Name">
                                <label>Employer Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="client_employer_address" class="form-control" placeholder="Employer Address"></textarea>
                                <label>Employer Address</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" name="client_present_position" class="form-control" placeholder="Position">
                                <label>Position</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="client_employment_status" class="form-select">
                                    <option value="">Select</option>
                                    <option>Permanent over 2 years</option>
                                    <option>Permanent below 2 years</option>
                                    <option>Probation</option>
                                    <option>Contract</option>
                                </select>
                                <label>Employment Status</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Details -->
            <div class="card mb-4 shadow-sm border-danger">
                <div class="card-header bg-danger text-white fw-bold">Financial Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="client_basic_salary" class="form-control" placeholder="Basic Salary"><label>Basic Salary</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="client_fixed_allowances" class="form-control" placeholder="Fixed Allowances"><label>Fixed Allowances</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="client_professional_income" class="form-control" placeholder="Professional Income"><label>Professional Income</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="number" step="0.01" name="client_variable_income" class="form-control" placeholder="Variable Income"><label>Variable Income</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="client_income_source" class="form-control" placeholder="Income Source"><label>Income Source</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="client_existing_loan_repayments" class="form-control" placeholder="Existing Loan Repayments"><label>Existing Loan Repayments</label></div></div>
                        <div class="col-md-4"><div class="form-floating"><input type="text" name="client_credit_cards" class="form-control" placeholder="Credit Cards"><label>Credit Cards</label></div></div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="client_salary_credited_to_bank" class="form-select">
                                    <option value="">Select</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                <label>Salary Credited to Bank</label>
                            </div>
                        </div>

                        <!-- Guarantors -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Select Guarantors</label>
                            <select name="client_guarantors[]" class="form-select" multiple>
                                @foreach($guarantors as $guarantor)
                                    <option value="{{ $guarantor->id }}">{{ $guarantor->guarantor_full_name }} ({{ $guarantor->guarantor_nic_number }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Identification Documents -->
            <div class="card mb-4 shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white fw-bold">Identification Documents</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">BR or Other Required File</label>
                            <input type="file" name="client_id_proof_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">NIC Front Image</label>
                            <input type="file" name="client_nic_front_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">NIC Back Image</label>
                            <input type="file" name="client_nic_back_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Loan Application (PDF)</label>
                            <input type="file" name="client_loan_application" class="form-control" accept="application/pdf">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mb-5">
                <button type="submit" class="btn btn-primary">Save Client</button>
                <a href="{{ route('client.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </form>

    </div>
</div>


<!-- Toast container -->
<div id="toast-container"></div>

@endsection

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
    background-color: #38a169;
}

/* Error toast: red */
.toast.error {
    background-color: #e53e3e;

}
</style>




@section('scripts')
<script type="text/javascript">
    $(document).ready(function () {
    function showToast(message, type = 'success') {
        var toast = $('<div class="toast ' + type + '">' + message + '</div>');
        $('#toast-container').append(toast);
        setTimeout(() => toast.addClass('show'), 100); // animate in

        // Remove after 4 seconds
        setTimeout(() => {
            toast.removeClass('show');
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }

    $('#clientForm').on('submit', function (e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.status === 'success') {
                    showToast(response.message, 'success');
                    setTimeout(() => window.location.href = response.redirect, 1500);
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    var errors = xhr.responseJSON.errors;
                    $('.text-danger').remove(); // clear previous errors
                    $.each(errors, function (key, messages) {
                        var input = $('[name="' + key + '"]');
                        if (input.length) {
                            input.after('<span class="text-danger">' + messages[0] + '</span>');
                        }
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

$('#clientImageInput').on('change', function () {
    const [file] = this.files;
    if (file) {
        $('#clientImagePreview').attr('src', URL.createObjectURL(file)).show();
    }
});



$('#clientNationality').on('change', function () {
    if ($(this).val() === 'Non Sri Lankan') {
        $('#overseasContactGroup').slideDown();
    } else {
        $('#overseasContactGroup').slideUp();
        $('#overseasContactGroup').find('input, textarea').val(''); // clear inputs
    }
});



</script>

@endsection
