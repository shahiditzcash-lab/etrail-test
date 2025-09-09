<option value="0">--Select State--</option>
@foreach($results as $row)
<?php
$state_id = $row->state_id;
$state_name = $row->state_name;
?>
<option value="{{$state_id}}"  @if($selected_state_id == $state_id) selected="selected" @endif>{{$state_name}}</option>
@endforeach