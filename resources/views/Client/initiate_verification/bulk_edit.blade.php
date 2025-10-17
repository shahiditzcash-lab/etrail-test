@extends('layouts.app')

@section('content')
@section('css')
<link rel="stylesheet" href="{{url('/')}}/assets/libs/select2/dist/css/select2.min.css">

<link rel="stylesheet" href="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.css">

<!--<link rel="stylesheet" href="{{url('/')}}/assets/libs/dropzone/dist/min/dropzone.min.css">-->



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

    .highlight-card {
        border: 1px solid #3b82f6; /* blue highlight */
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        transition: all 0.3s ease;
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
                    <h4 class="card-title">Multiple Case Candidate Form</h4>
                    <!--<p class="card-subtitle mb-3"> You can us the validation like what we did </p>-->
                    <form action="{{url('/client/initiate_verification/save_multiple_case_collect_document')}}" method="post" id="save_form" enctype="multipart/form-data" class="validation-wizard wizard-circle">
                        @csrf
                        <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>

                        <input type='hidden' name='pricing_plan_id' id='pricing_plan_id' value="" required/>

                        <input type='hidden' name="multiple_case_with_upload_document" id="multiple_case_with_upload_document" value="{{$multiple_case_with_upload_document}}" />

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

                                            @if($users->pricing_type == 1 ||   $users->pricing_type == 4)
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
                            <div class="row mt-3" id="pricing_type_div">
                                @foreach($ClientPackagesSelected as $row)
                                <?php
                                $case_package_name = ucfirst($row->case_package_name);
                                $id = $row->id;
                                ?>
                                <div class="col-sm-6 col-lg-4 choose_plan_{{$id}} box_choose_plan" >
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
                                <div class="col-md-3 ">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Download Sample CSV:
                                        </label>
                                        <br/>
                                        <a href="{{url('/')}}/uploads/sample_file/candidate_upload_sample.csv" class="btn btn-sm btn-primary ">Download Sample CSV</a>


                                    </div>
                                </div>
                                <div class="col-md-4 ">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Upload Bulk Candidate CSV:
                                            <a  data-toggle="tooltip" id="customTooltip" data-placement="top" data-bs-original-title="" title="">
                                                <i class="fas fa-info-circle"></i>
                                            </a>
                                        </label>
                                        <input type="file" id="upload_bulk_candidate" name="upload_bulk_candidate" class="form-control"   accept=".csv" >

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
                                <div class="col-md-1 ">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Upload:
                                        </label>
                                        <a href="javascript:;" class="btn btn-sm btn-success" id="upload_button">Upload</a>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="card w-100">
                                        <div class="card-body p-4">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <h4 class="card-title fw-semibold">Candidate List</h4>
                                                    <p class="card-subtitle">Registered Candidate history</p>
                                                </div>
                                                <div class="dropdown">
                                                    <select class="form-control" name="candidate_status" id="candidate_status">
                                                        <option value="">--All--</option>
                                                        <option value="0">Active</option>
                                                        <option value="1">Error</option>
                                                        <option value="2">Validation Error</option>
                                                        <option value="3">Already Exits</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="card mt-4 mb-0 shadow-none">
                                                <div class="table-responsive" style="overflow-x: auto;
                                                     overflow-y: auto;">
                                                    <table class="table mb-0 align-middle text-nowrap" id="candidate_datatable">
                                                        <thead>
                                                            <tr>

                                                                <th>Name</th>
                                                                <th>Father Name</th>
                                                                <th>Mobile</th>
                                                                <th>Email</th>
                                                                <th>Client Ref</th>
                                                                <th>Designation</th>
                                                                <th>Department</th>
                                                                <th>Date Of Joining</th>
                                                                <th>Remark</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-dark " id="load_bulk_upload_candidate">


                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                @if($multiple_case_with_upload_document == 1)
                                <div class="col-md-4 ">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Document Upload :
                                        </label>
                                        <input type="file" id="document_upload" name="document_upload" class="form-control"  >

                                    </div>
                                </div>
                                @endif

                            </div>
                        </section>
                        <!-- Step 3 -->
                        <h6>Confirmation</h6>
                        <section>

                            <div class="row">
                                <div class="col-md-3">

                                </div>
                                <div class="col-md-6 plan_preview">
                                    <center><h4>After submittion form, Mail with register link will be send to your candidate email!</h4></center>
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

<div id="editCandidateModel" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <form action="{{url('/client/initiate_verification/save_candidate')}}" method="post" id="save_candidate_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="myModalLabel">
                        Edit Candidate
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" class="form-control" name="candidate_id" id="candidate_id">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Title</label>

                            <input type="text" class="form-control" name="candidate_title" id="candidate_title" placeholder="Title" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Name</label>
                            <input type="text" class="form-control" name="candidate_name" id="candidate_name" placeholder="Name" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Father Name</label>
                            <input type="text" class="form-control" name="candidate_father_name" id="candidate_father_name" placeholder="Father Name" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Mobile Number</label>
                            <input type="text" class="form-control" name="candidate_mobile_number" id="candidate_mobile_number" placeholder="Mobile Number" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Email</label>
                            <input type="text" class="form-control" name="candidate_email" id="candidate_email" placeholder="Email" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Reference</label>
                            <input type="text" class="form-control" name="client_reference" id="client_reference" placeholder="Reference" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Designation</label>
                            <input type="text" class="form-control" name="designation" id="designation" placeholder="Designation" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Department</label>
                            <input type="text" class="form-control" name="department" id="department" placeholder="Department" required="">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="validationDefault01">Date Of Joining</label>
                            <input type="date" class="form-control" name="date_of_joining" id="date_of_joining" placeholder="Date Of Joining" required="">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="validationDefault01">Remark</label>
                            <textarea class="form-control" name="remark" id="remark" placeholder="Remark"></textarea>
                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger  waves-effect" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-success " id="submit_button">
                        Save
                    </button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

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
<!--<script src="{{url('/')}}/assets/libs/dropzone/dist/min/dropzone.min.js"></script>-->



<script>
setTimeout(function () {
    $('.vendors_nav').addClass('active');
}, 200);

var pricing_type = "{{$users->pricing_type}}";

$('body').on('click', '.pricing_type', function () {
    let selectedType = $(this).val();
    $('#pricing_type').val(selectedType);

    console.log(selectedType);

    if (selectedType == 2) {
        load_check(selectedType);
    }

});
$('body').on('click', '#upload_button', function () {

    var document_name = $(this).attr('data-id');
    var locations = $('#locations').val();

    var formData = new FormData();
    formData.append("upload_bulk_candidate", $('#upload_bulk_candidate')[0].files[0]);
    formData.append('locations', locations);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type: 'POST',
        url: "{{url('/')}}" + '/client/initiate_verification/multiple_case_collect_document/upload_candidate_csv',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: (data) => {
            data = $.parseJSON(data);
            console.log(data);
            if (data.status == true) {
                toastr.success(data.message, "");
                getBulkTemporaryUploadUser();
            } else {
                toastr.error(data.message, "");
            }
        },
        error: function (data) {

        }
    });

});
$('body').on('change', '#candidate_status', function () {
    getBulkTemporaryUploadUser();
})

