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
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white"> Personal Info </h4>
                        </div>
                        <form action="{{url('/')}}/candidate/personal_info_save" method="post" id="save_form" enctype="multipart/form-data">
                               @csrf
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Person Info</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="name">Title   <span class="text-danger">*</span>
                                                </label>

                                                <select class="form-control" name="candidate_title" id="candidate_title" aria-invalid="false">
                                                    <option value="Mr." @if($user->candidate_title == "Mr.") selected="selected" @endif>Mr.</option>
                                                    <option value="Mrs." @if($user->candidate_title == "Mrs.") selected="selected" @endif>Mrs.</option>
                                                    <option value="Miss." @if($user->candidate_title == "Miss.") selected="selected" @endif>Miss.</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Name <span class="text-danger">*</span></label>
                                                <input value="{{$user->name}}" type="text" id="candidate_name" name="candidate_name" class="form-control required" placeholder="Name" required="" maxlength="20">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Father Name <span class="text-danger">*</span></label>
                                                <input value="{{$user_profile->father_name}}" type="text" id="candidate_father_name" name="candidate_father_name" class="form-control required" placeholder="Candidate Father Name" required="" maxlength="20">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Spouce Name</label>
                                                <input value="{{$user_profile->spouce_name}}" type="text" id="spouce_name" name="spouce_name" class="form-control" placeholder="Spouce Name" required="" maxlength="20">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                                <input value="{{$user->email}}" type="email" id="email" name="email" class="form-control" placeholder="Email" disabled="true" maxlength="30">
                                                <small class="form-control-feedback text-danger" id="error-email">

                                                </small>
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Date of Birth</label>
                                                <input value="{{$user_profile->birthday}}"  type="date" id="birthday" name="birthday" class="form-control" placeholder="Ex:XXXXXXXXX" max="{{date('Y-m-d')}}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Mobile Number</label>
                                                <input value="{{$user->mobile}}" type="text" id="mobile_number" name="mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" maxlength="10">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Alternative Mobile Number</label>
                                                <input value="{{$user_profile->alernative_mobile}}" type="text" id="alernative_mobile" name="alernative_mobile" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" maxlength="10">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 has-success">
                                                <label class="form-label">Gender</label>
                                                <select class="form-select" name="gender" id="gender">
                                                    <option value="0">--Select Gender--</option>
                                                    <option value="1" @if($user->gender == "1") selected="selected" @endif>Male</option>
                                                    <option value="2" @if($user->gender == "2") selected="selected" @endif>Female</option>
                                                </select>
                                                <small class="form-control-feedback text-danger" id="error-gender">
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Profile Image</label>
                                                <input class="form-control" type="file" name="profile_image" id="profile_image" accept="image/png, image/gif, image/jpeg">
                                                <small class="form-control-feedback text-danger" id="error-profile_image">
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <?php
                                            $profile_url = '';
                                            $is_none = 'display:none';
                                            if(!empty($user->profile_image)){
                                                $profile_url = url('/')."/".$user->profile_image;
                                                $is_none = '';
                                            }

                                            ?>
                                            <div>
                                                <img id="previewImage" src="{{$profile_url}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;{{$is_none}};">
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

$('#profile_image').on('change', function() {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function(e) {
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
                setTimeout(function(){
                    //window.location.href="{{url('/products')}}";
                },2000);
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
