@extends('layouts.app')

@section('content')
@section('css')
<link rel="stylesheet" href="{{url('/')}}/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.css">

@endsection


<div class="body-wrapper">
    <div class="container-fluid">
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            <h4 class="card-title">
                                Team Users Roles
                            </h4>
                            <p class="card-subtitle mb-3">
                                Registered Team Users Roles listing
                            </p>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 mb-3">

                            <div class="form-group">
                                <input type="search" class="form-control" id="search" name="search"  >
                            </div>

                        </div>
                        <div class="col-xl-1 col-lg-1 col-md-1 col-sm-6 col-6 mb-3">

                            <a href="javascript:;"  id="search_button" class="btn btn-primary w-100 btn-sm"  >Search</a>

                        </div>
                        <div class="col-xl-1 col-lg-1 col-md-1 col-sm-6 col-6 mb-3">
                            <a href="javascript:;" class="btn btn-primary btn-sm add_record" data-bs-toggle="modal" data-bs-target="#RolesModal" data-bs-whatever="@fat">
                                + Add
                            </a>
                            <!--<a class="btn btn-primary w-100 btn-sm" id="add_model" href="javascript:;">+ Add</a>-->

                        </div>
                    </div>


                    <div class="table-responsive">
                        <table  class="table  table-bordered">
                            <thead>
                                <!-- start row -->
                                <tr>
                                    <th hidden>Id</th>
                                    <th>Name</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Permission</th>
                                    <th class="text-center">Action</th>
                                </tr>


                                <!-- end row -->
                            </thead>
                            <tbody id="load_list">

                            </tbody>
                        </table>
                    </div>
                    <div id="page_numbers_div" style="margin-top: 10px;">
                        <center>
                            <input type="hidden" name="page_number" id="page_number" value="1"/>
                            <p>
                                <a href="javascript:void(0);" class="btn btn-info btn-sm" id="load_more" >Load More</a>
                            </p>
                        </center>
                    </div>

                </div>
            </div>


        </div>
    </div>
</div>

@endsection

@section('popup_models')
<div class="modal fade" id="RolesModal" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{url('/')}}/client/roles/save" method="post" id="save_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="RolesModalLabel">

                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <input type="hidden" class="form-control" id="edit_id" name="edit_id">

                    <div class="mb-3">
                        <label for="recipient-name" class="">Name:</label>
                        <input type="text" class="form-control mt-2" id="role_name" name="role_name" required>
                        <small class="form-control-feedback text-danger" id="error-role_name" >
                        </small>

                    </div>
                    <div class="mb-3">
                        <label for="message-text" class="">Status:</label>
                        <select name="status" id="status" class="form-control mt-2" required="">
                            <option value="">--Select Status--</option>
                            <option value="1">Active</option>
                            <option value="0">In-Active</option>
                        </select>
                        <small class="form-control-feedback text-danger" id="error-status" >
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-primary" id='submit_button' name='submit_button'>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script src="{{url('/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/assets/js/datatable/datatable-basic.init.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>


<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>



<script>


$(function () {


    $('body').on('click', '.add_record', function () {
        $('#save_form')[0].reset();
         $('#edit_id').val('');
        $('#RolesModalLabel').html("Add Role");
    });
    $('body').on('click', '.edit_record', function () {
        $('#save_form')[0].reset();

        id = $(this).attr('data-id');
        name = $(this).attr('data-name');
        status = $(this).attr('data-status');
        $('#edit_id').val(id);
        $('#role_name').val(name);
        $('#RolesModalLabel').html("Edit " + name);
        $("#status").val(status).trigger("change");


          $('#RolesModal').modal('show');

    });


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
                    load_record(1);
                    $('#error_message').html('<center><h4 class="text-success">' + data.message + '</h4></center>');
                    toastr.success("Record saved Successfully", "");
                    $('#RolesModal').modal('hide');
                } else {
                    toastr.error(data.message, "");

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
                //  toastr.error("Something went wrong!", "");
                $('#submit_button').attr('disabled', false);
                $('#submit_button').html("Save");

            }
        }); // ajax end
    }));




    $('body').on('click', '#load_more', function () {
        page_number = parseInt($('#page_number').val()) + 1;
        $('#page_number').val(page_number);
        var search = $('#search').val();
        $('#load_more').html('<center>Loading ...</center>');

        load_record(0);
    });
    $('#load_list').html('');
    $('body').on('click', '#search_button', function () {
        $('#page_number').val(1);

        $('#load_list').html('<tr><td colspan="9"><h5><center>Please wait, We are fetching your record!<center></h5></td></tr>');
        $('#load_more').css("display", "none");
        load_record(1);
    });



$('body').on('click', '.delete_record', function () {

    var id = $(this).attr('data-id');
    var index = $(this).attr('data-index');

    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.value) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var action_url = "{{ url('/client/roles/delete_record') }}";
            $.ajax({
                type: 'POST',
                url: action_url,
                data: {
                    id: id
                },
                dataType: "json",
                success: (data) => {
   load_record(1);
                    $('#qtr_' + index).remove();
                    //toastr.success("Record deleted Successfully", "");
                    Swal.fire("Deleted!", "Your record has been deleted.", "success");

                },
                error: function (data) {

                }
            });

        }
    });

});
    load_record(0);
    function load_record(type) {


        var search = $('#search').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var action_url = "{{ url('/client/roles/list') }}";
        $.ajax({
            type: 'POST',
            url: action_url,
            data: {
                search: search,
                page_number: $('#page_number').val(),
            },
            dataType: "json",
            success: (data) => {
                page_number = parseInt(data.current_page);
                // console.log(data);
                if (type == 1) {
                    $('#load_list').html('');
                }

                $('#load_list').append(data.html);
                $('#load_more').html('Load More');
                $('#page_number').val(page_number);
                $('#total_page_number_winner').val(data.total_page);

                if (data.total_records < 10) {
                    $('#load_more').css("display", "none");
                } else {
                    $('#load_more').css("display", "");
                }
            },
            error: function (data) {

            }
        });
    }
});
setTimeout(function () {
    $('.settings_nav').addClass('active');
}, 200);
</script>


@endsection


