@extends('layouts.app')

@section('content')
<style>
    .redirect_url{
        cursor: pointer;
    }
</style>
<div class="body-wrapper">
    <div class="container-fluid">
        <!--  Owl carousel -->
        <div class="row">
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-primary-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-primary d-flex align-items-center justify-content-center">
                                <i class="cc BTC text-white fs-7" title="BTC"></i>
                            </div>
                            <h6 class="mb-0 ms-3">One View</h6>
<!--                            <div class="ms-auto text-primary d-flex align-items-center">
                                <i class="ti ti-trending-up text-primary fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 2.30%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">0.1245</h3>-->
                            <span class="fw-bold">$1,015.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-danger-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-danger d-flex align-items-center justify-content-center">
                                <i class="cc ETH text-white fs-7" title="ETH"></i>
                            </div>
                            <h6 class="mb-0 ms-3">In Process</h6>
<!--                            <div class="ms-auto text-danger d-flex align-items-center">
                                <i class="ti ti-trending-up text-danger fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 3.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
<!--                            <h3 class="mb-0 fw-semibold fs-7">0.5620</h3>-->
                            <span class="fw-bold">$2,110.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-success-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-success d-flex align-items-center justify-content-center">
                                <i class="cc LTC text-white fs-7" title="LTC"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Doc Required</h6>
<!--                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-success fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-success">+ 3.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">1.200</h3>-->
                            <span class="fw-bold">$1,100.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 redirect_url" data-url="{{url('/client/initiate_verification')}}">
                <div class="card bg-warning-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-warning d-flex align-items-center justify-content-center">
                                <i class="cc XRP text-white fs-7" title="XRP"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Pending Validation</h6>
<!--                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-warning fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-warning">+ 2.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">1.150</h3>-->
                            <span class="fw-bold">$2,150.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-warning-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-warning d-flex align-items-center justify-content-center">
                                <i class="cc XRP text-white fs-7" title="XRP"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Reports</h6>
<!--                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-warning fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-warning">+ 2.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">1.150</h3>-->
                            <span class="fw-bold">$2,150.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-success-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-success d-flex align-items-center justify-content-center">
                                <i class="cc LTC text-white fs-7" title="LTC"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Post Employment Checks</h6>
<!--                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-success fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-success">+ 3.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">1.200</h3>-->
                            <span class="fw-bold">$1,100.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-danger-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-danger d-flex align-items-center justify-content-center">
                                <i class="cc ETH text-white fs-7" title="ETH"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Rejected Cases</h6>
<!--                            <div class="ms-auto text-danger d-flex align-items-center">
                                <i class="ti ti-trending-up text-danger fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 3.20%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <!--<h3 class="mb-0 fw-semibold fs-7">0.5620</h3>-->
                            <span class="fw-bold">$2,110.00</span>
                        </div>
                    </div>
                </div>
            </div>

<div class="col-sm-6 col-xl-3">
                <div class="card bg-primary-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-primary d-flex align-items-center justify-content-center">
                                <i class="cc BTC text-white fs-7" title="BTC"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Invitation Pending</h6>
<!--                            <div class="ms-auto text-primary d-flex align-items-center">
                                <i class="ti ti-trending-up text-primary fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 2.30%</span>
                            </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">0.1245</h3>
                            <span class="fw-bold">$1,015.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  Row 1 -->

    </div>
</div>

@endsection


@section('js')
<script src="{{url('/')}}/assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="{{url('/')}}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>

<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>
@endsection
@section('scripts')
<script>
setTimeout(function () {
    $('.dashboard_nav').addClass('active');
}, 20);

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


$('.redirect_url').on('click',function(){
   redirect_url = $(this).attr('data-url');
   window.location.href=redirect_url;
});


</script>
@endsection
