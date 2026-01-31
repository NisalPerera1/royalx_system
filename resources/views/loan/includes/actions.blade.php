<div class="tb-odr-btns d-none d-md-inline float-end">
    <ul class="nk-tb-actions gx-2">
        <li>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-bs-toggle="dropdown">
                    <em class="icon ni ni-more-h"></em>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <ul class="link-list-opt no-bdr">

                        {{-- View Loan --}}
                        <li>
                            <a href="{{ route('loan.view_loan', $model->id) }}">
                                <em class="icon ni ni-eye"></em>
                                <span>View Loan</span>
                            </a>
                        </li>



<li>
                            <a href="{{ route('loan.agreement', $model->id) }}">
                                <em class="icon ni ni-eye"></em>
                                <span>Loan Agreement (Eng)</span>
                            </a>
                        </li>



<li>
                            <a href="{{ route('loan.agreement.pdf', $model->id) }}">
                                <em class="icon ni ni-eye"></em>
                                <span>Loan Agreement (Sin)</span>
                            </a>
                        </li>


                        {{-- Approve Loan --}}
                        @if(in_array($model->loan_status, ['DRAFT', 'PENDING']))
                        <li>
                            <a href="{{ route('loan.approve', $model->id) }}">
                                <em class="icon ni ni-check-circle"></em>
                                <span>Approve Loan</span>
                            </a>
                        </li>
                        @endif

                        {{-- Loan Documents --}}
                        <li>
                            <a href="{{ route('loan.documents', $model->id) }}">
                                <em class="icon ni ni-file-text"></em>
                                <span>Loan Docs</span>
                            </a>
                        </li>

                        {{-- Add Payment --}}
                        @if(in_array($model->loan_status, ['APPROVED', 'ONGOING', 'DISBURSED']))
                        <li>
                            <a href="{{ route('loan.payments', $model->id) }}">
                                <em class="icon ni ni-wallet"></em>
                                <span>Loan Payments</span>
                            </a>
                        </li>
                        @endif

                        {{-- Edit Loan --}}
                        @if(in_array($model->loan_status, ['DRAFT', 'PENDING']))
                        <li>
                            <a href="{{ route('loan.edit', $model->id) }}">
                                <em class="icon ni ni-edit"></em>
                                <span>Edit</span>
                            </a>
                        </li>
                        @endif





<li>
    <a href="{{ route('client.download_confirmation', $model->id) }}" target="_blank">
        <em class="icon ni ni-file-text"></em>
        <span>Loan Status </span>
    </a>
</li>







                        @if($model->loan_status === 'COMPLETED')
                        <li>
                            <a href="{{ route('client.download_receipt', $model->id) }}" target="_blank">
                                <em class="icon ni ni-download"></em>
                                <span>Download Settlement PDF</span>
                            </a>
                        </li>
                        @endif





                        {{-- Delete Loan --}}
                        @if(in_array($model->loan_status, ['DRAFT', 'PENDING']))
                        <li>
                            <a href="javascript:void(0)" onclick="del('{{ $model->id }}')">
                                <em class="icon ni ni-trash"></em>
                                <span>Delete</span>
                            </a>
                        </li>
                        @endif

                    </ul>
                </div>
            </div>
        </li>
    </ul>
</div>

{{-- Hidden Delete Form --}}
<form method="POST" id="f-{{ $model->id }}" action="{{ route('loan.delete', $model->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>
