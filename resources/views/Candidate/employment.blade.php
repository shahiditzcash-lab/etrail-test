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

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white">Employment</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/save" method="post" id="save_form" enctype="multipart/form-data">
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Aadhar Card</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label" for="are_you_fresher"><h5>Are you fresher ?</h5></label> : 
                                            </div>
                                        </div> 
                                        <div class="col-md-1">
                                            <div class="mb-3">
                                                <div class="form-check form-check-inline" >
                                                    <input class="form-check-input success"  id="are_you_fresher" name="are_you_fresher" type="checkbox">
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="col-md-12">
                                            <h5>
                                                <p>As per your employer You are required to fill last 2 employment.</p>
                                                <p>If you are having less than 1 employment than leave blank other employment detail form. To ensure a smooth background verification process, please fill out all fields in the form including both mandatory and optional ones.</p>
                                                
                                            </h5>
                                        </div>
<!--                                        <div class="col-md-3 mt-3">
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
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">State</label>
                                                <select class="select2 form-control" id="state_id" name="state_id"   >
                                                </select>
                                                <small class="form-control-feedback text-danger" id="error-state_id" >

                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <select class="select2 form-control"  id="city_id" name="city_id"   >
                                                </select>
                                                <small class="form-control-feedback text-danger" id="error-city_id" >

                                                </small>
                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Postal Code</label>
                                                <input  type="text" id="postal_code" name="postal_code" class="form-control number_allowed_only" placeholder="Postal Code" >
                                                <small class="form-control-feedback text-danger" id="error-postal_code" >

                                                </small>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Parmanent Address<span class="text-danger">*</span></label>
                                                <textarea id="paramanent_address" name="paramanent_address" class="form-control required" placeholder="Paramanent Address" required=""></textarea>
                                                <small class="text-danger">use only("/") Dont use any special character(\,@,$,%,^,') In Address</small>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Residence From<span class="text-danger">*</span></label>
                                                <input type="date" id="resigence_from" name="resigence_from" class="form-control required" placeholder="Resigence From" required="">
                                            </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Residence To<span class="text-danger">*</span></label>
                                                <input type="date" id="resigence_to" name="resigence_to" class="form-control required" placeholder="Resigence From" required="">
                                            </div>
                                        </div> 
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Till Date</label><br/>                                                 
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input success" id="till_date" name="till_date" type="checkbox">
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Police Station<span class="text-danger">*</span></label>
                                                <input type="text" id="police_station" name="police_station" class="form-control required" placeholder="Additional Landmark" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Additional Landmark<span class="text-danger">*</span></label>
                                                <input type="text" id="additional_landmark" name="additional_landmark" class="form-control required" placeholder="Additional Landmark" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Ownership Status<span class="text-danger">*</span></label>
                                                 <select class="select2 form-control" id="country_id" name="country_id" placeholder="Country" >
                                                    <option value="0">--Select Ownership--</option>
                                                    <option value="Owned">Owned</option>
                                                    <option value="rental">Rental</option>
                                                    <option value="accommodate">Accommodate</option>
                                                    <option value="Other">Other</option>
                                                    
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <div class="mb-3 "> has-danger
                                                <label class="form-label">Address Proof (jpg,png,jpeg, only)</label>
                                                <input type="file" id="address_proof" name="address_proof" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div>
                                                <label class="form-label">Preview Image</label><br/>
                                                <img id="AddressProofPreviewImage" src="" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;display:none;"> 
                                            </div>
                                        </div>
                                         
                                        <div class="col-md-12">
                                            <div id="error_message"></div>
                                        </div> -->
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
    $('employment_nav').addClass('active');
}, 200);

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

var selected_state_id = "";
var selected_city_id = "";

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