getBulkTemporaryUploadUser();
function getBulkTemporaryUploadUser() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/client/initiate_verification/multiple_case_collect_document/get_candidate_csv_record') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            candidate_status: $('#candidate_status option:selected').val()
        },
        dataType: "json",
        success: (data) => {
            $('#load_bulk_upload_candidate').html(data.html);
        },
        error: function (data) {

        }
    });
}

if (pricing_type == 2) {
    load_check(pricing_type);
}


function load_check(selectedType) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/client/initiate_verification/single_case_collect_document/check') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            selectedType: selectedType
        },
        dataType: "json",
        success: (data) => {
            $('#pricing_type_div').html(data.html);
        },
        error: function (data) {

        }
    });
}

$('body').on('click', '.edit_candidate', function () {
    id = $(this).attr('data-id');
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/client/initiate_verification/get_candidate_details') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            id: id
        },
        dataType: "json",
        success: (data) => {

            $('#editCandidateModel').modal('show');

            $('#candidate_id').val(data.data.edit_id);
            $('#candidate_title').val(data.data.candidate_title);
            $('#candidate_name').val(data.data.candidate_name);
            $('#candidate_father_name').val(data.data.candidate_father_name);
            $('#candidate_mobile_number').val(data.data.candidate_mobile_number);
            $('#candidate_email').val(data.data.candidate_email);
            $('#client_reference').val(data.data.client_reference);

            $('#designation').val(data.data.designation);
            $('#department').val(data.data.department);
            $('#date_of_joining').val(data.data.date_of_joining);
            $('#remark').val(data.data.remark);



        },
        error: function (data) {

        }
    });
});



