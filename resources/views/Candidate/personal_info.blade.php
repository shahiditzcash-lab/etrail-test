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
                        <form action="{{url('/')}}/candidate/save" method="post" id="save_form" enctype="multipart/form-data">
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Person Info</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="name">Title : <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" name="candidate_title" id="candidate_title" aria-invalid="false">
                                                    <option value="Mr.">Mr.</option>
                                                    <option value="Mrs.">Mrs.</option>
                                                    <option value="Miss.">Miss.</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Name <span class="text-danger">*</span></label>
                                                <input type="text" id="candidate_name" name="candidate_name" class="form-control required" placeholder="Name" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Father Name <span class="text-danger">*</span></label>
                                                <input type="text" id="candidate_father_name" name="candidate_father_name" class="form-control required" placeholder="Candidate Father Name" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Spouce Name</label>
                                                <input type="text" id="spouce_name" name="spouce_name" class="form-control" placeholder="Spouce Name" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="text" id="email" name="email" class="form-control" placeholder="Email">
                                                <small class="form-control-feedback text-danger" id="error-email">

                                                </small>
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" id="birthday" name="birthday" class="form-control" placeholder="Ex:XXXXXXXXX"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Mobile Number</label>
                                                <input type="date" id="mobile_number" name="mobile_number" class="form-control" placeholder="Ex:XXXXXXXXX"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Alternative Mobile Number</label>
                                                <input type="date" id="alernative_mobile" name="alernative_mobile" class="form-control" placeholder="Ex:XXXXXXXXX"> 
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3 has-success">
                                                <label class="form-label">Gender</label>
                                                <select class="form-select" name="gender" id="gender">
                                                    <option value="0">--Select Gender--</option>
                                                    <option value="1">Male</option>
                                                    <option value="2" selected="selected">Female</option>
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
                                            <div>
                                                <img id="previewImage" src="" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;display:none;"> 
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

/*
loadNewCases();
function loadNewCases() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#NewCases').html(small_spinner());
    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/dashboard/loadNewCases') }}",
        dataType: "json",
        success: (data) => {
            $('.owl-item.active #NewCases').text(data.total);
        },
        error: function () {
            $('#NewCases').text('Error');
        }
    });
}
loadWIPCases();
function loadWIPCases() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#WIPCases').html(small_spinner());
    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/dashboard/loadWIPCases') }}",
        dataType: "json",
        success: (data) => {
            $('.owl-item.active #WIPCases').text(data.total);
        },
        error: function () {
            $('#WIPCases').text('Error');
        }
    });
}

loadInTatCases();
function loadInTatCases() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#InTatCases').html(small_spinner());
    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/dashboard/loadInTatCases') }}",
        dataType: "json",
        success: (data) => {
            $('.owl-item.active #InTatCases').text(data.total);
        },
        error: function () {
            $('#InTatCases').text('Error');
        }
    });
}
loadOutTatCases();
function loadOutTatCases() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#OutTatCases').html(small_spinner());
    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/dashboard/loadOutTatCases') }}",
        dataType: "json",
        success: (data) => {
            $('.owl-item.active #OutTatCases').text(data.total);
        },
        error: function () {
            $('#OutTatCases').text('Error');
        }
    });
}


loadCompletedCases();
function loadCompletedCases() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#CompletedCases').html(small_spinner());
    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/dashboard/loadCompletedCases') }}",
        dataType: "json",
        success: (data) => {
            $('.owl-item.active #CompletedCases').text(data.total);
        },
        error: function () {
            $('#CompletedCases').text('Error');
        }
    });
}


$('.redirect_url').on('click', function () {
    redirect_url = $(this).attr('data-url');
    window.location.href = redirect_url;
});
*/

</script> 
@endsection
