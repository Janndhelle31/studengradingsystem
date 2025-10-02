<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Default Title')</title>
    <meta name="description" content="@yield('description', 'Default Description')">
    <!-- Stylesheets -->
    <link href="{{ asset('asset/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/css/color.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Yantramanav:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('asset/images/favicon.png') }}" type="image/x-icon">
    <!-- Slick Carousel CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

    <link rel="icon" href="{{ asset('asset/images/favicon.png') }}" type="image/x-icon">
    @stack('styles') <!-- To allow additional styles in child views -->
</head>
<body>
<div class="page-wrapper">
        <!-- Header -->
        @include('includes.header')

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        @include('includes.footer')
    </div>
    <!-- Scroll to top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="flaticon-right-arrow-6"></span></div>

    <!-- Scripts -->
    <script src="{{ asset('asset/js/jquery.js') }}"></script>
    <script src="{{ asset('asset/js/popper.min.js') }}"></script>
    <script src="{{ asset('asset/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('asset/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('asset/js/isotope.js') }}"></script>
    <script src="{{ asset('asset/js/owl.js') }}"></script>
    <script src="{{ asset('asset/js/appear.js') }}"></script>
    <script src="{{ asset('asset/js/wow.js') }}"></script>
    <script src="{{ asset('asset/js/lazyload.js') }}"></script>
    <script src="{{ asset('asset/js/scrollbar.js') }}"></script>
    <script src="{{ asset('asset/js/TweenMax.min.js') }}"></script>
    <script src="{{ asset('asset/js/swiper.min.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.polyglot.language.switcher.js') }}"></script>
    <script src="{{ asset('asset/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('asset/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('asset/js/script.js') }}"></script>
    <!-- Slick Carousel JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    @stack('scripts') <!-- To allow additional scripts in child views -->
</body>
</html>
