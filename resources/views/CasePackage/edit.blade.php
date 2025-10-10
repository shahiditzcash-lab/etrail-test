@extends('layouts.app')

@section('content')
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
    .input-group-text {
        display: flex
            ;
        align-items: center;
        padding: 8px 16px;
        font-size: .875rem;
        font-weight: 400;
        line-height: 1.5;
        color: #5a6a85;
        text-align: center;
        white-space: nowrap;
        background-color: white;
        border: var(--bs-border-width) solid #f6f9fc;
        border-radius: 7px;
    }
</style>

@endsection


<?php
$id = !empty($results->id) ? $results->id : '';
$case_package_name = !empty($results->case_package_name) ? $results->case_package_name : '';
$complete_price = !empty($results->complete_price) ? $results->complete_price : 0;

$status = !empty($results->status) ? $results->status : '';
?>

<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="card">
                        <div class="card-header text-bg-primary">
                            <h4 class="text-white">@if(!empty($id)) {{$case_package_name}}'s Case Packages Edit  @else Add Case Packages @endif</h4>
                        </div>
                        <form action="{{url('/admin/masters/case_package/save')}}" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf
                            <input type='hidden' name='edit_id' id='edit_id' value='{{$id}}'/>
                            <div>
                                <div class="card-body">
                                    <!--<h4 class="card-title">Person Info</h4>-->
                                    <div class="row pt-3">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input value="{{$case_package_name}}" type="text" id="case_package_name" name="case_package_name" class="form-control" placeholder="Name" >
                                                <small class="form-control-feedback text-danger" id="error-case_package_name" >
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Price</label>
                                                <input type="text" id="complete_price" name="complete_price" class="form-control number_allowed_only" placeholder="Complete Price" value="{{$complete_price}}" >
                                                <small class="form-control-feedback text-danger" id="error-complete_price">

                                                </small>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select id="status" name="status" class="select2 form-control" tabindex="1" >
                                                    <option value="">--Select Status--</option>
                                                    <option value="1" @if($status == 1) selected="selected" @endif>Active</option>
                                                    <option value="2" @if($status == 2) selected="selected" @endif>In-Active</option>
                                                </select>
                                                <small class="form-control-feedback text-danger" id="error-status" >

                                                </small>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div id="error_message"></div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h4>Check</h4>
                                            <hr/>
                                        </div>

                                        @foreach($CaseCheckMasters as $key=>$value)

                                        <div class="col-md-12 d-flex align-items-stretch">
                                            <div class="card w-100">
                                                <div class="card-header text-bg-primary">
                                                    <h4 class="mb-0 text-white card-title">{{ucfirst($key)}}</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        @foreach($value as $row)
                                                        <?php
                                                        $price = !empty($row->price) ? $row->price : 0;
                                                        $is_checked = !empty($row->is_checked) ? $row->is_checked : 0;
                                                        ?>
                                                        <div class="col-lg-3">
                                                            <label class="form-label">{{ucfirst($row->case_check_name)}}</label>
                                                            <div class="input-group mb-2">
                                                                <div class="input-group-text">
                                                                    <div class="form-check">
                                                                        <input type="checkbox" class="form-check-input" name="case_check_ids[]"  id="checkbox{{$row->id}}" value="{{$row->id}}"
                                                                               @if($is_checked == 1) checked @endif
                                                                               >
                                                                        <label class="form-check-label" for="checkbox{{$row->id}}"></label>
                                                                    </div>
                                                                </div>
                                                                <input type="text" class="form-control number_allowed_only" name="completed_price[{{$row->id}}]"  value="{{$price}}" aria-label="Text input with checkbox">
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--                                        -->
                                        @endforeach



                                    </div>
                                </div>

                                <div class="form-actions">

                                    <div class="card-body border-top">
                                        <button type="submit" class="btn btn-primary" id='submit_button' name='submit_button'>
                                            Save
                                        </button>
                                        <a type="button" class="btn bg-danger-subtle text-danger ms-6" href="{{url('/')}}/admin/masters/case_package">
                                            Cancel
                                        </a>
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

@section('popup_models')

@endsection

@section('scripts')

<script src="{{url('/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/assets/js/datatable/datatable-basic.init.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>


<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>

<!-- This Page JS -->
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.full.min.js"></script>
<script src="{{url('/')}}/assets/libs/select2/dist/js/select2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/select2.init.js"></script>

<script>
setTimeout(function () {
    $('.masters_nav').addClass('active');
}, 200);



$('#save_form').on('submit', (function (e) {
    e.preventDefault();
    $('.form-control-feedback').text('');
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

            if (data.status == true) {
                $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                toastr.success("Record saved Successfully", "");
                setTimeout(function () {
                    window.location.href = "{{url('/admin/masters/case_package')}}";
                }, 1000);
            } else {
                $('#error_message').html('<center><span class="text-danger">' + data.message + '</span></center>');
                return false;

            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                $('.error-text').text(''); // clear old errors
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    console.log(key)
                    $('#error-' + key).text(value[0]);
                });
            }

            $('#submit_button').html("Save");
            console.log(data);
            $('#submit_button').attr('disabled', false);

        }
    }); // ajax end
}));

</script>

@endsection


