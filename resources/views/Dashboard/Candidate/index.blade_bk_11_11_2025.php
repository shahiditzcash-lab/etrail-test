@extends('layouts.app')

@section('content')

<?php
$is_fully_completed = $given_percentage = $completed_percetage = 0;
?>
@foreach($CandidatePercentage as $row)

<?php
$given_percentage = $given_percentage + $row['given_percentage'];
$completed_percetage = $completed_percetage + $row['completed_percetage'];
?>

@endforeach


<link rel="stylesheet" href="{{url('/')}}/assets/libs/dropzone/dist/min/dropzone.min.css">
<style>
    .redirect_url{
        cursor: pointer;
    }
    .dropzone .dz-preview.dz-error .dz-error-message{
        display:none !important;
    }
    .dropzone .dz-preview .dz-success-mark svg, .dropzone .dz-preview .dz-error-mark svg
    {
        display:none !important;
        width: 54px;
        height: 54px;
    }
    .signature-preview {
        border: 1px solid #ccc;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Brush Script MT', cursive;
        font-size: 24px;
        background-color: #fafafa;
        border-radius: 5px;
        font-family: cursive; /* Specifies the desired font family */
        font-weight: bold; /* Makes the text bold */
    }

    .modal-footer {
        display: contents;
        flex-shrink: 0;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: calc(var(--bs-modal-padding) - var(--bs-modal-footer-gap) * .5);
        background-color: var(--bs-modal-footer-bg);
        border-top: var(--bs-modal-footer-border-width) solid var(--bs-modal-footer-border-color);
        border-bottom-right-radius: var(--bs-modal-inner-border-radius);
        border-bottom-left-radius: var(--bs-modal-inner-border-radius);

    }

    #signature-pad {
        border: 1px solid #ccc;
        width: 100%;
        height: 180px;
        border-radius: 5px;
        cursor: crosshair;
        background: #fafafa;
    }
    #sales-overview {
        display: flex;
        justify-content: center; /* horizontally center */
        align-items: center;     /* vertically center */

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
            <div class="col-md-8 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Dear {{Auth::user()->candidate_title}}&nbsp;{{Auth::user()->name}}&nbsp;&nbsp;&nbsp;! 🎉</h5>
                        <br/>
                        <p class="mt-3">We are committed to ensuring a smooth and efficient verification process for you.</p>
                        <p class="mt-3">Please make sure to fill in all the necessary details accurately and upload the required documents promptly.</p>
                        <p class="mt-3">If you have any questions or need assistance, feel free to contact our support team.</p>
                        <br/>
                        <br/>
                        @if($given_percentage == $completed_percetage)
                        <a href="{{url('/')}}/candidate/preview"><button class="btn btn-primary">Preview 🚀</button></a>
                        @else
                        <a href="{{url('/')}}/candidate/form/personal_info"><button class="btn btn-primary">Click  here to start fill out form! 🚀</button></a>
                        @endif

                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 d-flex align-items-stretch flex-column">
                <!-- Yearly Breakup -->
                <div class="card w-100">
                    <div class="card-body">
                        <h4 class="card-title fw-semibold">Candidate Form Progress</h4>
                        <p class="card-subtitle mb-2">Current Form</p>
                        <div id="sales-overview" class="mb-4"></div>

                    </div>
                </div>

            </div>
            <?php $overall_percentage = 0; ?>
            <?php $completed = 0; ?>
            @foreach($CandidatePercentage as $row)
            <?php $completed = $completed + $row['completed_percetage']; ?>
            <?php $overall_percentage = $overall_percentage + $row['given_percentage']; ?>

            <div class="col-md-3 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body">
                        <h4 class="card-title mb-3">{{$row['module_name']}}</h4>
                        <div class="progress" style="height: 20px">
                            <div class="progress-bar text-bg-success" style="width: {{$row['completed_percetage']}}%;font-size: 14px;" role="progressbar">
                                {{$row['completed_percetage']}}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @endforeach
            <?php
            $completed_percentage = !empty($completed) ? ($completed / $overall_percentage) * 100 : 0;
            $pending_percentag = 100 - $completed_percentage;
            ?>
        </div>
        <!--  Row 1 -->

    </div>
