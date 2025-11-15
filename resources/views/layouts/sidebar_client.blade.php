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
                    <a class="sidebar-link  dashboard_nav" href="{{url('/')}}/client/dashboard"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-activity-heartbeat"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  candidate_nav" href="{{url('client/initiate_verification')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 3h7v18h-14v-18h7Z"/><path d="M14.5 3.5v3h-5v-3"/><path stroke-dasharray="10" stroke-dashoffset="10" d="M9 13l2 2l4 -4"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="10;0"/></path></g></svg>
                        </span>
                        <span class="hide-menu">Candidates</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  initiate_verification_nav" href="{{url('client/initiation_doc')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M12 3h7v18h-14v-18h7Z"/><path d="M14.5 3.5v3h-5v-3"/><path stroke-dasharray="10" stroke-dashoffset="10" d="M9 13l2 2l4 -4"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="10;0"/></path></g></svg>
                        </span>
                        <span class="hide-menu">Initiate Verification</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  teams_nav" href="{{url('client/users')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="hide-menu">Team Users</span>
                    </a>
                </li>
                <li class="sidebar-item">
              <a class="sidebar-link has-arrow settings_nav" href="javascript:void(0)" aria-expanded="false">
                <span class="d-flex">
                  <i class="ti ti-layout-grid"></i>
                </span>
                <span class="hide-menu">Settings</span>
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a  href="{{url('client/roles')}}" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                      <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Team User Roles</span>
                  </a>
                </li>
                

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