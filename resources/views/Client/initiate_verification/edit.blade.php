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
                    <form action="{{url('/client/initiate_verification/save_single_case_collect_document')}}" method="post" id="save_form" enctype="multipart/form-data" class="validation-wizard wizard-circle">
                        @csrf
                        <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>

                        <input type='hidden' name='pricing_plan_id' id='pricing_plan_id' value="" required/>

                        <!-- Step 1 -->
                        <h6>Pricing Info</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12">
                                    <div>

                                        <label class="form-label" for="name">Pricing Type <span class="text-danger">*</span>
                                        </label>
                                        <div class="mt-3">
                                            <input type="hidden" name="pricing_type" id="pricing_type" value="{{$users->pricing_type}}">

                                            @if($users->pricing_type == 1 || $users->pricing_type == 2 || $users->pricing_type == 4)
                                            <input type="radio" class="btn-check pricing_type" name="pricing_type" id="pricing_type_package" value="1" autocomplete="off">
                                            <label class="btn btn-outline-primary " for="pricing_type_package">Package</label>
                                            @endif
                                            @if($users->pricing_type == 2  || $users->pricing_type == 4)
                                            <input type="radio" class="btn-check pricing_type" name="pricing_type" id="pricing_type_check" value="2" autocomplete="off">
                                            <label class="btn btn-outline-warning " for="pricing_type_check">Check</label>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                @foreach($ClientPackagesSelected as $row)
                                <?php
                                $case_package_name = ucfirst($row->case_package_name);
                                $id = $row->id;
                                ?>
                                <div class="col-sm-6 col-lg-4 choose_plan_{{$id}}">
                                    <div class="card">
                                        <div class="card-body">
                                          <!--<span class="fw-bolder text-uppercase fs-2 d-block mb-7">Silver</span>-->
                                            <div class="my-1">
                                                <center>  <img src="{{url('/')}}/uploads/pricing/silver.png" alt="modernize-img" class="img-fluid" width="80" height="80"></center>
                                            </div>
                                            <h4 class="fw-bolder mb-1">{{$case_package_name}}</h4>
                                            <ul class="list-unstyled mt-2">
                                                @if(!empty($row->access))
                                                @foreach($row->access as $row)
                                                <li class="d-flex align-items-center gap-2 py-2">
                                                    <i class="ti ti-check text-primary fs-4"></i>
                                                    <span class="text-dark">{{$row->case_check_name}}</span>
                                                </li>
                                                @endforeach
                                                @endif
                                            </ul>

                                            <a class="btn btn-primary fw-bolder py-6 w-100 text-capitalize mt-3 choose_plan" data-id="{{$id}}">Choose {{$case_package_name}}</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                            </div>


                        </section>
                        <!-- Step 2 -->
                        <h6>Basic Details</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">User Title : <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" name="candidate_title" id="candidate_title" >
                                            <option value="Mr.">Mr.</option>
                                            <option value="Mrs.">Mrs.</option>
                                            <option value="Miss.">Miss.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Candidate Name <span class="text-danger">*</span></label>
                                        <input type="text" id="candidate_name" name="candidate_name" class="form-control required" placeholder="Candidate Name" required>
                                    </div>
                                </div>
                                <!--/span-->
                                <div class="col-md-4">
                                    <div class="mb-3 "> <!--has-danger-->
                                        <label class="form-label">Candidate Mobile <span class="text-danger">*</span></label>
                                        <input type="text" id="candidate_mobile_number" name="candidate_mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" required>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3 "> <!--has-danger-->
                                        <label class="form-label">Candidate Email <span class="text-danger">*</span></label>
                                        <input type="email" id="candidate_email" name="candidate_email" class="form-control" placeholder="Ex:xyz@xy.com" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Location : <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" name="locations" id="locations" required>
                                            <option value="">--Select Location</option>
                                            @foreach($ClientLocation as $row)
                                            <option value="{{$row->id}}">{{$row->location_name}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Date Of Joining :
                                        </label>
                                        <input type="date" id="date_of_joining" name="date_of_joining" class="form-control"  >

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">EmployeeId / RefId :
                                        </label>
                                        <input type="text" id="employee_id" name="employee_id" class="form-control" >

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Department :
                                        </label>
                                        <input type="text" id="department" name="department" class="form-control" >

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Designation :
                                        </label>
                                        <input type="text" id="designation" name="designation" class="form-control" >

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Remark :
                                        </label>
                                        <input type="text" id="remark" name="remark" class="form-control" >
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6>Confirmation</h6>
                        <section>
                            <div class="row">
                                <div class="col-md-12  mb-2">
                                    <h5>Education</h5>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <div class="card">
                                            <div class="card-body">
                                              <!--<span class="fw-bolder text-uppercase fs-2 d-block mb-7">Silver</span>-->
                                                <div class="my-1">
                                                    <center>  <img src="{{url('/')}}/uploads/pricing/silver.png" alt="modernize-img" class="img-fluid" width="80" height="80"></center>
                                                </div>
                                                <h4 class="fw-bolder mb-1">Candidate</h4>
                                                <ul class="list-unstyled mt-2 candidate_preview" >
                                                    <!--                                                    <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Name : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Mobile : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Email : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Department : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Designation : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Remark : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Employee Id : <span class="text-dark">Driving License</span>
                                                                                                        </li>
                                                                                                        <li class="d-flex align-items-center gap-2 py-2">
                                                                                                            Locaion : <span class="text-dark">Driving License</span>
                                                                                                        </li>-->
                                                </ul>

                                                <a class="btn btn-primary fw-bolder py-6 w-100 text-capitalize mt-3 choose_plan" data-id="15">Choose Oasis Package</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 plan_preview">

                                    </div>
                                </div>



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

$('body').on('click', '.pricing_type', function () {
    let selectedType = $(this).val();
    $('#pricing_type').val(selectedType);


});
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

            if (currentIndex == 0) {
                pricing_plan_id = $('#pricing_plan_id').val();
                if (!pricing_plan_id) {
                    toastr.error("Please select at least one Plan!", "");
                    return false;
                }
            }
            console.log(currentIndex)
            if (currentIndex == 1) {
                candidate_title = $('#candidate_title').val();
                candidate_name = $('#candidate_name').val();
                candidate_mobile_number = $('#candidate_mobile_number').val();
                candidate_email = $('#candidate_email').val();
                locations = $('#locations option:selected').text();
                date_of_joining = $('#date_of_joining').val();
                department = $('#department').val();
                designation = $('#designation').val();
                remark = $('#remark').val();
                employee_id = $('#employee_id').val();

                var candidate_preview = '';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Name : <span class="text-dark">' + candidate_title + " " + candidate_name + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Mobile : <span class="text-dark">' + candidate_mobile_number + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Email : <span class="text-dark">' + candidate_email + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Date Of Joining : <span class="text-dark">' + date_of_joining + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Department : <span class="text-dark">' + department + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Designation : <span class="text-dark">' + designation + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Remark : <span class="text-dark">' + remark + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">Employee Id : <span class="text-dark">' + employee_id + '</span></li>';
                candidate_preview += '<li class="d-flex align-items-center gap-2 py-2">locations : <span class="text-dark">' + locations + '</span></li>';
                $('.candidate_preview').html(candidate_preview);


            }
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
                            window.location.href = "{{url('/client/initiate_verification')}}";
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
            }
        }
    });


    $('body').on('click', '.choose_plan', function () {
        var pricing_plan_id = $(this).attr('data-id');
        $('#pricing_plan_id').val(pricing_plan_id);

        pricing_html = $('.choose_plan_' + pricing_plan_id).html();

        $('.plan_preview').html(pricing_html);

    });


</script>

@endsection


