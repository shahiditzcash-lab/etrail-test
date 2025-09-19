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
$username = !empty($results->username) ? $results->username : '';
$user_email = !empty($results->email) ? $results->email : '';
$user_mobile = !empty($results->mobile) ? $results->mobile : '';
$user_type = !empty($results->type) ? $results->user_type : '';
$user_type_array = !empty($results->user_type_array) ? $results->user_type_array : [];
$user_role = !empty($results->user_role) ? $results->user_role : '';
$gender = !empty($results->gender) ? $results->gender : '';

$address = !empty($results->address) ? $results->address : '';
$postal_code = !empty($results->pincode) ? $results->pincode : '';
$country_id = !empty($results->country_id) ? $results->country_id : '';
$state_id = !empty($results->state_id) ? $results->state_id : '';
$city_id = !empty($results->city_id) ? $results->city_id : '';
$status = !empty($results->status) ? $results->status : '';
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white">@if(!empty($id)) Edit @else Add @endif</h4>
                        </div>
                        <form action="{{url('/vendors/save')}}" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf
                            <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Person Info</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">User Name</label>
                                                <input value="{{$username}}" type="text" id="username" name="username" class="form-control" placeholder="User Name" >
                                                <small class="form-control-feedback text-danger" id="error-username" >

                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="text" id="email" name="email" class="form-control" placeholder="Email" value="{{$user_email}}" >
                                                <small class="form-control-feedback text-danger" id="error-email">

                                                </small>
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Phone Number</label>
                                                <input  value="{{$user_mobile}}" type="text" id="mobile_number" name="mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" >
                                                <small class="form-control-feedback text-danger" id="error-mobile_number" >

                                                </small>
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="text" id="password" name="password" class="form-control" placeholder="Password" >
                                                <small class="form-control-feedback text-danger" id="error-password" >

                                                </small>
                                            </div>
                                        </div>
<div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">GST.No</label>
                                                <input type="text" id="gst_no" name="gst_no" class="form-control" placeholder="GST Number" value="" >
                                                <small class="form-control-feedback text-danger" id="error-gst_no">
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Location</label>
                                                <input type="text" id="location" name="location" class="form-control" placeholder="Location" value="" >
                                                <small class="form-control-feedback text-danger" id="error-location">
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 has-success">
                                                <label class="form-label">Gender</label>
                                                <select class="form-select" name="gender" id="gender" >
                                                    <option value="0">--Select Gender--</option>
                                                    <option value="1" @if($gender == 1) selected="selected" @endif>Male</option>
                                                    <option value="2" @if($gender == 2) selected="selected" @endif>Female</option>
                                                </select>
                                                <small class="form-control-feedback text-danger" id="error-gender" >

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
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Company Address</label>
                                                <textarea id="company_address" name="company_address" class="form-control" placeholder="Company Address" >{{$address}}</textarea>
                                                <small class="form-control-feedback text-danger" id="error-company_address">

                                                </small>
                                            </div>
                                        </div>


<!--                                        <div class="col-md-12">
                                            <div id="error_message"></div>
                                        </div>-->
                                    </div>
                                </div>

                                <div class="form-actions">

                                    <div class="card-body border-top">
                                        <button type="submit" class="btn btn-primary" id='submit_button' name='submit_button'>
                                            Save
                                        </button>
                                        <a type="button" class="btn bg-danger-subtle text-danger ms-6" href="{{url('/')}}/users">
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
    $('.users_nav').addClass('active');
}, 200);

var selected_state_id = "{{$state_id}}";
var selected_city_id = "{{$city_id}}";

$('body').on('change', '#country_id', function () {
    load_state();
});
setTimeout(function () {
    load_state();
}, 1000);
function load_state() {
    country_id = $('#country_id').val();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/masters/getState') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            country_id: country_id,
            selected_state_id: selected_state_id
        },
        dataType: "json",
        success: (data) => {
            $('#state_id').html(data.html);
            load_city();
        },
        error: function (data) {

        }
    });
}
$('body').on('change', '#state_id', function () {
    load_city();
});
function load_city() {
    state_id = $('#state_id').val();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/masters/getCity') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            state_id: state_id,
            selected_city_id: selected_city_id
        },
        dataType: "json",
        success: (data) => {
            $('#city_id').html(data.html);
        },
        error: function (data) {

        }
    });
}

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

                toastr.success("Record saved Successfully", "");
                setTimeout(function () {
                    window.location.href = "{{url('/vendors')}}";
                }, 1000);
            } else {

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


