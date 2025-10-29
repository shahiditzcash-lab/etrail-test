@extends('layouts.app')

@section('content')

<?php

$addhar_card_name = !empty($results->addhar_card_name) ? $results->addhar_card_name : '';
$addhar_card_number = !empty($results->addhar_card_number) ? $results->addhar_card_number : '';

$aadhar_frontend_image = !empty($results->aadhar_frontend_image) ? url('/')."/".$results->aadhar_frontend_image : '';
$aadhar_backend_image = !empty($results->aadhar_backend_image) ? url('/')."/".$results->aadhar_backend_image : '';

$aadhar_frontend_image_display = 'display:none';
if(!empty($aadhar_frontend_image)){
    $aadhar_frontend_image_display = '';
}
$aadhar_backend_image_display = 'display:none';
if(!empty($aadhar_backend_image)){
    $aadhar_backend_image_display = '';
}

$pan_card_name = !empty($results->pan_card_name) ? $results->pan_card_name : '';
$pan_card_number = !empty($results->pan_card_number) ? $results->pan_card_number : '';
$pan_card_image = !empty($results->pan_card_image) ? url('/')."/".$results->pan_card_image : '';

$pan_card_image_display = 'display:none';
if(!empty($pan_card_image)){
    $pan_card_image_display = '';
}
?>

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
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white">National Id Verification</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/national_ID_save" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <h4 class="card-title">Aadhar Card</h4>
                                <div class="row pt-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Name <span class="text-danger">*</span></label>
                                            <input value="{{$addhar_card_name}}" type="text" id="addhar_card_name" name="addhar_card_name" class="form-control required" placeholder="Name" required="" maxlength="30">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Aadhar Number<span class="text-danger">*</span></label>
                                            <input value="{{$addhar_card_number}}" type="text" id="addhar_card_number" name="addhar_card_number" class="form-control number_allowed_only required" placeholder="Aadhar Number" required="" maxlength="12" minlength="12">

                                            <small class="form-control-feedback text-danger error-reset" id="error-addhar_card_number" >
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 "> <!--has-danger-->
                                            <label class="form-label">Aadhar Front End Side (jpg,png,jpeg format allowed only)</label>
                                            <input type="file" id="aadhar_frontend_image" name="aadhar_frontend_image" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 "> <!--has-danger-->
                                            <label class="form-label">Aadhar Back End Side (jpg,png,jpeg format allowed only)</label>
                                            <input type="file" id="aadhar_backend_image" name="aadhar_backend_image" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <img id="FrontEndPreviewImage" src="{{$aadhar_frontend_image}}" alt="Preview Image"
                                                 style="border-radius:1.5rem;max-width: 80px;
                                                 {{$aadhar_frontend_image_display}};"
                                                 >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <img id="BackEndPreviewImage" src="{{$aadhar_backend_image}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$aadhar_backend_image_display}};">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div id="error_message"></div>
                                    </div>

                                </div>
                                <hr/>
                                <h4 class="card-title mt-3">Pan Card</h4>
                                <div class="row pt-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Name <span class="text-danger">*</span></label>
                                            <input value="{{$pan_card_name}}" type="text" id="pan_card_name" name="pan_card_name" class="form-control required" placeholder="Name" required="">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Pan Card Number<span class="text-danger">*</span></label>
                                            <input value="{{$pan_card_number}}" type="text" id="pan_card_number" name="pan_card_number" class="form-control required" placeholder="Aadhar Number" required="" maxlength="10">
                                            <small class="form-control-feedback text-danger error-reset" id="error-pan_card_number" >
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 "> <!--has-danger-->
                                            <label class="form-label">Pan Card(jpg,png,jpeg format allowed only)</label>
                                            <input type="file" id="pan_card_image" name="pan_card_image" class="form-control" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <img id="PanCardPreviewImage" src="{{$pan_card_image}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$pan_card_image_display}};">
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

<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
@endsection
@section('scripts')
<script>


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

setTimeout(function () {
    $('.national_id_nav').addClass('active');
}, 200);

$('#aadhar_frontend_image').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#FrontEndPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});
$('#aadhar_backend_image').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#BackEndPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});
$('#pan_card_image').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#PanCardPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});

</script>
@endsection