</div>

@endsection


@section('popup_models')
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-md">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Authorized Background Process
                </h4>
                <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>

            <div class="modal-body">
                <h6 style="color:gray;">
                    Please note that AuthBridge will be conducting your employment background verification on behalf of your employer. Given below is the Authorization letter, where you need to sign to authorize for your background verification. You have right to deny and not sign the Authorization letter if you do not want to allow for verification. You are also required to go through our Privacy Policy.
                </h6>
                <ul class="nav nav-pills flex-column flex-sm-row mt-4" role="tablist">
                    <li class="nav-item flex-sm-fill text-sm-center">
                        <a class="nav-link active" data-bs-toggle="tab" href="#navpill-11" role="tab">
                            <span>Type Signature</span>
                        </a>
                    </li>
                    <li class="nav-item flex-sm-fill text-sm-center">
                        <a class="nav-link" data-bs-toggle="tab" href="#navpill-22" role="tab">
                            <span>Draw Signature</span>
                        </a>
                    </li>
                    <li class="nav-item flex-sm-fill text-sm-center">
                        <a class="nav-link" data-bs-toggle="tab" href="#navpill-33" role="tab">
                            <span>Upload Signature</span>
                        </a>
                    </li>
                </ul>
                <!-- Tab panes -->

                <div class="tab-content border mt-2">
                    <div class="tab-pane active p-3" id="navpill-11" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="recipient-name" class="">Your Name:</label>
                                    <input type="text" class="form-control mt-2" id="type_signature_name" name="type_signature_name" required value="{{$userProfile->signature_type}}">
                                    <small class="form-control-feedback text-danger" id="error-type_signature_name" >
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Virtual Signature</label>
                                    <!--<span id="virtual_signature_name" name="virtual_signature_name" class="form-control"></span>-->
                                    <div class="signature-preview" id="signature">Signature Preview</div>

                                    <small class="form-control-feedback text-danger" id="error-virtual_signature_name">
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-3" id="navpill-22" role="tabpanel">
                        <div class="signature-container">
                            <div class="row" id="draw-content">
                                <div class="col-md-12" >
                                    <canvas id="signature-pad"></canvas>
                                </div>
                                <!--                                <div class="col-md-12">
                                                                    <button class="btn clear-btn" id="clear-signature">Clear</button>
                                                                </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-3" id="navpill-33" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <meta name="csrf-token" content="{{ csrf_token() }}">

                                <div class="dropzone"  >

                                    <div class="fallback">
                                        <input name="signature_file" type="file" id="signature_file" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="accept_and_continuee"   style="margin-bottom: 14px;margin-left: 11px;margin-right: 11px;">
                    Accept & Continue
                </button>
            </div>

        </div>
    </div>
</div>
@endsection
@section('js')


<!--<script src="{{url('/')}}/assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>--->
<script src="{{url('/')}}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>


<script src="{{url('/')}}/assets/libs/dropzone/dist/min/dropzone.min.js"></script>
<script src="{{url('/')}}/assets/js/plugins/toastr-init.js"></script>
<script src="{{url('/')}}/assets/libs/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="{{url('/')}}/assets/js/forms/sweet-alert.init.js"></script>



@endsection
@section('scripts')


 @if(!empty($userProfile->signature_type) && !empty($userProfile->signature_file))

@else
<script>
setTimeout(function () {
$('#staticBackdrop').modal('show');
}, 500);</script>
@endif
<script>
    setTimeout(function () {
    $('.dashboard_nav').addClass('active');
    }, 20);
    $('.redirect_url').on('click', function () {
    redirect_url = $(this).attr('data-url');
    window.location.href = redirect_url;
    });
    $('body').on('keyup', '#type_signature_name', function () {
    signature_name()
    });
    signature_name()
            function signature_name() {
            var signature = $('#type_signature_name').val();
            $('#virtual_signature_name').val(signature);
            let name = $('#type_signature_name').val().trim();
            if (name !== '') {
            $('#signature').text(name);
            } else {
            $('#signature').text('Signature Preview');
            }
            }
