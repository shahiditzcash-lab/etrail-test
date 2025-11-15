<?php $i = 1; ?>
@foreach($results as $row)
<?php
$id = $row->id;
$encrypted_id = encrypt_data($id);
$filePath = public_path('uploads/' . $row->profile_image);
?>
<tr id="qtr_{{$i}}">
    <th hidden>{{$row->id}}</th>
    <th>{{$row->sr_no}}</th>
    <th>{{$row->employee_id}}</th>
    <th>{{$row->locations}}</th>
    <th>{{$row->username}}</th>
    <th>
        <div class="d-flex align-items-center">
            @if (file_exists($filePath) && !empty($row->profile_image))
            <img src="{{url('/')}}/uploads/{{$row->profile_image}}" class="rounded-circle" width="40" height="40">
            @else
            <img src="../assets/images/profile/user-3.jpg" class="rounded-circle" width="40" height="40">
            @endif
            <div class="ms-3">
                <h6 class="fs-4 fw-semibold mb-0">{{$row->name}}</h6>
                <h6 class="fs-4 fw-semibold mb-0"></h6>
                <span class="fw-normal">{{$row->email}}</span>
            </div>
        </div>
    </th>

    <th>{{$row->mobile}}</th>
    <th>
        @if($row->is_verify_email == 1)
        <span class="badge bg-success-subtle text-success">Yes</span>
        @endif
        @if($row->is_verify_email == 0)
        <span class="badge bg-danger-subtle text-danger">No</span>
        @endif
    </th>
    <th>

        @if($row->initiate_verification_type == 1)
        <span class="badge bg-success-subtle text-success">Single Case</span>
        @endif
        @if($row->initiate_verification_type == 2)
        <span class="badge bg-info-subtle text-info">Single Case Document</span>
        @endif
        @if($row->initiate_verification_type == 3)
        <span class="badge bg-info-subtle text-info">Multiple Document</span>
        @endif
        @if($row->initiate_verification_type == 4)
        <span class="badge bg-info-subtle text-info">Multiple Candidate</span>
        @endif
    </th>
    <th>{{IndiaDateStandardFormat($row->created_at)}}</th>

    <th>
        <div class="dropdown dropstart" hidden>
            <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical fs-6"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="">
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-3" href="{{url('/admin/clients/edit')}}?i={{$encrypted_id}}">
                        <i class="fs-4 ti ti-edit"></i>Edit
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-3 delete_record" data-index="{{$i}}" data-id="{{$encrypted_id}}" href="javascript:void(0)">
                        <i class="fs-4 ti ti-trash"></i>Delete
                    </a>
                </li>
            </ul>
        </div>
    </th>
</tr>
<?php $i++;
;
?>
@endforeach