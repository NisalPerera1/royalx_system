<div class="tb-odr-btns d-none d-md-inline float-right">
    <ul class="nk-tb-actions gx-2">
        <li>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-bs-toggle="dropdown">
                    <em class="icon ni ni-more-h"></em>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <ul class="link-list-opt no-bdr">
                        <!-- Edit Button -->

                    <li>
                        <a href="{{ route('client.view', $model->id) }}">
                            <em class="icon ni ni-edit"></em>
                            <span>View</span>
                        </a>
                    </li>

                  <li>
                    <a href="{{ route('client.edit', $model->id) }}">
                        <em class="icon ni ni-edit"></em>
                        <span>Edit</span>
                    </a>
                </li>


                    
                    <li>
                        <a href="{{ route('clients.print-id', $model->id) }}" target="_blank">
                            <em class="icon ni ni-edit"></em>
                            <span>Print Client Id</span>
                        </a>
                    </li>


<li>
    <a href="{{ route('clients.summary', $model->id) }}" target="_blank">
        <em class="icon ni ni-file-text"></em>
        <span>CLient Mandate</span>
    </a>
</li>


                        <!-- Delete Button -->
                        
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
