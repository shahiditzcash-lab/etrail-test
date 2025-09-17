<?php $i = 1; ?>
@foreach($results as  $row)
<tr>
    <td>
        <span class="fs-4 fw-semibold mb-0"> {{$i++}}</span>
    </td>

    <td>
        <p class="mb-0 fw-normal  fs-4">{{$row->location_entry_name}}</p>
    </td>

    <td>
        @if($row->status == 1)
        <span class="badge bg-success-subtle text-success">Active</span>
        @else
        <span class="badge bg-danger-subtle text-danger">In-Active</span>
        @endif
    </td>
    <td>
        <h6 class="fs-4 fw-semibold mb-0">{{IndiaDateStandardFormat($row->created_at)}}</h6>
    </td>
    <td>
        <a href="javascript:;" class="btn btn-danger btn-sm delete_location_entry" data-id="{{encrypt_data($row->id)}}"><i class="ti ti-trash fs-5"></i></a>|
        <a href="javascript:;" class="btn btn-primary btn-sm edit_location_entry" data-id="{{encrypt_data($row->id)}}" data-name="{{$row->location_entry_name}}" data-status="{{$row->status}}"  data-bs-toggle="modal" data-bs-target="#LocationEntryModal" data-bs-whatever="@fat"><i class="ti ti-pencil fs-5"></i></a>
    </td>
</tr>
@endforeach

@if(empty($results))
<tr>
    <td colspan="5">
<center><h5>There is no record found!</h5></center>
    </td>
</tr>
@endif