<?php $i = 1; ?>
@foreach($results as $row)
<?php
$id = $row->id;
$encrypted_id = encrypt_data($id);
$filePath = public_path('uploads/' . $row->profile_image);
?>
<tr id="qtr_{{$i}}">
    <th hidden>{{$row->id}}</td>
    <td >
        <div class="ms-3">
            <h6 class="fs-4 fw-semibold mb-0">{{$row->user_role_name}}</h6>
        </div>
    </td>
    <td class="text-center">{{$row->created_at}}</td>
    <td class="text-center">
        @if($row->status == 1)
        <span class="badge bg-success-subtle text-success">Active</span>
        @endif
        @if($row->status == 0)
        <span class="badge bg-danger-subtle text-danger">In-Active</span>
        @endif
    </td>
    <td class="text-center">
        <a class="  btn btn-success btn-sm " href="{{url('/client/roles/edit?iq='.$encrypted_id)}}">
            Permission
        </a>
    </td>
    <td class="text-center">
        <div class="dropdown dropstart">
            <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical fs-6"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="">
                <li>
                    <a class="edit_record dropdown-item d-flex align-items-center gap-3 "
                       data-index="{{$i}}"
                       data-id="{{$encrypted_id}}"
                       data-name="{{$row->user_role_name}}"
                       data-status="{{$row->status}}"
                       href="javascript:void(0)"
                       >
                        <i class="fs-4 ti ti-edit"></i>Edit
                    </a>
                </li>
                <li>
                    <a class="  dropdown-item d-flex align-items-center gap-3 " href="{{url('/client/roles/edit?iq='.$encrypted_id)}}">
                        <i class="fs-4 ti ti-edit"></i>Set Permission
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-3 delete_record" data-index="{{$i}}" data-id="{{$encrypted_id}}" href="javascript:void(0)">
                        <i class="fs-4 ti ti-trash"></i>Delete
                    </a>
                </li>
            </ul>
        </div>
    </td>
</tr>
<?php
$i++;
;
?>
@endforeach