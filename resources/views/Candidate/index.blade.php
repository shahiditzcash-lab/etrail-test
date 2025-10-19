@extends('layouts.app')

@section('content')
<style>
    .redirect_url{
        cursor: pointer;
    }
</style>
<div class="body-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 col-xl-12  col-lg-12  col-md-12">
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="position-relative">
                        <div class="border border-2 border-primary rounded-circle">
                            <img src="{{asset('assets/images/profile/user-1.jpg')}}?t={{time()}}" class="rounded-circle m-1" alt="user1" width="60">
                        </div>
<!--                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-primary"> 3
                            <span class="visually-hidden">unread messages</span>
                        </span>-->
                    </div>
                    <div>
                        <h3 class="fw-semibold">{{Auth::user()->candidate_title}} {{Auth::user()->name}}
                        </h3>
                        <span>Cheers, and happy activities - {{date('M d,Y',strtotime(Auth::user()->created_at))}}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Dear {{Auth::user()->candidate_title}}&nbsp;{{Auth::user()->name}}&nbsp;&nbsp;&nbsp;! 🎉</h5>
                        <p class="mt-3">We are committed to ensuring a smooth and efficient verification process for you.</p>
                        <p>Please make sure to fill in all the necessary details accurately and upload the required documents promptly.</p>
                        <p>If you have any questions or need assistance, feel free to contact our support team.</p> 
                        <a href="{{url('/')}}/candidate/form/personal_info"><button class="btn btn-primary">Click  here to start fill out form! 🚀</button></a>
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

<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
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


$('.redirect_url').on('click', function () {
    redirect_url = $(this).attr('data-url');
    window.location.href = redirect_url;
});


</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var investments = {
            series: [
                {
                    name: "BTC",
                    data: [3500, 1000, 4000, 2500, 3500, 1500, 2500, 1900, 3500, 2000, 4500],
                },
                {
                    name: "ETH",
                    data: [3000, 2100, 3500, 1000, 2000, 1000, 5000, 2000, 1100, 2500, 3300],
                },
            ],
            chart: {
                fontFamily: "inherit",
                foreColor: "#adb0bb",
                height: 325,
                type: "line",
                toolbar: {
                    show: false,
                },
            },
            legend: {
                show: false,
            },
            stroke: {
                width: 4,
                curve: "smooth",
            },
            grid: {
                borderColor: "transparent",
            },
            colors: ["var(--bs-primary)", "var(--bs-secondary)"],
            fill: {
                type: "gradient",
                gradient: {
                    shade: "dark",
                    gradientToColors: ["#6993ff"],
                    shadeIntensity: 1,
                    type: "horizontal",
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100],
                },
            },
            markers: {
                size: 0,
            },
            xaxis: {
                type: 'category',
                categories: [
                    "Jan", "Feb", "Mar", "Apr", "May", "Jun", "July", "Aug", "Sept", "Oct", "Nov"
                ],
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false,
                }
            },
            tooltip: {
                theme: "dark",
            },
        };
        new ApexCharts(document.querySelector("#investments"), investments).render();
    });
</script>
@endsection
