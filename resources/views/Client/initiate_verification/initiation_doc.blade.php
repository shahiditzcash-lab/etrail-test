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

            .highlight-card {
                border: 1px solid #3b82f6; /* blue highlight */
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
                transition: all 0.3s ease;
            }

            .body-wrapper {
                padding-top: calc(5px + 30px) !important;
            }
            /*            .select-box {
                border: 2px solid #e0e0e0;
                padding: 20px;
                border-radius: 12px;
                cursor: pointer;
                transition: 0.3s ease;
            }*/

            .select-box.active {
                border: 2px solid #007bff;
                background: #eef5ff;
                box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
                border-radius:1rem;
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
                            <h4 class="card-title">Initiation New Case</h4>
                            <p class="card-subtitle mb-3">Follow the steps to create a new background verification case.</p>

                            <form action="{{url('/client/initiate_verification/save_single_case_collect_document')}}" method="post" id="save_form" enctype="multipart/form-data" class="validation-wizard wizard-circle">
                                @csrf
                                <input type="hidden" name="initiate_verification" id="initiate_verification" value=""/>
                                <input type="hidden" name="initiate_type" id="initiate_type" value=""/>
                                <input type="hidden" name='pricing_plan_id' id='pricing_plan_id' value="" placeholder="pricing_plan_id"/>
                                <input type="hidden" name="single_case_with_upload_document" id="single_case_with_upload_document"  value="single_case_with_upload_document" />
                                <input type="hidden" name="pricing_type" id="pricing_type" value="{{$users->pricing_type}}"/>
                                <!-- Step 1 -->
                                <h6>Initiation Verification</h6>
                                <section>


                                    <div class=" ">
                                        <h3 class="card-title fw-semibold">Step 1: Initiation Verification</h3>
                                        <p class="card-subtitle mb-4">Choose Type of verification and how document will be collected.</p>
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12 mb-3">
                                                <h5>Initiation Type</h5>
                                            </div>
                                            <div class="col-md-6 col-lg-6 initiate_verification" data-name='single'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="6" r="4"/><path stroke-linecap="round" d="M21 10h-2m0 0h-2m2 0V8m0 2v2m-1.002 6q.002-.246.002-.5c0-2.485-3.582-4.5-8-4.5s-8 2.015-8 4.5S2 22 10 22c2.231 0 3.84-.157 5-.437"/></g></svg></center>

                                                        <center><p class="mt-2">Single Verification</p></center>

                                                        <center><p class="mt-1">Initiate a case for one candidate</p></center>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-6 initiate_verification" data-name='multiple'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="6" r="4"/><path stroke-linecap="round" d="M15 9a3 3 0 1 0 0-6M5.89 20.584C6.825 20.85 7.882 21 9 21c3.866 0 7-1.79 7-4s-3.134-4-7-4s-7 1.79-7 4c0 .345.077.68.22 1M18 14c1.754.385 3 1.359 3 2.5c0 1.03-1.014 1.923-2.5 2.37"/></g></svg></center>

                                                        <center><p class="mt-2">Multiple Verifications</p></center>

                                                        <center><p class="mt-1">Upload a file for bulk case initiation.</p></center>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                </section>
                                <h6>Initiation Case</h6>
                                <section>

                                    <div class=" ">
                                        <h3 class="card-title fw-semibold">Step 2: Initiation Case</h3>
                                        <p class="card-subtitle mb-4">Choose Type of verification and how document will be collected.</p>
                                        <div class="row single_inititate">
                                            <div class="col-md-12 col-lg-12 mb-3">
                                                <h5>Initiation Case</h5>
                                            </div>
                                            <div class="col-md-6 col-lg-6 initiate_type" data-id='0'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box active">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="6" r="4"/><path stroke-linecap="round" d="M21 10h-2m0 0h-2m2 0V8m0 2v2m-1.002 6q.002-.246.002-.5c0-2.485-3.582-4.5-8-4.5s-8 2.015-8 4.5S2 22 10 22c2.231 0 3.84-.157 5-.437"/></g></svg></center>

                                                        <center><p class="mt-2">Single Candidate Verifications</p></center>

                                                        <center><p class="mt-1">Collect Document Through Candidate</p></center>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-6 initiate_type" data-id='1'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M12 1.25a.75.75 0 0 1 .57.262l3 3.5a.75.75 0 1 1-1.14.976l-1.68-1.96V15a.75.75 0 0 1-1.5 0V4.027L9.57 5.988a.75.75 0 1 1-1.14-.976l3-3.5A.75.75 0 0 1 12 1.25M6.996 8.252a.75.75 0 0 1 .008 1.5c-1.093.006-1.868.034-2.457.142c-.566.105-.895.272-1.138.515c-.277.277-.457.666-.556 1.4c-.101.755-.103 1.756-.103 3.191v1c0 1.436.002 2.437.103 3.192c.099.734.28 1.122.556 1.4c.277.276.665.456 1.4.555c.754.102 1.756.103 3.191.103h8c1.435 0 2.436-.001 3.192-.103c.734-.099 1.122-.279 1.399-.556s.457-.665.556-1.399c.101-.755.103-1.756.103-3.192v-1c0-1.435-.002-2.436-.103-3.192c-.099-.733-.28-1.122-.556-1.399c-.244-.243-.572-.41-1.138-.515c-.589-.108-1.364-.136-2.457-.142a.75.75 0 1 1 .008-1.5c1.082.006 1.983.032 2.72.167c.758.14 1.403.405 1.928.93c.602.601.86 1.36.982 2.26c.116.866.116 1.969.116 3.336v1.11c0 1.368 0 2.47-.116 3.337c-.122.9-.38 1.658-.982 2.26s-1.36.86-2.26.982c-.867.116-1.97.116-3.337.116h-8.11c-1.367 0-2.47 0-3.337-.116c-.9-.121-1.658-.38-2.26-.982s-.86-1.36-.981-2.26c-.117-.867-.117-1.97-.117-3.337v-1.11c0-1.367 0-2.47.117-3.337c.12-.9.38-1.658.981-2.26c.525-.524 1.17-.79 1.928-.929c.737-.135 1.638-.161 2.72-.167" clip-rule="evenodd"/></svg></center>
                                                        <center><p class="mt-2">I will upload Documents with Single Candidate</p></center>
                                                        <center><p class="mt-1">upload the candidate's document file now.</p></center>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row multiple_initiate">

                                            <div class="col-md-6 col-lg-6 initiate_type" data-id='2'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="6" r="4"/><path stroke-linecap="round" d="M15 9a3 3 0 1 0 0-6M5.89 20.584C6.825 20.85 7.882 21 9 21c3.866 0 7-1.79 7-4s-3.134-4-7-4s-7 1.79-7 4c0 .345.077.68.22 1M18 14c1.754.385 3 1.359 3 2.5c0 1.03-1.014 1.923-2.5 2.37"/></g></svg></center>

                                                        <center><p class="mt-2">Multiple Candidate Verifications</p></center>

                                                        <center><p class="mt-1">Collect Document Through Candidate</p></center>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-6 initiate_type" data-id='3'>
                                                <div class="card rounded-3 card-hover">
                                                    <div class="card-body select-box">
                                                        <center><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><path d="m18.18 8.04l.463-.464a1.966 1.966 0 1 1 2.781 2.78l-.463.464M18.18 8.04s.058.984.927 1.853s1.854.927 1.854.927M18.18 8.04l-4.26 4.26c-.29.288-.434.433-.558.592q-.22.282-.374.606c-.087.182-.151.375-.28.762l-.413 1.24l-.134.401m8.8-5.081l-4.26 4.26c-.29.29-.434.434-.593.558q-.282.22-.606.374c-.182.087-.375.151-.762.28l-1.24.413l-.401.134m0 0l-.401.134a.53.53 0 0 1-.67-.67l.133-.402m.938.938l-.938-.938"/><path stroke-linecap="round" d="M8 13h2.5M8 9h6.5M8 17h1.5"/><path d="M3 10c0-3.771 0-5.657 1.172-6.828S7.229 2 11 2h2c3.771 0 5.657 0 6.828 1.172S21 6.229 21 10v4c0 3.771 0 5.657-1.172 6.828S16.771 22 13 22h-2c-3.771 0-5.657 0-6.828-1.172S3 17.771 3 14z" opacity="0.5"/></g></svg></center>

                                                        <center><p class="mt-2">Collect Document from candidate</p></center>
                                                        <center><p class="mt-1">We will send a link to the candidate.</p></center>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                </section>
                                <!-- Step 2 -->
                                <h6>Pricing Info</h6>
                                <section>
                                    <div class=" ">
                                        <h3 class="card-title fw-semibold">Step 3: Pricing Info</h3>
                                        <p class="card-subtitle mb-4">Choose Type of pricing type either Package or Check.</p>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mt-3">
                                                    @if($users->pricing_type == 1 ||   $users->pricing_type == 4)
                                                    <input type="radio" class="btn-check pricing_type" name="pricing_type" id="pricing_type_package" value="1" autocomplete="off"/>
                                                    <label class="btn btn-outline-primary " for="pricing_type_package">Package</label>
                                                    @endif
                                                    @if($users->pricing_type == 2  || $users->pricing_type == 4)
                                                    <input type="radio" class="btn-check pricing_type" name="pricing_type" id="pricing_type_check" value="2" autocomplete="off"/>
                                                    <label class="btn btn-outline-warning " for="pricing_type_check">Check</label>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3" id="pricing_type_div">
                                            @foreach($ClientPackagesSelected as $row)
                                            <?php
                                            $case_package_name = ucfirst($row->case_package_name);
                                            $id = $row->id;
                                            ?>
                                            <div class="col-sm-6 col-lg-4 choose_plan_{{$id}} " >
                                                <div class="card">
                                                    <div class="card-body highlight_{{$id}} box_choose_plan">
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
                                    </div>

                                </section>
                                <!-- Step 3 -->
                                <h6>Candidate Info</h6>
                                <section >
                                    <div id="load_candidate_form">

                                    </div>

                                </section>

                                <h6>Review & Submit</h6>
                                <section>
                                    <div class="row">
                                        <div class="row">
                                            <div class="col-md-6 ">
                                                <div class="card">
                                                    <div class="card-body">
                                                      <!--<span class="fw-bolder text-uppercase fs-2 d-block mb-7">Silver</span>-->
                                                        <div class="my-1">
                                                            <center>  <img src="{{url('/')}}/uploads/pricing/silver.png" alt="modernize-img" class="img-fluid" width="80" height="80"></center>
                                                        </div>
                                                        <h4 class="fw-bolder mb-1">Candidate
                                                            <a href="javascript:;" style="float: right;margin-right: 39px;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none"><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M10 21.995c-3.413-.03-5.295-.219-6.536-1.46C2 19.072 2 16.714 2 12s0-7.071 1.464-8.536C4.93 2 7.286 2 12 2s7.071 0 8.535 1.464c.974.974 1.3 2.343 1.41 4.536"/><path fill="currentColor" d="M2.5 7.25a.75.75 0 0 0 0 1.5zm19.5 0H2.5v1.5H22z"/><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M10.5 2.5L7 8m10-5.5L13.5 8"/><path stroke="currentColor" stroke-width="1.5" d="m18.562 13.935l.417-.417a1.77 1.77 0 1 1 2.503 2.503l-.417.417m-2.503-2.503s.052.887.834 1.669s1.669.834 1.669.834m-2.503-2.503l-3.835 3.835c-.26.26-.39.39-.5.533a3 3 0 0 0-.338.545c-.078.164-.136.338-.252.686l-.372 1.116l-.12.36m7.92-4.572l-3.835 3.835c-.26.26-.39.39-.533.5a3 3 0 0 1-.545.338c-.164.078-.338.136-.686.252l-1.116.372l-.36.12m0 0l-.362.12a.477.477 0 0 1-.604-.603l.12-.361m.845.844l-.844-.844"/></g></svg>
                                                            </a>
                                                        </h4>
                                                        <ul class="list-unstyled mt-2 candidate_preview">
                                                        </ul>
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
    $('.initiate_verification_nav').addClass('active');
}, 200);

