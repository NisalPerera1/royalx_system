@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-block-head nk-block-head-sm">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">
                        Add Payment <small class="text-primary">for Loan - {{ $loan->loan_number }} [Rs - {{ $loan->loan_amount }}]</small>
                    </h3>
                    <p class="text-soft">Client: <strong>{{ $loan->client->client_full_name }}</strong></p>
                </div>
            </div>
        </div>

        <div class="nk-block">
            <div class="card card-bordered">
                <div class="card-inner">
                    <form action="{{ route('loan.storePayment', $loan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Bank</label>
                                <input type="text" class="form-control" value="{{ $loan->client->client_bank }}" readonly>
                                <input type="hidden" name="bank" value="{{ $loan->client->client_bank }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Branch</label>
                                <input type="text" class="form-control" value="{{ $loan->client->client_branch }}" readonly>
                                <input type="hidden" name="branch" value="{{ $loan->client->client_branch }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Account Number</label>
                                <input type="text" class="form-control" value="{{ $loan->client->client_account_number }}" readonly>
                                <input type="hidden" name="account_number" value="{{ $loan->client->client_account_number }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Paid Date <span class="text-danger">*</span></label>
                                <input type="date" name="paid_date" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Paid By</label>
                                <input type="text" name="paid_by" class="form-control" placeholder="Cash / Bank Transfer / Cheque">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Amount <span class="text-danger">*</span></label>
                                <div class="form-control-wrap">
                                    <div class="input-group">
                                        <span class="input-group-text">LKR</span>
                                        <input type="number" name="amount" class="form-control" step="0.01" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Document (optional)</label>
                                <input type="file" name="document" class="form-control" accept="image/*,application/pdf">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <em class="icon ni ni-plus"></em> Add Payment
                            </button>
                            <a href="{{ route('loan.index') }}" class="btn btn-light">
                                <em class="icon ni ni-arrow-left"></em> Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Payments History --}}
        <div class="nk-block mt-4">
            <div class="card card-bordered">
                <div class="card-inner">
                    <h5 class="card-title mb-3">Previous Payments</h5>

                    @if($loan->payments->count())
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Paid Date</th>
                                        <th>Paid By</th>
                                        <th>Amount</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($loan->payments as $payment)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') }}</td>
                                        <td>{{ $payment->paid_by ?? '-' }}</td>
                                        <td><span class="badge bg-success">{{ number_format($payment->amount, 2) }}</span></td>
                                        <td>
                                            @if($payment->document)
                                                <a href="{{ asset('storage/' . $payment->document) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <em class="icon ni ni-eye"></em> View
                                                </a>
                                            @else
                                                <span class="text-soft">No file</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-soft">No payments recorded yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
