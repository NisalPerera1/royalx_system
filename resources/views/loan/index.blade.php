@extends('layouts.admin_includes.app')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Loan Management</h3>
                        </div>
                    </div>
                </div>

                <div class="nk-block nk-block-lg">
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            <div class="toggle-wrap nk-block-tools-toggle">
                                <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu">
                                    <em class="icon ni ni-menu-alt-r"></em>
                                </a>
                                <div class="toggle-expand-content" data-content="pageMenu">
                                    <ul class="nk-block-tools g-3">
                                        <li class="nk-block-tools-opt">
                                            <a href="{{ route('home') }}" class="btn btn-danger">
                                                <em class="icon ni ni-arrow-left"></em><span>Go to Dashboard</span>
                                            </a>
                                        </li>
                                        <button type="button" class="btn btn-success" onclick="window.location='{{ route('loan.create') }}'">
                                            <em class="icon ni ni-arrow-down"></em>
                                            <span>New Loan</span>
                                        </button>

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                  

                    <!-- Loan Table -->
                    <div class="card card-preview">
                        <div class="card-inner">
                            <table class="table datatable-init" id="loan-table">
                                <thead>
                                   <tr>
                                        <th>#</th>
                                        <th>Client</th>

                                        <th>Amount</th>
                                        <th>Interest</th>
                                        <th>Term</th>
                                        <th>Start Date</th>
                                        <th>Status</th>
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
            responsive: {
                details: true
            },
            processing: true,
            serverSide: true,
            ajax: "{{ route('loan.index') }}",
            columns: [
                    { data: 'loan_number', name: 'loan_number' },
                    { data: 'client_name', name: 'client_name' },

                    { data: 'amount', name: 'amount' },
                    { data: 'interest_rate', name: 'interest_rate' },
                    { data: 'repayment_scheme', name: 'repayment_scheme' },
                    { data: 'disbursement_date', name: 'disbursement_date' },
                    { data: 'loan_status', name: 'loan_status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
        });

        $.fn.DataTable.ext.pager.numbers_length = 7;
    };

// Create new loan
$("#loanForm").submit(function(e) {
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        type: 'POST',
        url: "{{ route('loan.store') }}", // Ensure this route is defined in web.php
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() {
            $('#loanForm button[type="submit"]').attr('disabled', true);
        },
        success: function(data) {
            $('.datatable-init').DataTable().ajax.reload();

            setTimeout(function() {
                toastr.clear();
                NioApp.Toast(data.message, 'success', {
                    position: 'bottom-right',
                    ui: 'is-dark'
                });
            }, 100);

            setTimeout(function() {
                // $('#LoanModalForm').modal('hide');
                $('#newLoanModal').modal('hide');
                $('#loanForm')[0].reset();
                $('.modal-backdrop').remove(); // Optional — use only if modals misbehave
            }, 3000);
        },
        error: function(err) {
            if (err.status === 422) {
                $.each(err.responseJSON.errors, function(i, error) {
                    setTimeout(function() {
                        NioApp.Toast(error, 'error', {
                            position: 'bottom-right',
                            ui: 'is-dark'
                        });
                    }, 500);
                });
            }
        },
        complete: function() {
            $('#loanForm button[type="submit"]').attr('disabled', false);
        }
    });
});

function editloan(id, client_id, loan_amount, total_amount, daily_repayment, start_date, duration_days, status, notes) {
    $('#edit_loan_id').val(id);
    $('#edit_client_id').val(client_id);
    $('#edit_loan_amount').val(loan_amount);
    $('#edit_total_amount').val(total_amount);
    $('#edit_daily_repayment').val(daily_repayment);
    $('#edit_start_date').val(start_date);
    $('#edit_duration_days').val(duration_days);
    $('#edit_status').val(status);
    $('#edit_notes').val(notes);

    const modal = new bootstrap.Modal(document.getElementById('EditLoanModal'));
    modal.show();
    console.log('Editing Loan ID:', id);
}


$("form#editLoanForm").submit(function (e) {
    e.preventDefault();

    var formData = new FormData(this);
    var loanId = $('#edit_loan_id').val();

    // Add method spoofing
    formData.append('_method', 'PUT');

    $.ajax({
        type: 'POST',
        url: "{{ route('loan.update', ':id') }}".replace(':id', loanId),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        },
        success: function (data) {
            $('.datatable-init').DataTable().ajax.reload();
            $('#EditLoanModal').modal('hide');

            setTimeout(function () {
                toastr.clear();
                NioApp.Toast(data.message, 'info', {
                    position: 'bottom-right',
                    ui: 'is-dark'
                });
            }, 100);
        },
        error: function (err) {
            if (err.status === 422) {
                $.each(err.responseJSON.errors, function (i, error) {
                    setTimeout(function () {
                        NioApp.Toast(error, 'error', {
                            position: 'bottom-right',
                            ui: 'is-dark'
                        });
                    }, 500);
                });
            } else {
                NioApp.Toast('Something went wrong. Please try again.', 'error', {
                    position: 'bottom-right'
                });
            }
        }
    });
});


    // Delete client
    function del(id) {
        $('#delete_id').val(id);
        $('#deleteModal').modal('show');
    }

    $("form#delete-form").submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('client.delete') }}",
            type: 'POST',
            data: $("#delete-form").serialize(),
            success: function(data) {
                $('.datatable-init').DataTable().ajax.reload();
                $('#deleteModal').modal('hide');

                setTimeout(function () {
                    toastr.clear();
                    NioApp.Toast(data.message, 'warning', {
                        position: 'bottom-right',
                        ui: 'is-dark'
                    });
                }, 100);
            },
            error: function (err) {
                if (err.status === 422) {
                    $.each(err.responseJSON.errors, function(i, error) {
                        setTimeout(function() {
                            NioApp.Toast(error, 'error', {
                                position: 'bottom-right',
                                ui: 'is-dark'
                            });
                        }, 500);
                    });
                }
            }
        });
    });

</script>
@endsection
