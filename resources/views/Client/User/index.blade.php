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
                                Team Users
                            </h4>
                            <p class="card-subtitle mb-3">
                                Registered Team Users listing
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

                            <a class="btn btn-primary w-100 btn-sm" id="add_model" href="{{url('/client/users/add')}}">+ Add</a>

                        </div>
                    </div>


                    <div class="table-responsive">
                        <table  class="table  table-bordered">
                            <thead>
                                <!-- start row -->
                                <tr>
                                    <th hidden>Id</th>
                                    <th>Name</th>

                                    <th>Mobile Number</th>
                                    <!--<th>Gender</th>-->
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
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

@endsection

@section('scripts')

<script src="{{url('/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/assets/js/datatable/datatable-basic.init.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>


<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>



<script>


$(function () {

    $('body').on('click', '#load_more', function () {
        page_number = parseInt($('#page_number').val()) + 1;
        $('#page_number').val(page_number);
        var search = $('#search').val();
        $('#load_more').html('<center>Loading ...</center>');

        load_user_record(0);
    });
    $('#load_list').html('');
    $('body').on('click', '#search_button', function () {
        $('#page_number').val(1);

        $('#load_list').html('<tr><td colspan="9"><h5><center>Please wait, We are fetching your record!<center></h5></td></tr>');
        $('#load_more').css("display", "none");
        load_user_record(1);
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
                var action_url = "{{ url('/client/users/delete_record') }}";
                $.ajax({
                    type: 'POST',
                    url: action_url,
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: (data) => {

                        $('#qtr_' + index).remove();
                        //toastr.success("Record deleted Successfully", "");
                        Swal.fire("Deleted!", "Your record has been deleted.", "success");
                        load_user_record(1);
                    },
                    error: function (data) {

                    }
                });

            }
        });


        /* */

    });


    load_user_record(0);
    function load_user_record(type) {


        var search = $('#search').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var action_url = "{{ url('/client/users/list') }}";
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
    $('.teams_nav').addClass('active');
}, 200);
</script>

<!-- Example in a Blade template (Laravel) -->
@if (session('back_message'))
<script>
    toastr.error("{{ session('back_message') }}", "");
</script>

@endif

@endsection