$('#save_candidate_form').on('submit', (function (e) {
    e.preventDefault();


    var formData = new FormData($('#save_candidate_form')[0]);

    $('.form-control-feedback').text('');
    var id = $('#edit_id').val();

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
                getBulkTemporaryUploadUser();
                setTimeout(function () {
                    $('#editCandidateModel').modal('hide');
                }, 500);
            } else {
                toastr.error(data.message, "");
//                $('#error_message').html('<center><span class="text-danger">' + data.message + '</span></center>');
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


/*

 **/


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
                if (pricing_type == 1) {
                    pricing_plan_id = $('#pricing_plan_id').val();
                    if (!pricing_plan_id) {
                        toastr.error("Please select at least one Plan!", "");
                        return false;
                    }
                }
                if (pricing_type == 2) {
                    $('#pricing_plan_id').removeAttr('required');
                }
            }



            if (newIndex == 2) {
                $('.choose_plan').hide();

                var is_error = 0;
                $('.is_error').each(function () {
                    var individualValue = $(this).val();
                    if (individualValue == 1) {
                        is_error = 1;
                    }
                });
                if (is_error == 1) {
                    toastr.error("Please resolve all error in candidate list then after next!", "");
                    return false;
                }


            } else {
                setTimeout(function () {
                    $('.choose_plan').show();
                }, 1000);
            }
            console.log("Next : " + currentIndex + " " + newIndex)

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

            var $submitBtn = $('a[href="#finish"]'); // target the finish button

            // Disable button + show loader
            $submitBtn.prop('disabled', true).css({
                'pointer-events': 'none',
                'opacity': '0.6'
            }).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');

            $.ajax({
                url: $('#save_form').attr('action'),
                type: "post",
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function (data) {
                    console.log(data);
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
                        });
                    }
                },
                complete: function () {
                    // Re-enable button + reset label
                    $submitBtn.prop('disabled', false).css({
                        'pointer-events': 'auto',
                        'opacity': '1'
                    }).html('Submit');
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
        $('.box_choose_plan').removeClass('highlight-card');
        $('.choose_plan_' + pricing_plan_id).addClass('highlight-card');
    });

    $(document).ready(function () {
        $('#customTooltip').tooltip({
            html: true,
            title: `<div class="tooltip-content" style="background-color:white">
                    <p class="tooltip-title text-danger" >* Required Fields:</p>
                    <p>Sr. No, Candidate Title, Candidate Name, and Candidate Email are required.</p>
                    <p><span class="tooltip-invalid">Red:</span> Invalid data</p>
                    <p><span class="tooltip-duplicate">Orange:</span> Duplicate cases</p>
                </div>`
        });
    });


    $('body').on('click', '.delete_candidate', function () {
        var id = $(this).attr('data-id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.value) {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var action_url = "{{ url('/client/initiate_verification/delete_temporary_candidate') }}";
                $.ajax({
                    type: 'POST',
                    url: action_url,
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: (data) => {
                        toastr.success(data.message, "");
                        getBulkTemporaryUploadUser();
                    },
                    error: function (data) {

                    }
                });
            }
        });
    });

</script>



@endsection


