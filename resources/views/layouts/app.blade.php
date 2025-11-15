<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

    <head>
        <!-- Required meta tags -->
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta content="Themesdesign" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">


        <!-- Favicon icon-->
        <link rel="shortcut icon" type="image/png" href="{{url('/')}}/assets/images/logos/favicon.png?t=1" onload="this.onload = null;this.rel = 'stylesheet'" />

        <!-- Core Css -->
        <link rel="stylesheet" href="{{url('/')}}/assets/css/styles.css" onload="this.onload = null;this.rel = 'stylesheet'"/>

        <title>{{env('APP_NAME')}} Admin</title>
        <!-- Owl Carousel  -->
        <link rel="stylesheet" href="{{url('/')}}/assets/libs/owl.carousel/dist/assets/owl.carousel.min.css" onload="this.onload = null;this.rel = 'stylesheet'"/>
        <style>
            html[data-boxed-layout=boxed] .container-fluid, html[data-boxed-layout=boxed] .container-lg, html[data-boxed-layout=boxed] .container-md, html[data-boxed-layout=boxed] .container-sm, html[data-boxed-layout=boxed] .container-xl, html[data-boxed-layout=boxed] .container-xxl {
                max-width: 100% !important;
                margin: 0 auto;
            }
            .toast-middle-center {
                top: 40%;
                left: 40%;
                position: fixed;
                width: auto;
            }
            .complete_form {
                stroke: white;
                fill: #13deb9;
            }
        </style>
        @yield ('css')

    </head>

    <body>
        <div class="toast toast-onload align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body hstack align-items-start gap-6">
                <i class="ti ti-alert-circle fs-6"></i>
                <div>
                    <h5 class="text-white fs-3 mb-1">Welcome to {{env('APP_NAME')}}</h5>
                    <h6 class="text-white fs-2 mb-0">Easy to manage User and Client action !</h6>
                </div>
                <button type="button" class="btn-close btn-close-white fs-2 m-0 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <!-- Preloader -->
        <div class="preloader">
            <img src="{{url('/')}}/assets/images/logos/favicon.png" alt="loader" class="lds-ripple img-fluid" />
        </div>
        <div id="main-wrapper">
            <!-- Sidebar Start -->

            @if(Auth::user()->role == 1) <!-- Admin -->
            @include('layouts.sidebar')
            @elseif(Auth::user()->role == 3 || Auth::user()->role_id == 'client') <!-- Client -->
            @include('layouts.sidebar_client')
            @elseif(Auth::user()->role == 6) <!-- Candidate -->
            @include('layouts.sidebar_candidate')
            @else
            @include('layouts.sidebar')
            @endif


            <!--  Sidebar End -->
            @include('layouts.header')

            <!--  Search Bar -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg">
                    <div class="modal-content rounded-1">
                        <div class="modal-header border-bottom">
                            <input type="search" class="form-control fs-3" placeholder="Search here" id="search" />
                            <a href="javascript:void(0)" data-bs-dismiss="modal" class="lh-1">
                                <i class="ti ti-x fs-5 ms-3"></i>
                            </a>
                        </div>
                        <div class="modal-body message-body" data-simplebar="">
                            <h5 class="mb-0 fs-5 p-1">Quick Page Links</h5>
                            <ul class="list mb-0 py-2">
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Modern</span>
                                        <span class="text-muted d-block">/dashboards/dashboard1</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Dashboard</span>
                                        <span class="text-muted d-block">/dashboards/dashboard2</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Contacts</span>
                                        <span class="text-muted d-block">/apps/contacts</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Posts</span>
                                        <span class="text-muted d-block">/apps/blog/posts</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Detail</span>
                                        <span class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Shop</span>
                                        <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Modern</span>
                                        <span class="text-muted d-block">/dashboards/dashboard1</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Dashboard</span>
                                        <span class="text-muted d-block">/dashboards/dashboard2</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Contacts</span>
                                        <span class="text-muted d-block">/apps/contacts</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Posts</span>
                                        <span class="text-muted d-block">/apps/blog/posts</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Detail</span>
                                        <span class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                    </a>
                                </li>
                                <li class="p-1 mb-1 bg-hover-light-black">
                                    <a href="javascript:void(0)">
                                        <span class="d-block">Shop</span>
                                        <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--  Shopping Cart -->
            <div class="offcanvas offcanvas-end shopping-cart" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header justify-content-between py-4">
                    <h5 class="offcanvas-title fs-5 fw-semibold" id="offcanvasRightLabel">
                        Shopping Cart
                    </h5>
                    <span class="badge bg-primary rounded-4 px-3 py-1 lh-sm">5 new</span>
                </div>
                <div class="offcanvas-body h-100 px-4 pt-0" data-simplebar>
                    <ul class="mb-0">
                        <li class="pb-7">
                            <div class="d-flex align-items-center">
                                <img src="{{url('/')}}/assets/images/products/product-1.jpg" width="95" height="75" class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                                <div>
                                    <h6 class="mb-1">Supreme toys cooker</h6>
                                    <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                        <div class="input-group input-group-sm w-50">
                                            <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success" type="button" id="add1">
                                                -
                                            </button>
                                            <input type="text" class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty" placeholder="" aria-label="Example text with button addon" aria-describedby="add1" value="1" />
                                            <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add" type="button" id="addo2">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="pb-7">
                            <div class="d-flex align-items-center">
                                <img src="{{url('/')}}/assets/images/products/product-2.jpg" width="95" height="75" class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                                <div>
                                    <h6 class="mb-1">Supreme toys cooker</h6>
                                    <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                        <div class="input-group input-group-sm w-50">
                                            <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success" type="button" id="add2">
                                                -
                                            </button>
                                            <input type="text" class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty" placeholder="" aria-label="Example text with button addon" aria-describedby="add2" value="1" />
                                            <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add" type="button" id="addon34">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="pb-7">
                            <div class="d-flex align-items-center">
                                <img src="{{url('/')}}/assets/images/products/product-3.jpg" width="95" height="75" class="rounded-1 me-9 flex-shrink-0" alt="modernize-img" />
                                <div>
                                    <h6 class="mb-1">Supreme toys cooker</h6>
                                    <p class="mb-0 text-muted fs-2">Kitchenware Item</p>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <h6 class="fs-2 fw-semibold mb-0 text-muted">$250</h6>
                                        <div class="input-group input-group-sm w-50">
                                            <button class="btn border-0 round-20 minus p-0 bg-success-subtle text-success" type="button" id="add3">
                                                -
                                            </button>
                                            <input type="text" class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty" placeholder="" aria-label="Example text with button addon" aria-describedby="add3" value="1" />
                                            <button class="btn text-success bg-success-subtle p-0 round-20 border-0 add" type="button" id="addon3">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <div class="align-bottom">
                        <div class="d-flex align-items-center pb-7">
                            <span class="text-dark fs-3">Sub Total</span>
                            <div class="ms-auto">
                                <span class="text-dark fw-semibold fs-3">$2530</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center pb-7">
                            <span class="text-dark fs-3">Total</span>
                            <div class="ms-auto">
                                <span class="text-dark fw-semibold fs-3">$6830</span>
                            </div>
                        </div>
                        <a href="{{url('/')}}/main/eco-checkout.html" class="btn btn-outline-primary w-100">Go to shopping cart</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="dark-transparent sidebartoggler"></div>

        @include('layouts.footer')
        @include('layouts.script')

        @yield ('popup_models')

        @yield ('js')
        @yield ('scripts')

    </body>

</html>