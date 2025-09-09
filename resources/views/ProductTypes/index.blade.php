@extends('layouts.app')

@section('content')
@section('css')
<link rel="stylesheet" href="{{url('/')}}/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.css">
@endsection


<div class="body-wrapper">
    <div class="container-fluid">
        <!--        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                            <div class="card-body px-4 py-3">
                                <div class="row align-items-center">
                                    <div class="col-9">
                                        <h4 class="fw-semibold mb-8">Datatable Basic</h4>
                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a class="text-muted text-decoration-none" href="../main/index.html">Home</a>
                                                </li>
                                                <li class="breadcrumb-item" aria-current="page">Datatable Basic</li>
                                            </ol>
                                        </nav>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-center mb-n5">
                                            <img src="../assets/images/breadcrumb/ChatBc.png" alt="modernize-img" class="img-fluid mb-n4" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->
        <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Product Types
                        <span style="float: right"><button class="btn btn-primary w-100 btn-sm" id="add_model" data-bs-toggle="modal" data-bs-target="#SaveModal" data-bs-whatever="@mdo">+ Add</button></span>
                    </h4>
                    <p class="card-subtitle mb-3">
                        Masters Product Type listing to manage for Category and Products

                    </p>

                    <div class="table-responsive">
                        <table id="zero_config1" class="table table-striped table-bordered text-nowrap align-middle">
                            <thead>
                                <!-- start row -->
                                <tr>
                                    <th hidden>Id</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                                <!-- end row -->
                            </thead>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

@endsection

@section('popup_models')
<div class="modal fade" id="SaveModal" tabindex="-1" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog modal-dialog-centered " role="document">
        <div class="modal-content">
            <form action="{{url('/product_type/save')}}" method="post" id="save_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" class="form-control" id="edit_id" name="edit_id">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="exampleModalLabel1">
                        Add Product Types
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="recipient-name" class="mb-2">Product Type:</label>
                        <input type="text" class="form-control" id="product_type_name" name="product_type_name" placeholder="Enter product type name">

                    </div>
                    <div class="mb-1">
                        <center><span id="error_message"></span></center>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-danger-subtle text-danger " data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="submit" class="btn btn-success" name="submit_button" id="submit_button">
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
    action_url = "{{ url('/product_type/list') }}";
    var table = $('#zero_config1').DataTable({
        processing: true,
        serverSide: true,
        order: [[0, "desc"]],
        ajax: action_url,
        dom: 'Bfrtip',

        buttons: [
            'colvis'
        ],
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'product_type_name', name: 'product_type_name', render: function (data, type, full, meta) {
                    return data;
                }
            },
            {data: 'status', name: 'status', render: function (data, type, full, meta) {
                    if (data == 1) {
                        html = '<span class="badge bg-primary-subtle text-primary">Active</span>';
                    } else {
                        html = '<span class="badge bg-danger-subtle text-danger">In-Active</span>';
                    }
                    return html;
                }
            },

            {data: 'created_at', name: 'created_at', render: function (data, type, full, meta) {
                    html = "";
                    return data;
                }
            },
            {data: 'created_at', name: 'created_at', render: function (data, type, full, meta) {
                    id = full['id'];
                    product_type_name = full['product_type_name'];
                    html = "<a href='javascript:;' class='btn btn-primary btn-sm edit' data-id='" + id + "' data-name='" + product_type_name + "'><i class='fas fa-edit'></i></a> &nbsp";
                    html += "<a href='javascript:;' class='btn btn-danger btn-sm delete_record' data-id='" + id + "'><i class='fas fa-trash'></i></a>";
                    return html;
                }
            }
        ]
    });

    $("body").on('click', '.edit', function () {
        $('#product_type_name').val('');
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
        $('#exampleModalLabel1').html('Edit Product Type');
        $('#edit_id').val(id);
        $('#product_type_name').val(name);
        $('#SaveModal').modal('show');

    });
    $("body").on('click', '#add_model', function () {
        $('#product_type_name').val('');
        $('#edit_id').val('');
        $('#exampleModalLabel1').html('Add Product Type');
    });
    $("body").on('click', '.delete_record', function () {
        var id = $(this).attr('data-id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#1cbb8c",
            cancelButtonColor: "#f14e4e",
            confirmButtonText: "Yes, delete it!"
        }).then(function (t) {
            if (t.isConfirmed == false) {

            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ url('/product_type/delete') }}",
                    type: "POST",
                    data: {
                        id: id
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    cache: false,
                    dataType: 'json',
                    success: function (result) {
                        toastr.success("Record deleted Successfully", "");
                        url = action_url;
                        table.ajax.url(url);
                        table.draw();
                    }
                });
            }
        });
    });
    $('#save_form').on('submit', (function (e) {
        e.preventDefault();

        //        $('body').on('click', '#btn_save', function () {
        var name = $('#product_type_name').val().trim();
        $('#error_message').html('');
        if (!name) {
            $('#error_message').html('<center><span class="text-danger">Please enter product type name!</span></center>');
            setTimeout(function () {
                $('#error_message').html('');
            }, 2000);

            return false;
        }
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
                    $('#error_message').html('<center><span class="text-danger">' + data.message + '</span></center>');
                    return false;
                } else {
                    $('#product_type_name').val('');
                    $('#SaveModal').modal('hide');
                    toastr.success("Record Saved Successfully", "");
                    url = action_url;
                    table.ajax.url(url);
                    table.draw();

                }
            },
            error: function (data) {
                // disabled_false_button('#submit_button');
                $('#submit_button').html("Save");
                console.log(data);
                $('#submit_button').attr('disabled', false);

            }
        }); // ajax end
    }));
});
setTimeout(function () {
    $('.masters_nav').addClass('active');
}, 20);

/****************************************
 *       Basic Table                   *
 ****************************************/
//$(document).ready(function () {
//    $('#zero_config1').DataTable({
//        order: [[0, 'desc']]
//    });
//});

</script>

@endsection


