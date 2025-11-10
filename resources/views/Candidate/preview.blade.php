@extends('layouts.app')

@section('content')
<style>
    :root{
        --page-bg: #f6f7f8;
        --box-bg: #fff;
        --accent: #2b3b4b;
        --muted: #7c8fac;
        --line: #d9dfe6;
        --text: #22293a;
        --card-padding: 36px;
        --max-width: 1000px;
    }


    .page {
        display:flex;
        align-items:center;
        justify-content:center;
        padding:48px 16px;
        min-height:100vh;
        box-sizing:border-box;
    }

    .resume {
        width:100%;
        /* max-width: var(--max-width);*/
        background: var(--box-bg);
        border:1px solid var(--line);
        padding: var(--card-padding);
        box-shadow: 0 1px 0 rgba(0,0,0,0.03);
    }

    /* Header */
    .header {
        text-align:center;
        margin-bottom:14px;
    }
    .name {
        font-family: "Montserrat", sans-serif;
        font-weight:800;
        font-size:34px;
        letter-spacing:1px;
        color: var(--accent);
        margin: 6px 0 2px;
    }
    .title {
        text-transform:uppercase;
        letter-spacing:2px;
        color: var(--muted);
        font-size:12px;
        margin-bottom:14px;
    }

    .divider {
        height:1px;
        background:var(--line);
        margin:12px 0 14px;
    }

    /* Contact row */
    .contact {
        display:flex;
        gap:16px;
        justify-content:center;
        align-items:center;
        color:var(--muted);
        font-size:13px;
        margin-bottom:18px;
    }
    .contact .item {
        display:flex;
        gap:8px;
        align-items:center;
    }
    .contact .icon {
        width:18px;
        height:18px;
        display:inline-block;
        opacity:.9;
    }

    /* Sections */
    .section {
        margin:18px 0;
    }
    .section h3 {
        font-family: "Montserrat", sans-serif;
        font-size:18px;
        letter-spacing:1px;
        margin:0 0 12px;
        color:var(--accent);
        font-style:italic;
    }
    .section .section-line {
        height:1px;
        background:var(--line);
        margin-bottom:12px;
    }

    .about p {
        margin:0;
        color:#444c57;
        line-height:1.5;
        font-size:14px;
    }

    /* Two-column lists for education/experience */
    .list {
        display:flex;
        flex-direction:column;
        gap:12px;
    }
    .list-item {
        display:flex;
        gap:18px;
        align-items:flex-start;
    }
    .list-item .years {
        width:110px;
        min-width:90px;
        color:var(--muted);
        font-size:13px;
        font-family: "Montserrat", sans-serif;
    }
    .list-item .details {
        flex:1;
        font-size:14px;
        color:#333a44;
    }
    .details .role {
        font-weight:700;
        font-family: "Montserrat", sans-serif;
        font-size:14px;
        color:var(--accent);
        margin-bottom:4px;
    }
    .details .org {
        font-weight:600;
        font-size:13px;
        color:var(--muted);
        margin-bottom:6px;
    }
    .details p {
        margin:0;
        color:#525862;
        font-size:13px;
        line-height:1.45;
    }

    /* Skills grid */
    .skills-grid {
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:8px 18px;
        font-size:13px;
        color:#333a44;
        margin-top:6px;
    }
    .skill {
        display:flex;
        align-items:center;
        gap:8px;
    }
    .bullet {
        width:6px;
        height:6px;
        border-radius:50%;
        background:var(--muted);
        opacity:.85;
    }

    /* References */
    .refs {
        display:flex;
        gap:12px;
        margin-top:8px;
        flex-wrap:wrap;
    }
    .ref {
        flex:1 1 47%;
        min-width:200px;
        padding:10px 0;
        border-top:1px solid var(--line);
    }
    .ref .name {
        font-weight:700;
        color:var(--accent);
        font-family: "Montserrat", sans-serif;
        font-size:13px;
        margin-bottom:6px;
    }
    .ref .meta {
        font-size:13px;
        color:var(--muted);
    }

    /* Footer spacing */
    .bottom-space {
        height:6px
    }

    /* Responsive tweaks */
    @media (max-width:640px){
        .list-item {
            gap:10px;
        }
        .list-item .years {
            width:86px;
            min-width:72px;
            font-size:12px;
        }
        .skills-grid {
            grid-template-columns:repeat(2,1fr);
        }
        .contact {
            flex-wrap:wrap;
            gap:10px;
            padding:0 8px;
        }
    }

</style>


<?php

$getPermissionModule = getPermissionCategoryCandidate();

