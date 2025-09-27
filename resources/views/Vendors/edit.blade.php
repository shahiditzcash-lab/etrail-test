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
$name = !empty($results->name) ? $results->name : '';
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

$company_gst = !empty($results->company_gst) ? $results->company_gst : '';
$spoc_location = !empty($results->spoc_location) ? $results->spoc_location : '';
$spoc_name = !empty($results->spoc_name) ? $results->spoc_name : '';
$spoc_email = !empty($results->spoc_email) ? $results->spoc_email : '';
$spoc_mobile_number = !empty($results->spoc_mobile_number) ? $results->spoc_mobile_number : '';
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body wizard-content">
                    <h4 class="card-title">Vendor Info</h4>
                    <!--<p class="card-subtitle mb-3"> You can us the validation like what we did </p>-->
                    <form action="{{url('/admin/vendors/save')}}" method="post" id="save_form" enctype="multipart/form-data" class="validation-wizard wizard-circle">
                        @csrf
                        <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>
                        <!-- Step 1 -->
                        <h6>Vendor Info</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name : <span class="danger">*</span>
                                        </label>
                                        <input value="{{$name}}" type="text" id="name" name="name" class="form-control required" placeholder="Name" >
                                       <!--<input type="text" class="form-control required" id="wfirstName2" name="firstName" />-->
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="text" id="email" name="email" class="form-control required" placeholder="Email" value="{{$user_email}}" >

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
                                        <input type="text" id="password" name="password" class="form-control @if(empty($id)) required @endif" placeholder="Password" >
                                        <small class="form-control-feedback text-danger" id="error-password" >

                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">GST.No</label>
                                        <input type="text" id="gst_no" name="gst_no" class="form-control" placeholder="GST Number" value="{{$company_gst}}" >
                                        <small class="form-control-feedback text-danger" id="error-gst_no">
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" id="location" name="location" class="form-control" placeholder="Location" value="{{$spoc_location}}" >
                                        <small class="form-control-feedback text-danger" id="error-location">
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 has-success">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select required" name="gender" id="gender" >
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
                                            <option value="1" @if($status == 1) selected="selected" @endif>Active</option>
                                            <option value="2" @if($status == 2) selected="selected" @endif>In-Active</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea id="address" name="address" class="form-control" placeholder="Address" >{{$address}}</textarea>
                                        <small class="form-control-feedback text-danger" id="error-address">

                                        </small>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 2 -->
                        <h6>SPOC</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name : <span class="danger">*</span>
                                        </label>
                                        <input   type="text" id="spoc_name" name="spoc_name" class="form-control required" placeholder="Name" value="{{$spoc_name}}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="text" id="spoc_email" name="spoc_email" class="form-control required" placeholder="Email"   value="{{$spoc_email}}">

                                    </div>
                                </div>
                                <!--/span-->
                                <div class="col-md-4">
                                    <div class="mb-3 "> <!--has-danger-->
                                        <label class="form-label">Phone Number</label>
                                        <input    type="text" value="{{$spoc_mobile_number}}" id="spoc_mobile_number" name="spoc_mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" >

                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6>Verification Type</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12  mb-2">
                                    <h5>Education</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 1)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach


                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12  mb-2">
                                    <h5>Employement</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 2)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12  mb-2">
                                    <h5>Address</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 3)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12  mb-2">
                                    <h5>Criminal Record</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 4)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </section>
                        <!-- Step 4 -->
                        <h6>Step 4</h6>
                        <section>
                            <div class="row mt-3">
                                <div class="col-md-12  mb-2">
                                    <h5>Credit History</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 5)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12  mb-2">
                                    <h5>GDC</h5>
                                </div>
                                @foreach($VerificationType as $row)
                                @if($row->department == 6)
                                <div class="col-md-2 mb-1">
                                    <span>
                                        {{$row->type}}
                                    </span>
                                </div>
                                <div class="col-md-2 mb-1">
                                    <input type="hidden" value="{{$row->id}}" name="verification_type_id[]" id="verification_type" class="form-control form-control-sm"/>
                                    <input type="text" name="verification_type_price[]" id="verification_type" class="form-control form-control-sm number_allowed_only" value="{{$row->price}}"/>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </section>
                    </form>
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




<!-- solar icons -->
<script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

<!-- highlight.js (code view) -->
<script src="{{url('/')}}/assets/js/highlights/highlight.min.js"></script>
<script>
hljs.initHighlightingOnLoad();


document.querySelectorAll("pre.code-view > code").forEach((codeBlock) => {
    codeBlock.textContent = codeBlock.innerHTML;
});
</script>

<script src="{{url('/')}}/assets/libs/jquery-steps/build/jquery.steps.min.js"></script>
<script src="{{url('/')}}/assets/libs/jquery-validation/dist/jquery.validate.min.js"></script>
<!--<script src="{{url('/')}}/assets/js/forms/form-wizard.js"></script>-->


<script>
setTimeout(function () {
    $('.vendors_nav').addClass('active');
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
/*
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
 window.location.href = "{{url('/admin/vendors')}}";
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
 */
</script>
<script>
    //Basic Example
    $("#example-basic").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        autoFocus: true,
    });

