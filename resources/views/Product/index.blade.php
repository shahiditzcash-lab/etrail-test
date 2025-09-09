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
                        Products
                        <span style="float: right"><a class="btn btn-primary w-100 btn-sm" href="{{url('/')}}/products/add">+ Add</a></span>
                    </h4>
                    <p class="card-subtitle mb-3">
                        Products listing to manage for Customers record
                    </p>

                    <div class="table-responsive">
                        <table id="zero_config1" class="table table-striped table-bordered text-nowrap align-middle">
                            <thead>
                                <!-- start row -->
                                <tr>
                                    <th hidden>Id</th>
                                    <th>Name</th>
                                    <th>Product Type</th>
                                    <th>Cost Price</th>
                                    <th>Selling Price</th>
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


@endsection

@section('scripts')

<script src="{{url('/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/assets/js/datatable/datatable-basic.init.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>


<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>


<script>

$(function () {
    action_url = "{{ url('/products/list') }}";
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
            {data: 'product_name', name: 'product_name', render: function (data, type, full, meta) {
                    return data;
                }
            },
            {data: 'product_type_name', name: 'product_type_name', render: function (data, type, full, meta) {
                    return data;
                }
            },
            {data: 'cost_price', name: 'cost_price', render: function (data, type, full, meta) {
                    return data;
                }
            },
            {data: 'selling_price', name: 'selling_price', render: function (data, type, full, meta) {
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
                    product_name = full['product_name'];
                    edit_url = "{{url('/')}}/products/edit/"+id;
                    html = "<a href='"+edit_url+"' class='btn btn-primary btn-sm' data-id='" + id + "' data-name='" + product_name + "'><i class='fas fa-edit'></i></a> &nbsp";
                    html += "<a href='javascript:;' class='btn btn-danger btn-sm delete_record' data-id='" + id + "'><i class='fas fa-trash'></i></a>";
                    return html;
                }
            }
        ]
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
                    url: "{{ url('/products/delete') }}",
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


