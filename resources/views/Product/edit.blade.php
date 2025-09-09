@extends('layouts.app')

@section('content')
@section('css')
<link rel="stylesheet" href="{{url('/')}}/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.css">
@endsection

<div class="body-wrapper">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="border-bottom title-part-padding">
                        <h4 class="card-title mb-0">
                            @if(!empty($ProductsDetails->product_name))
                            Edit {{$ProductsDetails->product_name}}
                            @endif
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{url('/products/save')}}" method="post" id="save_form" enctype="multipart/form-data">
                            @csrf
                            <input type='hidden' name='edit_id' id='edit_id'
                                   @if(!empty($ProductsDetails->id))
                            value='{{$ProductsDetails->id}}'
                            @endif
                            />
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" for="validationDefault01">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Product Name"
                                           @if(!empty($ProductsDetails->product_name))
                                    value='{{$ProductsDetails->product_name}}'
                                    @endif
                                    required />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault02">Product Type</label>
                                    <select class="form-control select2 " id="product_type_id" name="product_type_id" required>
                                        <option value="">--Please Select--</option>
                                        @foreach($ProductTypeMasters as $row)
                                        <option value="{{$row->id}}"
                                                @if(!empty($ProductsDetails->product_type_id))
                                            @if($ProductsDetails->product_type_id == $row->id)
                                            selected=selected
                                            @endif
                                            @endif
                                            >{{$row->product_type_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault02">Category Type</label>
                                    <select class="form-control select2 " id="category_master_id" name="category_master_id" required>
                                        <option value="">--Please Select--</option>
                                        @foreach($CategoryMasters as $row)
                                        <option value="{{$row->id}}"
                                                @if(!empty($ProductsDetails->category_master_id))
                                            @if($ProductsDetails->category_master_id == $row->id)
                                            selected=selected
                                            @endif
                                            @endif
                                            >{{$row->category_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault01">Packing Material</label>
                                    <input type="text" class="form-control" id="packing_material" name="packing_material" placeholder="Packing Material" required
                                           @if(!empty($ProductsDetails->packing_material))
                                    value='{{$ProductsDetails->packing_material}}'
                                    @endif
                                    />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault01">Weight</label>
                                    <input type="text" class="form-control" id="weight" name="weight" placeholder="Weight" required
                                           @if(!empty($ProductsDetails->weight))
                                    value='{{$ProductsDetails->weight}}'
                                    @endif
                                    />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault01">Cost Price</label>
                                    <input type="text" class="form-control" id="cost_price" name="cost_price" placeholder="Cost Price" required
                                           @if(!empty($ProductsDetails->cost_price))
                                    value='{{$ProductsDetails->cost_price}}'
                                    @endif
                                    />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="validationDefault01">Selling Price</label>
                                    <input type="text" class="form-control" id="selling_price" name="selling_price" placeholder="Selling Price" required
                                           @if(!empty($ProductsDetails->selling_price))
                                    value='{{$ProductsDetails->selling_price}}'
                                    @endif
                                    />
                                </div>
                            </div>
                            <!--                            <div class="form-group">
                                                            <div class="form-check">
                                                                <input type="checkbox" class="form-check-input" id="customControlAutosizing" />
                                                                <label class="form-check-label" for="customControlAutosizing">Agree to terms and
                                                                    conditions</label>
                                                            </div>
                                                        </div>-->
                             <a href="{{url('/products')}}" class="btn bg-danger-subtle text-danger ">
                        Cancel
                    </a>
                             <button type="submit" class="btn btn-success" name="submit_button" id="submit_button">
                        Save
                    </button>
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

<script src="{{url('/')}}/assets/js/plugins/bootstrap-validation-init.js"></script>
<script>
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
                toastr.error(data.message, "");
                return false;
            } else {
                toastr.success("Record Saved Successfully", "");

                setTimeout(function(){
                    window.location.href="{{url('/products')}}";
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


