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

    .select2-container {
        z-index: 9999 !important; /* Ensure dropdown is above modal */
    }

    .select2-dropdown {
        z-index: 99999 !important; /* Higher than modal */
    }
</style>

@endsection

<?php
$id = !empty($results->id) ? $results->id : '';
$name = !empty($results->name) ? $results->name : '';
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

$client_id = !empty($results->client_id) ? $results->client_id : '';
$company_user_name = !empty($results->company_user_name) ? $results->company_user_name : '';
$company_website = !empty($results->company_website) ? $results->company_website : '';
$company_name = !empty($results->company_name) ? $results->company_name : '';
$Tat = !empty($results->Tat) ? $results->Tat : '';
$company_legal_identity = !empty($results->company_legal_identity) ? $results->company_legal_identity : '';
$company_logo = !empty($results->company_logo) ? $results->company_logo : '';
$industry = !empty($results->industry) ? $results->industry : '';
$client_code = !empty($results->client_code) ? $results->client_code : '';
$company_certificate = !empty($results->company_certificate) ? $results->company_certificate : '';

$pricing_type = !empty($results->pricing_type) ? $results->pricing_type : '';
$mode_of_verification = !empty($results->mode_of_verification) ? $results->mode_of_verification : '';
$spoc_name = !empty($results->spoc_name) ? $results->spoc_name : '';
$spoc_designation = !empty($results->spoc_designation) ? $results->spoc_designation : '';
$spoc_mobile_number = !empty($results->spoc_mobile_number) ? $results->spoc_mobile_number : '';
$spoc_email = !empty($results->spoc_email) ? $results->spoc_email : '';
$spoc_location = !empty($results->spoc_location) ? $results->spoc_location : '';

$cin = !empty($results->cin) ? $results->cin : '';
$company_gst_upload = !empty($results->company_gst_upload) ? $results->company_gst_upload : '';
$company_gst = !empty($results->company_gst) ? $results->company_gst : '';
$contract_start_date = !empty($results->contract_start_date) ? $results->contract_start_date : '';
$contract_end_date = !empty($results->contract_end_date) ? $results->contract_end_date : '';
$contract_duration = !empty($results->contract_duration) ? $results->contract_duration : '';
$billing_country_id = !empty($results->billing_country) ? $results->billing_country : '';
$billing_state_id = !empty($results->billing_state) ? $results->billing_state : '';
$billing_city_id = !empty($results->billing_city) ? $results->billing_city : '';
$billing_pincode = !empty($results->billing_pincode) ? $results->billing_pincode : '';
$company_billing_address = !empty($results->company_billing_address) ? $results->company_billing_address : '';

$accountant_name = !empty($results->accountant_name) ? $results->accountant_name : '';
$accountant_mobile_number = !empty($results->accountant_mobile_number) ? $results->accountant_mobile_number : '';
$accountant_email_id = !empty($results->accountant_email_id) ? $results->accountant_email_id : '';
$accountant_designation = !empty($results->accountant_designation) ? $results->accountant_designation : '';
$hr_name = !empty($results->hr_name) ? $results->hr_name : '';
$hr_mobile = !empty($results->hr_mobile) ? $results->hr_mobile : '';

$hr_email = !empty($results->hr_email) ? $results->hr_email : '';
$hr_designation = !empty($results->hr_designation) ? $results->hr_designation : '';

