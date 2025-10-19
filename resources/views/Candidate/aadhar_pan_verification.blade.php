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
                            <h4 class="text-white">National Id Verification</h4>
                        </div>
                        <form action="{{url('/')}}/candidate/save" method="post" id="save_form" enctype="multipart/form-data">
                            <div>
                                <div class="card-body">
                                    <h4 class="card-title">Aadhar Card</h4>
                                    <div class="row pt-3">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Name <span class="text-danger">*</span></label>
                                                <input type="text" id="addhar_card_name" name="addhar_card_name" class="form-control required" placeholder="Name" required="">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Aadhar Number<span class="text-danger">*</span></label>
                                                <input type="text" id="aadhar_number" name="aadhar_number" class="form-control number_allowed_only required" placeholder="Aadhar Number" required="">
                                            </div>
                                        </div> 
                                        <div class="col-md-6">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Aadhar Front End Side (jpg,png,jpeg format allowed only)</label>
                                                <input type="file" id="aadhar_front_end_side" name="aadhar_front_end_side" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Aadhar Back End Side (jpg,png,jpeg format allowed only)</label>
                                                <input type="file" id="aadhar_back_end_side" name="aadhar_back_end_side" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <img id="FrontEndPreviewImage" src="" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;display:none;"> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <img id="BackEndPreviewImage" src="" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;display:none;"> 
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
                                                <input type="text" id="pan_card_name" name="pan_card_name" class="form-control required" placeholder="Name" required="">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Pan Card Number<span class="text-danger">*</span></label>
                                                <input type="text" id="pan_card_number" name="pan_card_number" class="form-control required" placeholder="Aadhar Number" required="">
                                            </div>
                                        </div> 
                                        <div class="col-md-6">
                                            <div class="mb-3 "> <!--has-danger-->
                                                <label class="form-label">Pan Card(jpg,png,jpeg format allowed only)</label>
                                                <input type="file" id="pan_card_file" name="pan_card_file" class="form-control" placeholder="Ex:XXXXXXXXX" accept="image/png, image/gif, image/jpeg"> 
                                            </div>
                                        </div>
                                         <div class="col-md-6">
                                            <div>
                                                <img id="PanCardPreviewImage" src="" alt="Preview Image" style="border-radius:1.5rem;max-width: 80px;display:none;"> 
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
    $('.national_id_nav').addClass('active');
}, 200);

$('#aadhar_front_end_side').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#FrontEndPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});
$('#aadhar_back_end_side').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#BackEndPreviewImage').attr('src', e.target.result).show(); // Set image src
        };

        reader.readAsDataURL(file); // Read file as Data URL
    }
});
$('#pan_card_file').on('change', function () {
    var file = this.files[0]; // Get the selected file
    if (file) {
        var reader = new FileReader(); // Create FileReader

        reader.onload = function (e) {
            $('#PanCardPreviewImage').attr('src', e.target.result).show(); // Set image src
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