$profile_url = '';
$is_none = 'display:none';
if (!empty($user->profile_image)) {
    $profile_url = url('/') . "/" . $user->profile_image;
    $is_none = '';
}
$parmanent_address = !empty($results->pre_parmanent_address) ? trim($results->pre_parmanent_address) : '';
$addhar_card_name = !empty($results->addhar_card_name) ? $results->addhar_card_name : '';
$addhar_card_number = !empty($results->addhar_card_number) ? $results->addhar_card_number : '';

$aadhar_frontend_image = !empty($results->aadhar_frontend_image) ? url('/') . "/" . $results->aadhar_frontend_image : '';
$aadhar_backend_image = !empty($results->aadhar_backend_image) ? url('/') . "/" . $results->aadhar_backend_image : '';
$aadhar_frontend_image_display = 'display:none';
if (!empty($aadhar_frontend_image)) {
    $aadhar_frontend_image_display = '';
}
$aadhar_backend_image_display = 'display:none';
if (!empty($aadhar_backend_image)) {
    $aadhar_backend_image_display = '';
}

$pan_card_name = !empty($results->pan_card_name) ? $results->pan_card_name : '';
$pan_card_number = !empty($results->pan_card_number) ? $results->pan_card_number : '';
$pan_card_image = !empty($results->pan_card_image) ? url('/') . "/" . $results->pan_card_image : '';

$pan_card_image_display = 'display:none';
if (!empty($pan_card_image)) {
    $pan_card_image_display = '';
}
?>
<div class="body-wrapper">
    <div class="container-fluid">
        <button id="downloadPDF" class="btn btn-warning btn-sm" style="float:right;">Download PDF</button>
        <div class="page" id="resume-content">
            <article class="resume" role="article" aria-label="Resume: Anaisha Parvati">
                <header class="header">
                    <div class="name">
                        <img id="previewImage" src="{{$profile_url}}" alt="Preview Image" style="border-radius:1.5rem;max-width: 60px;{{$is_none}};">
                        {{strtoupper($user->candidate_title)}} {{strtoupper($user->name)}}
                    </div>
                    <!--<div class="title">Head Manager</div>-->

                    <div class="divider" aria-hidden="true"></div>

                    <div class="contact" role="navigation" aria-label="Contact information">
                        <div class="item"><span class="icon">📞</span> <span> {{$user->mobile}}</span></div>
                        <div class="item"><span class="icon">📍</span> <span>{{$parmanent_address}}</span></div>
                        <div class="item"><span class="icon">✉️</span> <span>{{$user->email}}</span></div>
                    </div>
                </header>

                <section class="section about" aria-labelledby="about-heading">
                    <h3 id="about-heading">Personal Info</h3>
                    <div class="section-line" aria-hidden="true"></div>
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Father Name :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$user_profile->father_name}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Spouce Name :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$user_profile->spouce_name}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Date Of Birth :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{IndiaDateStandardFormat($user_profile->birthday)}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Alt.Mobile:
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$user_profile->alernative_mobile}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Gender :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            @if($user->gender == "1") Male @endif @if($user->gender == "2") Female @endif
                        </div>
                    </div>
                </section>

                
                @if(!empty($getPermissionModule) && in_array('Identity',$getPermissionModule))
                <section class="section education" aria-labelledby="education-heading">
                    <h3 id="education-heading">National Id Verification</h3>
                    <div class="section-line" aria-hidden="true"></div>

                    <div class="list">
                        <div class="list-item">
                            <div class="years">Aadhar Card</div>
                            <div class="details">
                                <div class="role">{{$addhar_card_name}}</div>
                                <div class="org">{{$addhar_card_number}}</div>
