@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-3">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">Edit Guarantor</h3>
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
        <form id="editGuarantorForm" method="POST" enctype="multipart/form-data" action="{{ route('guarantor.update', $guarantor->id) }}">
            @csrf
            @method('PUT')

            <!-- Personal Info -->
            <div class="card mb-4 shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">Personal Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Title -->
                        <div class="col-md-3">
                            <div class="d-flex flex-wrap border p-2 rounded">
                                @foreach(['Mr','Mrs','Ms','Other'] as $title)
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="guarantor_title" value="{{ $title }}" {{ $guarantor->guarantor_title == $title ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $title }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="guarantor_full_name" class="form-control" placeholder="Full Name" value="{{ $guarantor->guarantor_full_name }}" required>
                                <label>Full Name</label>
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="date" name="guarantor_date_of_birth" class="form-control" value="{{ $guarantor->guarantor_date_of_birth }}">
                                <label>Date of Birth</label>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="guarantor_gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    @foreach(['Male','Female','Other'] as $gender)
                                        <option value="{{ $gender }}" {{ $guarantor->guarantor_gender == $gender ? 'selected' : '' }}>{{ $gender }}</option>
                                    @endforeach
                                </select>
                                <label>Gender</label>
                            </div>
                        </div>

                        <!-- Civil Status -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="guarantor_civil_status" class="form-select">
                                    <option value="">Select Civil Status</option>
                                    @foreach(['Single','Married','Divorced','Widowed'] as $status)
                                        <option value="{{ $status }}" {{ $guarantor->guarantor_civil_status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <label>Civil Status</label>
                            </div>
                        </div>

                        <!-- Nationality -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="guarantor_nationality" class="form-select">
                                    <option value="">Select Nationality</option>
                                    <option value="Sri Lankan" {{ $guarantor->guarantor_nationality == 'Sri Lankan' ? 'selected' : '' }}>Sri Lankan</option>
                                    <option value="Non Sri Lankan" {{ $guarantor->guarantor_nationality == 'Non Sri Lankan' ? 'selected' : '' }}>Non Sri Lankan</option>
                                </select>
                                <label>Nationality</label>
                            </div>
                        </div>

                        <!-- NIC & Passport -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" name="guarantor_nic_number" class="form-control" placeholder="NIC Number" value="{{ $guarantor->guarantor_nic_number }}" required>
                                <label>NIC Number</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" name="guarantor_passport_number" class="form-control" placeholder="Passport Number" value="{{ $guarantor->guarantor_passport_number }}">
                                <label>Passport Number</label>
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
                                <textarea name="guarantor_address" class="form-control" placeholder="Address">{{ $guarantor->guarantor_address }}</textarea>
                                <label>Address</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="guarantor_residential_address" class="form-control" placeholder="Residential Address">{{ $guarantor->guarantor_residential_address }}</textarea>
                                <label>Residential Address</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_contact_number" class="form-control" placeholder="Contact Number" value="{{ $guarantor->guarantor_contact_number }}">
                                <label>Contact Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="email" name="guarantor_email" class="form-control" placeholder="Email" value="{{ $guarantor->guarantor_email }}">
                                <label>Email</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment & Income -->
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning text-dark fw-bold">Employment & Income</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="guarantor_employment_type" class="form-select">
                                    <option value="">Select Employment Type</option>
                                    @foreach(['Salaried','Self Employed','Professional'] as $emp)
                                        <option value="{{ $emp }}" {{ $guarantor->guarantor_employment_type == $emp ? 'selected' : '' }}>{{ $emp }}</option>
                                    @endforeach
                                </select>
                                <label>Employment Type</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_profession" class="form-control" placeholder="Profession" value="{{ $guarantor->guarantor_profession }}">
                                <label>Profession</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_employer_name" class="form-control" placeholder="Employer Name" value="{{ $guarantor->guarantor_employer_name }}">
                                <label>Employer Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="guarantor_employer_address" class="form-control" placeholder="Employer Address">{{ $guarantor->guarantor_employer_address }}</textarea>
                                <label>Employer Address</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" name="guarantor_position" class="form-control" placeholder="Position" value="{{ $guarantor->guarantor_position }}">
                                <label>Position</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="guarantor_employment_status" class="form-select">
                                    <option value="">Select Employment Status</option>
                                    @foreach(['Permanent','Probation','Contract'] as $status)
                                        <option value="{{ $status }}" {{ $guarantor->guarantor_employment_status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <label>Employment Status</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="guarantor_basic_salary" class="form-control" placeholder="Basic Salary" value="{{ $guarantor->guarantor_basic_salary }}">
                                <label>Basic Salary</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="guarantor_allowances" class="form-control" placeholder="Allowances" value="{{ $guarantor->guarantor_allowances }}">
                                <label>Allowances</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="guarantor_other_income_sources" class="form-control" placeholder="Other Income Sources" value="{{ $guarantor->guarantor_other_income_sources }}">
                                <label>Other Income Sources</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Banking & Loans -->
            <div class="card mb-4 shadow-sm border-danger">
                <div class="card-header bg-danger text-white fw-bold">Banking & Financial Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_bank_name" class="form-control" placeholder="Bank Name" value="{{ $guarantor->guarantor_bank_name }}">
                                <label>Bank Name</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_branch" class="form-control" placeholder="Branch" value="{{ $guarantor->guarantor_branch }}">
                                <label>Branch</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="guarantor_account_number" class="form-control" placeholder="Account Number" value="{{ $guarantor->guarantor_account_number }}">
                                <label>Account Number</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="guarantor_existing_loans" value="1" {{ $guarantor->guarantor_existing_loans ? 'checked' : '' }}>
                                <label class="form-check-label">Existing Loans</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="guarantor_existing_loan_amount" class="form-control" placeholder="Existing Loan Amount" value="{{ $guarantor->guarantor_existing_loan_amount }}">
                                <label>Existing Loan Amount</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="guarantor_credit_cards" value="1" {{ $guarantor->guarantor_credit_cards ? 'checked' : '' }}>
                                <label class="form-check-label">Credit Cards</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="guarantor_monthly_obligations" class="form-control" placeholder="Monthly Obligations" value="{{ $guarantor->guarantor_monthly_obligations }}">
                                <label>Monthly Obligations</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Uploads -->
            <div class="card mb-4 shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white fw-bold">Identification Documents</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">NIC Front Image</label>
                            <input type="file" name="guarantor_nic_front_image" class="form-control" accept="image/*">
                            @if($guarantor->guarantor_nic_front_image)
                                <img src="{{ asset('storage/'.$guarantor->guarantor_nic_front_image) }}" class="img-fluid mt-2" style="max-height:120px;">
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">NIC Back Image</label>
                            <input type="file" name="guarantor_nic_back_image" class="form-control" accept="image/*">
                            @if($guarantor->guarantor_nic_back_image)
                                <img src="{{ asset('storage/'.$guarantor->guarantor_nic_back_image) }}" class="img-fluid mt-2" style="max-height:120px;">
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ID Proof</label>
                            <input type="file" name="guarantor_id_proof_file" class="form-control" accept="image/*,.pdf">
                            @if($guarantor->guarantor_id_proof_file)
                                <a href="{{ asset('storage/'.$guarantor->guarantor_id_proof_file) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">View File</a>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Salary Slip</label>
                            <input type="file" name="guarantor_salary_slip_file" class="form-control" accept="image/*,.pdf">
                            @if($guarantor->guarantor_salary_slip_file)
                                <a href="{{ asset('storage/'.$guarantor->guarantor_salary_slip_file) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">View File</a>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bank Statement</label>
                            <input type="file" name="guarantor_bank_statement_file" class="form-control" accept="image/*,.pdf">
                            @if($guarantor->guarantor_bank_statement_file)
                                <a href="{{ asset('storage/'.$guarantor->guarantor_bank_statement_file) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">View File</a>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="guarantor_photo" class="form-control" accept="image/*">
                            @if($guarantor->guarantor_photo)
                                <img src="{{ asset('storage/'.$guarantor->guarantor_photo) }}" class="img-fluid mt-2" style="max-height:120px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mb-5 mt-4">
                <button type="submit" class="btn btn-primary">Update Guarantor</button>
                <button type="reset" class="btn btn-warning">Reset Form</button>
                <a href="{{ route('guarantor.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

    </div>
</div>
@endsection





@section('scripts')
<script>
$(document).ready(function () {
    $('#editGuarantorForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST', // Laravel needs POST with _method=PUT
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function (response) {
                // ✅ Success toast
                showToast(response.message || 'Guarantor updated successfully!', 'success');

                if(response.redirect) {
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 2000);
                }
            },
            error: function (xhr) {
                if(xhr.status === 422) {
                    // ✅ Validation errors toast
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = [];
                    $.each(errors, function (key, value) {
                        errorMessages.push(value[0]);
                    });
                    showToast(errorMessages.join('<br>'), 'error', 5000);
                } else {
                    // ✅ Generic error
                    showToast('Something went wrong! Please try again.', 'error');
                }
            }
        });
    });

    // Toast function
    function showToast(message, type = 'success', timeout = 3000) {
        const bgColor = type === 'success' ? '#38a169' : '#e53e3e'; // green or red
        const $toast = $('<div class="custom-toast"></div>').html(message).css({
            position: 'fixed',
            bottom: '20px',
            right: '20px',
            background: bgColor,
            color: 'white',
            padding: '15px 25px',
            borderRadius: '8px',
            zIndex: 9999,
            display: 'none',
            maxWidth: '300px',
            boxShadow: '0 4px 6px rgba(0,0,0,0.2)',
            wordWrap: 'break-word'
        });
        $('body').append($toast);
        $toast.fadeIn();

        setTimeout(() => {
            $toast.fadeOut(() => $toast.remove());
        }, timeout);
    }
});
</script>
@endsection
