<!DOCTYPE HTML>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ isset($contentMain->title) ? $contentMain->title : 'Skillvarsity: Next Gen Skill Based Degree Programs' }}</title>
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

    <meta name="description" content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Start your career with Skillvarsity. Get industry-ready BBA, BCom, or BSc degrees in Finance, Taxation, AI and Marketing from India\'s premium universities.' }}" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title) ? $contentMain->title : 'Skillvarsity: Next Gen Skill Based Degree Programs' }}">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : 'index, follow' }}" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="{{ env('APP_NAME') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title) ? $contentMain->title : 'Skillvarsity: Next Gen Skill Based Degree Programs' }}" />
    <meta property="og:description" content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Start your career with Skillvarsity. Get industry-ready BBA, BCom, or BSc degrees in Finance, Taxation, AI and Marketing from India\'s premium universities.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta property="og:image" content="https://www.skillvarsity.in/assets/frontend/img/skillvarsity-logo.webp" />
    <meta property="og:image:secure_url" content="https://www.skillvarsity.in/assets/frontend/img/skillvarsity-logo.webp" />
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-M8R75D58');</script>
    <!-- End Google Tag Manager -->
    <!--============================== Google Fonts ============================== -->


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">



    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> -->
    <!--============================== All CSS File ============================== -->

    <link rel="stylesheet" href="{{ url('assets/frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/style.css') }}">

    @yield('style')

    <script>

        let popUp = 1

    </script>



</head>



<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M8R75D58"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')

    <div id="lead-generate-popup" class="white-popup mfp-hide">

        @include('common.leadCaptureForm')

    </div>



    <script>

        let globalUrl = "{{ env("APP_URL") }}"

        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"

    </script>



    <script src="{{ url('assets/frontend/js/vendor/jquery-3.7.1.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>

    <script src="{{ url('assets/frontend/js/swiper-bundle.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/bootstrap.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/jquery.counterup.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/jquery-ui.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/imagesloaded.pkgd.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/isotope.pkgd.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/wow.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/gsap.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/ScrollTrigger.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/SplitText.min.js') }}"></script>

    <script src="{{ url('assets/frontend/js/lenis.min.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

    <script src="{{ url('assets/frontend/js/main.js') }}"></script>

    @yield('scripts')

</body>



</html>