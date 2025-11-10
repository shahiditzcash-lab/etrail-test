
<?php
$user_id = Auth::user()->id;

$getPermissionModule = getPermissionCategoryCandidate();


$candidate_info = App\Models\CandidateInfo::where('user_id', $user_id)->first();


$is_profile_completed = 0;
$is_national_card_completed = 0;
$is_present_address_completed = 0;
$is_parament_address_completed = 0;
$is_education_completed = 0;
$is_employeement_completed = 0;
$is_reference_verification_completed = 0;

if (!empty($candidate_info)) {
    $is_profile_completed = $candidate_info->is_profile_completed;
    $is_national_card_completed = $candidate_info->is_national_card_completed;
    $is_present_address_completed = $candidate_info->is_present_address_completed;
    $is_parament_address_completed = $candidate_info->is_parament_address_completed;
    $is_education_completed = $candidate_info->is_education_completed;
    $is_employeement_completed = $candidate_info->is_employeement_completed;
    $is_reference_verification_completed = $candidate_info->is_reference_verification_completed;
}
?>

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
                    <a class="sidebar-link  dashboard_nav" href="{{url('/')}}/candidate"  id="get-url"  aria-expanded="false">
                        <span>
                            <i class="ti ti-activity-heartbeat"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  personal_info_nav" href="{{url('candidate/form/personal_info')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_profile_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif
                        </span>
                        <span class="hide-menu">Personal Info</span>
                    </a>
                </li>
                @if(!empty($getPermissionModule) && in_array('Identity',$getPermissionModule))
                <li class="sidebar-item">
                    <a class="sidebar-link  national_id_nav" href="{{url('candidate/form/national_id_verification')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_national_card_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif
                        </span>
                        <span class="hide-menu">National ID Verification</span>
                    </a>
                </li>
                @endif
                @if(!empty($getPermissionModule) && (in_array('Home Address',$getPermissionModule) || in_array('Police',$getPermissionModule) || in_array('Police',$getPermissionModule)))
                <li class="sidebar-item">
                    <a class="sidebar-link  parmanent_address_nav" href="{{url('candidate/form/permanent_address')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_parament_address_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif
                        </span>
                        <span class="hide-menu">Permanent Address</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link  present_address_nav" href="{{url('candidate/form/present_address')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_present_address_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif
                        </span>
                        <span class="hide-menu">Present Address</span>
                    </a>
                </li>
                @endif
                @if(!empty($getPermissionModule) && in_array('Education',$getPermissionModule))
                <li class="sidebar-item">
                    <a class="sidebar-link  education_nav" href="{{url('candidate/form/education')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_education_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif

                        </span>
                        <span class="hide-menu">Education</span>
                    </a>
                </li>
                @endif


                @if(!empty($getPermissionModule) && in_array('Employment',$getPermissionModule))
                <li class="sidebar-item">
                    <a class="sidebar-link  employment_nav" href="{{url('candidate/form/employment')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_employeement_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif
                        </span>
                        <span class="hide-menu">Employment</span>
                    </a>
                </li>
                @endif
                 @if(!empty($getPermissionModule) && in_array('Reference',$getPermissionModule))
                <li class="sidebar-item">
                    <a class="sidebar-link  refrence_verification" href="{{url('candidate/form/refrence_verification')}}"  id="get-url"  aria-expanded="false">
                        <span>
                            @if($is_reference_verification_completed == 0)
                            <i class="ti ti-aperture"></i>
                            @else
                            <svg class="complete_form" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            @endif

                        </span>
                        <span class="hide-menu">Refrence Verification</span>
                    </a>
                </li>
                 @endif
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