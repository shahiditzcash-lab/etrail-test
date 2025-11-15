@extends('layouts.app')

@section('content')
@section('css')
<link rel="stylesheet" href="{{url('/')}}/assets/libs/select2/dist/css/select2.min.css">

<link rel="stylesheet" href="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.css">
<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #888 transparent transparent transparent;
        border-style: solid;
        border-width: 5px 4px 0 4px;
        height: 0;
        left: 50%;
        margin-left: -4px;
        margin-top: 27px;
        position: absolute;
        top: 50%;
        width: 0;
    }
    .select2-selection__arrow{
        display: none;
    }
</style>

@endsection


<?php
$id = !empty($results->id) ? $results->id : '';
$name = !empty($results->user_role_name) ? $results->user_role_name : '';
$role_id = !empty($results->role_id) ? $results->role_id : '';
$status = !empty($results->status) ? $results->status : '';
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->

            <div class="card">
                <div class="card-header text-bg-primary">
                    <h4 class="text-white">@if(!empty($id)) Edit @else Add @endif Permissions</h4>
                </div>
                <form action="{{url('/client/roles/save_permission')}}" method="post" id="save_form" enctype="multipart/form-data">
                    @csrf
                    <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>
                    <div>
                        <div class="card-body">
                            <!--<h4 class="card-title">Person Info</h4>-->
                            <div class="row pt-3">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <input type="text" id="role_name" name="role_name" class="form-control"  tabindex="1" required="" value="{{$name}}">


                                        <small class="form-control-feedback text-danger" id="error-role_name" >

                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select id="status" name="status" class="select2 form-control" tabindex="1" >
                                            <option value="">--Select Status--</option>
                                            <option value="1" @if($status == 1) selected="selected" @endif>Active</option>
                                            <option value="2" @if($status == 2) selected="selected" @endif>In-Active</option>
                                        </select>
                                        <small class="form-control-feedback text-danger" id="error-status" >

                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <hr/>
                                    <div class="mb-3">
                                        <label class="form-label">Permissions</label>
                                        <div class="row mt-3">
                                            @foreach($permissionsMaster as $row)
                                            <?php
                                            $is_checked = '';
                                            if (in_array($row->id, $permissions)) {
                                                $is_checked = 'checked';
                                            }
                                            ?>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input success" id="permission" name="permissions[]" type="checkbox" value="{{$row->id}}" {{$is_checked}}>
                                                        <label class="form-check-label" for="success2-check3">{{$row->module_name}}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach


                                        </div>
                                    </div>
                                </div>



                                <div class="col-md-12">
                                    <div id="error_message"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">

                            <div class="card-body border-top">
                                <button type="submit" class="btn btn-primary" id='submit_button' name='submit_button'>
                                    Save
                                </button>
                                <a type="button" class="btn bg-danger-subtle text-danger ms-6" href="{{url('/client/roles')}}">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection

@section('popup_models')

@endsection

@section('scripts')

<script src="{{url('/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/assets/js/datatable/datatable-basic.init.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>


<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>

<!-- This Page JS -->
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.full.min.js"></script>
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/select2.init.js"></script>

<script>
setTimeout(function () {
    $('.settings_nav').addClass('active');
}, 200);


$('#save_form').on('submit', (function (e) {
    e.preventDefault();
    $('.form-control-feedback').text('');
    var id = $('#edit_id').val();
    var formData = new FormData(this);
    $('#submit_button').attr('disabled', true);
    $('#submit_button').html(spinner());
    //Ajax functionality here
    $.ajax({
        url: $(this).attr('action'),
        type: "post",
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function (data) {
            console.log(data);
            $('#submit_button').attr('disabled', false);
            $('#submit_button').html("Save");

            if (data.status == true) {
                $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                toastr.success("Record saved Successfully", "");
                setTimeout(function () {
                    window.location.href = "{{url('/client/roles')}}";
                }, 1000);
            } else {
                $('#error_message').html('<center><span class="text-danger">' + data.message + '</span></center>');
                return false;

            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                $('.error-text').text(''); // clear old errors
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    console.log(key)
                    $('#error-' + key).text(value[0]);
                });
            }

            $('#submit_button').html("Save");
            console.log(data);
            $('#submit_button').attr('disabled', false);

        }
    }); // ajax end
}));

</script>

@endsection


