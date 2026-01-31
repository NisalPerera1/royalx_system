<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Loan Status Certificate</title>
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 13px;
        line-height: 1.6;
        margin: 40px;
        position: relative;
    }

    /* Watermark */
    .watermark {
        position: fixed;
        top: 80%;
        left: 20%;
        width: 60%;
        opacity: 0.2;
        z-index: -1;
    }

    /* Main content */
    .recipient { margin-bottom: 10px; font-size: 13px; }
    .recipient strong { font-size: 14px; }

    .salutation { margin-top: 15px; }

    .center-title {
        text-align: center;
        font-weight: bold;
        margin-top: 20px;
        text-transform: uppercase;
        font-size: 15px;
        text-decoration: underline;
    }

    ul {
        list-style-type: none;
        padding: 0;
        margin: 0 0 25px;
    }
    ul li {
        margin: 6px 0;
        font-size: 13px;
    }

    .body {
        text-align: justify;
        margin-top: 20px;
        font-size: 13px;
    }

    .closing {
        margin-top: 10px;
        font-size: 13px;
    }

    .signature {
        margin-top: 20px;
        font-size: 13px;
    }
    .signature-line {
        margin-top: 60px;
        text-align: left;
        font-size: 14px;
    }
</style>
</head>
<body>

<!-- Header Table with single two-colored bottom border -->
<div style="position: relative; margin-bottom:30px; width:100%;">
    <table style="width:100%; border-collapse: collapse; border-bottom:0;">
        <tr>
            <!-- Left Column (Text & Icons) -->
            <td style="width:65%; vertical-align: top; padding-right:10px;">
                <h2 style="margin:0; font-size:16px;">ROYAL-X BUSINESS PVT. LTD</h2>
                <p style="margin:2px 0; font-size:12px;">REG.NO - PV 00318824</p>

                <!-- Email -->
                <p style="margin:2px 0; font-size:12px;">
                    <img src="{{ public_path('assets/img/email.png') }}" 
                         style="width:16px; vertical-align:middle; margin-right:6px; padding-top:15px;">
                    BUSINESSROYALX@GMAIL.COM
                </p>

                <!-- Phone Numbers -->
                <table style="margin:2px 0; font-size:12px; border-collapse: collapse;">
                    <tr>
                        <td style="width:18px; vertical-align: top; padding-top:20px;">
                            <img src="{{ public_path('assets/img/phone-call.png') }}" 
                                 style="width:16px; display:block; margin-top:2px;">
                        </td>
                        <td style="line-height:1.2;">
                            <p style="margin:1px 0;">+94721800016</p>
                            <p style="margin:1px 0;">+94784338596</p>
                            <p style="margin:1px 0;">+94766553942</p>
                        </td>
                    </tr>
                </table>

                <!-- GPS -->
                <table style="margin:2px 0; font-size:12px; border-collapse: collapse;">
                    <tr>
                        <td style="width:18px; vertical-align: top; padding-top:20px;">
                            <img src="{{ public_path('assets/img/gps.png') }}" 
                                 style="width:16px; display:block; margin-top:2px;">
                        </td>
                        <td style="line-height:1.2;">
                            <p style="margin:1px 0;">Hettipola,</p>
                            <p style="margin:1px 0;">Wilgamuwa,</p>
                            <p style="margin:1px 0;">Matale,Sri Lanka</p>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Right Column (Logo) -->
            <td style="width:30%; text-align:right; vertical-align: middle; padding-left:1px;">
                <img src="{{ public_path('assets/img/LOGO_RXMCF2.jpg') }}" 
                     style="max-height:100px; object-fit:contain;" alt="Company Logo">
            </td>
        </tr>
    </table>

   <!-- Two-colored bottom border (swapped colors, thicker) -->
<!-- Two-colored bottom border using table -->
<table style="width:100%; border-collapse: collapse; margin-top:0;">
    <tr>
        <td style="width:60%; background-color:#000; height:6px; padding:0; margin:0;"></td>    <!-- Right: Black -->

        <td style="width:40%; background-color:#0066cc; height:6px; padding:0; margin:0;"></td> <!-- Left: Blue -->
    </tr>
