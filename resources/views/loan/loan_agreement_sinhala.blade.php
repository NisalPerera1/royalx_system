<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="utf-8">
    <title>Loan Agreement</title>
    <style>
        body, p, table, th, td, h1, h2, h3 {
            font-family: 'Iskoola Pota', 'Noto Sans Sinhala', sans-serif;
        }
        h2, h3 { font-size: 16px; margin-top: 20px; }
        body { font-size: 14px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
        th { background: #f2f2f2; text-align: left; }
        .signatures-table { width: 100%; margin-top: 60px; text-align: center; }
        .signatures-table td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>

<p style="text-decoration: underline; text-align:center;">
    ණය ගණුදෙනු ගිවිසුම් පත්‍රයයි. <br> සියලු දෙනාම මෙයින් දැනගත යුතුයි
</p>

<p>
    මෙහි පහත ඇතැම් තැනක මුදල් දීමනාකාර යැයි කියනු ලබන 
    <strong>ROYAL - X BUSINESS (PVT) LTD</strong>, 
    හෙට්ටිපොල, විල්ගමුව, මාතලේ, ලියාපදිංචි අංක <strong>PV - 00318824</strong> 
    යන පළමු පාර්ශවයද, 

</p>

<p>
    

මෙහි පහත ඇතැම් තැනක මුදල් ගැනුම්කාරයයි කියනු ලබන {{ $client->client_address }} යන ලිපිනයෙහි පදිංචි {{ $client->client_full_name }}
ජාතික හැඳුනුම්පත් අංක {{ $client->client_nic_no }} යන අය දෙවන පාර්ශවයද, 
</p>

<p>

බැඳී එම පාර්ශවයද අතරේ {{ $loan->approval_date}} වන දින දෙපාර්ශවයද ඇති
කරගන අත්සන් කරන්නට යෙදුන ණය මුදලක් ලබාදීමේ පොරොන්දු ගිවිසුමයි. ඉහත
කී මදවන පක්ෂය මවත මෙහි පහත සඳහන් පොරොන්දු ගිවිසිලි සහ කොන්දේසි වලට
යටත්ව ශ්‍රී ලංකාවේ වලංගු මුදලින් රුපියල් {{ number_format($loan->loan_amount, 2) }}  ක ණය මුදලක්
ලබා දෙන අතර එකී මුදල භාර ගැනීමට මින් එකඟ වේ.
</p>


<p>
    මෙම ගිවිසුම {{ \Carbon\Carbon::now()->format('Y වර්ෂයේ m මස d වන දින') }} අත්සන් කරන ලදී. 
    දෙවන පාර්ශවය මෙහි සඳහන් කොන්දේසි වලට යටත්ව 
    ශ්‍රී ලංකා රුපියල් {{ number_format($loan->loan_amount, 2) }} 
    ණය ලබාගන්නට එකඟ වේ.
</p>

<h3>එකී පොරොන්දු හා ගිවිසිලි සහ කොන්දේසි කවරද යත්</h3>

<p>I. පළමු පාර්ශවය විසින් දෙවන පාර්ශවයට අද දින රු. {{ number_format($loan->loan_amount, 2) }} 
    ක ණය ලබා දී ඇති බව පිළිගනී.</p>

<p>II. දෙවන පාර්ශවය එම මුදල 
    සති {{ $loan->installments_count }} ක් තුළ 
    සතියකට රු. {{ number_format($loan->installment_amount, 2) }} බැගින් ගෙවිය යුතුය.</p>

<p>III. එක් ගෙවීමක් පසුබැසී ගියහොත් 
    දිනකට {{ $loan->penalty_rate ?? '1' }}% දඩ මුදලක් අය කරන බවට එකඟ වේ.</p>

<p>IV. ගිවිසුම අත්සන් කරන අවස්ථාවේදී 
    දෙවන පාර්ශවය ප්‍රොමසරි නෝට්ටුව අත්සන් කළ බව පිළිගනී.</p>

<p>V. ගෙවීම් කිහිපයක් අය නොවුවහොත් 
    නීතිමය ක්‍රියාමාර්ග ගත හැකි අතර 
    ඒ සඳහා වන ගාස්තු දෙවන පාර්ශවය ගෙවිය යුතුය.</p>

<p>VI. ගිවිසුම අත්සන් කරන අවස්ථාවේදී 
    දෙවන පාර්ශවය තම ලිපි ලේඛන (ජා. හැ. අංක, විදුලි බිල්, ආදිය) 
    සත්‍ය බවට සහතික කරයි.</p>

<p>VII. ROYAL - X BUSINESS (PVT) LTD 
    සහ ROYAL - X MICRO CREDIT FINANCE ආයතනයට 
    ගෙවීම් සිදුකිරීමට එකඟ වේ.</p>

<p>VIII. ණය මුදල 
    {{ $client->client_bank ?? 'ලංකා බැංකුව' }} බැංකුවේ අංක
     ({{ $client->client_account_number ?? 'XXXXXXXX' }}) දරණ ගිණුමට
    බැර වූ බව පිළිගනී.</p>

<p>IX. දෙවන පාර්ශවය මෙයින් ප්‍රකාශ කරයි: 
    ණය මුදල සහ සියලු ගෙවීම් 
    ROYAL - X MICRO CREDIT FINANCE වෙත 
    නියමිත පරිදි පියවිය යුතුය.</p>

<table class="signatures-table">
<tr>
    <td>
        <strong>පළමු පාර්ශවය:</strong><br><br>
        .................................................<br>
        .................................................
    </td>
    <td>
        <strong>දෙවන පාර්ශවය:</strong><br><br>
        .................................................<br>
        .................................................
    </td>
</tr>
</table>

</body>
</html>
