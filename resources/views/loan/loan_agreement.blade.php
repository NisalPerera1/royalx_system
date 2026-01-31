<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Loan Agreement</title>
    <style>
        body, p, table, th, td, h1, h2, h3, h4, h5, h6 {
            font-family: Arial, Helvetica, sans-serif;
            font-weight: normal;
        }

        h2, h3 {
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
        }

        body {
            font-size: 14px;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            text-align: left;
        }

        .signatures-table {
            width: 100%;
            margin-top: 60px;
            text-align: center;
        }

        .signatures-table td {
            width: 50%;
        }
    </style>
</head>
<body>

<!-- Header with logo -->
<div style="text-align:center; margin-bottom:20px;">
    <img src="{{ public_path('assets/img/LOGO_RXMCF2.png') }}" alt="Logo" style="height:70px; margin-bottom:10px;">
</div>

<!-- Loan Agreement Text -->
<p style="text-decoration: underline; text-align:center;">
    Loan Agreement  
    <br>This document is legally binding for both parties.
</p>

<p>
    The first party is <strong>ROYAL - X BUSINESS (PVT) LTD</strong>,  
    located at Hettipola, Wilgamuwa, Matale, Sri Lanka,  
    registered under number <strong>PV - 00318824</strong>.
</p>

<p>
    The second party is <strong>{{ $client->client_full_name }}</strong>,  
    holder of National Identity Card number <strong>{{ $client->client_nic_no }}</strong>.  
</p>

<p>
    This loan agreement is made and signed on <strong>{{ \Carbon\Carbon::now()->format('F d, Y') }}</strong> between the above parties.  
    The second party agrees to borrow a sum of <strong>LKR 15,000</strong> under the following terms and conditions.
</p>

<h3>Terms & Conditions</h3>

<p>I. The first party has disbursed a loan of LKR 15,000 to the second party on this date. The second party acknowledges receipt of the full amount.</p>

<p>II. The second party agrees to repay the loan of LKR 15,000 within 08 weeks, in weekly installments of LKR 2,500 each.</p>

<p>III. In case of delayed payments, a penalty of 1% per day on the outstanding loan amount will be charged. If payments are overdue by more than 15 days, legal action may be taken, and all related costs shall be borne by the second party.</p>

<p>IV. Both parties agree that a valid Promissory Note has been signed at the time of executing this agreement.</p>

<p>V. If the second party defaults, a third party may enforce repayment of the total outstanding loan under this agreement.</p>

<p>VI. The second party acknowledges and declares that all documents submitted to ROYAL - X BUSINESS (PVT) LTD and ROYAL - X MICRO CREDIT FINANCE are genuine and valid copies.</p>

<p>VII. At the time of signing this agreement, the loan funds have been transferred to the second party’s Lanka Bank Account (Account No: 93379407).</p>

<p>VIII. The second party accepts full responsibility to repay the borrowed loan amount and all outstanding dues to ROYAL - X MICRO CREDIT FINANCE.</p>

<!-- Signatures -->
<table class="signatures-table">
    <tr>
        <td>
            First Party: <br><br>
            .................................................<br>
            Authorized Signatory
        </td>
        <td>
            Second Party: <br><br>
            .................................................<br>
            Borrower
        </td>
    </tr>
</table>

</body>
</html>
