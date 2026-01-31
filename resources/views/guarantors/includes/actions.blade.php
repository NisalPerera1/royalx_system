<div class="tb-odr-btns d-none d-md-inline float-right">
    <ul class="nk-tb-actions gx-2">
        <li>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-bs-toggle="dropdown">
                    <em class="icon ni ni-more-h"></em>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <ul class="link-list-opt no-bdr">

                        <!-- Edit -->
                        <li>
                            <a href="{{ route('guarantor.edit', $model->id) }}">
                                <em class="icon ni ni-edit"></em>
                                <span>Edit</span>
                            </a>
                        </li>

                      

 <!-- Print Summary -->
                        <li>
                            <a href="{{ route('guarantor.view', $model->id) }}" target="_blank">
                                <em class="icon ni ni-file-text"></em>
                                <span>View</span>
                            </a>
                        </li>


                        <!-- Print Summary -->
                        <li>
                            <a href="{{ route('guarantor.summary', $model->id) }}" target="_blank">
                                <em class="icon ni ni-file-text"></em>
                                <span>Print Summary</span>
                            </a>
                        </li>

                      

                    </ul>
                </div>
            </div>
        </li>
    </ul>
</div>

<!-- Hidden Delete Form -->
<form action="" method="POST" id="f-{{ $model->id }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>
