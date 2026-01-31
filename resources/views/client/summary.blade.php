<!DOCTYPE html>
<html>
<head>
    <title>Client Summary</title>
    <style>
        @page { margin: 15mm; }
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            line-height: 1.4; 
            background: #fff;
        }

        .section {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 8px;
        }

        .section-header {
            background: #e6f0ff;
            font-weight: bold;
            padding: 6px 8px;
            border-bottom: 1px solid #ccc;
            color: #003366;
        }

        table {
            width: 100%; 
            border-collapse: collapse; 
        }

        th, td {
            border: 1px solid #ccc; 
            padding: 6px; 
            text-align: left; 
            vertical-align: top;
        }

        th {
            background: #f8faff; 
            width: 25%;
        }

        .page-break {
            page-break-after: always;
        }

        .logo {
            max-height: 80px;
            width: auto;
        }

        .header-title {
            font-size: 22px;
            font-weight: bold;
            color: #0073b7;
        }

        img.responsive {
            max-height: 80px;
            width: auto;
        }
    </style>
</head>
<body>

<!-- Client Header -->
<table style="width:100%; border-bottom:2px solid #0073b7; margin-bottom:20px;">
    <tr>
        <td style="text-align:left;">
            <span class="header-title">Client Summary</span>
        </td>
        <td style="text-align:right;">
            <img src="{{ public_path('assets/img/LOGO_RXMCF2.jpg') }}" class="logo" alt="Company Logo">
        </td>
    </tr>
</table>
     <label>Client </label>  

 @if($client->client_image)
                    <img src="{{ public_path('storage/' . $client->client_image) }}" class="responsive" alt="NIC Front">
                @else
                    N/A
                @endif
