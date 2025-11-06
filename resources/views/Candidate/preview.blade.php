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

                        <div class="card-header text-bg-primary">
                            <h4 class="text-white"> Preview Info</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/personal_info_save" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf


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
                                                {{$user_profile->birthday}}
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
                            </div>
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
