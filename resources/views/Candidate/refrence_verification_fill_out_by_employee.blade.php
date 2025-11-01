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
<?php $total_education = !empty($Education->price) ? (int) $Education->price : 0; ?>
<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <form action="{{url('/')}}/candidate/refrence_verification_save" method="post" id="save_form" enctype="multipart/form-data">
                        @csrf
                        <?php $index = 1; ?>
                        @foreach($CandidateInfoReferenceVerification as $row)


                        <div class="card">
                            <div class="card-header text-bg-primary" style="max-height: 52px;padding: 10px;">
                                <h4 class="text-white">Professional Reference {{$index++}}</h4>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card-body">
                                        <!--<h4 class="card-title">Re</h4>-->
                                        <div class="row pt-3">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Reference Level <span style="color:red">*</span></label>
                                                    <select class="select2 form-control" required="" name="refrence_level[]">
                                                        <option value="">Select Reference Level</option>
                                                        <option value="Peer"  @if($row->refrence_level == 'Peer') selected=selected @endif>Peer</option>
                                                        <option value="Senior"  @if($row->refrence_level == 'Senior') selected=selected @endif>Senior</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Name <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Name" required="" name="name[]" value="{{$row->name}}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Contact No. <span style="color:red">*</span></label>
                                                    <input type="text" id="roll_no" class="form-control" placeholder="Contact No." required="" name="contact_no[]" value="{{$row->contact_no}}">
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Contact Email. <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Contact Email." required="" name="contact_email[]" value="{{$row->contact_email}}" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-body">
                                        <!--<h4 class="card-title">Re</h4>-->
                                        <div class="row pt-3">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Company Name <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Company Name" required="" name="company_name[]"  value="{{$row->company_name}}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Designation <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Designation" required="" name="designation[]"  value="{{$row->designation}}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Relationship with the Referee. <span style="color:red">*</span></label>
                                                    <input type="text" id="roll_no" class="form-control" placeholder="Relationship with the Referee." required="" name="relationship[]"  value="{{$row->relationship}}">
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Best Time to Reach. <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Best Time to Reach." required="" name="best_time_to_reach[]" value="{{$row->best_time_to_reach}}" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if(count($CandidateInfoReferenceVerification)>=1)
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary" id="submit_button" name="submit_button" style="float:right;">
                                    Save
                                </button>
                            </div>
                        </div>
                        @endif
                    </form>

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
    $('.refrence_verification').addClass('active');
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
$('#other_text_div').hide();
$('#university').on('change', function () {
    university_name = $(this).val();
    if (university_name == "others") {
        $('#other_text_div').show();
    } else {
        $('#other_text_div').hide();
    }
});

</script>
@endsection
