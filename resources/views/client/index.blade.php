@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

                {{-- Page Header --}}
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Client Management</h3>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="nk-block nk-block-lg mb-3">
                    <button type="button" class="btn btn-success" onclick="window.location='{{ route('client.create') }}'">
                        <em class="icon ni ni-plus"></em>
                        <span>New Client</span>
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-danger">
                        <em class="icon ni ni-arrow-left"></em>
                        <span>Go to Dashboard</span>
                    </a>
                </div>

                {{-- DataTable --}}
                <div class="card card-preview">
                    <div class="card-inner">
                        <table class="table datatable-init" id="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Client Name</th>
                                    <th>Referral</th>
                                    <th>Client Address</th>
                                    <th>Guarantor</th>
                                    <th>Client Phone</th>
                                    <th>Client NIC</th>
                                    <th width="100px">Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection



@section('scripts')
<script type="text/javascript">
NioApp.DataTable.init = function () {
    NioApp.DataTable('.datatable-init', {
        responsive: { details: true },
        processing: true,
        serverSide: true,
        ajax: "{{ route('client.index') }}",
        columns: [
            {
                data: 'client_image',
                name: 'client_image',
                orderable: false,
                searchable: false,
                render: function(data) {
                    if(data) {
                        return `<img src="${data}" alt="Client Image" class="user-avatar">`;
                    } else {
                        return `<div class="user-avatar bg-secondary text-white d-flex align-items-center justify-content-center">
                                    <i class="icon ni ni-user"></i>
                                </div>`;
                    }
                }
            },
            {data: 'client_name', name: 'client_name'},
            {data: 'client_referral_code', name: 'client_referral_code'},
            {data: 'client_permanent_address', name: 'client_address'},
            {data: 'guarantor_name', name: 'guarantor_name'},
            {data: 'client_contact', name: 'client_contact'},
            {data: 'client_nic_no', name: 'client_nic_no'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    $.fn.DataTable.ext.pager.numbers_length = 7;
};
</script>
@endsection
