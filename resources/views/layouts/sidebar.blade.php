<aside class="left-sidebar with-vertical">
    <div><!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{url('/admin/dashboard')}}" class="text-nowrap logo-img">
                <img src="{{url('/')}}/assets/images/logos/dark-logo.svg" class="dark-logo" alt="Logo-Dark" width="40px;"  />
                <img src="{{url('/')}}/assets/images/logos/light-logo.svg" class="light-logo" alt="Logo-light" width="40px;"  />
                <span style="margin-left: 10px;"><b><i> {{env('APP_NAME')}} </i></b></span>

            </a>
            <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
                <i class="ti ti-x"></i>
            </a>
        </div>

        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
                <!-- ---------------------------------- -->
                <!-- Home -->
                <!-- ---------------------------------- -->
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <!-- ---------------------------------- -->
                <!-- Dashboard -->
                <!-- ---------------------------------- -->
                <li class="sidebar-item">
                    <a class="sidebar-link  dashboard_nav" href="{{url('/')}}/admin/dashboard"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-aperture"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <!-- ---------------------------------- -->
                <!-- Frontend page -->
                <!-- ---------------------------------- -->

                <li class="sidebar-item">
                    <a class="sidebar-link  users_nav" href="{{url('/admin/users')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-aperture"></i>
                        </span>
                        <span class="hide-menu">Users</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  clients_nav" href="{{url('/admin/clients')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-aperture"></i>
                        </span>
                        <span class="hide-menu">Clients</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  vendors_nav" href="{{url('/admin/vendors')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-aperture"></i>
                        </span>
                        <span class="hide-menu">Vendors</span>
                    </a>
                </li>




                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow masters_nav" href="javascript:void(0)"  aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-layout-grid"></i>
                        </span>
                        <span class="hide-menu">Masters</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{url('admin/masters/case_package')}}" class="sidebar-link product_type_nav">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Case Package</span>
                            </a>
                        </li>
<!--                        <li class="sidebar-item">
                            <a href="{{url('category')}}" class="sidebar-link category_master_nav">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Category</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{url('/products')}}" class="sidebar-link products_master_nav">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Products</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{url('/')}}" class="sidebar-link customers_master_nav">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Customers</span>
                            </a>
                        </li>-->
                        <!--                <li class="sidebar-item">
                                          <a href="{{url('/')}}/main/frontend-blogdetailpage.html" class="sidebar-link">
                                            <div class="round-16 d-flex align-items-center justify-content-center">
                                              <i class="ti ti-circle"></i>
                                            </div>
                                            <span class="hide-menu">Blog Details</span>
                                          </a>
                                        </li>-->
                    </ul>
                </li>



            </ul>
        </nav>

        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
            <div class="hstack gap-3">
                <div class="john-img">
                    <img src="{{url('/')}}/assets/images/profile/user-1.jpg" class="rounded-circle" width="40" height="40" alt="modernize-img" />
                </div>
                <div class="john-title">

                    <h6 class="mb-0 fs-4 fw-semibold">{{ !empty(getCurrentUser()['name']) ?  mb_substr(getCurrentUser()['name'], 0, 15) : ''; }}</h6>
                    <span class="fs-2">{{ !empty(getCurrentUser()['role']) ? getCurrentUser()['role']  : ''; }}</span>
                </div>
                <a class="border-0 bg-transparent text-primary ms-auto" href="{{ route('logout') }}"
                   onclick="event.preventDefault();
                                       document.getElementById('logout-form').submit();">
                    <i class="ti ti-power fs-6"></i>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <!--            <button class="border-0 bg-transparent text-primary ms-auto" tabindex="0" type="button" aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                 <i class="ti ti-power fs-6"></i>
                            </button>-->
            </div>
        </div>

        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
    </div>
</aside>