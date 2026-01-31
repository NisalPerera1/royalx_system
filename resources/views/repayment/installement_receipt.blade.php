<!DOCTYPE html>
<html>
<head>
    <title>Loan Installment Receipt</title>
    <div class="watermark">
    ROYAL X FINANCE
</div>

<style>
.watermark {
    position: fixed; /* stays on every page */
    top: 20%;
    left: 50%;
    width: 60%;
    text-align: center;
    font-size: 50px;
    color: rgba(200, 200, 200, 0.3); /* light gray, transparent */
    transform: rotate(-30deg);
    z-index: -1000; /* behind the content */
}
</style>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            padding: 20px;
            border: 1px dashed #333; /* outer dashed border */
        }
        .header, .details-section, .note-section {
            padding: 10px 0;
            border-bottom: 1px dashed #333; /* section separation */
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .logo-section {
            text-align: left;
        }
        .header .logo-section .company-name {
            font-weight: bold;
            font-size: 16px;
        }
        .header .logo-section img {
            margin-top: 5px;
            width: 120px;
            height: auto;
        }
        .header .info {
            text-align: right;
            font-size: 11px;
        }
        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0;
        }
        .details {
            width: 100%;
            border-collapse: collapse;
        }
        .details th, .details td {
            padding: 4px 6px;
            text-align: left;
        }
        .details tr {
            border-bottom: 1px dashed #ccc;
        }
        .amount {
            font-weight: bold;
            font-size: 14px;
        }
        .note-section {
            font-size: 9px;
            margin-top: 10px;
            position: relative;
        }
        .note-section ul {
            padding-left: 15px;
            margin: 0;
        }
        .note-section ul li {
            margin-bottom: 4px;
        }
        .note-section .qr-right {
            position: absolute;
            right: 0;
            top: 0;
            text-align: center;
        }
        .note-section .qr-right img {
            display: block;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <div class="company-name">ROYAL X FINANCE</div>
            <img src="{{ public_path('assets/img/LOGO_RXMCF2.jpg') }}" class="logo" alt="Company Logo">
        </div>
       <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
    <!-- Left side: Customer Copy -->
    <div class="customer-copy" style="text-align: left; font-size: 12px; font-weight: bold;">
        Customer Copy
    </div>


    <!-- Right side: Company Info -->
    <div class="info" style="text-align: right; font-size: 11px;">
        Comp. Reg: RXF12345 <br>
        Tel: +94 11 123 4567 <br>
        Fax: +94 11 765 4321 <br>
        Email: support@royalxfinance.com
    </div>
</div>

    </div>

    <div class="title">RECEIPT</div>

    <!-- Details Table -->
    <div class="details-section">
        <table class="details">
            <tr>
                <th>Receipt No:</th>
                <td>{{ $repayment->reference_number }}</td>
            </tr>
            <tr>
                <th>Issued Date:</th>
                <td>{{ \Carbon\Carbon::parse($repayment->payment_date)->format('d-M-Y') }}</td>
            </tr>
            <tr>
                <th>Received From:</th>
                <td>{{ $client->client_name }}</td>
            </tr>
            <tr>
                <th>Amount Paid:</th>
                <td class="amount">Rs. {{ number_format($repayment->amount_paid,2) }}</td>
            </tr>
            <tr>
                <th>Penalty:</th>
                <td>Rs. {{ number_format($repayment->penalty_amount ?? 0,2) }}</td>
            </tr>
            <tr>
                <th>Installment No:</th>
                <td>{{ $repayment->installment_no }}</td>
            </tr>
            <tr>
                <th>Loan Number:</th>
                <td>{{ $loan->loan_number }}</td>
            </tr>
            <tr>
                <th>Amount in Words:</th>
<td>{{ ucwords(\NumberFormatter::create('en', \NumberFormatter::SPELLOUT)->format($repayment->amount_paid + ($repayment->penalty_amount ?? 0))) }} Only</td>
            </tr>
        </table>
    </div>

    <!-- Notes Section with right-aligned QR -->
    <div class="note-section">
        <strong>Note:</strong>
        <ul>
            <li>This receipt is issued for the above installment payment only.</li>
            <li>Please retain this receipt safely for future reference.</li>
            <li>Any discrepancies should be reported to Royal X Finance immediately.</li>
            <li>Payments made are subject to terms and conditions of your loan agreement.</li>
            <li>Penalties, if any, are included in the total amount paid as shown above.</li>
        </ul>

        <div class="qr-right">
            <img src="data:image/png;base64,{{ base64_encode(QrCode::size(80)->generate($repayment->reference_number)) }}">
            <p style="font-size:8px; margin:0;">Receipt No: {{ $repayment->reference_number }}</p>
        </div>
    </div>

</div>
</body>
</html>
