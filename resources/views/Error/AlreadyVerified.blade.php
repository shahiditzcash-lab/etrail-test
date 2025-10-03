
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Maintenence HTML Template | CORK - Multipurpose Bootstrap Dashboard Template </title>
    <link rel="icon" type="image/x-icon" href="{{url('/')}}/assets/single_page/favicon.ico"/>
    <link href="{{url('/')}}/assets/single_page/loader.css" rel="stylesheet" type="text/css" />
    <link href="{{url('/')}}/assets/single_page/loader.css" rel="stylesheet" type="text/css" />
    <script src="{{url('/')}}/assets/single_page/loader.js"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="{{url('/')}}/assets/single_page/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('/')}}/assets/single_page/plugins.css" rel="stylesheet" type="text/css" />
    <link href="{{url('/')}}/assets/single_page/style-maintanence.css" rel="stylesheet" type="text/css" />

    <link href="{{url('/')}}/assets/single_page/plugins.css" rel="stylesheet" type="text/css" />
    <link href="{{url('/')}}/assets/single_page/style-maintanence.css" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->

    <style>
        .maintanence .error-title {
    margin-top: 65px;
    color: #3b3f5c;
    font-weight: 600;
    font-size: 28px !important;
    font-weight: 600;
    margin-bottom: 5px;
}
        body.dark .theme-logo.dark-element {
            display: inline-block;
        }
        .theme-logo.dark-element {
            display: none;
        }
        body.dark .theme-logo.light-element {
            display: none;
        }
        .theme-logo.light-element {
            display: inline-block;
        }
    </style>

</head>
<body class="maintanence text-center">

    <!-- BEGIN LOADER -->
    <div id="load_screen"> <div class="loader"> <div class="loader-content">
        <div class="spinner-grow align-self-center"></div>
    </div></div></div>
    <!--  END LOADER -->

    <div class="container-fluid maintanence-content">
        <div class="">
            <div class="maintanence-hero-img">
                <a href="{{url('/')}}">
                    <img alt="logo" src="{{url('/')}}/assets/single_page/logo.svg" class="dark-element theme-logo">
                    <img alt="logo" src="{{url('/')}}/assets/single_page/logo2.svg" class="light-element theme-logo">
                </a>
            </div>
            <h4 class="error-title">This account has already been verified.<br/>No further action is required.</h4>
            <p class="error-text">Thank you for visiting us.</p>
<!--            <p class="text">We are currently working on making some improvements <br/> to give you better user experience.</p>-->
            <!--<p class="text">Please visit us again shortly.</p>-->
            <a href="{{url('/')}}" class="btn btn-dark mt-4">Log In</a>
        </div>
    </div>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{url('/')}}/assets/single_page/bootstrap.bundle.min.js"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->
</body>
</html>