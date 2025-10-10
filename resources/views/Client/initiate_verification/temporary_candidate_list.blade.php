@if(count($results) >=1)
@foreach($results as $row)
<tr>
    <td>
        {{$row->candidate_title}} {{$row->candidate_name}}
    </td>
    <td>{{$row->candidate_father_name}}</td>
    <td>{{$row->candidate_mobile_number}}</td>
    <td>{{$row->candidate_email}}</td>
    <td></td>
    <td>{{$row->designation}}</td>
    <td>{{$row->department}}</td>
    <td>{{$row->date_of_joining}}</td>
    <td>{{$row->remark}}</td>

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
</tr>
@endforeach

@else
<tr>
    <td colspan="10">
        <center><h6>There is no record found!</h6></center>
    </td>
</tr>
@endif