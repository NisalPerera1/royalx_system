<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Guarantor Summary</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        h2 { font-size: 22px; margin-bottom: 10px; border-bottom: 2px solid #555; padding-bottom: 5px; }
        h3 { font-size: 16px; margin: 20px 0 10px 0; background: #f5f5f5; padding: 5px; border-left: 4px solid #555; }
        .section { margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #555; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; }

        /* Documents Grid */
        .flex-row { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px; }
        .doc-block { width: 30%; text-align: center; margin-bottom: 15px; }
        .doc-label { font-size: 11px; font-weight: bold; color: #222; margin-bottom: 3px; }
        .document-img { max-height: 100px; border: 1px solid #ccc; padding: 2px; }
        .no-image { height: 100px; background: #eee; line-height: 100px; color: #888; font-size: 11px; border: 1px solid #ccc; }

        /* Page Break for PDF */
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

    <h2>Guarantor Summary</h2>

    <!-- Personal Information -->
    <div class="section">
        <h3>Personal Information</h3>
        <table>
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

    <!-- Contact Information -->
    <div class="section">
        <h3>Contact Information</h3>
        <table>
            <tr><th>Contact Number</th><td>{{ $guarantor->guarantor_contact_number ?? 'N/A' }}</td></tr>
            <tr><th>Email</th><td>{{ $guarantor->guarantor_email ?? 'N/A' }}</td></tr>
            <tr><th>Address</th><td>{{ $guarantor->guarantor_address ?? 'N/A' }}</td></tr>
            <tr><th>Residential Address</th><td>{{ $guarantor->guarantor_residential_address ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Employment & Income -->
    <div class="section">
        <h3>Employment & Income</h3>
        <table>
            <tr><th>Employment Type</th><td>{{ $guarantor->guarantor_employment_type ?? 'N/A' }}</td></tr>
            <tr><th>Profession</th><td>{{ $guarantor->guarantor_profession ?? 'N/A' }}</td></tr>
            <tr><th>Employer Name</th><td>{{ $guarantor->guarantor_employer_name ?? 'N/A' }}</td></tr>
            <tr><th>Employer Address</th><td>{{ $guarantor->guarantor_employer_address ?? 'N/A' }}</td></tr>
            <tr><th>Position</th><td>{{ $guarantor->guarantor_position ?? 'N/A' }}</td></tr>
            <tr><th>Employment Status</th><td>{{ $guarantor->guarantor_employment_status ?? 'N/A' }}</td></tr>
            <tr><th>Basic Salary</th><td>{{ number_format($guarantor->guarantor_basic_salary ?? 0, 2) }}</td></tr>
            <tr><th>Allowances</th><td>{{ number_format($guarantor->guarantor_allowances ?? 0, 2) }}</td></tr>
            <tr><th>Other Income Sources</th><td>{{ number_format($guarantor->guarantor_other_income_sources ?? 0, 2) }}</td></tr>
        </table>
    </div>



    <!-- Page Break -->
    <div class="page-break"></div>

    <!-- Banking & Financial Details -->
    <div class="section">
        <h3>Banking & Financial Details</h3>
        <table>
            <tr><th>Bank Name</th><td>{{ $guarantor->guarantor_bank_name ?? 'N/A' }}</td></tr>
            <tr><th>Branch</th><td>{{ $guarantor->guarantor_branch ?? 'N/A' }}</td></tr>
            <tr><th>Account Number</th><td>{{ $guarantor->guarantor_account_number ?? 'N/A' }}</td></tr>
            <tr><th>Existing Loans</th><td>{{ $guarantor->guarantor_existing_loans ? 'Yes' : 'No' }}</td></tr>
            <tr><th>Existing Loan Amount</th><td>{{ number_format($guarantor->guarantor_existing_loan_amount ?? 0, 2) }}</td></tr>
            <tr><th>Credit Cards</th><td>{{ $guarantor->guarantor_credit_cards ? 'Yes' : 'No' }}</td></tr>
            <tr><th>Monthly Obligations</th><td>{{ number_format($guarantor->guarantor_monthly_obligations ?? 0, 2) }}</td></tr>
        </table>
    </div>

    <!-- Clients Guaranteed -->
    <div class="section">
        <h3>Clients Guaranteed</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>ID Proof</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $index => $client)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $client->client_name }}</td>
                        <td>{{ $client->contact ?? 'N/A' }}</td>
                        <td>{{ $client->address ?? 'N/A' }}</td>
                        <td>{{ $client->id_proof ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
