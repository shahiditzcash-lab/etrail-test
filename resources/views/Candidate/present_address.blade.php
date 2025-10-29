@extends('layouts.app')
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
<style>
    .redirect_url{
        cursor: pointer;
    }
</style>
@endsection

@section('content')


<?php
$country_id = !empty($results->pre_country_id) ? $results->pre_country_id : 0;

$state_id = !empty($results->pre_state_id) ? $results->pre_state_id : '';
$city_id = !empty($results->pre_city_id) ? $results->pre_city_id : '';
$postal_code = !empty($results->pre_postal_code) ? $results->pre_postal_code : '';

$parmanent_address = !empty($results->pre_parmanent_address) ? trim($results->pre_parmanent_address) : '';
$residence_from = !empty($results->pre_residence_from) ? $results->pre_residence_from : '';
$residence_to = !empty($results->pre_residence_to) ? $results->pre_residence_to : '';
$residence_till_date = !empty($results->pre_residence_till_date) ? 'checked' : '';
$police_station = !empty($results->pre_police_station) ? $results->pre_police_station : '';
$additional_landmark = !empty($results->pre_additional_landmark) ? $results->pre_additional_landmark : '';

$ownership_status = !empty($results->pre_ownership_status) ? $results->pre_ownership_status : '';
$description = !empty($results->pre_description) ? $results->pre_description : '';
$address_proof = !empty($results->pre_address_proof) ? url('/') . "/" . $results->pre_address_proof : '';
$address_proof_dispaly = "display:none;";
if ($address_proof) {
    $address_proof_dispaly = "";
}
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white">Present Address</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/present_address_save" method="post" id="save_form" enctype="multipart/form-data">
                        @csrf     <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Aadhar Card</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Present Address : Is your current address the same as your permanent address?</label> :
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="mb-3">
                                                <div class="form-check form-check-inline" >
                                                    <input class="form-check-input success"  id="is_present_address" name="is_present_address" type="checkbox">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12"></div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Country</label>
                                                <select class="select2 form-control" id="country_id" name="country_id" placeholder="Country" required="">
                                                    <option value="0">--Select Country--</option>
                                                    @foreach($country as $row)
                                                    <option value="{{$row->country_id}}" @if($country_id == $row->country_id) selected="selected" @endif>{{$row->country_name}}</option>
                                                    @endforeach
                                                </select>
                                                <small class="form-control-feedback text-danger error-reset" id="error-country_id" >

                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">State</label>
                                                <select class="select2 form-control" id="state_id" name="state_id"   required="">
                                                </select>
                                                <small class="form-control-feedback text-danger error-reset" id="error-state_id" >

                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <select class="select2 form-control"  id="city_id" name="city_id"   required="">
                                                </select>
                                                <small class="form-control-feedback text-danger error-reset" id="error-city_id" >

                                                </small>
                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Postal Code</label>
                                                <input value="{{$postal_code}}"  type="text" id="postal_code" name="postal_code" class="form-control number_allowed_only" placeholder="Postal Code" required="" maxlength="6">
                                                <small class="form-control-feedback text-danger error-reset" id="error-postal_code" >

                                                </small>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Parmanent Address<span class="text-danger">*</span></label>
                                                <textarea id="parmanent_address" name="parmanent_address" class="form-control required" placeholder="Paramanent Address" required="">{{$parmanent_address}}</textarea>
                                                <small class="text-danger">use only("/") Dont use any special character(\,@,$,%,^,') In Address</small>
                                            </div>
                                        </div>

                                         <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Residence From<span class="text-danger">*</span></label>
                                                <input value="{{$residence_from}}"  type="date" id="residence_from" name="residence_from" class="form-control required" placeholder="Residence From" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Residence To<span class="text-danger">*</span></label>
                                                <input  value="{{$residence_to}}" type="date" id="residence_to" name="residence_to" class="form-control required" placeholder="Resigence To" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Till Date</label><br/>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input success" id="till_date" name="till_date" type="checkbox" {{$residence_till_date}}/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Police Station<span class="text-danger">*</span></label>
                                                <input value="{{$police_station}}" type="text" id="police_station" name="police_station" class="form-control required" placeholder="Additional Landmark" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Additional Landmark<span class="text-danger">*</span></label>
                                                <input value="{{$additional_landmark}}" type="text" id="additional_landmark" name="additional_landmark" class="form-control required" placeholder="Additional Landmark" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Ownership Status<span class="text-danger">*</span></label>
                                                <select class="select2 form-control" id="ownership_status" name="ownership_status" placeholder="Ownership" >
                                                    <option value="0">--Select Ownership--</option>
                                                    <option value="Owned" @if($ownership_status == 'Owned') selected="selected" @endif>Owned</option>
                                                    <option value="Rental" @if($ownership_status == 'Rental') selected="selected" @endif>Rental</option>
                                                    <option value="Accommodate" @if($ownership_status == 'Accommodate') selected="selected" @endif>Accommodate</option>
                                                    <option value="Other" @if($ownership_status == 'Other') selected="selected" @endif>Other</option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Address Proof (jpg,png,jpeg, only)</label>
                                                <input type="file" id="address_proof" name="address_proof" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div>
                                                <label class="form-label">Preview Image</label><br/>
                                                <img id="AddressProofPreviewImage" src="{{$address_proof}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$address_proof_dispaly}};">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div id="error_message"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <div class="card-body border-top" style="float:right;">
                                        <button type="submit" class="btn btn-primary" id="submit_button" name="submit_button">
                                            Save
                                        </button>
                                        <!--                                        <a type="button" class="btn bg-danger-subtle text-danger ms-6"  >
                                                                                    Cancel
                                                                                </a>-->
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


@section('js')
<script src="{{url('/')}}/assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="{{url('/')}}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>

<!-- This Page JS -->
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.full.min.js"></script>
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/select2.init.js"></script>

<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
@endsection
@section('scripts')

<script>
setTimeout(function () {
    $('.present_address_nav').addClass('active');
}, 200);




$('#save_form').on('submit', (function (e) {
    e.preventDefault();



    var id = $('#edit_id').val();
    var formData = new FormData(this);
    $('#submit_button').attr('disabled', true);
    $('#submit_button').html(spinner());
    //Ajax functionality here
    $('.error-reset').text(''); // clear old errors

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



            if (data.status == false) {
                toast_error(data.message);
                return false;
            } else {
                toast_success(data.message);
                setTimeout(function () {
                    //window.location.href="{{url('/products')}}";
                }, 2000);
            }
        },
        error: function (xhr) {
            $('#submit_button').html("Save");

            $('#submit_button').attr('disabled', false);
            if (xhr.status === 400) {
                toast_error("Validation Error");


                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {

                    $('#error-' + key).html(value[0]);


                    //   toastr.error(value[0], "");
                });
            }
        }
    });
}));


$('#is_present_address').on('change', function () {
    var isChecked = $('#is_present_address').prop('checked');
    if (isChecked) {
        console.log("Checkbox is checked.");
    } else {
        console.log("Checkbox is not checked.");
    }
});
$('#address_proof').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#AddressProofPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});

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

</script>
@endsection
