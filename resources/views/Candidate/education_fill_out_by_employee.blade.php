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
                    <form action="{{url('/')}}/candidate/education_save" method="post" id="save_form" enctype="multipart/form-data">
                        @csrf
                        <?php $index = 1; ?>
                        @foreach($CandidateInfoEducation as $row)


                            <div class="card">
                                <div class="card-header text-bg-primary" style="max-height: 52px;padding: 10px;">
                                    <h4 class="text-white">Education {{$index++}}</h4>
                                </div>

                                <div>

                                    <div class="card-body">
                                        <!--<h4 class="card-title">Aadhar Card</h4>-->
                                        <div class="row pt-3">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Qualification <span style="color:red">*</span></label>
                                                    <select class="select2 form-control" required="" name="qualification[]">
                                                        <option value="">Select Qualification</option>
                                                        @foreach(Qualification() as $key=>$value)
                                                        <option value="{{$key}}" @if($row->qualification == $key) selected=selected @endif >{{$value}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Course Name <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Course Name" required="" name="course_name[]" value="{{$row->course_name}}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Roll No./Seat No. <span style="color:red">*</span></label>
                                                    <input type="text" id="roll_no" class="form-control" placeholder="Roll No./Seat No." required="" name="roll_no[]" value="{{$row->roll_no}}">
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Registration/Enrollment No. <span style="color:red">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Registration/Enrollment No." required="" name="enrollment_number[]" value="{{$row->enrollment_number}}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Class Obtained</label>
                                                    <select class="form-control select2" name="class_obtained[]" required="">
                                                        <option value="">Select Class Obtained status</option>
                                                        <option value="First" @if($row->class_obtained == "First") selected=selected @endif >First</option>
                                                        <option value="Second"  @if($row->class_obtained == "Second") selected=selected @endif >Second</option>
                                                        <option value="Third"  @if($row->class_obtained == "Third") selected=selected @endif >Third</option>
                                                        <option value="Pass"  @if($row->class_obtained == "Pass") selected=selected @endif >Pass</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Batch Start <span style="color:red">*</span></label>
                                                    <select class="form-control select2" name="batch_start_date[]">
                                                        @for($i=2025;$i>=1900;$i--)
                                                        <option value="{{$i}}" @if($row->batch_start_date == $i) selected=selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Batch End<span style="color:red">*</span></label>
                                                    <select class="form-control select2" name="batch_end_date[]">
                                                        @for($i=2025;$i>=1900;$i--)
                                                        <option value="{{$i}}" @if($row->batch_end_date == $i) selected=selected @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label" for="email">College Name<span class="text-danger">*</span></label>
                                                    <input type="text" id="college_name" name="college_name[]" class="form-control required" placeholder="College Name" required="" value="{{$row->college_name}}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label" for="email">University Name/Board Name<span class="text-danger">*</span></label>
                                                    <select class="select2 form-control" id="university" name="university[]" placeholder="University" data-id="{{$index}}" >
                                                        <option value="">--Select University--</option>
                                                        @foreach(University() as $key=>$value)
                                                        <option value="{{$key}}" @if($row->university == $key) selected=selected @endif >{{$value}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3" id="other_text_div_{{$index}}" style="display:none;">
                                                <div class="mb-3">
                                                    <label class="form-label" for="email">Other</label>
                                                    <input type="text" id="other" name="other[]" class="form-control" placeholder="College Name" value="{{$row->other}}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3 "> <!--has-danger-->
                                                    <label class="form-label">Upload Degree (jpg, png, jpeg only)</label>
                                                    <input type="file" id="address_proof" name="upload_degree[]" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3 "> <!--has-danger-->
                                                    <label class="form-label">Upload Marksheet (jpg, png, jpeg only)</label>
                                                    <input type="file" id="address_proof" name="upload_marksheet[]" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3 "> <!--has-danger-->
                                                    <label class="form-label">Upload T.C./Migration Certificate</label>
                                                    <input type="file" id="address_proof" name="upload_certificate[]" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        @endforeach
                        @if(count($CandidateInfoEducation)>=1)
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