</table>


</div>



    {{-- WATERMARK --}}
    <img src="{{ public_path('assets/img/LOGO_RXMCF2.jpg') }}" class="watermark" alt="Watermark">

    {{-- Recipient --}}
    <div class="recipient">
        <strong>{{ $loan->client->client_full_name }}</strong><br>
        {{ $loan->client->client_permanent_address }}
    </div>

    {{-- Salutation --}}
    <p class="salutation">Dear {{ $loan->client->client_name }},</p>

    {{-- Title --}}
    <div class="center-title">
Loan Confirmation Letter
    </div>


<p style="margin-top:15px; font-size:13px; line-height:1.4;">
    As of the date of this letter, you have paid a total of <strong>{{ number_format($totalPaid, 2) }}</strong> towards the loan,
    and the remaining outstanding balance is <strong>{{ number_format($outstanding, 2) }}</strong>. 
    This serves as an official record of your loan payments and current status. 
    This document serves as an official confirmation of your loan status and payments made to date.
</p>


    {{-- Loan Details --}}
   <ul>
        <li><strong>Loan Number:</strong> {{ $loan->loan_number }}</li>
        <!-- <li><strong>Client:</strong> {{ $loan->client->client_full_name }}</li> -->
        <!-- <li><strong>Address:</strong> {{ $loan->client->client_permanent_address }}</li> -->
        <li><strong>Loan Amount:</strong> {{ number_format($loan->loan_amount,2) }}</li>
        <li><strong>Disbursement Date:</strong> {{ $loan->disbursement_date }}</li>
        <li><strong>Total Paid:</strong> {{ number_format($loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount'),2) }}</li>
        <li><strong>Outstanding Balance:</strong> {{ number_format(($loan->loan_amount + ($loan->loan_amount * $loan->interest_rate / 100)) - ($loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount')),2) }}</li>
        <li><strong>Last Payment Date:</strong> {{ $loan->repayments->last()->payment_date ?? 'N/A' }}</li>
    </ul>


    <div style="page-break-before: always;"></div>

<div class="center-title" style="margin-top:30px; text-decoration: none; font-size:14px;">
    Payment History
</div>

@if($loan->repayments->count() > 0)
<table style="width:100%; border-collapse: collapse; margin-top:10px;">
    <thead>
        <tr>
            <th style="border:1px solid #000; padding:6px;">Payment #</th>
            <th style="border:1px solid #000; padding:6px;">Payment Date</th>
            <th style="border:1px solid #000; padding:6px;">Amount Paid</th>
            <th style="border:1px solid #000; padding:6px;">Additional Charges</th>
        </tr>
    </thead>
    <tbody>
        @foreach($loan->repayments as $index => $payment)
        <tr>
            <td style="border:1px solid #000; padding:6px; text-align:center;">{{ $index + 1 }}</td>
            <td style="border:1px solid #000; padding:6px; text-align:center;">{{ $payment->payment_date ?? 'N/A' }}</td>
            <td style="border:1px solid #000; padding:6px; text-align:right;">{{ number_format($payment->amount_paid ?? 0, 2) }}</td>
            <td style="border:1px solid #000; padding:6px; text-align:right;">{{ isset($payment->penalty_amount) ? number_format($payment->penalty_amount, 2) : '0.00' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p style="margin-top:10px; font-size:13px; font-style: italic;">
    <strong style="text-decoration: underline;">No Payments Found</strong>
</p>
@endif


{{-- SUMMARY NOTE --}}
@php
    $totalPaid = $loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount');
    $outstanding = ($loan->loan_amount + ($loan->loan_amount * $loan->interest_rate / 100)) - $totalPaid;
@endphp

<p>
    Generated on 01 Sep 2025, 02:42 PM
RoyalX Business PVT LTD – Confidential Document
</p>

</div>

    {{-- Closing --}}
    <div class="closing">
        Best Regards,
    </div>

    {{-- Signature --}}
    <div class="signature-line">
        ……………………………………………………………….
    </div>
    <div class="signature">
        Authorized Officer <br>
        Royal-X Business (PVT) LTD
    </div>


</body>
</html>
