<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Loan Settlement Certificate</title>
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
        top: 40%;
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
        Loan Settlement Certificate
    </div>

    {{-- Loan Details --}}
    <ul>
        <li>❖ Loan Number – {{ $loan->loan_number }}</li>
        <li>❖ Loan Amount – LKR {{ number_format($loan->loan_amount, 2) }}</li>
        <li>❖ Disbursement Date – {{ \Carbon\Carbon::parse($loan->disbursement_date)->format('Y/m/d') }}</li>
        <li>❖ Total Paid – LKR {{ number_format($loan->repayments->sum('amount_paid') + $loan->repayments->sum('penalty_amount'), 2) }}</li>
        <li>❖ Completion Date – {{ $completedDate ?? now()->format('Y/m/d') }}</li>
        <li>❖ NIC – {{ $loan->client->client_nic_no }}</li>
    </ul>

    {{-- Body --}}
    <div class="body">
        On behalf of the entire team at <strong>ROYAL-X BUSINESS (PVT) LTD</strong>, we extend our 
        sincere gratitude for your timely repayments and cooperation. This certificate confirms that 
        the above loan has been <strong>fully settled</strong> and no outstanding dues remain under 
        this agreement.  

        We deeply appreciate your trust and support, and look forward to serving you again in the future.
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