$('body').on('click', '.initiate_verification', function () {
    type_name = $(this).attr('data-name');
    $('#initiate_verification').val(type_name)
    if (type_name == "single") {
        $('.single_inititate').show();
        $('.multiple_initiate').hide();
    }
    if (type_name == "multiple") {
        $('.single_inititate').hide();
        $('.multiple_initiate').show();
    }
});
$('body').on('click', '.sub_check', function () {
    id = $(this).attr('data-id');
    $(".sub_check_"+id).slideToggle("slow");
});




$(document).on('click', '.select-box', function () {
    $('.select-box').removeClass('active');
    $(this).addClass('active');
});
$(document).on('click', '.initiate_type', function () {
    id = $(this).attr('data-id');
    $('#initiate_type').val(id);

    if (id == 1 || id == 3) {
        $('#single_case_with_upload_document').val(1);
    } else {
        $('#single_case_with_upload_document').val(0);
    }


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/client/initiation_doc/candidate_form') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            case_type: id
        },
        dataType: "json",
        success: (data) => {
            console.log(data.html);

            $('#load_candidate_form').html(data.html);

        },
        error: function (data) {

        }
    });

});

//$(document).on('click', '.change_package', function () {
//    $('#step2').click();
//});
$(document).on('click', '.choose_plan', function () {

    var pricing_plan_id = $(this).attr('data-id');

    $('#pricing_plan_id').val(pricing_plan_id);

    var pricing_type = $("#pricing_type").val();

    if (pricing_type == 1 || pricing_type == 4) {
        pricing_html = $('.choose_plan_' + pricing_plan_id).html();
       // pricing_html += '<a class="btn btn-primary fw-bolder py-6 w-100 text-capitalize mt-3 change_package" >Change Package</a>';


        $('.plan_preview').html(pricing_html);
        $('.box_choose_plan').removeClass('highlight-card');
        $('.highlight_' + pricing_plan_id).addClass('highlight-card');
    }
    if (pricing_type == 2) {
        $('.plan_preview').html('');
    }

});


