@extends('layouts.admin_includes.app')

@section('content')
<div class="container py-4">
<table style="width:100%; border-bottom:2px solid #0073b7; margin-bottom:20px;">
    <tr>
        <td style="text-align:left; vertical-align: bottom;">
            <span class="header-title">Client Summary</span>
        </td>
        <td style="text-align:right; width: 200px;">
            <img src="{{ asset('storage/' . $client->client_image) }}" class="responsive" alt="NIC Front">
        </td>
    </tr>
</table>

    <!-- Tabs -->
    <ul class="nav nav-tabs sticky-top bg-white border-bottom mb-4" id="clientTabs" role="tablist" style="z-index: 999;">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#personal">👤 Personal</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#documents">📂 Documents</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#employment">💼 Employment</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#overseas">🌍 Overseas</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#loans">💳 Loans</a></li>
    </ul>

    <div class="tab-content" id="clientTabsContent">

      <!-- Personal & Contact -->
<div class="tab-pane fade show active" id="personal">
    <div class="row g-3">

        <!-- Left Column: Personal & Identification -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-bold bg-light">Personal & Identification</div>
                <div class="card-body">
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Title</th><td>{{ $client->client_title ?? '—' }}</td></tr>
                        <tr><th>Full Name</th><td>{{ $client->client_full_name ?? '—' }}</td></tr>
                        <tr><th>Civil Status</th><td>{{ $client->client_civil_status ?? '—' }}</td></tr>
                        <tr><th>Date of Birth</th><td>{{ $client->client_date_of_birth ?? '—' }}</td></tr>
                        <tr><th>Nationality</th><td>{{ $client->client_nationality ?? '—' }}</td></tr>
                        <tr><th>NIC Number</th><td>{{ $client->client_nic_no ?? '—' }}</td></tr>
                        <tr><th>Passport Number</th><td>{{ $client->client_passport_no ?? '—' }}</td></tr>
                        <tr><th>Residence Visa</th><td>{{ $client->client_residence_visa_available ? 'Yes' : 'No' }}</td></tr>
                        <tr><th>Visa Expiry</th><td>{{ $client->client_residence_visa_expiry ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Contact & Referral -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-bold bg-light">Contact & Referral</div>
                <div class="card-body">
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Contact</th><td>{{ $client->client_contact ?? '—' }}</td></tr>
                        <tr><th>Email</th><td>{{ $client->client_email ?? '—' }}</td></tr>
                        <tr><th>Permanent Address</th><td>{{ $client->client_permanent_address ?? '—' }}</td></tr>
                        <tr><th>Residential Address</th><td>{{ $client->client_residential_address ?? '—' }}</td></tr>
                        <tr><th>Referral Code</th><td>{{ $client->client_referral_code ?? '—' }}</td></tr>
                        <tr><th>Referred By</th><td>{{ $client->client_referred_by ?? '—' }}</td></tr>
                        <tr><th>Application Type</th><td>{{ $client->client_application_type ?? '—' }}</td></tr>
                        <tr><th>Relationship with Bank</th><td>{{ $client->client_relationship_with_bank ?? '—' }}</td></tr>
                        <tr><th>Bank</th><td>{{ $client->client_bank ?? '—' }}</td></tr>
                        <tr><th>Branch</th><td>{{ $client->client_branch ?? '—' }}</td></tr>
                        <tr><th>Account Number</th><td>{{ $client->client_account_number ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Optional: Overseas Contact as separate row -->
        

    </div>
</div>

        <!-- Documents -->
        <div class="tab-pane fade" id="documents">
            <div class="card shadow-sm">
                <div class="card-header fw-bold bg-light">Documents</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            'NIC Front' => $client->client_nic_front_image,
                            'NIC Back' => $client->client_nic_back_image,
                            'Passport' => $client->client_passport_no,
                            'ID Proof' => $client->client_id_proof_file,
                            'Client Image' => $client->client_image,
                            'Loan Application' => $client->client_loan_application
                        ] as $label => $file)
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                               <div class="card h-100 text-center shadow-sm border rounded p-2 d-flex flex-column">
    <div class="fw-bold small mb-2">{{ $label }}</div>

    @if($file && file_exists(public_path('storage/'.$file)))
        @php $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp

        @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
            <img src="{{ asset('storage/'.$file) }}" 
                 class="img-fluid rounded mb-2" 
                 style="max-height:100px; object-fit:cover;">
        @else
            <i class="bi bi-file-earmark-text fs-1 text-muted mb-2"></i>
        @endif

        <a href="{{ asset('storage/'.$file) }}" 
           download 
           class="btn btn-sm btn-outline-primary mt-auto">
            Download
        </a>
    @else
        <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height:120px;">
            <i class="bi bi-file-earmark-x fs-1"></i>
            <small>N/A</small>
        </div>
    @endif
</div>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

       <!-- Employment & Financial -->
<div class="tab-pane fade" id="employment">
    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-light">Employment & Financial</div>
        <div class="card-body">
            <table class="table table-sm table-bordered mb-0">
                <tr><th>Employment Type</th><td>{{ $client->client_employment_type ?? '—' }}</td></tr>
                <tr><th>Profession</th><td>{{ $client->client_profession ?? '—' }}</td></tr>
                <tr><th>Employer Name</th><td>{{ $client->client_employer_name ?? '—' }}</td></tr>
                <tr><th>Employer Address</th><td>{{ $client->client_employer_address ?? '—' }}</td></tr>
                <tr><th>Present Position</th><td>{{ $client->client_present_position ?? '—' }}</td></tr>
                <tr><th>Employment Status</th><td>{{ $client->client_employment_status ?? '—' }}</td></tr>
                <tr><th>Previous Employment Years</th><td>{{ $client->client_prev_employment_years ?? 0 }}</td></tr>
                <tr><th>Previous Employment Months</th><td>{{ $client->client_prev_employment_months ?? 0 }}</td></tr>
                <tr><th>Basic Salary</th><td>{{ number_format($client->client_basic_salary ?? 0,2) }}</td></tr>
                <tr><th>Allowances</th><td>{{ number_format($client->client_fixed_allowances ?? 0,2) }}</td></tr>
                <tr><th>Professional Income</th><td>{{ number_format($client->client_professional_income ?? 0,2) }}</td></tr>
                <tr><th>Variable Income</th><td>{{ number_format($client->client_variable_income ?? 0,2) }}</td></tr>
                <tr><th>Income Source</th><td>{{ $client->client_income_source ?? '—' }}</td></tr>
                <tr><th>Salary Credited to Bank</th><td>{{ $client->client_salary_credited_to_bank ? '✅ Yes' : '❌ No' }}</td></tr>
                <tr><th>Guarantors Available</th><td>{{ $client->client_guarantors_available ? '✅ Yes' : '❌ No' }}</td></tr>
                <tr><th>Existing Loan Repayments</th><td>{{ number_format($client->client_existing_loan_repayments ?? 0,2) }}</td></tr>
                <tr><th>Credit Cards</th><td>{{ $client->client_credit_cards ?? '—' }}</td></tr>
            </table>
        </div>
    </div>
</div>


        <!-- Overseas -->
        <div class="tab-pane fade" id="overseas">
            <div class="card shadow-sm">
                <div class="card-header fw-bold bg-light">Overseas Contact & Other Info</div>
                <div class="card-body">
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Overseas Contact Name</th><td>{{ $client->client_overseas_contact_name ?? '—' }}</td></tr>
                        <tr><th>Relationship</th><td>{{ $client->client_overseas_contact_relationship ?? '—' }}</td></tr>
                        <tr><th>Mobile</th><td>{{ $client->client_overseas_contact_mobile ?? '—' }}</td></tr>
                        <tr><th>Residence</th><td>{{ $client->client_overseas_contact_residence ?? '—' }}</td></tr>
                        <tr><th>Office</th><td>{{ $client->client_overseas_contact_office ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Loans -->
        <div class="tab-pane fade" id="loans">
            @forelse($client->loans as $index => $loan)
                @php
                    $totalPaid = $loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount');
                    $totalPenalties = $loan->repayments->sum('penalty_amount');
                    $isCompleted = $loan->repayments->sum('remaining_amount') <= 0 && $loan->repayments->count() > 0;
                    $lastRepayment = $loan->repayments->last();
                @endphp
                <div class="accordion mb-3" id="loanAccordion{{ $index }}">
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header" id="heading{{ $index }}">
                            <button class="accordion-button @if($index!=0) collapsed @endif" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}">
                                <div class="d-flex justify-content-between w-100">
                                    <span>{{ $loan->loan_number }} - {{ $loan->loan_type }}</span>
<span class="badge bg-{{ $loan->status_class }}">
    {{ $loan->status_label }}
</span>
                                </div>
                            </button>
                        </h2>
                        <div id="collapse{{ $index }}" class="accordion-collapse collapse @if($index==0) show @endif" data-bs-parent="#loanAccordion{{ $index }}">
                            <div class="accordion-body">
                                <table class="table table-sm table-bordered mb-3">
                                    <tr><th>Loan Amount</th><td>{{ number_format($loan->loan_amount,2) }}</td></tr>
                                    <tr><th>Interest Rate</th><td>{{ $loan->interest_rate }}%</td></tr>
                                    <tr><th>Repayment Scheme</th><td>{{ $loan->repayment_scheme }}</td></tr>
                                    <tr><th>No. of Installments</th><td>{{ $loan->number_of_installments }}</td></tr>
                                    <tr><th>Application Date</th><td>{{ $loan->application_date }}</td></tr>
                                    <tr><th>Due Date</th><td>{{ $loan->due_date }}</td></tr>
                                    <tr><th>Total Paid</th><td>{{ number_format($totalPaid,2) }}</td></tr>
                                    <tr><th>Outstanding</th><td>{{ number_format($loan->outstanding,2) }}</td></tr>
                                    <tr><th>Penalties Paid</th><td>{{ number_format($totalPenalties,2) }}</td></tr>
                                   <tr>
    <th>
        @if($loan->status_label === 'Completed')
            Completed Date
        @elseif($loan->status_label === 'Ongoing')
            Last Payment Date
        @else
            Next Due Date
        @endif
    </th>
    <td>
        <div class="d-flex justify-content-between align-items-center" style="background-color:#d4ffe8;">
            @if($loan->status_label === 'Completed')
                <span>{{ $lastRepayment?->payment_date ?? '—' }}</span>
                <a href="{{ route('client.download_receipt', $loan->id) }}" class="btn btn-sm btn-primary">
                    Download Receipt
                </a>
            @elseif($loan->status_label === 'Ongoing')
                <span>{{ $lastRepayment?->payment_date ?? '—' }}</span>
            @else
                <span>{{ $loan->due_date ?? '—' }}</span>
            @endif
        </div>
    </td>
</tr>


                                </table>

                                <h6 class="fw-bold mt-3">Repayment Schedule</h6>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Amount Paid</th>
                                            <th>Penalty</th>
                                            <!-- <th>Remaining</th> -->
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($loan->repayments as $i => $repayment)
                                            <tr>
                                                <td>{{ $i+1 }}</td>
                                                <td>{{ $repayment->payment_date }}</td>
                                                <td>{{ number_format($repayment->amount_paid,2) }}</td>
                                                <td>{{ number_format($repayment->penalty_amount ?? 0,2) }}</td>
                                                <!-- <td>{{ number_format($repayment->remaining_amount,2) }}</td> -->
                                                <td><span class="badge bg-{{ $repayment->status=='paid'?'success':($repayment->status=='pending'?'warning':'danger') }}">{{ ucfirst($repayment->status) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-warning">No loans found for this client.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Document Modal -->
<div class="modal fade" id="docModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body text-center p-0">
                <img src="" id="docModalImg" class="img-fluid" style="max-height:80vh;">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.clickable-doc').forEach(img=>{
        img.addEventListener('click', e=>{
            document.getElementById('docModalImg').src = e.target.dataset.src;
        });
    });
</script>
@endsection
