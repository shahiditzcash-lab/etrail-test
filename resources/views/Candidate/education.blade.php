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
                            <h4 class="text-white">Education</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/save" method="post" id="save_form" enctype="multipart/form-data">
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Aadhar Card</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Qualification <span style="color:red">*</span></label>
                                                <select class="select2 form-control" required="" name="qulification[]">
                                                    <option value="">Select qualification</option>
                                                    <option value="10th/secondary/Metrics" selected="">10th/secondary/Metrics</option>
                                                    <option value="12th/senior secondary">12th/senior secondary</option>
                                                    <option value="Graduation">Graduate</option>
                                                    <option value="Diploma">Diploma</option>
                                                    <option value="Post Graduation Diploma">Post Graduate Diploma</option>
                                                    <option value="Post Graduate">Post Graduate</option>
                                                    <option value="Doctorate">Doctorate</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Course Name <span style="color:red">*</span></label>
                                                <input type="text" class="form-control" placeholder="Course Name" required="" name="course_name" >
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Roll No./Seat No. <span style="color:red">*</span></label>
                                                <input type="text" id="roll_no" class="form-control" placeholder="Roll No./Seat No." required="" name="roll_no"> 
                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Registration/Enrollment No. <span style="color:red">*</span></label>
                                                <input type="text" class="form-control" placeholder="Registration/Enrollment No." required="" name="enrollment_number" >
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Class Obtained</label>
                                                <select class="form-control select2" name="class_obtained" required="">
                                                    <option value="">Select Class Obtained status</option>
                                                    <option value="1">First</option>
                                                    <option value="2" selected="">Second</option>
                                                    <option value="3">Third</option>
                                                    <option value="pass">Pass</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Batch Start <span style="color:red">*</span></label>
                                                <select class="form-control select2" name="batch_start_date">
                                                    @for($i=2025;$i>=1900;$i--)
                                                    <option value="{{$i}}">{{$i}}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Batch End<span style="color:red">*</span></label>
                                                <select class="form-control select2" name="batch_end_date">
                                                    @for($i=2025;$i>=1900;$i--)
                                                    <option value="{{$i}}">{{$i}}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">College Name<span class="text-danger">*</span></label>
                                                <input type="text" id="college_name" name="college_name" class="form-control required" placeholder="College Name" required="">
                                            </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">University Name/Board Name<span class="text-danger">*</span></label>
                                                <select class="select2 form-control" id="university" name="university" placeholder="University" >
                                                    <option value="">--Select University--</option>
                                                    <option value="IEC University">IEC University</option><option value="Arni University">Arni University</option><option value="APG (Alakh Prakash Goyal) Shimla University">APG (Alakh Prakash Goyal) Shimla University</option><option value="Baddi University of Emerging Sciences and Technologies">Baddi University of Emerging Sciences and Technologies</option><option value="Bahra University">Bahra University</option><option value="Central University of Himachal Pradesh">Central University of Himachal Pradesh</option><option value="Chitkara University">Chitkara University</option><option value="Chaudhary Sarwan Kumar Himachal Pradesh Krishi Vishvavidyalaya">Chaudhary Sarwan Kumar Himachal Pradesh Krishi Vishvavidyalaya</option><option value="Dr. Yashwant Singh Parmar University of Horticulture and Forestry">Dr. Yashwant Singh Parmar University of Horticulture and Forestry</option><option value="Eternal University">Eternal University</option><option value="Himachal Pradesh Technical University">Himachal Pradesh Technical University</option><option value="Himachal Pradesh University">Himachal Pradesh University</option><option value="Jaypee University of Information Technology">Jaypee University of Information Technology</option><option value="Maharishi Markandeshwar University Solan">Maharishi Markandeshwar University Solan</option><option value="Manav Bharti University">Manav Bharti University</option><option value="Shoolini University of Biotechnology and Management Sciences">Shoolini University of Biotechnology and Management Sciences</option><option value="Sri Sai University">Sri Sai University</option><option value="Indian Institute of Technology Mandi">Indian Institute of Technology Mandi</option><option value="APG (Alakh Prakash Goyal) Shimla University, Shimla (The Queen of Hills), Himachal Pradesh">APG (Alakh Prakash Goyal) Shimla University, Shimla (The Queen of Hills), Himachal Pradesh</option><option value="Abhilashi University, Mandi Distt. Mandi">Abhilashi University, Mandi Distt. Mandi</option><option value="others">Others</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3" id="other_text_div">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Other</label>
                                                <input type="text" id="other" name="other" class="form-control" placeholder="College Name">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Upload Degree (jpg, png, jpeg only)</label>
                                                <input type="file" id="address_proof" name="address_proof" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Upload Marksheet (jpg, png, jpeg only)</label>
                                                <input type="file" id="address_proof" name="address_proof" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Upload T.C./Migration Certificate</label>
                                                <input type="file" id="address_proof" name="address_proof" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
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

<!-- This Page JS -->
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.full.min.js"></script>
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/select2.init.js"></script>

<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
@endsection
@section('scripts')

<script>
setTimeout(function () {
    $('.education_nav').addClass('active');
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
$('#other_text_div').hide();
$('#university').on('change',function(){
   university_name = $(this).val(); 
   if(university_name == "others"){
       $('#other_text_div').show();
   }else{
       $('#other_text_div').hide();
   }
});

</script> 
@endsection
