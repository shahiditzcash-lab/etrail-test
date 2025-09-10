<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

    <head>
        <!-- Required meta tags -->
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Favicon icon-->
        <link rel="shortcut icon" type="image/png" href="{{url('/')}}/assets/images/logos/favicon.png" />

        <!-- Core Css -->
        <link rel="stylesheet" href="{{url('/')}}/assets/css/styles.css" />

        <title>{{env('APP_NAME')}}</title>

        <style>
            /* Styling for CAPTCHA container */
            #captcha-container {

                padding: 10px;
                text-align: center;
                display: inline-block;
                position: relative;
            }

            /* Styling for the CAPTCHA text */
            #captcha-display {

                font-size: 20px;
                display: inline-block;
                white-space: nowrap; /* Prevent text from wrapping */
                overflow: hidden; /* Ensure no overflow outside the container */
                text-align: center;
                font-family: 'Arial', sans-serif;
            }

            /*             Styling for the refresh button
                        #refreshCaptcha {
                            cursor: pointer;
                            border-radius: 5px;
                            background-color: #f0f0f0;
                            border: 1px solid #ccc;
                            padding: 5px;
                        }

                        #refreshCaptcha:hover {
                            background-color: #e0e0e0;
                        }*/
            #refreshCaptcha {
                cursor: pointer;

                margin-left: 10px;
            }
        </style>
    </head>

    <body>
        <!-- Preloader -->
        <div class="preloader">
            <img src="{{url('/')}}/assets/images/logos/favicon.png" alt="loader" class="lds-ripple img-fluid" />
        </div>
        <div id="main-wrapper" class="auth-customizer-none">
            <div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100">
                <div class="position-relative z-index-5">
                    <div class="row">
                        <div class="col-xl-7 col-xxl-8">
                            <a href="{{url('/')}}/main/index.html" class="text-nowrap logo-img d-block px-4 py-9 w-100">
                                <img src="{{url('/')}}/assets/images/logos/dark-logo.svg" class="dark-logo" alt="Logo-Dark" width="40px;" />
                                <img src="{{url('/')}}/assets/images/logos/light-logo.svg" class="light-logo" alt="Logo-light" width="40px;" />
                            </a>
                            <div class="d-none d-xl-flex align-items-center justify-content-center h-n80">
                                <img src="{{url('/')}}/assets/images/backgrounds/login-security.svg" alt="{{env('APP_NAME')}}-img" class="img-fluid" width="500">
                            </div>
                        </div>
                        <div class="col-xl-5 col-xxl-4">
                            <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
                                <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
                                    <h2 class="mb-1 fs-7 fw-bolder">Welcome to {{env('APP_NAME')}}</h2>
                                    <p class="mb-7">Please sign-in to your account and start the adventure</p>
                                    <!--                                <div class="row">
                                                                        <div class="col-6 mb-2 mb-sm-0">
                                                                            <a class="btn text-dark border fw-normal d-flex align-items-center justify-content-center rounded-2 py-8" href="javascript:void(0)" role="button">
                                                                                <img src="{{url('/')}}/assets/images/svgs/google-icon.svg" alt="{{env('APP_NAME')}}-img" class="img-fluid me-2" width="18" height="18">
                                                                                <span class="flex-shrink-0">with Google</span>
                                                                            </a>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <a class="btn text-dark border fw-normal d-flex align-items-center justify-content-center rounded-2 py-8" href="javascript:void(0)" role="button">
                                                                                <img src="{{url('/')}}/assets/images/svgs/facebook-icon.svg" alt="modernize-img" class="img-fluid me-2" width="18" height="18">
                                                                                <span class="flex-shrink-0">with FB</span>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="position-relative text-center my-4">
                                                                        <p class="mb-0 fs-4 px-3 d-inline-block bg-body text-dark z-index-5 position-relative">or sign
                                                                            in
                                                                            with</p>
                                                                        <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                                                                    </div>
                                    -->
                                    <form method="POST" action="{{ route('loginPost') }}" id="formAuthentication">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Email or Username</label>
                                            <input   type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" autofocus aria-describedby="emailHelp" placeholder="Enter your Email or Username">

                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        <!--<input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">-->
                                        </div>
                                        <div class="mb-4">
                                            <label for="exampleInputPassword1" class="form-label">Password</label>
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" required autocomplete="current-password">

                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        <!--<input type="password" class="form-control" id="exampleInputPassword1">-->
                                        </div>
                                        <div class="mb-4">
                                            <label for="captchaText" class="form-label">Please type the Captcha code below to verify:</label>
                                            <input type="text" id="captchaText" class="form-control" placeholder="Type the CAPTCHA here" required>
                                            <small id="captcha-text-error" class="form-text text-danger" style="color:red; display:none;">Please fill correct Captcha code</small>

                                            <!-- Container for CAPTCHA and Refresh button -->
                                            <div class="mt-3" style="display: flex; align-items: center;">
                                                <div id="captcha-container" style="border: 1px solid rgb(176 183 195 / 51%); position: relative; display: inline-block; padding: 10px; text-align: center;border-radius:0.5rem">
                                                    <!-- CAPTCHA display area -->
                                                    <div id="captcha-display" style="font-weight: bold; font-size: 20px;"></div>
                                                </div>

                                                <!-- Refresh CAPTCHA button -->
                                                <button type="button" class="btn bg-primary-subtle rounded-circle btn-lg round-48" id="refreshCaptcha">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                                                    <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <div class="password-error"></div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input primary" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                <!--<input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>-->
                                                <label class="form-check-label text-dark fs-3" for="flexCheckChecked">
                                                    {{ __('Remember Me') }}
                                                </label>
                                            </div>
                                            <!--                                            @if (Route::has('password.request'))
                                                                                        <a class="text-primary fw-medium fs-3" href="{{ route('password.request') }}">
                                                                                            {{ __('Forgot Your Password?') }}
                                                                                        </a>
                                                                                        @endif-->


                                        </div>

                                        <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2" id="submit_button">
                                            {{ __('Sign In') }}
                                        </button>


                                        <!--<a href="{{url('/')}}/main/index.html" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Sign In</a>-->
                                        <!--                                    <div class="d-flex align-items-center justify-content-center">
                                                                                <p class="fs-4 mb-0 fw-medium">New to {{env('APP_NAME')}}?</p>
                                                                                <a class="text-primary fw-medium ms-2" href="{{ route('register') }}">Create an
                                                                                    account</a>
                                                                            </div>-->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function handleColorTheme(e) {
                    document.documentElement.setAttribute("data-color-theme", e);
                }
            </script>
            <button class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <i class="icon ti ti-settings fs-7"></i>
            </button>

            <div class="offcanvas customizer offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h4 class="offcanvas-title fw-semibold" id="offcanvasExampleLabel">
                        Settings
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body h-n80" data-simplebar>
                    <h6 class="fw-semibold fs-4 mb-2">Theme</h6>

                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <input type="radio" class="btn-check light-layout" name="theme-layout" id="light-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary rounded-2" for="light-layout">
                            <i class="icon ti ti-brightness-up fs-7 me-2"></i>Light
                        </label>

                        <input type="radio" class="btn-check dark-layout" name="theme-layout" id="dark-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary rounded-2" for="dark-layout">
                            <i class="icon ti ti-moon fs-7 me-2"></i>Dark
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Theme Direction</h6>
                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <input type="radio" class="btn-check" name="direction-l" id="ltr-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="ltr-layout">
                            <i class="icon ti ti-text-direction-ltr fs-7 me-2"></i>LTR
                        </label>

                        <input type="radio" class="btn-check" name="direction-l" id="rtl-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="rtl-layout">
                            <i class="icon ti ti-text-direction-rtl fs-7 me-2"></i>RTL
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Theme Colors</h6>

                    <div class="d-flex flex-row flex-wrap gap-3 customizer-box color-pallete" role="group">
                        <input type="radio" class="btn-check" name="color-theme-layout" id="Blue_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Blue_Theme')" for="Blue_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="BLUE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-1">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="Aqua_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Aqua_Theme')" for="Aqua_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="AQUA_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-2">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="Purple_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Purple_Theme')" for="Purple_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PURPLE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-3">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="green-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Green_Theme')" for="green-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="GREEN_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-4">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="cyan-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Cyan_Theme')" for="cyan-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="CYAN_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-5">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="orange-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Orange_Theme')" for="orange-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="ORANGE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-6">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Layout Type</h6>
                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <div>
                            <input type="radio" class="btn-check" name="page-layout" id="vertical-layout" autocomplete="off" />
                            <label class="btn p-9 btn-outline-primary" for="vertical-layout">
                                <i class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>Vertical
                            </label>
                        </div>
                        <div>
                            <input type="radio" class="btn-check" name="page-layout" id="horizontal-layout" autocomplete="off" />
                            <label class="btn p-9 btn-outline-primary" for="horizontal-layout">
                                <i class="icon ti ti-layout-navbar fs-7 me-2"></i>Horizontal
                            </label>
                        </div>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Container Option</h6>

                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <input type="radio" class="btn-check" name="layout" id="boxed-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="boxed-layout">
                            <i class="icon ti ti-layout-distribute-vertical fs-7 me-2"></i>Boxed
                        </label>

                        <input type="radio" class="btn-check" name="layout" id="full-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="full-layout">
                            <i class="icon ti ti-layout-distribute-horizontal fs-7 me-2"></i>Full
                        </label>
                    </div>

                    <h6 class="fw-semibold fs-4 mb-2 mt-5">Sidebar Type</h6>
                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <a href="javascript:void(0)" class="fullsidebar">
                            <input type="radio" class="btn-check" name="sidebar-type" id="full-sidebar" autocomplete="off" />
                            <label class="btn p-9 btn-outline-primary" for="full-sidebar">
                                <i class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>Full
                            </label>
                        </a>
                        <div>
                            <input type="radio" class="btn-check " name="sidebar-type" id="mini-sidebar" autocomplete="off" />
                            <label class="btn p-9 btn-outline-primary" for="mini-sidebar">
                                <i class="icon ti ti-layout-sidebar fs-7 me-2"></i>Collapse
                            </label>
                        </div>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Card With</h6>

                    <div class="d-flex flex-row gap-3 customizer-box" role="group">
                        <input type="radio" class="btn-check" name="card-layout" id="card-with-border" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="card-with-border">
                            <i class="icon ti ti-border-outer fs-7 me-2"></i>Border
                        </label>

                        <input type="radio" class="btn-check" name="card-layout" id="card-without-border" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary" for="card-without-border">
                            <i class="icon ti ti-border-none fs-7 me-2"></i>Shadow
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="dark-transparent sidebartoggler"></div>
        <!-- Import Js Files -->
        <script src="{{url('/')}}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{url('/')}}/assets/libs/simplebar/dist/simplebar.min.js"></script>
        <script src="{{url('/')}}/assets/js/theme/app.init.js"></script>
        <script src="{{url('/')}}/assets/js/theme/theme.js"></script>
        <script src="{{url('/')}}/assets/js/theme/app.min.js"></script>

        <!-- solar icons -->
        <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


        <script>
         

                            const captchaDisplay = document.getElementById("captcha-display");
                            const captchaTextField = document.getElementById("captchaText");
                            const captchaTextError = document.getElementById("captcha-text-error");
                            const refreshCaptchaButton = document.getElementById("refreshCaptcha");

                            let randomCaptchaText = generateRandomText(6); // Generate 6-character CAPTCHA
                            displayCaptcha(randomCaptchaText); // Display the CAPTCHA text

                            // Event listener for refreshing the CAPTCHA
                            refreshCaptchaButton.addEventListener("click", refreshCaptcha);

                            // Event listener for form submission
                            const form = document.getElementById("formAuthentication");
                            form.addEventListener("submit", validateBeforeSubmit);

                            // Event listener for password field (to validate as the user types)
                            // const passwordField = document.getElementById("password");
                            //  passwordField.addEventListener("keyup", validatePassword);

                            function generateRandomText(length) {
                                const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                let result = '';
                                for (let i = 0; i < length; i++) {
                                    result += characters.charAt(Math.floor(Math.random() * characters.length));
                                }
                                return result;
                            }

                            function displayCaptcha(captchaText) {
                                // Wrapping the CAPTCHA text inside the <strike> tag
                                captchaDisplay.innerHTML = `<strike>${captchaText}</strike>`;

                                // Apply randomness for visual effect (e.g., color, rotation)
                                captchaDisplay.style.color = getRandomColor();
                                captchaDisplay.style.transform = `rotate(${getRandomNumber(-10, 10)}deg)`;
                                captchaDisplay.style.fontSize = `${getRandomNumber(18, 24)}px`; // Adjust font size to fit

                                // Disable text selection and copy on CAPTCHA text
                                captchaDisplay.style.userSelect = "none";  // Prevent text selection
                                captchaDisplay.style.pointerEvents = "none";  // Prevent mouse interaction

                                // Adjust the container size based on text size
                                const container = document.getElementById("captcha-container");
//                                const textWidth = captchaDisplay.offsetWidth;
                                const textWidth = 80;
                                const textHeight = captchaDisplay.offsetHeight;

                                container.style.width = `${textWidth}%`;  // Add some padding
                                container.style.height = `${textHeight + 20}px`;  // Add some padding
                            }

                            function refreshCaptcha() {
                                // Generate a new CAPTCHA text
                                randomCaptchaText = generateRandomText(6);
                                displayCaptcha(randomCaptchaText);
                                captchaTextField.value = ''; // Clear the input field
                                captchaTextError.style.display = 'none'; // Hide the error message
                            }

                            function getRandomColor() {
                                const letters = '0123456789ABCDEF';
                                let color = '#';
                                for (let i = 0; i < 6; i++) {
                                    color += letters[Math.floor(Math.random() * 16)];
                                }
                                return color;
                            }

                            function getRandomNumber(min, max) {
                                return Math.floor(Math.random() * (max - min + 1)) + min;
                            }

                            // Prevent context menu (right-click) on CAPTCHA text
                            captchaDisplay.addEventListener('contextmenu', function (e) {
                                e.preventDefault(); // Disable right-click (context menu)
                            });
                            captchaDisplay.addEventListener('copy', function (e) {
                                e.preventDefault(); // Disable copy action
                            });

                            // Form validation
                            function validateBeforeSubmit(event) {
                                event.preventDefault();  // Prevent form submission for validation

                                // Directly validate CAPTCHA
                                const captchaText = captchaTextField.value.trim().toLowerCase();

                                // Check if the entered CAPTCHA text matches the generated one
                                if (captchaText !== randomCaptchaText.toLowerCase()) {
                                    captchaTextError.style.display = "block"; // Show error if CAPTCHA doesn't match
                                    return false;
                                } else {
                                    captchaTextError.style.display = "none"; // Hide error if CAPTCHA is correct
                                }
                                var login_url = $('#formAuthentication').attr('action');

                               $('#submit_button').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');

                               $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                $.ajax({
                                    url: login_url,
                                    type: "POST",
                                    data: {
                                        email: $('#email').val(),
                                        password: $('#password').val()
                                    },
                                    success: function (response) {

                                        if (response.status) {
                                            $('.password-error').html('<center><span class="text-success">'+response.message+'</span></center>');
                                         //   $('.password-error').text(response.message);

                                            setTimeout(function(){

                                                window.location.href = response.redirect_url;
                                            },1000);

                                        } else {
                                            $('.password-error').html('<center><span class="text-danger">'+response.message+'</span></center>');
                                        }
                                        setTimeout(function(){
                                            $('#submit_button').html('Sign In');
                                        },1000)

                                    },
                                    error: function (xhr) {
                                         setTimeout(function(){
                                            $('#submit_button').html('Sign In');
                                        },1000)
                                        $('#responseMsg').text(xhr.responseJSON.message || 'Something went wrong');
                                    }
                                });

                                // If everything is valid, allow form submission
                                //  form.submit();
                            }

                            // Password validation
                            function validatePassword() {
                                const password = passwordField.value;
                                const hasLetter = /[a-zA-Z]/.test(password);

                                const minLength = password.length >= 8;

                                if (hasLetter && minLength) {
                                    document.getElementById("password-error").style.display = "none";
                                    passwordField.classList.remove("is-invalid");
                                    passwordField.classList.add("is-valid");
                                    return true;
                                } else {
                                    document.getElementById("password-error").style.display = "block";
                                    passwordField.classList.add("is-invalid");
                                    passwordField.classList.remove("is-valid");
                                    return false;
                                }
                            }

            function validateCaptchaText() {
                const captchaText = captchaTextField.value.trim().toLowerCase();
                if (captchaText === "captcha") {
                    return true;
                } else {
                    return false;
                }
            }
        </script>
    </body>

</html>