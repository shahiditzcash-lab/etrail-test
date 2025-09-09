<option value="0">--Select City--</option>
@foreach($results as $row)
<?php
$id = $row->city_id;
$name = $row->city_name;
?>
<option value="{{$id}}"  @if($selected_city_id == $id) selected="selected" @endif>{{$name}}</option>
@endforeach