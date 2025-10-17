<?php $is_error = 0; ?>

@if(count($results) >=1)
@foreach($results as $row)

<?php

$id = $row->id;

$class_color = '';
?>
@if($row->upload_status == 0)
<?php $class_color = 'badge bg-success-subtle text-success'; ?>
@endif
@if($row->upload_status == 1)
<?php $class_color = 'badge bg-danger-subtle text-danger'; ?>
<?php $is_error = 1 ; ?>
@endif
@if($row->upload_status == 2)
<?php $class_color = 'badge bg-warning-subtle text-warning'; ?>
<?php $is_error = 1 ; ?>

@endif
@if($row->upload_status == 3)
<?php $class_color = 'badge bg-warning-subtle text-warning'; ?>
<?php $is_error = 1 ; ?>
@endif
<tr >
    <td >
        <span class="{{$class_color}}">{{$row->candidate_title}} {{$row->candidate_name}}</span>
    </td>
    <td>
        <span class="{{$class_color}}">    {{$row->candidate_father_name}}</span></span>
    </td>
    <td><span class="{{$class_color}}">    {{$row->candidate_mobile_number}}</span></td>
    <td>
        <span class="{{$class_color}}">    {{$row->candidate_email}}</span>
    </td>
    <td></td>
    <td><span class="{{$class_color}}">    {{$row->designation}}</span></td>
    <td><span class="{{$class_color}}">    {{$row->department}}</span></td>
    <td><span class="{{$class_color}}">    {{$row->date_of_joining}}</span></td>
    <td><span class="{{$class_color}}">    {{$row->remark}}</span></td>

    <td>
        @if($row->upload_status == 0)
        <span class="badge bg-primary">Active</span>
        @endif
        @if($row->upload_status == 1)
        <span class="badge bg-danger-subtle text-danger">Error</span>
        @endif
        @if($row->upload_status == 2)
        <span class="badge bg-info-subtle text-info">Email Validation</span>
        @endif
        @if($row->upload_status == 3)
        <span class="badge bg-danger-subtle text-danger">Already Exits</span>
        @endif
    </td>
    <td>
        <div class="dropdown dropstart">
            <a href="javascript:void(0)" class="text-muted" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical fs-6"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                <li>
                    <a data-id="{{encrypt($id)}}" class="edit_candidate dropdown-item d-flex align-items-center gap-3" href="javascript:void(0)">
                        <i class="fs-4 ti ti-edit"></i>Edit
                    </a>
                </li>
                <li>
                    <a data-id="{{encrypt($id)}}" class="delete_candidate dropdown-item d-flex align-items-center gap-3" href="javascript:void(0)">
                        <i class="fs-4 ti ti-trash"></i>Delete
                    </a>
                </li>
            </ul>
        </div>
        <input type="hidden" name="is_error" class="is_error" value="{{$is_error}}">

    </td>
</tr>
@endforeach
@else
<tr>
    <td colspan="10">
<center><h6>There is no record found!</h6></center>
</td>
</tr>
@endif

