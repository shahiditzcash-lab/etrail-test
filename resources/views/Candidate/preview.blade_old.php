@extends('layouts.app')

@section('content')
<style>
    .redirect_url{
        cursor: pointer;
    }
</style>
<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">

                    <div class="card-header text-bg-primary" style="max-height: 46px;border-radius: 0.5rem ">
                        <h4 class="text-white" style="margin-top: -4px;"> Preview Info</h4>
                    </div>
                    <div>
                        <div class="card-body">
                            <!--<h4 class="card-title">Person Info</h4>-->
                            <div class="row pt-3">
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name
                                        </label>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user->candidate_title}} {{$user->name}}
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Father Name</label>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user_profile->father_name}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Spouce Name</label>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user_profile->spouce_name}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user->email}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Date of Birth</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{IndiaDateStandardFormat($user_profile->birthday)}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Mobile Number</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user->mobile}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Alternative Mobile Number</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$user_profile->alernative_mobile}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Gender</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        @if($user->gender == "1") Male @endif
                                        @if($user->gender == "2") Female @endif
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label">Profile Image</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <?php
                                    $profile_url = '';
                                    $is_none = 'display:none';
                                    if (!empty($user->profile_image)) {
                                        $profile_url = url('/') . "/" . $user->profile_image;
                                        $is_none = '';
                                    }
                                    ?>
                                    <div>
                                        <a href="{{$profile_url}}" target="blank"><img id="previewImage" src="{{$profile_url}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$is_none}};"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $addhar_card_name = !empty($results->addhar_card_name) ? $results->addhar_card_name : '';
                    $addhar_card_number = !empty($results->addhar_card_number) ? $results->addhar_card_number : '';

                    $aadhar_frontend_image = !empty($results->aadhar_frontend_image) ? url('/') . "/" . $results->aadhar_frontend_image : '';
                    $aadhar_backend_image = !empty($results->aadhar_backend_image) ? url('/') . "/" . $results->aadhar_backend_image : '';
                    $aadhar_frontend_image_display = 'display:none';
                    if (!empty($aadhar_frontend_image)) {
                        $aadhar_frontend_image_display = '';
                    }
                    $aadhar_backend_image_display = 'display:none';
                    if (!empty($aadhar_backend_image)) {
                        $aadhar_backend_image_display = '';
                    }

                    $pan_card_name = !empty($results->pan_card_name) ? $results->pan_card_name : '';
                    $pan_card_number = !empty($results->pan_card_number) ? $results->pan_card_number : '';
                    $pan_card_image = !empty($results->pan_card_image) ? url('/') . "/" . $results->pan_card_image : '';

                    $pan_card_image_display = 'display:none';
                    if (!empty($pan_card_image)) {
                        $pan_card_image_display = '';
                    }
                    ?>
                    <div class="card-header text-bg-primary" style="max-height: 46px;border-radius: 0.5rem ">
                        <h4 class="text-white" style="margin-top: -4px;">National ID Verification</h4>
                    </div>
                    <div>
                        <div class="card-body">
                            <!--<h4 class="card-title">Person Info</h4>-->
                            <div class="row pt-3">
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name
                                        </label>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$addhar_card_name}}
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Aadhar Number</label>

                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$addhar_card_number}}
                                    </div>
                                </div>
                                 <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">PAN Card</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$pan_card_name}}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">PAN Card Number</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        {{$pan_card_number}}
                                    </div>
                                </div>
                                <div class="col-md-12">
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Aadhar Front End Side</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <div>
                                            <a href="{{$aadhar_frontend_image}}" target="blank"><img id="previewImage" src="{{$aadhar_frontend_image}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$aadhar_frontend_image_display}};"></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Aadhar Back End Side </label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <a href="{{$aadhar_backend_image}}" target="blank"><img id="previewImage" src="{{$aadhar_backend_image}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$aadhar_backend_image_display}};"></a>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">PAN Card Image</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <a href="{{$pan_card_image}}" target="blank"><img id="previewImage" src="{{$pan_card_image}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$pan_card_image_display}};"></a>

                                    </div>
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


@section('js')
<script src="{{url('/')}}/assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="{{url('/')}}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>


<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
@endsection
@section('scripts')
<script>
setTimeout(function () {
    $('.personal_info_nav').addClass('active');
}, 200);

$('#profile_image').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#previewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});


$('#save_form').on('submit', (function (e) {
    e.preventDefault();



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
        error: function (data) {
            // disabled_false_button('#submit_button');
            $('#submit_button').html("Save");
            console.log(data);
            toastr.error("Something went wrong!", "");
            $('#submit_button').attr('disabled', false);

        }
    }); // ajax end
}));



</script>
@endsection
