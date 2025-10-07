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
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-primary-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-primary d-flex align-items-center justify-content-center">
                                <i class="cc BTC text-white fs-7" title="BTC"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Total Cases</h6>
                            <div class="ms-auto text-primary d-flex align-items-center">
                                <i class="ti ti-trending-up text-primary fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 2.30%</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">0.1245</h3>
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
                            <h6 class="mb-0 ms-3">In Progress</h6>
                            <div class="ms-auto text-danger d-flex align-items-center">
                                <i class="ti ti-trending-up text-danger fs-6 me-1"></i>
                                <span class="fs-2 fw-bold">+ 3.20%</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">0.5620</h3>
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
                            <h6 class="mb-0 ms-3">Completed</h6>
                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-success fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-success">+ 3.20%</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">1.200</h3>
                            <span class="fw-bold">$1,100.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-warning-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-warning d-flex align-items-center justify-content-center">
                                <i class="cc XRP text-white fs-7" title="XRP"></i>
                            </div>
                            <h6 class="mb-0 ms-3">Required Attention</h6>
                            <div class="ms-auto text-info d-flex align-items-center">
                                <i class="ti ti-trending-down text-warning fs-6 me-1"></i>
                                <span class="fs-2 fw-bold text-warning">+ 2.20%</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">1.150</h3>
                            <span class="fw-bold">$2,150.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">

                <div class="card">
                    <div class="card-body pb-2">
                        <div class="d-md-flex align-items-center gap-3 justify-content-between mb-3">
                            <div>
                                <h4 class="card-title fw-semibold">Check Status Overview</h4>
                                <p class="card-subtitle">What Are the Risks of Check Status?</p>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-4 mt-md-0">
                                <div class="dropdown">
                                    <button class="btn bg-primary-subtle dropdown-toggle" type="button" id="invest1" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="cc BTC me-1" title="BTC"></i> Drop Down 1
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="invest1">
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)">
                                                <i class="cc ETH me-1" title="ETH"></i> Drop Down 2
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)">
                                                <i class="cc LTC me-1" title="LTC"></i> Drop Down 3
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)">
                                                <i class="cc XRP me-1" title="XRP"></i> Drop Down 4
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <div id="investments" class="mx-n8" style="min-height: 340px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Recent Activity</h5>
                        <p class="card-subtitle">Preparation for the Recent Activity</p>
                        <div class="mt-9 py-6 d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary-subtle text-primary rounded-circle round d-flex align-items-center justify-content-center">
                                <i class="ti ti-map-pin fs-6"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold">Trip to Singapore</h6>
                                <span class="fs-3">working on</span>
                            </div>
                            <div class="ms-auto">
                                <span class="fs-2">12:00 AM</span>
                            </div>
                        </div>
                        <div class="py-6 d-flex align-items-center">
                            <div class="flex-shrink-0 bg-danger-subtle text-danger rounded-circle round d-flex align-items-center justify-content-center">
                                <i class="ti ti-bookmark fs-6"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold">Archived Data</h6>
                                <span class="fs-3">working on</span>
                            </div>
                            <div class="ms-auto">
                                <span class="fs-2">3:52 PM</span>
                            </div>
                        </div>
                        <div class="py-6 d-flex align-items-center">
                            <div class="flex-shrink-0 bg-success-subtle text-success rounded-circle round d-flex align-items-center justify-content-center">
                                <i class="ti ti-microphone fs-6"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold">Meeting with Client</h6>
                                <span class="fs-3">working on</span>
                            </div>
                            <div class="ms-auto">
                                <span class="fs-2">4:50 PM</span>
                            </div>
                        </div>
                        <div class="py-6 d-flex align-items-center">
                            <div class="flex-shrink-0 bg-warning-subtle text-warning rounded-circle round d-flex align-items-center justify-content-center">
                                <i class="ti ti-cast fs-6"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-semibold ">Screening Task Team</h6>
                                <span class="fs-3">working on</span>
                            </div>
                            <div class="ms-auto">
                                <span class="fs-2">5:10 PM</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card w-100">
                <div class="card-body p-4">
                  <div class="d-flex align-items-center justify-content-between">
                    <div>
                      <h4 class="card-title fw-semibold">Case Tracking</h4>
                      <p class="card-subtitle">Registered Candidate history</p>
                    </div>
                    <div class="dropdown">
                      <button class="btn btn-light" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="flag-icon flag-icon-us me-1" title="us"></i> Drop Down 1 <i class="ti ti-chevron-down ms-1"></i>
                      </button>
                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li>
                          <a class="dropdown-item" href="javascript:void(0)">
                            <i class="flag-icon flag-icon-us me-1" title="us"></i> 1
                          </a>
                        </li>
                        <li>
                          <a class="dropdown-item" href="javascript:void(0)">
                            <i class="flag-icon flag-icon-in me-1" title="in" id="in"></i> 2
                          </a>
                        </li>
                        <li>
                          <a class="dropdown-item" href="javascript:void(0)">
                            <i class="flag-icon flag-icon-fr me-1" title="fr" id="fr"></i> 3
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="card mt-4 mb-0 shadow-none">
                    <div class="table-responsive">
                      <table class="table mb-0 align-middle text-nowrap">
                        <thead>
                          <tr>
                            <th class="ps-0">Candidate Name</th>
                            <th>Case Id</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody class="text-dark ">
                          <tr>
                            <td class="ps-0">
                              <div class="d-flex align-items-center gap-3 fw-semibold">
                                <img src="../assets/images/profile/user-2.jpg" class="rounded-circle" alt="user" width="45"> Alan Walker Origins
                              </div>
                            </td>
                            <td>
                              <i class="cc ETH" title="ETH"></i> 18,670.21
                            </td>
                            <td class="text-danger"><span class="badge bg-primary-subtle text-primary">In-Active</span></td>
                            <td>18 Jul 2025</td>
                             <td><div class="dropdown">
                                <a class="text-decoration-none" href="javascript:void(0)" id="dd3" data-bs-toggle="dropdown" aria-expanded="false">
                                  <i class="ti ti-dots fs-4"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dd3" style="">
                                  <li>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0)">
                                      <i class="ti ti-link me-1 fs-6"></i> Edit
                                    </a>
                                  </li>
                                </ul>
                              </div></td>
                          </tr>
                          <tr>
                            <td class="ps-0">
                              <div class="d-flex align-items-center gap-3 fw-semibold">
                                <img src="../assets/images/profile/user-3.jpg" class="rounded-circle" alt="user" width="45"> The StarSharks NFTs
                              </div>
                            </td>
                            <td>
                              <i class="cc ETH" title="ETH"></i> 15,880.20
                            </td>
                            <td class="text-danger"><span class="badge bg-success-subtle text-success">Active</span></td>
                            <td>18 Sept 2025</td>
                            <td><div class="dropdown">
                                <a class="text-decoration-none" href="javascript:void(0)" id="dd3" data-bs-toggle="dropdown" aria-expanded="false">
                                  <i class="ti ti-dots fs-4"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dd3" style="">
                                  <li>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0)">
                                      <i class="ti ti-link me-1 fs-6"></i> Edit
                                    </a>
                                  </li>
                                </ul>
                              </div></td>
                          </tr>
                          <tr>
                            <td class="ps-0">
                              <div class="d-flex align-items-center gap-3 fw-semibold">
                                <img src="../assets/images/profile/user-4.jpg" class="rounded-circle" alt="user" width="45"> Sacred Realm
                              </div>
                            </td>
                            <td>
                              <i class="cc ETH" title="ETH"></i> 14,920.20
                            </td>
                            <td class="text-danger"><span class="badge bg-warning-subtle text-warning">Not Verified</span></td>
                            <td>18 Jul 2025</td>
                             <td><div class="dropdown">
                                <a class="text-decoration-none" href="javascript:void(0)" id="dd3" data-bs-toggle="dropdown" aria-expanded="false">
                                  <i class="ti ti-dots fs-4"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dd3" style="">
                                  <li>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0)">
                                      <i class="ti ti-link me-1 fs-6"></i> Edit
                                    </a>
                                  </li>
                                </ul>
                              </div></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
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
