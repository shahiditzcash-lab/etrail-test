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
$total = !empty($Results->price) ? (int) $Results->price : 0;
$are_you_fresher = !empty($CandidateInfo->are_you_fresher) ? (int) 1 : 0;
$currently_working_organization = !empty($CandidateInfo->currently_working_organization) ? (int) 1 : 0;



?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <!--                        <div class="card-header text-bg-primary" style="max-height: 52px;padding: 10px;">
                                                    <h4 class="text-white">Employment</h4>
                                                </div>-->
                        <form action="{{url('/')}}/candidate/employment_save" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Aadhar Card</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-2">
                                            <div >
                                                <label class="form-label" for="are_you_fresher"><h5>Are you fresher ?</h5></label> :
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div>
                                                <div class="form-check form-check-inline" >
                                                    <input class="form-check-input success"  id="are_you_fresher" name="are_you_fresher" type="checkbox" @if($are_you_fresher == 1 )  checked @endif>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <h5>
                                                <p>As per your employer You are required to fill last 2 employment.</p>
                                                <p>If you are having less than 1 employment than leave blank other employment detail form. To ensure a smooth background verification process, please fill out all fields in the form including both mandatory and optional ones.</p>

                                            </h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="row load_input_form" style="max-width: 100%;margin-left: 2px;<?php if($are_you_fresher == "1" ) {echo "display:none";}?>">
                                    <div class="col-md-12">
                                        <div class="row" style="max-width: 100%;margin-left: 6px;">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="are_you_fresher"><h5>Are you currently working in this organization ?</h5></label> :
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <div class="form-check form-check-inline" >
                                                        <input @if($currently_working_organization == 1 )  checked @endif class="form-check-input success"  id="currently_working_organization" name="currently_working_organization" type="checkbox">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <?php
                                        for ($start = 1; $start <= $total; $start++) {
                                            ?>

                                            <div class="card">
                                                <div class="card-header text-bg-primary" style="max-height: 52px;padding: 10px;">
                                                    <h4 class="text-white">Employment Check {{$start}}</h4>
                                                </div>

                                                <div class="card-body">
                                                    <!--<h4 class="card-title">Re</h4>-->
                                                    <div class="row pt-3">

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Company Name/Employer Name <span style="color:red">*</span></label>
                                                                <input type="text" class="form-control" id="company_name" placeholder="Company Name" name="company_name[]" value="" required="required">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Employment Address <span style="color:red">*</span></label>
                                                                <input  type="text" class="form-control" id="address" placeholder="Address" name="address[]" value="" required="required">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Job Title/Designation <span style="color:red">*</span></label>
                                                                <input id="designation" placeholder="Job Title/Designation" name="designation[]" type="text" class="form-control" value="" required="required">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Country <span style="color:red">*</span></label>
                                                                <select class="select2 form-control country_id" id="country_id_{{$start}}" data-id="{{$start}}" name="country_id[]" placeholder="Country" required="">
                                                                    <option value="0">--Select Country--</option>
                                                                    @foreach($country as $row)
                                                                    <option value="{{$row->country_id}}" @if($country_id == $row->country_id) selected="selected" @endif>{{$row->country_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <small class="form-control-feedback text-danger error-reset" id="error-country_id" >

                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">State <span style="color:red">*</span></label>
                                                                <select class="select2 form-control state_id" id="state_id_{{$start}}" data-id="{{$start}}" name="state_id[]"   required="">
                                                                </select>
                                                                <small class="form-control-feedback text-danger error-reset" id="error-state_id" >

                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">City <span style="color:red">*</span></label>
                                                                <select class="select2 form-control city_id"  id="city_id_{{$start}}" data-id="{{$start}}" name="city_id[]"   required="">
                                                                </select>
                                                                <small class="form-control-feedback text-danger error-reset" id="error-city_id" >

                                                                </small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Salary Currency <span style="color:red">*</span></label>
                                                                <select class="select2 form-control country_id" name="salary_currency[]" placeholder="Salary Currency" required="">
                                                                    <option value="0">--Select Salary Currency--</option>
                                                                    @foreach(SalaryCurrency() as $key=>$value)
                                                                    <option value="{{$key}}">{{$value}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div class="mb-3">
                                                                <label class="form-label">Employee Salary <span style="color:red">*</span></label>
                                                                <input id="emp_salary" placeholder="Employee Salary" name="emp_salary[]" type="text" class="form-control number_allowed_only" value="" required="required">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label class="form-label">UAN No <span style="color:red">*</span></label>
                                                                <input id="uan_no" placeholder="UAN No" name="uan_no[]" type="text" class="form-control" value="" required="required">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label class="form-label">Grade</label>
                                                                <input id="grade" placeholder="Grade" name="grade[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Joining Date</label>
                                                                <input id="joining_date" placeholder="Grade" name="joining_date[]" type="date" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Last Working Day</label>
                                                                <input id="resigning_date" placeholder="Last Working Day" name="resigning_date[]" type="date" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Reason Of Leaving</label>
                                                                <input id="reason_leaving" placeholder="Reason Of Leaving" name="reason_leaving[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Supervisor Name</label>
                                                                <input id="supervisor_name" placeholder="Supervisor Name" name="supervisor_name[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Supervisor Contact</label>
                                                                <input id="supervisor_contact" placeholder="Supervisor Contact" name="supervisor_contact[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Supervisor Email</label>
                                                                <input id="supervisor_email" placeholder="Supervisor Email" name="supervisor_email[]" type="email" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Hr Name</label>
                                                                <input id="hr_name" placeholder="HR Name" name="hr_name[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Hr Contact</label>
                                                                <input id="hr_contact" placeholder="HR Contact" name="hr_contact[]" type="text" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Hr Email</label>
                                                                <input id="hr_email" placeholder="HR Email" name="hr_email[]" type="email" class="form-control" >
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Upload Offer/Joining/Appointment Letter</label>
                                                                <input id="upload_offer_letter" name="upload_offer_letter[]" type="file" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Upload Experience/Relieving Letter/Service Certificate</label>
                                                                <input id="upload_experience_letter" name="upload_experience_letter[]" type="file" class="form-control" >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label">Upload Salary Slip</label>
                                                                <input id="upload_sallary_slip"   name="upload_sallary_slip[]" type="file" class="form-control" >
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>



                                            </div>



                                        <?php } ?>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <center>
                                    <div class="card-body border-top save_button_class" >

                                        @if($are_you_fresher == "1" )
                                        <a class="btn btn-primary" id="submit_fresher_button" name="submit_fresher_button">Save</a>
                                        @else
                                        <button type="submit" class="btn btn-primary" id="submit_button" name="submit_button">
                                            Save
                                        </button>
                                        @endif
                                    </div>
                                    </center>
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

<?php
for ($start = 1; $start <= $total; $start++) {
    ?>
    <script>
    $(document).ready(function () {
    var selected_state_id = "";
    var selected_city_id = "";

    $('body').on('change', '#country_id_<?php echo $start; ?>', function () {
        load_state();
    });
    setTimeout(function () {
        load_state();
    }, 1000);
    function load_state() {
        country_id = $('#country_id_<?php echo $start; ?>').val();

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
                $('#state_id_<?php echo $start; ?>').html(data.html);
                load_city();
            },
            error: function (data) {

            }
        });
    }
    $('body').on('change', '#state_id_<?php echo $start; ?>', function () {
        load_city();
    });
    function load_city() {
        state_id = $('#state_id_<?php echo $start; ?>').val();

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
                $('#city_id_<?php echo $start; ?>').html(data.html);
            },
            error: function (data) {

            }
        });
    }

    });
    </script>

<?php } ?>

<script>
    setTimeout(function () {
        $('employment_nav').addClass('active');
    }, 200);


    $('body').on('change', '#are_you_fresher', function () {
        if ($(this).is(':checked')) {
            $('.save_button_class').html('<a  class="btn btn-primary" id="submit_fresher_button" name="submit_fresher_button">Save</a>');

            $('.load_input_form').hide();
        } else {
            $('.save_button_class').html('<button type="submit" class="btn btn-primary" id="submit_button" name="submit_button">Save</button>');
            $('.load_input_form').show();
        }
    });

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
    $('body').on('click', '#submit_fresher_button', (function (e) {
        e.preventDefault();

        $('.error-reset').text(''); // clear old errors
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: "{{url('/candidate/employment_fresher_save')}}",
            type: "post",
            dataType: 'json',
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

            }
        });
    }));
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
</script>
@endsection