// Basic Example with form
    var form = $("#example-form");
    form.validate({
        errorPlacement: function errorPlacement(error, element) {
            element.before(error);
        },
        rules: {
            confirm: {
                equalTo: "#password",
            },
        },
    });
    form.children("div").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        onStepChanging: function (event, currentIndex, newIndex) {
            form.validate().settings.ignore = ":disabled,:hidden";
            return form.valid();
        },
        onFinishing: function (event, currentIndex) {
            form.validate().settings.ignore = ":disabled";
            return form.valid();
        },
        onFinished: function (event, currentIndex) {
            alert("Submitted!");
        },
    });

// Advance Example

    var advanced_form = $("#example-advanced-form").show();

    advanced_form
            .steps({
                headerTag: "h3",
                bodyTag: "fieldset",
                transitionEffect: "slideLeft",
                onStepChanging: function (event, currentIndex, newIndex) {
                    // Allways allow previous action even if the current form is not valid!
                    if (currentIndex > newIndex) {
                        return true;
                    }
                    // Forbid next action on "Warning" step if the user is to young
                    if (newIndex === 3 && Number($("#age-2").val()) < 18) {
                        return false;
                    }
                    // Needed in some cases if the user went back (clean up)
                    if (currentIndex < newIndex) {
                        // To remove error styles
                        advanced_form.find(".body:eq(" + newIndex + ") label.error").remove();
                        advanced_form.find(".body:eq(" + newIndex + ") .error").removeClass("error");
                    }
                    advanced_form.validate().settings.ignore = ":disabled,:hidden";
                    return advanced_form.valid();
                },
                onStepChanged: function (event, currentIndex, priorIndex) {
                    // Used to skip the "Warning" step if the user is old enough.
                    if (currentIndex === 2 && Number($("#age-2").val()) >= 18) {
                        advanced_form.steps("next");
                    }
                    // Used to skip the "Warning" step if the user is old enough and wants to the previous step.
                    if (currentIndex === 2 && priorIndex === 3) {
                        advanced_form.steps("previous");
                    }
                },
                onFinishing: function (event, currentIndex) {
                    advanced_form.validate().settings.ignore = ":disabled";
                    return advanced_form.valid();
                },
                onFinished: function (event, currentIndex) {
                    alert("Submitted!");
                },
            })
            .validate({
                errorPlacement: function errorPlacement(error, element) {
                    element.before(error);
                },
                rules: {
                    confirm: {
                        equalTo: "#password-2",
                    },
                },
            });

// Dynamic Manipulation
    $("#example-manipulation").steps({
        headerTag: "h3",
        bodyTag: "section",
        enableAllSteps: true,
        enablePagination: false,
    });

//Vertical Steps

    $("#example-vertical").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slideLeft",
        stepsOrientation: "vertical",
    });

//Custom design form example
    $(".tab-wizard").steps({
        headerTag: "h6",
        bodyTag: "section",
        transitionEffect: "fade",
        titleTemplate: '<span class="step">#index#</span> #title#',
        labels: {
            finish: "Submit",
        },
        onFinished: function (event, currentIndex) {
           // alert(1)
            /*
             swal(
             "Form Submitted!",
             "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed."
             );
             */
        },
    });

    var form = $(".validation-wizard").show();

    $(".validation-wizard").steps({
        headerTag: "h6",
        bodyTag: "section",
        transitionEffect: "fade",
        titleTemplate: '<span class="step">#index#</span> #title#',
        labels: {
            finish: "Submit",
        },
        onStepChanging: function (event, currentIndex, newIndex) {
            return (
                    currentIndex > newIndex ||
                    (!(3 === newIndex && Number($("#age-2").val()) < 18) &&
                            (currentIndex < newIndex &&
                                    (form.find(".body:eq(" + newIndex + ") label.error").remove(),
                                            form.find(".body:eq(" + newIndex + ") .error").removeClass("error")),
                                    (form.validate().settings.ignore = ":disabled,:hidden"),
                                    form.valid()))
                    );
        },
        onFinishing: function (event, currentIndex) {
            return (form.validate().settings.ignore = ":disabled"), form.valid();
        },
        onFinished: function (event, currentIndex) {

            var formData = new FormData($('#save_form')[0]);

//            $('#submit_button').attr('disabled', true);
//            $('#submit_button').html(spinner());
            //Ajax functionality here
            $.ajax({
                url: $('#save_form').attr('action'),
                type: "post",
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function (data) {
                    console.log(data);
//                    $('#submit_button').attr('disabled', false);
//                    $('#submit_button').html("Save");

                    if (data.status == true) {
                        $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                        toastr.success("Record saved Successfully", "");
                        setTimeout(function () {
                            window.location.href = "{{url('/admin/vendors')}}";
                        }, 1000);
                    } else {
                        toastr.error(data.message, "");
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
                             toastr.error(value[0], "");
                            //$('#error-' + key).text(value[0]);
                        });


                    }

//                    $('#submit_button').html("Save");
//                    console.log(data);
//                    $('#submit_button').attr('disabled', false);

                }
            }); // ajax end

            /*    swal(
             "Form Submitted!",
             "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed lorem erat eleifend ex semper, lobortis purus sed."
             ); */
        },
    }),
            $(".validation-wizard").validate({
        ignore: "input[type=hidden]",
        errorClass: "text-danger",
        successClass: "text-success",
        highlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
        },
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        rules: {
            email: {
                email: !0,
            },
        },
    });
</script>

@endsection


