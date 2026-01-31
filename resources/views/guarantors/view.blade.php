@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content nk-content-fluid">
    <div class="container-xl wide-lg">
        <div class="nk-content-body">
            <h2 class="nk-block-title mb-4">Guarantor Details</h2>

            <!-- Tabs -->
            <div class="card">
                <div class="card-inner">
                    <ul class="nk-tabs nav nav-tabs tab-card mb-3" id="guarantorTab" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#personal">Personal Info</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#contact">Contact Info</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#employment">Employment & Income</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#banking">Banking & Loans</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#documents">Documents</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#clients">Clients</a></li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content">
                        <!-- Personal Info -->
                        <div class="tab-pane fade show active" id="personal">
                            <table class="table table-bordered table-striped">
                                <tr><th>Full Name</th><td>{{ $guarantor->guarantor_full_name }}</td></tr>
                                <tr><th>Title</th><td>{{ $guarantor->guarantor_title }}</td></tr>
                                <tr><th>Date of Birth</th><td>{{ $guarantor->guarantor_date_of_birth }}</td></tr>
                                <tr><th>Gender</th><td>{{ $guarantor->guarantor_gender }}</td></tr>
                                <tr><th>Civil Status</th><td>{{ $guarantor->guarantor_civil_status }}</td></tr>
                                <tr><th>Nationality</th><td>{{ $guarantor->guarantor_nationality }}</td></tr>
                                <tr><th>NIC</th><td>{{ $guarantor->guarantor_nic_number }}</td></tr>
                                <tr><th>Passport</th><td>{{ $guarantor->guarantor_passport_number ?? 'N/A' }}</td></tr>
                            </table>
                        </div>

                        <!-- Contact Info -->
                        <div class="tab-pane fade" id="contact">
                            <table class="table table-bordered table-striped">
                                <tr><th>Contact Number</th><td>{{ $guarantor->guarantor_contact_number ?? 'N/A' }}</td></tr>
                                <tr><th>Email</th><td>{{ $guarantor->guarantor_email ?? 'N/A' }}</td></tr>
                                <tr><th>Address</th><td>{{ $guarantor->guarantor_address ?? 'N/A' }}</td></tr>
                                <tr><th>Residential Address</th><td>{{ $guarantor->guarantor_residential_address ?? 'N/A' }}</td></tr>
                            </table>
                        </div>

                        <!-- Employment & Income -->
                        <div class="tab-pane fade" id="employment">
                            <table class="table table-bordered table-striped">
                                <tr><th>Employment Type</th><td>{{ $guarantor->guarantor_employment_type ?? 'N/A' }}</td></tr>
                                <tr><th>Profession</th><td>{{ $guarantor->guarantor_profession ?? 'N/A' }}</td></tr>
                                <tr><th>Employer Name</th><td>{{ $guarantor->guarantor_employer_name ?? 'N/A' }}</td></tr>
                                <tr><th>Position</th><td>{{ $guarantor->guarantor_position ?? 'N/A' }}</td></tr>
                                <tr><th>Basic Salary</th><td>{{ number_format($guarantor->guarantor_basic_salary ?? 0,2) }}</td></tr>
                                <tr><th>Allowances</th><td>{{ number_format($guarantor->guarantor_allowances ?? 0,2) }}</td></tr>
                                <tr><th>Other Income</th><td>{{ number_format($guarantor->guarantor_other_income_sources ?? 0,2) }}</td></tr>
                            </table>
                        </div>

                        <!-- Banking & Loans -->
                        <div class="tab-pane fade" id="banking">
                            <table class="table table-bordered table-striped">
                                <tr><th>Bank Name</th><td>{{ $guarantor->guarantor_bank_name ?? 'N/A' }}</td></tr>
                                <tr><th>Branch</th><td>{{ $guarantor->guarantor_branch ?? 'N/A' }}</td></tr>
                                <tr><th>Account Number</th><td>{{ $guarantor->guarantor_account_number ?? 'N/A' }}</td></tr>
                                <tr><th>Existing Loans</th><td>{{ $guarantor->guarantor_existing_loans ? 'Yes' : 'No' }}</td></tr>
                                <tr><th>Existing Loan Amount</th><td>{{ number_format($guarantor->guarantor_existing_loan_amount ?? 0,2) }}</td></tr>
                                <tr><th>Credit Cards</th><td>{{ $guarantor->guarantor_credit_cards ? 'Yes' : 'No' }}</td></tr>
                                <tr><th>Monthly Obligations</th><td>{{ number_format($guarantor->guarantor_monthly_obligations ?? 0,2) }}</td></tr>
                            </table>
                        </div>

                        <!-- Documents -->
                        <div class="tab-pane fade" id="documents">
                            <div class="row g-3">
                                @php
                                    $docs = [
                                        'NIC Front' => $guarantor->guarantor_nic_front_image,
                                        'NIC Back' => $guarantor->guarantor_nic_back_image,
                                        'ID Proof' => $guarantor->guarantor_id_proof_file,
                                        'Salary Slip' => $guarantor->guarantor_salary_slip_file,
                                        'Bank Statement' => $guarantor->guarantor_bank_statement_file,
                                        'Photo' => $guarantor->guarantor_photo,
                                    ];
                                @endphp
                                @foreach($docs as $label => $file)
                                    <div class="col-md-2">
                                        <div class="card h-100 text-center p-2">
                                            <div class="fw-bold">{{ $label }}</div>
                                            @if($file && file_exists(public_path('storage/'.$file)))
                                                @php $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp
                                                @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                                    <img src="{{ asset('storage/'.$file) }}" class="img-fluid mb-1" style="max-height:80px;">
                                                @else
                                                    <i class="bi bi-file-earmark-text fs-2 mb-1"></i>
                                                @endif
                                                <a href="{{ asset('storage/'.$file) }}" download class="btn btn-outline-primary btn-sm mt-auto">Download</a>
                                            @else
                                                <div class="text-muted mt-auto">N/A</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Clients -->
                        <div class="tab-pane fade" id="clients">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Client Name</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>ID /Br File</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($clients as $i => $client)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $client->client_name }}</td>
                                            <td>{{ $client->contact ?? 'N/A' }}</td>
                                            <td>{{ $client->address ?? 'N/A' }}</td>
                                            <td>{{ $client->id_proof ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
