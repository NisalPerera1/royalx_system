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
                            <h3 class="nk-block-title page-title">Notifications</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <button class="btn btn-primary" onclick="window.location='{{ route('notifications.index') }}'">
                                <em class="icon ni ni-refresh"></em> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                {{-- DataTable --}}
                <div class="card card-preview">
                    <div class="card-inner">
                        <table class="table datatable-init" id="notification-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Created At</th>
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
        ajax: "{{ route('notifications.index') }}", // Must return JSON for DataTables
        columns: [
            {data: 'notif_title', name: 'notif_title'},
            {data: 'notif_message', name: 'notif_message'},
            {
                data: 'notif_is_read', 
                name: 'notif_is_read',
                render: function(data) {
                    return data == 0 || data === false
                        ? '<span class="badge bg-warning text-dark">Unread</span>'
                        : '<span class="badge bg-success">Read</span>';
                }
            },
            {
                data: 'created_at', 
                name: 'created_at',
                render: function(data) {
                    // Format date with JS
                    let d = new Date(data);
                    let yyyy = d.getFullYear();
                    let mm = String(d.getMonth()+1).padStart(2,'0');
                    let dd = String(d.getDate()).padStart(2,'0');
                    let hh = String(d.getHours()).padStart(2,'0');
                    let min = String(d.getMinutes()).padStart(2,'0');
                    return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
                }
            },
            {
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false
            }
        ]
    });

    $.fn.DataTable.ext.pager.numbers_length = 7;
};
</script>
@endsection
