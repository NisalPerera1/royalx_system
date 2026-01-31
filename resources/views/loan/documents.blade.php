@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <h3>Loan Documents: {{ $loan->loan_number }}</h3>

        <h4>Client Documents</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Document</th>
                    <th>Preview</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clientDocs as $label => $file)
                    @if($file)
                    <tr>
                        <td>{{ $label }}</td>
                        <td>
                            @if(Str::endsWith($file, ['jpg','jpeg','png','gif']))
                                <img src="{{ asset('storage/'.$file) }}" width="550">
                            @else
                                <a href="{{ asset('storage/'.$file) }}" target="_blank">Download Loan Application</a>
                            @endif
                        </td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <h4>Guarantor Documents</h4>
        @foreach($guarantorDocs as $gDoc)
            <h5>{{ $gDoc['Name'] }}</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Document</th>
                        <th>Preview</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gDoc as $label => $file)
                        @if($label != 'Name' && $file)
                        <tr>
                            <td>{{ $label }}</td>
                            <td>
                                @if(Str::endsWith($file, ['jpg','jpeg','png','gif']))
                                    <img src="{{ asset('storage/'.$file) }}" width="550">
                                @else
                                    <a href="{{ asset('storage/'.$file) }}" target="_blank">View File</a>
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <a href="{{ route('loan.documents.pdf', $loan->id) }}" class="btn btn-primary">Download PDF</a>
    </div>
</div>
@endsection