<!--                                <p>Relevant coursework &amp; short description. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>-->
                            </div>
                        </div>

                        <div class="list-item">
                            <div class="years">Pan Card</div>
                            <div class="details">
                                <div class="role">{{$pan_card_name}}</div>
                                <div class="org">{{$pan_card_number}}</div>
                                <!--<p>Undergraduate focus and achievements. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>-->
                            </div>
                        </div>
                    </div>
                </section>
                @endif
                <?php
                $per_country = !empty($results->per_country_id) ? \App\Models\CountryMaster::getCountryName($results->per_country_id) : 0;
                $per_state = !empty($results->per_state_id) ? \App\Models\StateMaster::getStateName($results->per_state_id) : '';
                $per_city = !empty($results->per_city_id) ? \App\Models\CityMaster::getCityName($results->per_city_id) : '';
                $postal_code = !empty($results->per_postal_code) ? $results->per_postal_code : '';

                $parmanent_address = !empty($results->per_parmanent_address) ? trim($results->per_parmanent_address) : '';
                $residence_from = !empty($results->per_residence_from) ? $results->per_residence_from : '';
                $residence_till_date = !empty($results->per_residence_till_date) ? 'checked' : '';
                $police_station = !empty($results->per_police_station) ? $results->per_police_station : '';
                $additional_landmark = !empty($results->per_additional_landmark) ? $results->per_additional_landmark : '';

                $ownership_status = !empty($results->per_ownership_status) ? $results->per_ownership_status : '';
                $description = !empty($results->per_description) ? $results->per_description : '';
                $address_proof = !empty($results->pre_address_proof) ? url('/') . "/" . $results->pre_address_proof : '';
                $address_proof_dispaly = "display:none;";
                if ($address_proof) {
                    $address_proof_dispaly = "";
                }
                ?>
                @if(!empty($getPermissionModule) && (in_array('Home Address',$getPermissionModule) || in_array('Police',$getPermissionModule) || in_array('Police',$getPermissionModule)))
                <section class="section about" aria-labelledby="about-heading">
                    <h3 id="about-heading">Permanent Address</h3>
                    <div class="section-line" aria-hidden="true"></div>
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Address :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$parmanent_address}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Country :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$per_country}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            State :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$per_state}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            City :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$per_city}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Postal Code :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$postal_code}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Residence From :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$residence_from}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Till Date :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$residence_till_date}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Police Station:
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$police_station}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Additional Landmark :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$additional_landmark}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Ownership Status :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$ownership_status}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-3 col-3 mt-2">
                            Description :
                        </div>
                        <div class="col-xl-10 col-lg-10 col-md-10 col-sm-7 col-7 mt-2">
                            {{$description}}
                        </div>
                    </div>
                </section>

                <?php
                $pre_country = !empty($results->pre_country_id) ? \App\Models\CountryMaster::getCountryName($results->pre_country_id) : 0;
                $per_state = !empty($results->pre_state_id) ? \App\Models\StateMaster::getStateName($results->pre_state_id) : '';
                $per_city = !empty($results->pre_city_id) ? \App\Models\CityMaster::getCityName($results->pre_city_id) : '';
                $postal_code = !empty($results->pre_postal_code) ? $results->pre_postal_code : '';
                $parmanent_address = !empty($results->pre_parmanent_address) ? trim($results->pre_parmanent_address) : '';
                $residence_from = !empty($results->pre_residence_from) ? $results->pre_residence_from : '';
                $residence_to = !empty($results->pre_residence_to) ? $results->pre_residence_to : '';
                $residence_till_date = !empty($results->pre_residence_till_date) ? 'checked' : '';
                $police_station = !empty($results->pre_police_station) ? $results->pre_police_station : '';
                $additional_landmark = !empty($results->pre_additional_landmark) ? $results->pre_additional_landmark : '';

                $ownership_status = !empty($results->pre_ownership_status) ? $results->pre_ownership_status : '';
                $description = !empty($results->pre_description) ? $results->pre_description : '';
                $address_proof = !empty($results->pre_address_proof) ? url('/') . "/" . $results->pre_address_proof : '';
                $address_proof_dispaly = "display:none;";
                if ($address_proof) {
                    $address_proof_dispaly = "";
                }
                ?>
                <section class="section about" aria-labelledby="about-heading">
                    <h3 id="about-heading">Present Address</h3>
                    <div class="section-line" aria-hidden="true"></div>
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Address :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$parmanent_address}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Country :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$pre_country}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            State :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$per_state}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            City :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$per_city}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Postal Code :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$postal_code}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Residence From :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$residence_from}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Residence To :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$residence_to}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Till Date :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$residence_till_date}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Police Station:
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$police_station}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Additional Landmark :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$additional_landmark}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                            Ownership Status :
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                            {{$ownership_status}}
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-3 col-3 mt-2">
                            Description :
                        </div>
                        <div class="col-xl-10 col-lg-10 col-md-10 col-sm-7 col-7 mt-2">
                            {{$description}}
                        </div>
                    </div>
                </section>
                @endif
                @if(!empty($getPermissionModule) && in_array('Education',$getPermissionModule))
                <section class="section education" aria-labelledby="education-heading">
                    <h3 id="education-heading">Education</h3>
                    <div class="section-line" aria-hidden="true"></div>

                    <div class="list">
                        <?php $index = 1; ?>
                        @foreach($CandidateInfoEducation as $row)
                        <div class="list-item">
                            <div class="years">{{$row->batch_start_date}} - {{$row->batch_end_date}}</div>
                            <div class="details">
                                <div class="role">
                                    @foreach(Qualification() as $key=>$value)
                                    @if($row->qualification == $key) {{$value}} @endif
                                    @endforeach
                                </div>
                                <div class="row">
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Course Name :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->course_name}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Roll No./Seat No :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->roll_no}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Registration/<br/>Enrollment No :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->enrollment_number}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Class Obtained :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->class_obtained}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        College Name :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->college_name}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        University Name/Board Name :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        @foreach(University() as $key=>$value)
                                        @if($row->university == $key) {{$value}} @endif
                                        @endforeach
                                    </div>
                                </div>


                            </div>
                        </div>
                        @endforeach

                    </div>
                </section>
                @endif

                @if(!empty($getPermissionModule) && in_array('Employment',$getPermissionModule))

                <section class="section experience" aria-labelledby="experience-heading">
                    <h3 id="experience-heading">Employment Check <span style="float: right;"> Are You Fresher : @if($CandidateInfo->are_you_fresher == 1 )  Yes @else No @endif</span></h3>
                    <div class="section-line" aria-hidden="true"></div>

                    <div class="list">



                        <?php $index = 1; ?>
                        @foreach($CandidateInfoEmployeement as $row)

                        <div class="list-item">
                            <div class="years">{{$row->joining_date}}</div>
                            <div class="details">
                                <div class="role">
                                    @foreach(Qualification() as $key=>$value)
                                    @if($row->qualification == $key) {{$value}} @endif
                                    @endforeach
                                </div>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        Company Name/Employer Name :
                                    </div>
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        {{$row->company_name}}
                                    </div>
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        Employment Address :
                                    </div>
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        {{$row->address}}
                                    </div>
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        Job Title/Designation :
                                    </div>
                                    <div class="col-xl-6 col-lg-2 col-md-6 col-sm-12 col-12 mt-2">
                                        {{$row->designation}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Country :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{\App\Models\CountryMaster::getCountryName($row->country_id)}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        State :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{\App\Models\StateMaster::getStateName($row->state_id)}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        City :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{\App\Models\CityMaster::getCityName($row->city_id)}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Employee Salary :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->emp_salary}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        UAN No :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->uan_no}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Grade :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->grade}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Last Working Day :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->resigning_date}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Reason Of Leaving :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->reason_leaving}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Supervisor Name :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->supervisor_name}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Supervisor Contact :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->supervisor_contact}}
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Supervisor Email :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->supervisor_email}}
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Hr Name :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->hr_name}}
                                    </div>

                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Hr Contact :
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->hr_contact}}
                                    </div>
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-6 mt-2">
                                        Hr Email:
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 mt-2">
                                        {{$row->hr_email}}
                                    </div>
                                </div>


                            </div>
                        </div>
                        <hr/>
                        @endforeach
                    </div>
                </section>
                @endif

