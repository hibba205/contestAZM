<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>HomeStyler</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('user/assets/img/favicon.ico') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Poppins:400,500,600,700" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('user/assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/slicknav.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/slick.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/nice-select.css')}}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/style.css')}}">
  
</head>

<body class="body-bg">
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="{{ asset('user/assets/img/logo/loder.jpg') }}" alt="Loading...">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader End -->
    @include('partials.user.header')

    @yield('content')

    @include('partials.user.footer')
    <!-- Scroll Up -->
<div id="back-top" >
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>

     <!-- JS here -->
<script src="{{ asset('user/assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>
<script src="{{ asset('user/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('user/assets/js/popper.min.js') }}"></script>
<script src="{{ asset('user/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.slicknav.min.js') }}"></script>
<script src="{{ asset('user/assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('user/assets/js/slick.min.js') }}"></script>
<script src="{{ asset('user/assets/js/wow.min.js') }}"></script>
<script src="{{ asset('user/assets/js/animated.headline.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.magnific-popup.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.sticky.js') }}"></script>
<script src="{{ asset('user/assets/js/contact.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.form.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('user/assets/js/mail-script.js') }}"></script>
<script src="{{ asset('user/assets/js/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('user/assets/js/plugins.js') }}"></script>
<script src="{{ asset('user/assets/js/main.js') }}"></script>

    <!-- <script src="{{ asset('user/assets/lib/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('user/assets/lib/counterup/counterup.min.js') }}"></script> -->

    <!-- Template Javascript -->
    <!-- <script src="{{ asset('user/assets/js/main.js') }}"></script> -->
</body>

</html>

