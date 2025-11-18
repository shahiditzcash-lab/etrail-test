<div class="row">
    @foreach($permissionsMaster as $row)
    <?php
    $is_checked = '';
//if (in_array($row->id, $permissions)) {
//    $is_checked = 'checked';
//}
    ?>
    <div class="col-md-3">
        <div class="mb-3">
            <button type="button" class="btn btn-rounded btn-primary">
                {{$row->name}}
            </button>


        </div>
    </div>
    @endforeach

</div>