<!--                <section class="section skills" aria-labelledby="skills-heading">
                    <h3 id="skills-heading">Skills</h3>
                    <div class="section-line" aria-hidden="true"></div>

                    <div class="skills-grid" role="list">
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Leadership</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Digital Marketing</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Communication</div>

                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Analytics</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Teamwork</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Problem Solving</div>

                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Innovation</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Collaboration</div>
                        <div class="skill"><span class="bullet" aria-hidden="true"></span> Strategic Planning</div>
                    </div>
                </section>-->
                @if(!empty($getPermissionModule) && in_array('Reference',$getPermissionModule))
                <section class="section references" aria-labelledby="refs-heading">
                    <h3 id="refs-heading">References</h3>
                    <!--<div class="section-line" aria-hidden="true"></div>-->

                    <div class="refs">
                        <?php $index = 1; ?>
                        @foreach($CandidateInfoReferenceVerification as $row)
                        <div class="ref">
                            <div class="name">{{$row->name}}</div>
                            <div class="meta">{{$row->company_name}}<br/>Phone: {{$row->contact_no}}<br/>Social: {{$row->contact_email}}</div>
                            <div class="meta">Designation : {{$row->designation}}</div>
                            <div class="meta">Relationship : {{$row->relationship}}</div>
                            <div class="meta">Best Time To Reach : {{$row->best_time_to_reach}}</div>
                        </div>
                        @endforeach

                    </div>
                </section>
                @endif
                <div class="bottom-space" aria-hidden="true"></div>
            </article>
        </div>
    </div>
</div>

@endsection


@section('js')
<script src="{{url('/')}}/assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="{{url('/')}}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<!--<script src="{{url('/')}}/assets/js/dashboards/dashboard.js"></script>-->
@endsection
@section('scripts')
<script>
setTimeout(function () {
//    $('.personal_info_nav').addClass('active');
}, 200);
</script>

<script>
    name =  '{{ str_replace(" ", "_", strtoupper($user->candidate_title))."_". str_replace(" ", "_", strtoupper($user->name))  }}';

    $(document).ready(function () {
        $('#downloadPDF').click(function () {
            // Element to convert
            var element = document.getElementById('resume-content');

            // PDF Options
            var opt = {
                margin: 0.5,
                filename: name+'.pdf',
                image: {type: 'jpeg', quality: 0.98},
                html2canvas: {scale: 2}, // Higher scale = better quality
                jsPDF: {unit: 'in', format: 'a4', orientation: 'portrait'}
            };

            // Generate and download the PDF
            html2pdf().set(opt).from(element).save();
        });
    });
</script>
@endsection
