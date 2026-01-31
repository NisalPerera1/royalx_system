<!DOCTYPE html>
<html>
<head>
    <title>Loan {{ $loan->loan_number }} Documents</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 20px; }
        h2, h3 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; }
        img { max-width: 650px; max-height: 150px; display: block; margin-top: 5px; }
        .section-title { background-color: #ddd; padding: 5px; font-weight: bold; margin-top: 20px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <h2>Loan Documents - {{ $loan->loan_number }}</h2>

    {{-- Client Documents --}}
    <h3 class="section-title">Client Documents</h3>
    <table>
        <tbody>
            @foreach($clientDocs as $label => $file)
                @if($file)
                <tr>
                    <th>{{ $label }}</th>
                    <td>
                        @php
                            $ext = pathinfo($file, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                            <img src="{{ storage_path('app/public/'.$file) }}">
                        @elseif(strtolower($ext) === 'pdf')
                            <a href="{{ storage_path('app/public/'.$file) }}" target="_blank">View PDF</a>
                        @else
                            <a href="{{ storage_path('app/public/'.$file) }}" target="_blank">{{ $file }}</a>
                        @endif
                    </td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- Loan Application on next page --}}
    @if(!empty($clientDocs['Loan Application']))
    <div class="page-break"></div>
    <h3 class="section-title">Client Loan Application</h3>
    @php $file = $clientDocs['Loan Application']; $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp
    @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
        <img src="{{ storage_path('app/public/'.$file) }}">
    @elseif(strtolower($ext) === 'pdf')
        <iframe src="{{ storage_path('app/public/'.$file) }}" width="100%" height="800px"></iframe>
    @else
        <a href="{{ storage_path('app/public/'.$file) }}" target="_blank">{{ $file }}</a>
    @endif
    @endif

    {{-- Guarantor Documents --}}
    @foreach($guarantorDocs as $gDoc)
        <h3 class="section-title">Guarantor: {{ $gDoc['Name'] }}</h3>
        <table>
            <tbody>
                @foreach($gDoc as $label => $file)
                    @if($label != 'Name' && $file)
                        <tr>
                            <th>{{ $label }}</th>
                            <td>
                                @php $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp
                                @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                    <img src="{{ storage_path('app/public/'.$file) }}">
                                @elseif(strtolower($ext) === 'pdf')
                                    <a href="{{ storage_path('app/public/'.$file) }}" target="_blank">View PDF</a>
                                @else
                                    <a href="{{ storage_path('app/public/'.$file) }}" target="_blank">{{ $file }}</a>
                                @endif
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