$chro_hr_name = !empty($results->chro_hr_name) ? $results->chro_hr_name : '';
$chro_hr_mobile = !empty($results->chro_hr_mobile) ? $results->chro_hr_mobile : '';
$chro_hr_email = !empty($results->chro_hr_email) ? $results->chro_hr_email : '';
$chro_hr_designation = !empty($results->chro_hr_designation) ? $results->chro_hr_designation : '';
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <!--                        <div class="card-header text-bg-primary">
                                                    <h4 class="text-white">@if(!empty($id)) Edit @else Add @endif</h4>
                                                </div>-->

                        <div>
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link d-flex active" data-bs-toggle="tab" href="#client_info" role="tab">
                                        <span><i class="ti ti-user fs-4"></i>
                                        </span>
                                        <span class="d-none d-md-block ms-2">Client Info</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link d-flex @if(empty($id)) disabled @endif" data-bs-toggle="tab" href="#locations_info" role="tab" >
                                        <span><i class="ti ti-location fs-4"></i>
                                        </span>
                                        <span class="d-none d-md-block ms-2">Location</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex @if(empty($id)) disabled @endif" data-bs-toggle="tab" href="#location_entry_info" role="tab" >
                                        <span><i class="ti ti-location fs-4"></i>
                                        </span>
                                        <span class="d-none d-md-block ms-2">Location Entry</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link d-flex @if(empty($id)) disabled @endif" data-bs-toggle="tab" href="#sub_clients_entry_info" role="tab" >
                                        <span><i class="ti ti-location fs-4"></i>
                                        </span>
                                        <span class="d-none d-md-block ms-2">Sub Clients</span>
                                    </a>
                                </li>

                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="client_info" role="tabpanel">
                                    <form action="{{url('/admin/clients/save')}}" method="post" id="save_form" enctype="multipart/form-data">
                                        @csrf
                                        <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>
                                        <div>
                                            <div class="card-body">

                                                <h4 class="card-title badge text-bg-primary">Client Basic Info</h4>
                                                <div class="row pt-3">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company User Name <span class="text-danger">*</span></label>
                                                            <input value="{{$username}}" type="text" id="username" name="username" class="form-control" placeholder="User Name" >
                                                            <small class="form-control-feedback text-danger" id="error-username" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                                            <input value="{{$name}}" type="text" id="company_name" name="company_name" class="form-control" placeholder="Company Name" >
                                                            <small class="form-control-feedback text-danger" id="error-name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Client Code</label>
                                                            <input  value="{{$client_id}}" type="text" id="client_code" name="client_code" class="form-control" placeholder="Client Code" >
                                                            <small class="form-control-feedback text-danger" id="error-client_code" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Website</label>
                                                            <input value="{{$company_website}}" type="text" id="company_website" name="company_website" class="form-control" placeholder="Company Website" >
                                                            <small class="form-control-feedback text-danger" id="error-name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <!--/span-->
                                                    <div class="col-md-4">
                                                        <div class="mb-3 "> <!--has-danger-->
                                                            <label class="form-label">Phone Number</label>
                                                            <input  value="{{$user_mobile}}" type="text" id="mobile_number" name="mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX">
                                                            <small class="form-control-feedback text-danger" id="error-mobile_number" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Legal Identity</label>
                                                            <select class="form-select select2" id="company_legal_identity" name="company_legal_identity" >
                                                                <option value="0">--Select Company Legal Identity--</option>
                                                                @foreach(LegalIdentity() as $key=>$value)
                                                                <option value="{{$key}}" @if($company_legal_identity == $key) selected="selected" @endif>{{$value}}</option>
                                                                @endforeach
                                                            </select>

                                                            <small class="form-control-feedback text-danger" id="error-company_legal_identity" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Client Industry</label>
                                                            <select class="form-select select2" id="client_industry" name="client_industry" >
                                                                <option value="0">--Select Client Industry--</option>
                                                                @foreach(ClientIndustry() as $key=>$value)
                                                                <option value="{{$key}}" @if($industry == $key) selected="selected" @endif>{{$value}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-client_industry" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Certificate</label>
                                                            <input  class="form-control" type="file" name="company_certificate" id="company_certificate" accept="image/png, image/gif, image/jpeg" >
                                                            <small class="form-control-feedback text-danger" id="error-company_certificate" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">TAT(In Working Days)</label>
                                                            <input value="{{$Tat}}" type="text" id="tat" name="tat" class="form-control number_allowed_only" placeholder="Ex:XXXX" >
                                                            <small class="form-control-feedback text-danger" id="error-tat" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Pricing Type</label>
                                                            <select class="form-select select2" id="pricing_type" name="pricing_type" >
                                                                <option value="0">--Select Pricing Type--</option>
                                                                @foreach(PricingType() as $key=>$value)
                                                                <option value="{{$key}}"  @if($pricing_type == $key) selected="selected" @endif>{{$value}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-pricing_type" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4" id="packages_div">
                                                        <div class="mb-3">
                                                            <label for="message-text" class="mb-2">Packages:</label>
                                                            <select name="case_packages_id[]" id="case_packages_ids" class="select2-with-border form-control"
                                                                    data-border-color="info" data-border-variation="accent-2" data-text-color="white" multiple="multiple">
                                                                @foreach($CasePackage as $row)

                                                                <?php
                                                                $selected = "";
                                                                if (in_array($row->id, $ClientPackagesSelected)) {
                                                                    $selected = "selected='selected'";
                                                                }
                                                                ?>
                                                                <option value="{{$row->id}}" {{$selected}}>{{$row->case_package_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8 check_div">

                                                        <div class="mb-3">

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <label for="message-text" class="mb-2">Check :</label>
                                                                    <select name="case_check_id" id="case_check_id" class="select2-with-border form-control"
                                                                            data-border-color="info" data-border-variation="accent-2" data-text-color="white">
                                                                        <option value="">--Select Price--</option>
                                                                        @foreach($CaseCheckMasters as $row)
                                                                        <option value="{{$row->id}}">{{$row->case_check_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label for="message-text" class="mb-2">Price : </label>
                                                                    <input type="text" class="form-control number_allowed_only" id="case_check_price" name="case_check_price">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label for="message-text" class="mb-2">Action</label>
                                                                    <br/>
                                                                    <a href="javascript:;" id="add_check" class="btn btn-primary btn-sm" >Add Check</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mt-3 check_div">

                                                        <div class="mb-3">
                                                            <label for="message-text" class="mb-2" style="margin-bottom: .5rem;font-weight: 600;color: #2a3547;">Check List:</label>
                                                            <div class="row mt-2" id="load_checks">

                                                                @foreach($ClientChecksSelected as $row)
                                                                <div class="col-md-2 mb-3 remove_{{$row->id}} ">
                                                                    {{$row->case_check_name}}
                                                                </div>
                                                                <div class="col-md-1  remove_{{$row->id}}">{{$row->prices}}</div>
                                                                <div class="col-md-1  remove_{{$row->id}} ">
                                                                    <a href="javascript:;" class="btn btn-primary btn-sm remove_check" data-id="{{$row->id}}">Remove</a>
                                                                    <input type="hidden" name="case_check_ids[]" value="{{$row->id}}">
                                                                    <input type="hidden" name="prices[]" value="{{$row->prices}}">
                                                                </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <hr/>
                                                    </div>


                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mode of Verification</label>
                                                            <select class="form-select" id="mode_verification" name="mode_verification" >
                                                                <option value="0">--Select Mode of Verification--</option>
                                                                @foreach(ModeVerification() as $key=>$value)
                                                                <option value="{{$key}}" @if($mode_of_verification == $key) selected="selected" @endif>{{$value}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-mode_verification" >

                                                            </small>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Logo</label>
                                                            <input class="form-control" type="file" name="company_logo" id="company_logo" accept="image/png, image/gif, image/jpeg" >
                                                            <small class="form-control-feedback text-danger" id="error-company_logo" >

                                                            </small>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Country</label>
                                                            <select class="select2 form-control" id="country_id" name="country_id" placeholder="Country" >
                                                                <option value="0">--Select Country--</option>
                                                                @foreach($country as $row)
                                                                <option value="{{$row->country_id}}" @if($country_id == $row->country_id) selected="selected" @endif>{{$row->country_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-country_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">State</label>
                                                            <select class="select2 form-control" id="state_id" name="state_id"   >
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-state_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">City</label>
                                                            <select class="select2 form-control"  id="city_id" name="city_id"   >
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-city_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Postal Code</label>
                                                            <input value="{{$postal_code}}" type="text" id="postal_code" name="postal_code" class="form-control number_allowed_only" placeholder="Postal Code" >
                                                            <small class="form-control-feedback text-danger" id="error-postal_code" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status <span class="text-danger">*</span></label>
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

                                                </div>
                                                <hr/>
                                                <h4 class="card-title badge text-bg-primary">Spoc Info</h4>

                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Name <span class="text-danger">*</span></label>
                                                            <input value="{{$spoc_name}}" type="text" id="spoc_name" name="spoc_name" class="form-control" placeholder="Spoc Name" >
                                                            <small class="form-control-feedback text-danger" id="error-spoc_name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Number <span class="text-danger">*</span></label>
                                                            <input value="{{$spoc_mobile_number}}" type="text" id="spoc_number" name="spoc_number" class="form-control number_allowed_only" placeholder="Spoc Number" >
                                                            <small class="form-control-feedback text-danger" id="error-spoc_number" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Designation</label>
                                                            <input value="{{$spoc_designation}}"  type="text" id="spoc_designation" name="spoc_designation" class="form-control" placeholder="Spoc Designation" >
                                                            <small class="form-control-feedback text-danger" id="error-spoc_designation" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Location <span class="text-danger">*</span></label>
                                                            <input value="{{$spoc_location}}"  type="text" id="spoc_location" name="spoc_location" class="form-control" placeholder="Spoc Location" >
                                                            <small class="form-control-feedback text-danger" id="error-spoc_location" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                                            <input  value="{{$spoc_email}}" type="text" id="email" name="email" class="form-control" placeholder="Email" value="{{$user_email}}" >
                                                            <small class="form-control-feedback text-danger" id="error-email">

                                                            </small>
                                                        </div>
                                                    </div>

                                                    <!--/span-->
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Password <span class="text-danger">*</span></label>
                                                            <input   type="text" id="password" name="password" class="form-control" placeholder="Password" >
                                                            <small class="form-control-feedback text-danger" id="error-password" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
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
                                                </div>
                                                <hr/>
                                                <h4 class="card-title badge text-bg-primary">Client Billing Info</h4>

                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">CIN</label>
                                                            <input value="{{$cin}}" type="text" id="cin" name="cin" class="form-control" placeholder="CIN" >
                                                            <small class="form-control-feedback text-danger" id="error-cin" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Contract Start Date</label>
                                                            <input value="{{$contract_start_date}}" type="date" id="contract_start_date" name="contract_start_date" class="form-control"  >
                                                            <small class="form-control-feedback text-danger" id="error-contract_start_date" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Contract End Date</label>
                                                            <input value="{{$contract_end_date}}" type="date" id="contract_end_date" name="contract_end_date" class="form-control" placeholder="Contract End Date" >
                                                            <small class="form-control-feedback text-danger" id="error-contract_end_date" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Contract Duration(In Days)</label>
                                                            <input value="{{$contract_duration}}" type="number" id="contract_duration" name="contract_duration" class="form-control number_allowed_only" placeholder="Contract Duration(In Days)" >
                                                            <small class="form-control-feedback text-danger" id="error-contract_duration" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company GST</label>
                                                            <input value="{{$company_gst}}" type="text" id="company_gst" name="company_gst" class="form-control" placeholder="Company GST" >
                                                            <small class="form-control-feedback text-danger" id="error-company_gst" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Upload GST</label>
                                                            <input class="form-control" type="file" name="upload_gst" id="upload_gst"  >
                                                            <small class="form-control-feedback text-danger" id="error-upload_gst" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Country</label>
                                                            <select class="select2 form-control" id="billing_country_id" name="billing_country_id" placeholder="Country" >
                                                                <option value="0">--Select Country--</option>
                                                                @foreach($country as $row)
                                                                <option value="{{$row->country_id}}" @if($billing_country_id == $row->country_id) selected="selected" @endif>{{$row->country_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-country_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">State</label>
                                                            <select class="select2 form-control" id="billing_state_id" name="billing_state_id"   >
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-billing_state_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">City</label>
                                                            <select class="select2 form-control"  id="billing_city_id" name="billing_city_id"   >
                                                            </select>
                                                            <small class="form-control-feedback text-danger" id="error-billing_city_id" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Postal Code</label>
                                                            <input value="{{$postal_code}}" type="text" id="billing_postal_code" name="billing_postal_code" class="form-control number_allowed_only" placeholder="Postal Code" >
                                                            <small class="form-control-feedback text-danger" id="error-postal_code" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Company Address</label>
                                                            <textarea id="billing_company_address" name="billing_company_address" class="form-control" placeholder="Company Address" >{{trim($company_billing_address)}}</textarea>
                                                            <small class="form-control-feedback text-danger" id="error-billing_company_address">

                                                            </small>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-12">
                                                        <div id="error_message"></div>
                                                    </div>
                                                </div>

                                                <hr/>
                                                <h4 class="card-title badge text-bg-primary">Client Finance SPOC Info</h4>
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Account Name</label>
                                                            <input value="{{$accountant_name}}" type="text" id="finance_account_name" name="finance_account_name" class="form-control" placeholder="Account Name" >
                                                            <small class="form-control-feedback text-danger" id="error-finance_account_name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mobile Number</label>
                                                            <input value="{{$accountant_mobile_number}}" type="text" id="finance_mobile_number" name="finance_mobile_number" class="form-control number_allowed_only" placeholder="Mobile Number" >
                                                            <small class="form-control-feedback text-danger" id="error-finance_mobile_number" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Email</label>
                                                            <input value="{{$accountant_email_id}}" type="text" id="finance_email" name="finance_email" class="form-control" placeholder="Email" >
                                                            <small class="form-control-feedback text-danger" id="error-finance_email" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Designation</label>
                                                            <input value="{{$accountant_designation}}" type="text" id="finance_designation" name="finance_designation" class="form-control" placeholder="Designation" >
                                                            <small class="form-control-feedback text-danger" id="error-finance_designation" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr/>
                                                <h4 class="card-title badge text-bg-primary">Client HR SPOC Info</h4>
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">HR Name</label>
                                                            <input value="{{$hr_name}}" type="text" id="HR_name" name="HR_name" class="form-control" placeholder="HR Name" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mobile Number</label>
                                                            <input value="{{$hr_mobile}}" type="text" id="HR_mobile_number" name="HR_mobile_number" class="form-control number_allowed_only" placeholder="Mobile Number" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_mobile_number" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Email</label>
                                                            <input value="{{$hr_email}}" type="text" id="HR_email" name="HR_email" class="form-control" placeholder="Email" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_email" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Designation</label>
                                                            <input value="{{$hr_designation}}" type="text" id="HR_designation" name="HR_designation" class="form-control" placeholder="Designation" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_designation" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h4 class="card-title badge text-bg-primary">Client CHRO/HR Head Info</h4>
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">HR Name <span class="text-danger">*</span></label>
                                                            <input value="{{$chro_hr_name}}" type="text" id="HR_Head_name" name="HR_Head_name" class="form-control" placeholder="HR Name" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_Head_name" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                                            <input value="{{$chro_hr_mobile}}" type="text" id="HR_Head_mobile_number" name="HR_Head_mobile_number" class="form-control number_allowed_only" placeholder="Mobile Number" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_Head_mobile_number" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                                            <input  value="{{$chro_hr_email}}" type="text" id="HR_Head_email" name="HR_Head_email" class="form-control" placeholder="Email" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_Head_email" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Designation</label>
                                                            <input  value="{{$chro_hr_designation}}" type="text" id="HR_Head_designation" name="HR_Head_designation" class="form-control" placeholder="Designation" >
                                                            <small class="form-control-feedback text-danger" id="error-HR_Head_designation" >

                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-actions">

                                                <div class="card-body border-top">
                                                    <button type="submit" class="btn btn-primary" id='submit_button' name='submit_button'>
                                                        Save
                                                    </button>
                                                    <a type="button" class="btn bg-danger-subtle text-danger ms-6" href="{{url('/')}}/clients">
                                                        Cancel
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane p-3" id="locations_info" role="tabpanel">
                                    <A href="javascript:;" class="btn btn-primary btn-sm edit_location" data-id="" data-name="" data-status=""  data-bs-toggle="modal" data-bs-target="#LocationModal" data-bs-whatever="@fat" style="float: right;">+ Add</a>
                                    <table class="table text-nowrap mb-0 align-middle">
                                        <thead class="text-dark fs-4">
                                            <tr>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">S.No</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Name</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Created At</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Action</h6>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="load_locations">

                                        </tbody>
                                    </table>

                                </div>
                                <div class="tab-pane p-3" id="location_entry_info" role="tabpanel">
                                    <A href="javascript:;" class="btn btn-primary btn-sm edit_location_entry" data-id="" data-name="" data-status=""  data-bs-toggle="modal" data-bs-target="#LocationEntryModal" data-bs-whatever="@fat" style="float: right;">+ Add</a>
                                    <table class="table text-nowrap mb-0 align-middle">
                                        <thead class="text-dark fs-4">
                                            <tr>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">S.No</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Name</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Created At</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Action</h6>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="load_locations_entry">

                                        </tbody>
                                    </table>
                                </div>

                                <div class="tab-pane p-3" id="sub_clients_entry_info" role="tabpanel">
                                    <A href="javascript:;" class="btn btn-primary btn-sm edit_sub_client" data-bs-target="#SubClientModal"  data-id="" data-name="" data-status=""  data-bs-toggle="modal" data-bs-whatever="@fat" style="float: right;">+ Add</a>
                                    <table class="table text-nowrap mb-0 align-middle">
                                        <thead class="text-dark fs-4">
                                            <tr>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">S.No</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Name</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Email</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Created At</h6>
                                                </th>
                                                <th>
                                                    <h6 class="fs-4 fw-semibold mb-0">Action</h6>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="load_sub_client">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('popup_models')

<div class="modal fade" id="LocationModal" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{url('/admin/clients/save_location')}}" method="post" id="save_location_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="LocationModalLabel">

                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <input type="hidden" class="form-control" id="location_id" name="location_id">
                    <input type="hidden" class="form-control" id="client_id" name="client_id" value="{{$id}}">

                    <div class="mb-3">
                        <label for="recipient-name" class="">Location Name:</label>
                        <input type="text" class="form-control mt-2" id="location_name" name="location_name" required>
                        <small class="form-control-feedback text-danger" id="error-location_name" >
                        </small>

                    </div>
                    <div class="mb-3">
                        <label for="message-text" class="">Status:</label>
                        <select name="location_status" id="location_status" class="form-control mt-2">
                            <option value="1">Active</option>
                            <option value="0">In-Active</option>
                        </select>
                        <small class="form-control-feedback text-danger" id="error-location_status" >
                        </small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary" id='submit_location_button' name='submit_location_button'>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="LocationEntryModal" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{url('/admin/clients/save_location_entry')}}" method="post" id="save_location_entry_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="LocationEntryModalLabel">

                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <input type="hidden" class="form-control" id="location_entry_id" name="location_id">
                    <input type="hidden" class="form-control" id="client_id" name="client_id" value="{{$id}}">

                    <div class="mb-3">
                        <label for="recipient-name" class="">Location Name:</label>
                        <input type="text" class="form-control mt-2" id="location_entry_name" name="location_name" required>
                        <small class="form-control-feedback text-danger" id="error-location_name" >
                        </small>

                    </div>
                    <div class="mb-3">
                        <label for="message-text" class="">Status:</label>
                        <select name="location_status" id="location_entry_status" class="form-control mt-2">
                            <option value="1">Active</option>
                            <option value="0">In-Active</option>
                        </select>
                        <small class="form-control-feedback text-danger" id="error-location_status" >
                        </small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary" id='submit_location_entry_button' name='submit_location_entry_button'>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="SubClientModal" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{url('/admin/clients/save_sub_client')}}" method="post" id="save_sub_client_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="SubClientModalLabel">

                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <input type="hidden" class="form-control" id="sub_client_id" name="sub_client_id">
                    <input type="hidden" class="form-control" id="client_id" name="client_id" value="{{$id}}">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="recipient-name" class="">Name:</label>
                                <input type="text" class="form-control mt-2" id="sub_client_name" name="sub_client_name" required>
                                <small class="form-control-feedback text-danger" id="error-sub_client_name" >
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="message-text" class="">Status:</label>
                                <select name="sub_client_status" id="sub_client_status" class="form-control mt-2">
                                    <option value="1">Active</option>
                                    <option value="0">In-Active</option>
                                </select>
                                <small class="form-control-feedback text-danger" id="error-sub_client_status" >
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="recipient-name" class="">Email:</label>
                                <input type="email" class="form-control mt-2" id="sub_client_email" name="sub_client_email" required>
                                <small class="form-control-feedback text-danger" id="error-sub_client_email" >
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="recipient-name" class="change_password_label">Password:</label>
                                <input type="text" class="form-control mt-2" id="sub_client_password" name="sub_client_password" required>
                                <small class="form-control-feedback text-danger" id="error-sub_client_password" >
                                </small>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="message-text" class="mb-2">Locations:</label>
                                <select name="locations_id[]" id="locations_id" class="select2-with-border form-control" multiple="multiple" data-border-color="info" data-border-variation="accent-2" data-text-color="white" >

                                </select>

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="message-text" class="mb-2">Packages:</label>
                                <select name="case_packages_id[]" id="case_packages_id" class="select2-with-border form-control" multiple="multiple" data-border-color="info" data-border-variation="accent-2" data-text-color="white">
                                    @foreach($CasePackage as $row)
                                    <option value="{{$row->id}}">{{$row->case_package_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary" id='submit_sub_client_button' name='submit_sub_client_button'>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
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

<script>
setTimeout(function () {
    $('.clients_nav').addClass('active');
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

/*------------------------------------------------------------*/
var selected_billing_state_id = "{{$billing_state_id}}";
var selected_billing_city_id = "{{$billing_city_id}}";

$('body').on('change', '#billing_country_id', function () {
    load_biling_state();
});
setTimeout(function () {
    load_biling_state();
}, 1000);
function load_biling_state() {
    country_id = $('#billing_country_id').val();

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
            selected_state_id: selected_billing_state_id
        },
        dataType: "json",
        success: (data) => {
            $('#billing_state_id').html(data.html);
            load_billing_city();
        },
        error: function (data) {

        }
    });
}
$('body').on('change', '#billing_state_id', function () {
    load_billing_city();
});
function load_billing_city() {
    state_id = $('#billing_state_id').val();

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
            selected_city_id: selected_billing_city_id
        },
        dataType: "json",
        success: (data) => {
            $('#billing_city_id').html(data.html);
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
                $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                toastr.success("Record saved Successfully", "");
                setTimeout(function () {
                    if (id) {
                        window.location.href = "{{url('/admin/clients')}}";
                    } else {
                        window.location.href = "{{url('/admin/clients')}}/edit?i=" + data.user_id;
                    }
                }, 1000);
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



$('body').on('click', '.edit_location', function () {
    $('#save_location_form')[0].reset();
    id = $(this).attr('data-id');
    name = $(this).attr('data-name');
    status = $(this).attr('data-status');
    $('#location_id').val(id);
    $('#location_name').val(name);
    // $('#location_status').val(status);
    if (id) {
        $('#LocationModalLabel').html("Edit " + name);
    } else {
        $('#LocationModalLabel').html("Add");
    }
    $("#location_status").val(status).trigger("change");
});


$('#save_location_form').on('submit', (function (e) {
    e.preventDefault();
    $('.form-control-feedback').text('');
    var id = $('#edit_id').val();
    var formData = new FormData(this);
    $('#submit_location_button').attr('disabled', true);
    $('#submit_location_button').html(spinner());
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
            $('#submit_location_button').attr('disabled', false);
            $('#submit_location_button').html("Save");

            if (data.status == true) {
                location_load();
                $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                toastr.success("Record saved Successfully", "");
                $('#LocationModal').modal('hide');
            } else {
                toastr.error(data.message, "");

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
            //  toastr.error("Something went wrong!", "");
            $('#submit_location_button').attr('disabled', false);
            $('#submit_location_button').html("Save");

        }
    }); // ajax end
}));

location_load()
function location_load() {
    client_id = "{{$id}}";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/admin/clients/load_locations') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            client_id: client_id
        },
        dataType: "json",
        success: (data) => {
            $('#load_locations').html(data.html);
            $('#locations_id').html(data.location_option_html);
        },
        error: function (data) {
            toastr.error("Something went wrong to fetching location data!", "");
        }
    });
}

$('body').on('click', '.edit_location_entry', function () {
    $('#save_location_entry_form')[0].reset();
    id = $(this).attr('data-id');
    name = $(this).attr('data-name');
    status = $(this).attr('data-status');
    $('#location_entry_id').val(id);
    $('#location_entry_name').val(name);
    $('#LocationEntryModalLabel').html("Edit " + name);
    $("#location_entry_status").val(status).trigger("change");
});


$('#save_location_entry_form').on('submit', (function (e) {
    e.preventDefault();
    $('.form-control-feedback').text('');
    var id = $('#edit_id').val();
    var formData = new FormData(this);
    $('#submit_location_entry_button').attr('disabled', true);
    $('#submit_location_entry_button').html(spinner());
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
            $('#submit_location_entry_button').attr('disabled', false);
            $('#submit_location_entry_button').html("Save");

            if (data.status == true) {
                load_locations_entry();
                $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                toastr.success("Record saved Successfully", "");
                $('#LocationEntryModal').modal('hide');
            } else {
                toastr.error(data.message, "");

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
            //  toastr.error("Something went wrong!", "");
            $('#submit_location_entry_button').attr('disabled', false);
            $('#submit_location_entry_button').html("Save");

        }
    }); // ajax end
}));

$('body').on('click', '.delete_location', function () {
    client_id = "{{$id}}";
    id = $(this).attr('data-id');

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
            var action_url = "{{ url('/admin/clients/delete_location') }}";
            $.ajax({
                type: 'POST',
                url: action_url,
                data: {
                    client_id: client_id,
                    id: id
                },
                dataType: "json",
                success: (data) => {
                    location_load();
                    toastr.success(data.message);
                },
                error: function (data) {
                    toastr.error("Something went wrong to fetching location data!", "");
                }
            });
        }
    });

});

load_locations_entry()
function load_locations_entry() {
    client_id = "{{$id}}";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var action_url = "{{ url('/admin/clients/load_locations_entry') }}";
    $.ajax({
        type: 'POST',
        url: action_url,
        data: {
            client_id: client_id
        },
        dataType: "json",
        success: (data) => {
            $('#load_locations_entry').html(data.html);
        },
        error: function (data) {
            toastr.error("Something went wrong to fetching location data!", "");
        }
    });
}

$('body').on('click', '.delete_location_entry', function () {
    client_id = "{{$id}}";
    id = $(this).attr('data-id');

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
            var action_url = "{{ url('/admin/clients/delete_location_entry') }}";
            $.ajax({
                type: 'POST',
                url: action_url,
                data: {
                    client_id: client_id,
                    id: id
                },
                dataType: "json",
                success: (data) => {
                    load_locations_entry();
                    toastr.success(data.message);
                },
                error: function (data) {
                    toastr.error("Something went wrong to fetching location data!", "");
                }
            });
        }
    });

});