var selected_state_id = "{{$state_id}}";
var selected_city_id = "{{$city_id}}";
var pricing_type = $('#pricing_type').val();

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
    $('#pricing_plan_id').val('');

    console.log(selectedType);

    if (selectedType == 2) {
        $('#pricing_plan_id').removeAttr('required');
    }
    if (selectedType == 1) {
        $('#pricing_plan_id').attr('required');
    }
    load_check(selectedType);

});

if (pricing_type == 4) {
    load_check(1);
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


                    var initiate_verification = $('#initiate_verification').val();
                    var initiate_type = $('#initiate_type').val();
                    var pricing_type = $('#pricing_type').val();
                    console.log("----------- " + currentIndex + " " + newIndex + "  " + pricing_type);
                    if (newIndex == 1 ) {
                            if (!initiate_verification) {
                                toastr.error("Please select at least one Initiate Verification!", "");
                                return false;
                            }
                        }
                    if (newIndex == 2 ) {
                            if (!initiate_type) {
                                toastr.error("Please select at least one Initiate Case!", "");
                                return false;
                            }
                        }
                    if (currentIndex == 2 && newIndex != 1) {
                        if (pricing_type == 1 || pricing_type == 4) {
                            pricing_plan_id = $('#pricing_plan_id').val();
                            if (!pricing_plan_id) {
                                toastr.error("Please select at least one Plan!", "");
                                return false;
                            }

                        }
                    }
                    if (newIndex == 4) {
                        $('.choose_plan').hide();

                        if (initiate_type == 2 || initiate_type == 3) {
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

                        }

                    } else {
                        setTimeout(function () {
                            $('.choose_plan').show();
                        }, 1000);
                    }
                    console.log("Next : " + currentIndex + " " + newIndex)
                    if (currentIndex == 3) {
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





        </script>

        <script>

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

        </script>

        @endsection