</script>


<script>
    $(document).ready(function () {
    // Set current date


    // Canvas setup
    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    let drawing = false;
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
    function getPos(event) {
    const rect = canvas.getBoundingClientRect();
    return {
    x: event.clientX - rect.left,
            y: event.clientY - rect.top
    };
    }

    $(canvas).on('mousedown touchstart', function (e) {
    drawing = true;
    const pos = getPos(e.originalEvent.touches ? e.originalEvent.touches[0] : e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
    });
    $(canvas).on('mousemove touchmove', function (e) {
    if (!drawing)
            return;
    const pos = getPos(e.originalEvent.touches ? e.originalEvent.touches[0] : e);
    ctx.lineTo(pos.x, pos.y);
    ctx.strokeStyle = "#000";
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.stroke();
    });
    $(canvas).on('mouseup mouseleave touchend', function () {
    drawing = false;
    });
    // Clear button
    $('#clear-signature').click(function () {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    });
    // Accept button
    $('#acceptBtn').click(function () {
    const dataURL = canvas.toDataURL();
    if (dataURL === canvas.toDataURL('image/png', 0)) {
    alert('Please draw your signature before continuing.');
    } else {
    alert('Signature captured successfully!');
    console.log(dataURL); // base64 image data
    }
    });
    });</script>


<script>
    $('body').on('click', '#accept_and_continuee', function () {
    type_signature_name = $('#type_signature_name').val();
    signature_file = $('#signature_file').val();
    if (!type_signature_name) {
    toastr.error("Please Enter Signature Type", "");
    return false;
    }
    if (!signature_file) {
    toastr.error("Please upload Signature", "");
    return false;
    }

    var fileInput = $('#signature_file')[0];
    var formData = new FormData();
    if ($('#signature_file').val()) {
    var file = fileInput.files[0]; // ✅ Get the file object
    formData.append("signature_file", file); // ✅ Append file to FormData

    }
    formData.append('type_signature_name', type_signature_name);
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: 'POST',
            url: "{{url('/')}}/candidate/save_signature",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: (data) => {

    if (data.status == true) {
    toastr.success(data.message, "");
    } else {
    toastr.error(data.message, "");
    return false;
    }
    setTimeout(function () {
    window.location.reload()
    }, 1000);
    },
            error: function (data) {

            }
    });
    });
    // =====================================
    // Revenue Updates
    // =====================================
    var options = {
    color: "#adb5bd",
            series: [{{$completed_percentage}}, {{$pending_percentag}}],
            labels: ["Completed", "Pending"],
            chart: {
            type: "donut",
                    fontFamily: "inherit",
                    foreColor: "#adb0bb",
                    width: 195, // smaller width
                    height: 195, // smaller height
            },
            plotOptions: {
            pie: {
            donut: {
            size: '88%',
                    background: 'transparent',
                    labels: {
                    show: true,
                            name: {
                            show: true,
                                    offsetY: 7,
                            },
                            value: {
                            show: false,
                            },
                            total: {
                            show: true,
                                    color: '#7C8FAC',
                                    fontSize: '20px',
                                    fontWeight: "600",
                                    label: '{{$completed_percentage}}' + '%',
                            },
                    },
            },
            },
            },
            stroke: {
            show: false,
            },
            dataLabels: {
            enabled: false,
            },
            legend: {
            show: false,
            },
            colors: ["var(--bs-primary)", "#EAEFF4", "var(--bs-secondary)"],
            tooltip: {
            theme: "dark",
                    fillSeriesColor: false,
            },
    };
    var chart = new ApexCharts(document.querySelector("#sales-overview"), options);
    chart.render();

</script>


@endsection
