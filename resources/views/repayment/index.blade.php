@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

                {{-- Page Header --}}
                <div class="nk-block-head nk-block-head-sm mb-4">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title" style = "margin-top: 85px">💵 Select Loan to Record Payment</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="{{ route('home') }}" class="btn btn-danger">
                                <em class="icon ni ni-arrow-left"></em>
                                <span>GO TO DASHBOARD</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Loan Table --}}
                <div class="nk-block nk-block-lg">
                    <div class="card card-preview">
                        <div class="card-inner">
                            <table class="table datatable-init" id="repaymentsTable">
                                <thead>
                                    <tr>
                                        <!-- <th>#</th> -->
                                        <th>Client</th>
                                        <th>Loan Number</th>
                                        <th>Loan Amount</th>
                                        <th>Expected Liable</th>
                                        <th>Total Paid</th>
                                        <th>Remaining</th>
                                        <th>Status</th>
                                        <th width="120px">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>

            </div> {{-- nk-content-body --}}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
NioApp.DataTable.init = function () {
    NioApp.DataTable('.datatable-init', {
        responsive: { details: true },
        processing: true,
        serverSide: true,
        ajax: "{{ route('repayment.index') }}",
        columns: [
            // { data: 'id', name: 'id' },
            { data: 'client', name: 'client' },
            { data: 'loan_number', name: 'loan_number' },
            { data: 'loan_amount', name: 'loan_amount' },
            { data: 'total_due', name: 'total_due' },
            { data: 'total_paid', name: 'total_paid' },
            { data: 'remaining', name: 'remaining' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        responsive: true,
    });
};

// Function to redirect to repayment page
function goToPayment(loanId) {
    window.location.href = `/repayments/create/${loanId}`;
}
</script>
@endsection
