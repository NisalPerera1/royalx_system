@extends('layouts.admin_includes.app')

@section('content')
    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">Guarantor Management</h3>
                            </div><!-- .nk-block-head-content -->
                        </div><!-- .nk-block-between -->
                    </div><!-- .nk-block-head -->
                    <div class="nk-block nk-block-lg">
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <div class="toggle-wrap nk-block-tools-toggle">
                                    <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
                                    <div class="toggle-expand-content" data-content="pageMenu">
                                        <ul class="nk-block-tools g-3">
                                            <li class="nk-block-tools-opt"><a href="{{route('home')}}" class="btn btn-danger"><em class="icon ni ni-arrow-left"></em><span>Go to Dashboard</span></a></li>
                                            
                                            <button type="button" class="btn btn-success" onclick="window.location='{{ route('guarantor.create') }}'">
                                                <em class="icon ni ni-arrow-down"></em>
                                                <span>New Guarantor</span>
                                            </button>
                                        </ul>
                                    </div>
                                </div><!-- .toggle-wrap -->
                            </div><!-- .nk-block-head-content -->
                        </div>


<!-- DataTable -->
<div class="card card-preview">
    <div class="card-inner">
        <table class="table datatable-init" id="data-table">
            <thead>
                <tr>
                    <th>Guarantor Name</th>
                    <th>Guarantor Address</th>
                    <th>Guarantor Phone</th>
                    <th>Email</th>
                    <th>Guarantor NIC</th>
                    <th width="100px">Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

    





@endsection
@section('scripts')
<script type="text/javascript">

    NioApp.DataTable.init = function () {

        NioApp.DataTable('.datatable-init', {
            responsive: {
                details: true
            },
            processing: true,
            serverSide: true,
            ajax: "{{ route('guarantor.index') }}",  // Add the correct ajax URL here
            columns: [
        { data: 'guarantor_full_name', name: 'guarantor_full_name' },
        { data: 'guarantor_address', name: 'guarantor_address' },
        { data: 'guarantor_contact_number', name: 'guarantor_contact_number' },
        { data: 'guarantor_email', name: 'guarantor_email' },
        { data: 'guarantor_nic_number', name: 'guarantor_nic_number' },
        { data: 'action', name: 'action', orderable: false, searchable: false },
    ]
        });

        $.fn.DataTable.ext.pager.numbers_length = 7;
    };




</script>
@endsection