</script>
<script>

    $('body').on('click', '.edit_sub_client', function () {

        $('#save_sub_client_form')[0].reset();
        id = $(this).attr('data-id');
        if (id) {
            $('.change_password_label').html("Change Password");
            $('#sub_client_password').removeAttr("required");


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var action_url = "{{ url('/admin/clients/sub_client_details') }}";
            $.ajax({
                type: 'POST',
                url: action_url,
                data: {
                    id: id
                },
                dataType: "json",
                success: (data) => {

                    $('#sub_client_id').val(data.results.id);
                    $('#sub_client_name').val(data.results.name);
                    $('#sub_client_status').val(data.results.status);
                    $('#sub_client_email').val(data.results.email);

                    $('#locations_id').val(data.locations).trigger("change");
                    $('#case_packages_id').val(data.packages).trigger("change");

                },
                error: function (data) {
                    toastr.error("Something went wrong to fetching location data!", "");
                }
            });
        } else {
            $('#sub_client_id').val('');
            $('.change_password_label').html("Password");
            $('#sub_client_password').attr("required", true);

            $('#locations_id').val([]).trigger("change");
            $('#case_packages_id').val([]).trigger("change");

        }
        return false;

    });


    $('#save_sub_client_form').on('submit', (function (e) {

        e.preventDefault();
        $('.form-control-feedback').text('');
        var id = $('#edit_id').val();
        var formData = new FormData(this);
        $('#submit_sub_client_button').attr('disabled', true);
        $('#submit_sub_client_button').html(spinner());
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
                $('#submit_sub_client_button').attr('disabled', false);
                $('#submit_sub_client_button').html("Save");

                if (data.status == true) {
                    load_sub_client();
                    $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                    toastr.success("Record saved Successfully", "");
                    $('#SubClientModal').modal('hide');
                    $('#save_sub_client_form')[0].reset();

                } else {
                    toastr.error(data.message, "");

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
                //  toastr.error("Something went wrong!", "");
                $('#submit_sub_client_button').attr('disabled', false);
                $('#submit_sub_client_button').html("Save");

            }
        }); // ajax end
    }));


    load_sub_client();
    function load_sub_client() {
        client_id = "{{$id}}";

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var action_url = "{{ url('/admin/clients/load_sub_client') }}";
        $.ajax({
            type: 'POST',
            url: action_url,
            data: {
                client_id: client_id
            },
            dataType: "json",
            success: (data) => {
                $('#load_sub_client').html(data.html);
            },
            error: function (data) {
                toastr.error("Something went wrong to fetching location data!", "");
            }
        });
    }



    $('body').on('click', '.delete_sub_client', function () {
        client_id = "{{$id}}";
        id = $(this).attr('data-id');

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
                var action_url = "{{ url('/admin/clients/delete_sub_client') }}";
                $.ajax({
                    type: 'POST',
                    url: action_url,
                    data: {
                        client_id: client_id,
                        id: id
                    },
                    dataType: "json",
                    success: (data) => {
                        load_sub_client();
                        toastr.success(data.message);
                    },
                    error: function (data) {
                        toastr.error("Something went wrong to fetching location data!", "");
                    }
                });
            }
        });

    });

    $('body').on('change', '#pricing_type', function () {
        pricingType();
    });
    $('body').on('click', '.remove_check', function () {
        id = $(this).attr('data-id');
        $('.remove_' + id).remove();
    });
    $('body').on('click', '#add_check', function () {
        case_check_id = $('#case_check_id').val();
        case_check_id_text = $('#case_check_id option:selected').text();
        case_check_price = $('#case_check_price').val();

        if (!case_check_id) {
            toastr.error("Please select Check Type!", "", {
                timeOut: 1000, // 1 second
                extendedTimeOut: 0, // prevent hover delay
                closeButton: true, // optional: show close button
                progressBar: true     // optional: show progress bar
            });
            return false;
        }
        if (!case_check_price) {
            toastr.error("Please enter price!", "", {
                timeOut: 1000, // 1 second
                extendedTimeOut: 0, // prevent hover delay
                closeButton: true, // optional: show close button
                progressBar: true     // optional: show progress bar
            });
            return false;
        }

        input_html = ' <input type="hidden" name="case_check_ids[]" value="' + case_check_id + '" /> ';
        input_html += ' <input type="hidden" name="prices[]" value="' + case_check_price + '" /> ';

        var html = '<div class="col-md-2 mb-3 remove_' + case_check_id + ' ">';
        html += case_check_id_text;
        html += '</div>';
        html += '<div class="col-md-1  remove_' + case_check_id + '">';
        html += case_check_price;
        html += '</div>';
        html += '<div class="col-md-1  remove_' + case_check_id + ' ">';
        html += '<a href="javascript:;" class="btn btn-primary btn-sm remove_check" data-id="' + case_check_id + '">Remove</a>';
        html += input_html;
        html += '</div>';

        $('#load_checks').prepend(html);


        case_check_id = $('#case_check_id').val();
        case_check_id_text = $('#case_check_id option:selected').text();
        case_check_price = $('#case_check_price').val('');

    });
    pricingType();
    function pricingType() {
        pricing_type = $('#pricing_type').val();
        console.log(pricing_type);
        if (pricing_type == 1) {
            $('#packages_div').show();
            $('.check_div').hide();
        } else if (pricing_type == 2) {
            $('#packages_div').hide();
            $('.check_div').show();
        } else {
            $('#packages_div').show();
            $('.check_div').show();
        }
    }


</script>

@endsection


