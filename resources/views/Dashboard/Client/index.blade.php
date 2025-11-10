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
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M3 12c0 -4.97 4.03 -9 9 -9c4.97 0 9 4.03 9 9c0 4.97 -4.03 9 -9 9c-4.97 0 -9 -4.03 -9 -9Z"/><path stroke-dasharray="14" stroke-dashoffset="14" d="M8 12l3 3l5 -5"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="14;0"/></path></g></svg>
                            </div>
                            <h6 class="mb-0 ms-3">One View</h6>
                            <!--                            <div class="ms-auto text-primary d-flex align-items-center">
                                                            <i class="ti ti-trending-up text-primary fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold">+ 2.30%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$1,015.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-danger-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-danger d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><mask id="SVG72LTUchX"><path fill="none" stroke="#fff" stroke-dasharray="48" stroke-dashoffset="48" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.64 19.36c-3.52 -3.51 -3.52 -9.21 0 -12.72c3.51 -3.52 9.21 -3.52 12.72 -0c3.52 3.51 3.52 9.21 0 12.72"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="48;0"/></path><g transform="rotate(-100 12 13)"><path d="M12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14Z"><animate fill="freeze" attributeName="d" begin="0.4s" dur="0.2s" values="M12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14Z;M17 13C17 15.7614 14.7614 18 12 18C9.23858 18 7 15.7614 7 13C7 10.2386 12 -2 12 -2C12 -2 17 10.2386 17 13Z"/></path><path fill="#fff" d="M12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14Z"><animate fill="freeze" attributeName="d" begin="0.4s" dur="0.2s" values="M12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14C12 14 12 14 12 14Z;M15 13C15 14.6568 13.6569 16 12 16C10.3431 16 9 14.6568 9 13C9 11.3431 12 2 12 2C12 2 15 11.3431 15 13Z"/></path><animateTransform attributeName="transform" begin="0.4s" dur="6s" repeatCount="indefinite" type="rotate" values="-100 12 13;65 12 13;65 12 13;65 12 13;30 12 13;10 12 13;0 12 13;35 12 13;55 12 13;65 12 13;75 12 13;15 12 13;-20 12 13;-100 12 13"/></g></mask><rect width="24" height="24" fill="currentColor" mask="url(#SVG72LTUchX)"/></svg>
                            </div>
                            <h6 class="mb-0 ms-3">In Progress</h6>
                            <!--                            <div class="ms-auto text-danger d-flex align-items-center">
                                                            <i class="ti ti-trending-up text-danger fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold">+ 3.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$2,110.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-success-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-success d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path fill="currentColor" fill-opacity="0" stroke-dasharray="64" stroke-dashoffset="64" d="M22 3v14c0 0.55 -0.45 1 -1 1h-14c-0.55 0 -1 -0.45 -1 -1v-14c0 -0.55 0.45 -1 1 -1h14c0.55 0 1 0.45 1 1Z"><animate fill="freeze" attributeName="fill-opacity" begin="1.9s" dur="0.15s" values="0;0.3"/><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="64;0"/></path><path stroke-dasharray="10" stroke-dashoffset="10" d="M10 6h8"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.7s" dur="0.2s" values="10;0"/></path><path stroke-dasharray="10" stroke-dashoffset="10" d="M10 10h8"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.9s" dur="0.2s" values="10;0"/></path><path stroke-dasharray="6" stroke-dashoffset="6" d="M10 14h5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.1s" dur="0.2s" values="6;0"/></path><path stroke-dasharray="36" stroke-dashoffset="36" d="M2 6v15c0 0.55 0.45 1 1 1h15"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.4s" dur="0.5s" values="36;0"/></path></g></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Doc Required</h6>
                            <!--                            <div class="ms-auto text-info d-flex align-items-center">
                                                            <i class="ti ti-trending-down text-success fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold text-success">+ 3.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$1,100.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-warning-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-warning d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><rect width="14" height="0" x="5" y="5" fill="currentColor"><animate fill="freeze" attributeName="height" begin="0.6s" dur="0.2s" values="0;3"/></rect><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="64" stroke-dashoffset="64" d="M12 4h7c0.55 0 1 0.45 1 1v14c0 0.55 -0.45 1 -1 1h-14c-0.55 0 -1 -0.45 -1 -1v-14c0 -0.55 0.45 -1 1 -1Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="64;0"/></path><path stroke-dasharray="4" stroke-dashoffset="4" d="M7 4v-2M17 4v-2"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="4;0"/></path><path stroke-dasharray="12" stroke-dashoffset="12" d="M7 11h10"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.2s" values="12;0"/></path><path stroke-dasharray="8" stroke-dashoffset="8" d="M7 15h7"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1s" dur="0.2s" values="8;0"/></path></g></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Pending Verification</h6>
                            <!--                            <div class="ms-auto text-info d-flex align-items-center">
                                                            <i class="ti ti-trending-down text-warning fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold text-warning">+ 2.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$2,150.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-primary-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-primary d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="20" stroke-dashoffset="20" d="M3 3v18"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="20;0"/></path><path stroke-dasharray="16" stroke-dashoffset="16" d="M7 12h13.5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.3s" dur="0.2s" values="16;0"/></path><path stroke-dasharray="12" stroke-dashoffset="12" d="M21 12l-7 7M21 12l-7 -7"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.5s" dur="0.2s" values="12;0"/></path></g></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Invitation Pending</h6>
                            <!--                            <div class="ms-auto text-primary d-flex align-items-center">
                                                            <i class="ti ti-trending-up text-primary fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold">+ 2.30%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$1,015.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-danger-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-danger d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><mask id="SVGZGvVhcgR"><g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="56" stroke-dashoffset="56" d="M12 4c4.42 0 8 3.58 8 8c0 4.42 -3.58 8 -8 8c-4.42 0 -8 -3.58 -8 -8c0 -4.42 3.58 -8 8 -8Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="56;0"/></path><circle cx="12" cy="12" r="0" fill="#fff" stroke="none"><animate fill="freeze" attributeName="r" begin="0.7s" dur="0.2s" values="0;4"/></circle><path stroke-dasharray="4" stroke-dashoffset="4" d="M12 4v0M20 12h0M12 20v0M4 12h0" opacity="0"><animate fill="freeze" attributeName="d" begin="1s" dur="0.2s" values="M12 4v0M20 12h0M12 20v0M4 12h0;M12 4v-2M20 12h2M12 20v2M4 12h-2"/><animate fill="freeze" attributeName="stroke-dashoffset" begin="1s" dur="0.2s" values="4;0"/><set fill="freeze" attributeName="opacity" begin="1s" to="1"/><animateTransform attributeName="transform" dur="30s" repeatCount="indefinite" type="rotate" values="0 12 12;360 12 12"/></path><path stroke="#000" stroke-dasharray="28" stroke-dashoffset="28" d="M-1 11h26" transform="rotate(45 12 12)"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.2s" dur="0.4s" values="28;0"/></path><path stroke-dasharray="28" stroke-dashoffset="28" d="M-2 13h26" transform="rotate(45 12 12)"><animate attributeName="d" dur="6s" repeatCount="indefinite" values="M-2 13h26;M0 13h26;M-2 13h26"/><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.2s" dur="0.4s" values="28;0"/></path></g></mask><rect width="24" height="24" fill="currentColor" mask="url(#SVGZGvVhcgR)"/></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Rejected Cases</h6>
                            <!--                            <div class="ms-auto text-danger d-flex align-items-center">
                                                            <i class="ti ti-trending-up text-danger fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold">+ 3.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$2,110.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-success-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-success d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="64" stroke-dashoffset="64" d="M12 3c4.97 0 9 4.03 9 9c0 4.97 -4.03 9 -9 9c-4.97 0 -9 -4.03 -9 -9c0 -4.97 4.03 -9 9 -9Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="64;0"/></path><path stroke-dasharray="8" stroke-dashoffset="8" d="M12 7v6"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="8;0"/><animate attributeName="stroke-width" begin="1.8s" dur="3s" keyTimes="0;0.1;0.2;0.3;1" repeatCount="indefinite" values="2;3;3;2;2"/></path><path stroke-dasharray="2" stroke-dashoffset="2" d="M12 17v0.01"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.2s" values="2;0"/><animate attributeName="stroke-width" begin="2.1s" dur="3s" keyTimes="0;0.1;0.2;0.3;1" repeatCount="indefinite" values="2;3;3;2;2"/></path></g></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Post Employment Checks</h6>
                            <!--                            <div class="ms-auto text-info d-flex align-items-center">
                                                            <i class="ti ti-trending-down text-success fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold text-success">+ 3.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$1,100.00</span>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card bg-warning-subtle shadow-none">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="round rounded text-bg-warning d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="64" stroke-dashoffset="64" d="M13 3l6 6v12h-14v-18h8"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="64;0"/></path><path stroke-dasharray="14" stroke-dashoffset="14" stroke-width="1" d="M12.5 3v5.5h6.5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.7s" dur="0.2s" values="14;0"/></path><path stroke-dasharray="4" stroke-dashoffset="4" d="M9 17v-3"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.9s" dur="0.2s" values="4;0"/></path><path stroke-dasharray="6" stroke-dashoffset="6" d="M12 17v-4"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.1s" dur="0.2s" values="6;0"/></path><path stroke-dasharray="6" stroke-dashoffset="6" d="M15 17v-5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.3s" dur="0.2s" values="6;0"/></path></g><path fill="currentColor" fill-opacity="0" d="M5 3H12.5V8.5H19V21H5V3Z"><animate fill="freeze" attributeName="fill-opacity" begin="1.6s" dur="0.15s" values="0;0.3"/></path></svg>
                            </div>
                            <h6 class="mb-0 ms-3">Reports</h6>
                            <!--                            <div class="ms-auto text-info d-flex align-items-center">
                                                            <i class="ti ti-trending-down text-warning fs-6 me-1"></i>
                                                            <span class="fs-2 fw-bold text-warning">+ 2.20%</span>
                                                        </div>-->
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-4">
                            <h3 class="mb-0 fw-semibold fs-7">{{rand(111,999)}}</h3>
                            <!--<span class="fw-bold">$2,150.00</span>-->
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
                            <form class="position-relative">
                                <input type="search" class="form-control search-chat py-2 ps-5" id="text-srh" placeholder="Search By Case Id and Name">
                                    <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                            </form>
                        </div>
                        <div class="card mt-4 mb-0 shadow-none">
                            <ul class="nav nav-underline" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="active-tab" data-bs-toggle="tab" href="#active" role="tab" aria-controls="active" aria-expanded="true">
                                        <span>Active</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="link1-tab" data-bs-toggle="tab" href="#link1" role="tab" aria-controls="link1">
                                        <span>In-Active</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="link2-tab" data-bs-toggle="tab" href="#link2" role="tab" aria-controls="link2">
                                        <span>Not Verified</span>
                                    </a>
                                </li>
                                <!--                                <li class="nav-item">
                                                                    <a class="nav-link disabled">Disabled</a>
                                                                </li>-->
                            </ul>
                            <div class="tab-content tabcontent-border p-3" id="myTabContent">
                                <div role="tabpanel" class="tab-pane fade show active" id="active" aria-labelledby="active-tab">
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

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="link1" role="tabpanel" aria-labelledby="link1-tab">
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

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="link2" role="tabpanel" aria-labelledby="link2-tab">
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
