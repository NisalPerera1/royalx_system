@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="nk-block-head nk-block-head-sm mb-3">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">Edit Client</h3>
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
<form id="editClientForm" method="POST" enctype="multipart/form-data" action="{{ route('client.update', $client->id) }}">
            @csrf
            @method('PUT')

            <!-- Application Details -->
            <div class="card mb-4 shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">Edit Application Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Customer Type -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Edit Customer Type</label>
                            <div class="d-flex flex-wrap border p-3 rounded">
                                @foreach(['Existing customer with borrowings','Existing customer without borrowings','New Customer'] as $type)
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="edit_client_application_type" value="{{ $type }}" {{ $client->client_application_type == $type ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $type }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

<div class="d-flex justify-content-end mb-3">
    <div class="text-center">
        <label class="form-label fw-bold">Client Image</label>
        <input type="file" id="clientImageInput" name="edit_client_image" class="form-control" accept="image/*">

        {{-- Show existing client image if available --}}
        @if($client->client_image)
            <div class="mt-2">
                <img id="clientImagePreview" 
                     src="{{ asset('storage/'.$client->client_image) }}" 
                     alt="Client Image" 
                     class="img-fluid mt-2 border rounded"
                     style="max-width: 150px;">
            </div>
        @else
            <img id="clientImagePreview" 
                 src="#" 
                 alt="Image Preview" 
                 class="img-fluid mt-2" 
                 style="max-width: 150px; display: none; border-radius: 8px; border: 1px solid #ddd;">
        @endif
    </div>
</div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Edit Title</label>
                            <div class="d-flex flex-wrap border p-3 rounded">
                                @foreach(['Mr','Mrs','Ms','Other'] as $title)
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="edit_client_title" value="{{ $title }}" {{ $client->client_title == $title ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $title }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Full Name & Initials -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="edit_client_full_name" class="form-control" placeholder="Full Name" value="{{ $client->client_full_name }}" required>
                                <label>Edit Full Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="edit_client_name" class="form-control" placeholder="Name with Initials" value="{{ $client->client_name }}" required>
                                <label>Edit Name With Initials</label>
                            </div>
                        </div>

                        <!-- Civil Status -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_civil_status" class="form-select">
                                    <option value="">Select</option>
                                    @foreach(['Single','Married','Divorced','Widowed'] as $status)
                                        <option value="{{ $status }}" {{ $client->client_civil_status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <label>Edit Civil Status</label>
                            </div>
                        </div>

                        <!-- DOB -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="edit_client_date_of_birth" class="form-control" value="{{ $client->client_date_of_birth }}">
                                <label>Edit Date of Birth</label>
                            </div>
                        </div>

                        <!-- Nationality -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_nationality" class="form-select">
                                    <option value="">Select</option>
                                    <option value="Sri Lankan" {{ $client->client_nationality == 'Sri Lankan' ? 'selected' : '' }}>Sri Lankan</option>
                                    <option value="Non Sri Lankan" {{ $client->client_nationality == 'Non Sri Lankan' ? 'selected' : '' }}>Non Sri Lankan</option>
                                </select>
                                <label>Edit Nationality</label>
                            </div>
                        </div>

                        <!-- NIC & Passport -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_nic_no" class="form-control" placeholder="NIC Number" value="{{ $client->client_nic_no }}">
                                <label>Edit NIC Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_passport_no" class="form-control" placeholder="Passport Number" value="{{ $client->client_passport_no }}">
                                <label>Edit Passport Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="date" name="edit_client_residence_visa_expiry" class="form-control" value="{{ $client->client_residence_visa_expiry }}">
                                <label>Edit Residence Visa Expiry</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card mb-4 shadow-sm border-info">
                <div class="card-header bg-info text-white fw-bold">Edit Contact Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="edit_client_permanent_address" class="form-control" placeholder="Permanent Address">{{ $client->client_permanent_address }}</textarea>
                                <label>Edit Permanent Address</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="edit_client_residential_address" class="form-control" placeholder="Residential Address">{{ $client->client_residential_address }}</textarea>
                                <label>Edit Residential Address</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_contact" class="form-control" placeholder="Contact Number" value="{{ $client->client_contact }}">
                                <label>Edit Contact Number</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="email" name="edit_client_email" class="form-control" placeholder="Email" value="{{ $client->client_email }}">
                                <label>Edit Email</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="card mb-4 shadow-sm border-success">
                <div class="card-header bg-success text-white fw-bold">Edit Account Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_bank" class="form-select">
                                    <option value="">Select Bank</option>
                                    @foreach(['Bank of Ceylon','People\'s Bank','Sampath Bank','Hatton National Bank','Commercial Bank of Ceylon','National Savings Bank','DFCC Bank','Pan Asia Bank','Cargills Bank','Union Bank of Colombo','NDB Bank','Axis Bank'] as $bank)
                                        <option value="{{ $bank }}" {{ $client->client_bank == $bank ? 'selected' : '' }}>{{ $bank }}</option>
                                    @endforeach
                                </select>
                                <label>Edit Bank</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_branch" class="form-control" placeholder="Branch" value="{{ $client->client_branch }}">
                                <label>Edit Branch</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_account_number" class="form-control" placeholder="Account Number" value="{{ $client->client_account_number }}">
                                <label>Edit Bank Account Number</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Details -->
            <div class="card mb-4 shadow-sm border-warning">
                <div class="card-header bg-warning text-dark fw-bold">Edit Employment Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_employment_type" class="form-select">
                                    <option value="">Select</option>
                                    @foreach(['Salaried','Salaried Professional','Self Employed Professional'] as $emp)
                                        <option value="{{ $emp }}" {{ $client->client_employment_type == $emp ? 'selected' : '' }}>{{ $emp }}</option>
                                    @endforeach
                                </select>
                                <label>Edit Employment Type</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_profession" class="form-control" placeholder="Profession" value="{{ $client->client_profession }}">
                                <label>Edit Profession</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_employer_name" class="form-control" placeholder="Employer Name" value="{{ $client->client_employer_name }}">
                                <label>Edit Employer Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <textarea name="edit_client_employer_address" class="form-control" placeholder="Employer Address">{{ $client->client_employer_address }}</textarea>
                                <label>Edit Employer Address</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" name="edit_client_present_position" class="form-control" placeholder="Position" value="{{ $client->client_present_position }}">
                                <label>Edit Position</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select name="edit_client_employment_status" class="form-select">
                                    <option value="">Select</option>
                                    @foreach(['Permanent over 2 years','Permanent below 2 years','Probation','Contract'] as $status)
                                        <option value="{{ $status }}" {{ $client->client_employment_status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <label>Edit Employment Status</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Details -->
            <div class="card mb-4 shadow-sm border-danger">
                <div class="card-header bg-danger text-white fw-bold">Edit Financial Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_client_basic_salary" class="form-control" placeholder="Basic Salary" value="{{ $client->client_basic_salary }}">
                                <label>Edit Basic Salary</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_client_fixed_allowances" class="form-control" placeholder="Fixed Allowances" value="{{ $client->client_fixed_allowances }}">
                                <label>Edit Fixed Allowances</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="edit_client_professional_income" class="form-control" placeholder="Professional Income" value="{{ $client->client_professional_income }}">
                                <label>Edit Professional Income</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="client_variable_income" class="form-control" placeholder="Variable Income" value="{{ $client->client_variable_income }}">
                                <label>Edit Variable Income</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_income_source" class="form-control" placeholder="Income Source" value="{{ $client->client_income_source }}">
                                <label>Edit Income Source</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_existing_loan_repayments" class="form-control" placeholder="Existing Loan Repayments" value="{{ $client->client_existing_loan_repayments }}">
                                <label>Edit Existing Loan Repayments</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" name="edit_client_credit_cards" class="form-control" placeholder="Credit Cards" value="{{ $client->client_credit_cards }}">
                                <label>Edit Credit Cards</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select name="edit_client_salary_credited_to_bank" class="form-select">
                                    <option value="">Select</option>
                                    <option value="1" {{ $client->client_salary_credited_to_bank == 1 ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ $client->client_salary_credited_to_bank == 0 ? 'selected' : '' }}>No</option>
                                </select>
                                <label>Edit Salary Credited to Bank</label>
                            </div>
                        </div>

                        <!-- Guarantors -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Edit Select Guarantors</label>
                            <select name="edit_client_guarantors[]" class="form-select" multiple>
                                @foreach($guarantors as $guarantor)
                                    <option value="{{ $guarantor->id }}" {{ $client->guarantors->contains($guarantor->id) ? 'selected' : '' }}>
                                        {{ $guarantor->guarantor_full_name }} ({{ $guarantor->guarantor_nic_number }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple</small>
                        </div>
                    </div>
                </div>
            </div>

          <!-- Identification Documents -->
            <div class="card mb-4 shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white fw-bold">Edit Identification Documents</div>
                <div class="card-body">
                    <div class="row g-3">

                        <!-- BR / ID Proof -->
                        <div class="col-md-3">
                            <label class="form-label">Edit BR or Other Required File</label>
                            <input type="file" name="edit_client_id_proof_file" class="form-control" accept="image/*,.pdf">
                            @if($client->client_id_proof_file)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/'.$client->client_id_proof_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        View Existing File
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- NIC Front -->
                        <div class="col-md-3">
                            <label class="form-label">Edit NIC Front Image</label>
                            <input type="file" name="edit_client_nic_front_image" class="form-control" accept="image/*">
                            @if($client->client_nic_front_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$client->client_nic_front_image) }}" class="img-fluid border" style="max-height:120px;">
                                </div>
                            @endif
                        </div>

                        <!-- NIC Back -->
                        <div class="col-md-3">
                            <label class="form-label">Edit NIC Back Image</label>
                            <input type="file" name="edit_client_nic_back_image" class="form-control" accept="image/*">
                            @if($client->client_nic_back_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$client->client_nic_back_image) }}" class="img-fluid border" style="max-height:120px;">
                                </div>
                            @endif
                        </div>

                       <!-- Loan Application -->
<div class="col-md-3">
    <label class="form-label">Edit Loan Application (PDF)</label>
    <input type="file" name="edit_client_loan_application" class="form-control" accept="application/pdf">
    @if($client->client_loan_application)
        <div class="mt-2">
            <a href="{{ asset('storage/'.$client->client_loan_application) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                View Existing PDF
            </a>
        </div>
    @endif
</div>


                    </div>
                </div>
            </div>


            <!-- Buttons -->
            <div class="mb-5 mt-4">
                <button type="submit" class="btn btn-primary">Update Client</button>
                <button type="reset" class="btn btn-warning">Reset Form</button>
                <a href="{{ route('client.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>
<!-- Toast container -->
<div id="toast" 
     style="position: fixed; bottom: 20px; right: 20px; background: #38a169; color: white; padding: 15px 25px; border-radius: 8px; display: none; z-index: 9999;">
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('#editClientForm').on('submit', function (e) {
        e.preventDefault(); // prevent default page reload

        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),  // form action URL
            type: 'POST',                 // method (PUT comes from _method field)
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                // Show toast
                const toast = $('#toast');
                toast.text(response.message).fadeIn();

                // Hide after 3s and redirect
                setTimeout(() => {
                    toast.fadeOut();
                    window.location.href = "{{ route('client.index') }}";
                }, 3000);
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessages = '<div class="alert alert-danger"><ul>';
                $.each(errors, function (key, value) {
                    errorMessages += '<li>' + value[0] + '</li>';
                });
                errorMessages += '</ul></div>';
                $('#editResponse').html(errorMessages);
            }
        });
    });
});
</script>
@endsection