<!-- Personal Information -->
<div class="section">
    <div class="section-header">Personal Information</div>
               
    <table>
                 

        <tr>
            <th>Full Name</th>
            <td>{{ $client->client_full_name }}</td>
            <th>Name with Initials</th>
            <td>{{ $client->client_name }}</td>
        </tr>
        <tr>
            <th>Title</th>
            <td>{{ $client->client_title }}</td>
            <th>Civil Status</th>
            <td>{{ $client->client_civil_status }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td>{{ $client->client_date_of_birth }}</td>
            <th>Nationality</th>
            <td>{{ $client->client_nationality }}</td>
        </tr>
    </table>
</div>

<!-- Contact & Additional Info -->
<div class="section">
    <div class="section-header">Contact & Additional Info</div>
    <table>
        <tr>
            <th>Permanent Address</th>
            <td>{{ $client->client_permanent_address }}</td>
            <th>Residential Address</th>
            <td>{{ $client->client_residential_address }}</td>
        </tr>
        <tr>
            <th>Contact Number</th>
            <td>{{ $client->client_contact }}</td>
            <th>Email</th>
            <td>{{ $client->client_email }}</td>
        </tr>
        <tr>
            <th>Referral Code</th>
            <td>{{ $client->client_referral_code ?? 'N/A' }}</td>
            <th>Application Type</th>
            <td>{{ $client->client_application_type ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Bank</th>
            <td>{{ $client->client_bank ?? 'N/A' }}</td>
            <th>Branch</th>
            <td>{{ $client->client_branch ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Account Number</th>
            <td>{{ $client->client_account_number ?? 'N/A' }}</td>
            <th>NIC Number</th>
            <td>{{ $client->client_nic_no ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>NIC Front Image</th>
            <td>
                @if($client->client_nic_front_image)
                    <img src="{{ public_path('storage/' . $client->client_nic_front_image) }}" class="responsive" alt="NIC Front">
                @else
                    N/A
                @endif
            </td>
            <th>NIC Back Image</th>
            <td>
                @if($client->client_nic_back_image)
                    <img src="{{ public_path('storage/' . $client->client_nic_back_image) }}" class="responsive" alt="NIC Back">
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <th>Employer Address</th>
            <td>{{ $client->client_employer_address ?? 'N/A' }}</td>
            <th>Income Source</th>
            <td>{{ $client->client_income_source ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Salary Credited To Bank</th>
            <td colspan="3">{{ $client->client_salary_credited_to_bank ? 'Yes' : 'No' }}</td>
        </tr>
    </table>
</div>

<!-- Employment Information -->
<div class="section">
    <div class="section-header">Employment Information</div>
    <table>
        <tr>
            <th>Employment Type</th>
            <td>{{ $client->client_employment_type }}</td>
            <th>Profession</th>
            <td>{{ $client->client_profession }}</td>
        </tr>
        <tr>
            <th>Employer Name</th>
            <td>{{ $client->client_employer_name }}</td>
            <th>Position</th>
            <td>{{ $client->client_present_position }}</td>
        </tr>
        <tr>
            <th>Employment Status</th>
            <td>{{ $client->client_employment_status }}</td>
            <th>Previous Experience</th>
            <td>{{ $client->client_prev_employment_years ?? 0 }} yrs {{ $client->client_prev_employment_months ?? 0 }} mos</td>
        </tr>
    </table>
</div>

<!-- Financial Information -->
<div class="section">
    <div class="section-header">Financial Information</div>
    <table>
        <tr>
            <th>Basic Salary</th>
            <td>{{ number_format($client->client_basic_salary ?? 0, 2) }}</td>
            <th>Fixed Allowances</th>
            <td>{{ number_format($client->client_fixed_allowances ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Professional Income</th>
            <td>{{ number_format($client->client_professional_income ?? 0, 2) }}</td>
            <th>Variable Income</th>
            <td>{{ number_format($client->client_variable_income ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Existing Loan Repayments</th>
            <td>{{ number_format($client->client_existing_loan_repayments ?? 0, 2) }}</td>
            <th>Credit Cards</th>
            <td>{{ $client->client_credit_cards ?? 'N/A' }}</td>
        </tr>
    </table>
</div>

<!-- Authorization / Signature -->
<div class="section">
    <div class="section-header">Authorization</div>
    <p>I hereby authorize the bank to verify the above information and process my account/loan as requested.</p>
    <table>
        <tr>
            <th>Client Signature</th>
            <td>_______________________</td>
            <th>Date</th>
            <td>_______________________</td>
        </tr>
    </table>
</div>

<!-- Page Break for Guarantors -->
<div class="page-break"></div>

<!-- Guarantor Details -->
@if($client->guarantors && $client->guarantors->count() > 0)
    @foreach($client->guarantors as $guarantor)
        <table style="width:100%; border-bottom:2px solid #0073b7; margin-bottom:20px;">
            <tr>
                <td style="text-align:left;">
                    <span class="header-title">Guarantor Details</span>
                </td>
                <td style="text-align:right;">
                    <img src="{{ public_path('assets/img/LOGO_RXMCF2.jpg') }}" class="logo" alt="Company Logo">
                </td>
            </tr>
        </table>

        <!-- Personal Info -->
        <div class="section">
            <div class="section-header">Personal Information</div>
            <table>
                <tr>
                    <th>Full Name</th>
                    <td>{{ $guarantor->guarantor_title ?? '' }} {{ $guarantor->guarantor_full_name ?? 'N/A' }}</td>
                    <th>Date of Birth</th>
                    <td>{{ $guarantor->guarantor_date_of_birth ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Civil Status</th>
                    <td>{{ $guarantor->guarantor_civil_status ?? 'N/A' }}</td>
                    <th>Nationality</th>
                    <td>{{ $guarantor->guarantor_nationality ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>NIC</th>
                    <td>{{ $guarantor->guarantor_nic_number ?? 'N/A' }}</td>
                    <th>Passport</th>
                    <td>{{ $guarantor->guarantor_passport_number ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <!-- Address & Contact -->
        <div class="section">
            <div class="section-header">Address & Contact</div>
            <table>
                <tr>
                    <th>Main Address</th>
                    <td>{{ $guarantor->guarantor_address ?? 'N/A' }}</td>
                    <th>Residential Address</th>
                    <td>{{ $guarantor->guarantor_residential_address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td>{{ $guarantor->guarantor_contact_number ?? 'N/A' }}</td>
                    <th>Email</th>
                    <td>{{ $guarantor->guarantor_email ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <!-- Employment & Income -->
        <div class="section">
            <div class="section-header">Employment & Income</div>
            <table>
                <tr>
                    <th>Employment Type</th>
                    <td>{{ $guarantor->guarantor_employment_type ?? 'N/A' }}</td>
                    <th>Profession</th>
                    <td>{{ $guarantor->guarantor_profession ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Employer Name</th>
                    <td>{{ $guarantor->guarantor_employer_name ?? 'N/A' }}</td>
                    <th>Employer Address</th>
                    <td>{{ $guarantor->guarantor_employer_address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Position</th>
                    <td>{{ $guarantor->guarantor_position ?? 'N/A' }}</td>
                    <th>Status</th>
                    <td>{{ $guarantor->guarantor_employment_status ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Basic Salary</th>
                    <td>{{ number_format($guarantor->guarantor_basic_salary ?? 0, 2) }}</td>
                    <th>Allowances</th>
                    <td>{{ number_format($guarantor->guarantor_allowances ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Other Income</th>
                    <td colspan="3">{{ number_format($guarantor->guarantor_other_income_sources ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Liabilities -->
        <div class="section">
            <div class="section-header">Liabilities</div>
            <table>
                <tr>
                    <th>Loan Amount</th>
                    <td>{{ number_format($guarantor->guarantor_existing_loan_amount ?? 0, 2) }}</td>
                    <th>Credit Cards</th>
                    <td>{{ $guarantor->guarantor_credit_cards ? 'Yes' : 'No' }}</td>
                </tr>
                <tr>
                    <th>Monthly Obligations</th>
                    <td colspan="3">{{ number_format($guarantor->guarantor_monthly_obligations ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="page-break"></div>
    @endforeach
@else
    <p>No guarantor assigned.</p>
@endif

</body>
</html>
