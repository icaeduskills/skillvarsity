@extends('layouts.ad-main')
@section('content')
    <div class="preloader ">
        <div class="preloader-inner">
            <img src="{{ url('assets/frontend/img/skill-varsity-loader.webp') }}" alt="img">
            <span class="loader">
                Skillvarsity
                <span class="loading-text">Skillvarsity</span>
            </span>
        </div>
    </div>
    <!--============================== Sidemenu ============================== -->
    <div class="sidemenu-wrapper ">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget footer-widget">
                <div class="th-widget-about">
                    <div class="about-logo">
                        <a href="javascript:void(0)">
                            <img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" alt="Stadum">
                        </a>
                    </div>
                </div>
            </div>
            <div class="widget footer-widget">
                <h3 class="widget_title">All Courses</h3>
                <div class="recent-post-wrap">
                    @foreach($courses as $key => $value)
                        <div class="recent-post">
                            <div class="media-body">
                                <h4 class="post-title">
                                    <a class="text-inherit" href="{{ route('course', $value->slug) }}">{{$value->name}}</a>
                                </h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!--============================== Mobile Menu ============================== -->
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="javascript:void(0)"><img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}"
                        alt="Stadum"></a>
            </div>
            <div class="th-mobile-menu">
                <ul>
                    <li><a href="#about"> About Us </a></li>
                    <li><a href="#courses"> Courses </a></li>
                    <li><a href="#benefits"> Benefits </a></li>
                    <li><a href="#contact"> Contact Us </a></li>
                </ul>
            </div>
        </div>
    </div>
    <!--============================== Header Area ==============================-->
    <header class="th-header header-layout2">
        <div class="header-top">
            <div class="container th-container4">
                <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                    <div class="col-auto d-none d-lg-block">
                        <div class="header-links">
                            <ul class="header-left-wrap">
                                <li><a href="#"><i class="ri-facebook-fill"></i></a></li>
                                <li><a href="#"><i class="ri-instagram-line"></i></a></li>
                                <li><a href="#"><i class="ri-twitter-x-line"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-links">
                            <ul class="header-right-wrap">
                                <li><i class="fa-solid fa-user"></i><a href="#login-form"
                                        class="popup-content">8100917985</a></li>
                                <li><i class="fas fa-comments"></i><a href="faq.html">info@skillvarsity.in</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <!-- Main Menu Area -->
            <div class="menu-area">
                <div class="container th-container4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto">
                            <div class="header-logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}" alt="Stadum">
                                </a>
                            </div>
                        </div>

                        <div class="col-auto d-none d-xl-block">
                            <nav class="main-menu">
                                <ul>
                                    <li><a href="#about"> About Us </a></li>
                                    <li><a href="#courses"> Courses </a></li>
                                    <li><a href="#benefits"> Benefits </a></li>
                                    <li><a href="#contact"> Contact Us </a></li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-auto">
                            <div class="header-right">
                                <div class="header-action">
                                    <a href="#lead-generate-popup" class="th-btn th-icon popup-content"> Enquire Now</a>
                                </div>
                                <button type="button" class="th-menu-toggle d-inline-block d-xl-none"><i
                                        class="far fa-bars"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="skill-inner-banner d-flex align-items-center"
        style="background-image: url('https://www.skillvarsity.in/assets/frontend/img/shape/breadcrumb-shep.png');">
        <img src="https://www.skillvarsity.in/assets/frontend/img/banner-right-back-img.webp" class="banner-right-back-img">
        <div class="right-image-wrapper">
            <div class="inner-logo-wrapper">
                <img src="https://www.skillvarsity.in/assets/frontend/img/logo-over.png" class="logo-back">
                <img src="https://www.skillvarsity.in/assets/frontend/img/skill-varsity-logo-white.webp" class="inner-logo">
            </div>
            <img src="https://www.skillvarsity.in/assets/frontend/img/right-img-banner.webp" class="img-main">
        </div>
        <div class="container th-container4">
            <div class="row">
                <div class="col-lg-5">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Srinath University</h1>
                        <ul class="breadcumb-menu mb-4">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Universities</a></li>
                            <li>Srinath University</li>
                        </ul>
                        <p>The BBA – Finance &amp; Accounting (With AI &amp; Internship Program) is a 4-year professional
                            degree designed to build strong foundations in finance, accounting, and business management.</p>

                        <h2 class="sec-title mb-2 fs-3">Highlights</h2>
                        <div class="checklist-wrap">
                            <div class="checklist list-two-column style1">
                                <ul>
                                    <li>100% Job Assurance</li>
                                    <li>10 Simulation Tools</li>
                                    <li>1 Year Paid Internship</li>
                                    <li>AI-Powered Learning</li>
                                    <li>Practical Skills</li>
                                    <li>UGC Recognized Degree</li>
                                </ul>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="academic1-area space bg-gray overflow-hidden" id="courses">
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-12 col-12">
                    <div class="title-area text-center mb-75">
                        <span class="sub-title text-anim text-uppercase">Our Latest courses</span>
                        <h2 class="sec-title text-anim2">Pick Our Latest Courses <br> and Build your Skills</h2>
                    </div>
                </div>
            </div>


            <div class="row justify-content-center">
                @foreach (getCourses($contentMain->course_id) as $value)
                    <div class="col-lg-4">
                        <div class="academic-card style2">
                            <div class="academic-img">
                                <img src="{{ asset('assets/frontend/img/courses/' . $value->slug . '.webp') }}" alt="img">
                                <div class="academic-tag">
                                    <span><i class="fa-solid fa-tags"></i> Advanced</span>
                                </div>
                            </div>
                            <div style="padding: 15px;">
                                <div class="academic-content">
                                    <h3 class="box-title">
                                        <a href="javascript:void(0)">{{ $value->name }}</a>
                                    </h3>
                                    <div class="academic-review">
                                        <span><i class="fa-solid fa-star"></i></span>
                                        <span><i class="fa-solid fa-star"></i></span>
                                        <span><i class="fa-solid fa-star"></i></span>
                                        <span><i class="fa-solid fa-star"></i></span>
                                        <span><i class="fa-solid fa-star"></i></span>
                                        <p class="review-text">(4.8)</p>
                                    </div>
                                    <div class="box-text style2">{!! substr($value->excerpt, 0, 130) !!} ...</div>
                                </div>
                                <div class="academic-meta-wrap">
                                    <div class="academic-meta">
                                        <a href="#" class="subject">
                                            <i class="fa-solid fa-messages"></i> {{ $value->no_of_module }} Modules</a>
                                        <a href="#" class="duration"><i class="fa-solid fa-clock"></i>
                                            {{ $value->duration }}</a>
                                    </div>
                                    <a href="#lead-generate-popup" class="th-btn style-border1 th-icon popup-content">Enroll
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </div>
        <div class="about-shep-2 movingX shape-mockup d-none d-xxl-block" data-bottom="1%" data-left="1%">
            <img src="{{ asset('assets/frontend/img/shape/shape-5.png') }}" alt="shape">
        </div>
    </section>

    <section class="apply-stadum-area bg-title position-relative space overflow-hidden" id="about">
        <div class="container">
            <div class="row gy-4 align-items-center justify-content-between">
                <div class="col-xl-6 order-1 order-xl-0">
                    <div class="apply-stadum-titlebox title-area ">
                        <div class="sec-title-wrap">
                            <span class="sub-title text-anim">About us of Skillvarsity</span>
                            <h3 class="sec-title text-white">A Top-Tier University in Jharkhand</h3>
                        </div>
                        <div class="box-text-wrap">
                            <p class="box-text text-white mt-25 wow fadeInUp" data-wow-delay=".2s">Srinath University is
                                committed to shaping future-ready professionals through industry-focused education, modern
                                infrastructure, and a strong emphasis on practical learning. With a student-centric
                                approach, the university blends academic excellence with real-world exposure to help
                                students build successful careers.
                            <p>
                        </div>
                    </div>
                    <div class="apply-stadum-wrapp">
                        <div class="apply-stadum-box">
                            <div class="checklist">
                                <ul class="list-unstyled">
                                    <li class="wow fadeInUp" data-wow-delay=".2s"> Industry-focused curriculum</li>
                                    <li class="wow fadeInUp" data-wow-delay=".3s"> Experienced faculty</li>
                                    <li class="wow fadeInUp" data-wow-delay=".4s">Modern campus facilities</li>
                                    <li class="wow fadeInUp" data-wow-delay=".5s"> Practical learning approach </li>
                                </ul>
                            </div>
                            <div class="checklist">
                                <ul class="list-unstyled">
                                    <li class="wow fadeInUp" data-wow-delay=".6s"> Strong placement support</li>
                                    <li class="wow fadeInUp" data-wow-delay=".7s">Internship opportunities</li>
                                    <li class="wow fadeInUp" data-wow-delay=".8s">Skill-based training</li>
                                    <li class="wow fadeInUp" data-wow-delay=".9s">Active campus life</li>
                                </ul>
                            </div>
                        </div>
                        <div class="apply-stadum-action th-btn-wrap wow fadeInUp" data-wow-delay=".10s">
                            <a href="#lead-generate-popup" class="th-btn th-icon popup-content white-hover">
                                More About Admission </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 order-0 order-xl-1">
                    <div class="apply-stadum-thumb reveal">
                        <img src="{{ asset('assets/frontend/img/srinath-university.webp') }}" alt="image" class="">
                    </div>
                </div>
            </div>
        </div>
        <span class="apply-stadum-shape wow fadeInRight" data-wow-delay=".3s"></span>
    </section>
    @include('common.faqs');
    <div class="space overflow-hidden">
        <div class="container th-container4">

        </div>
    </div>
    <!--==============================Contact Area==============================-->
    <div class="space-bottom overflow-hidden contact-area-1 position-relative z-index-common" id="contact">
        <div class="container th-container4">
            <div class="row gx-0 gy-40">
                <div class="col-xl-6 col-lg-12">
                    <div class="row justify-content-between">
                        <div class="col-lg-6 col-xxl-4">
                            <div class="title-area">
                                <h2 class="sec-title">Contact Us:</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row gy-4 justify-content-center">
                        <div class="col-12">
                            <div class="contact-feature">
                                <div class="box-icon">
                                    <i class="fa-light fa-envelope"></i>
                                </div>
                                <div class="media-body">
                                    <h3 class="box-title">Contact Number</h3>
                                    <p class="box-text">
                                        <a href="tel:+8100917985">+91 8100917985</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="contact-feature">
                                <div class="box-icon">
                                    <i class="fa-light fa-envelope"></i>
                                </div>
                                <div class="media-body">
                                    <h3 class="box-title">Email Address</h3>
                                    <p class="box-text">
                                        <a href="mailto:info@examplemail.edu">info@skillvarsity.in</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="contact-feature">
                                <div class="box-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="media-body">
                                    <h3 class="box-title">University Address</h3>
                                    <p class="box-text">Jamshedpur, Majhitola, Adityapur, Jamshedpur, Jharkhand 831013</p>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-xl-6 col-lg-12">
                    <div class="contact-img">
                        <!-- <img src="assets/img/normal/contact-img.jpg" alt=""> -->
                        <div class="contact-map style3">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3678.305017440567!2d86.1611909!3d22.7911591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f5e49660a037e5%3A0x70705c5e2fbb8132!2sSRINATH%20UNIVERSITY%20JAMSHEDPUR!5e0!3m2!1sen!2sin!4v1776936875620!5m2!1sen!2sin"
                                allowfullscreen="" loading="lazy" height="400"></iframe>
                            <div class="contact-icon">
                                <img src="{{ asset('assets/frontend/img/icon/location-dot.svg') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer-wrapper footer-layout3" data-bg-src="{{ url('assets/frontend/img/bg/footer-bg-2.png') }}">
        <div class="container th-container4">
            <div class="widget-area">
                <div class="row justify-content-between">
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <div class="th-widget-about">
                                <div class="about-logo">
                                    <a href="home-university.html">
                                        <img src="{{ url('assets/frontend/img/skill-varsity-logo-white.webp') }}"
                                            alt="Stadum">
                                    </a>
                                </div>
                                <div class="footer-info">
                                    <a href="mailto:{{ get_theme_setting('email') }}">
                                        <span class="footer-info-icon"><i class="fa-solid fa-envelope"></i></span>
                                        {{ get_theme_setting('email') }}
                                    </a>
                                    <a href="mailto:{{ get_theme_setting('mobile') }}">
                                        <span class="footer-info-icon"><i class="fa-solid fa-phone"></i></span>
                                        {{ get_theme_setting('mobile') }}
                                    </a>
                                    <a href="#">
                                        <span class="footer-info-icon"><i class="fa-solid fa-location-dot"></i></span>
                                        {{ get_theme_setting('address') }}
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Navigate</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    @foreach ($footerMenu as $url => $name)
                                        <li><a href="{{ $url }}">{{ $name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Our Programs</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    @foreach ($courses as $value)
                                        <li><a href="{{ route('course', $value->slug) }}">{{ $value->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-auto">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Top Listed Universities</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    @foreach ($universities as $value)
                                        <li><a href="{{ route('university', $value->slug) }}">{{ $value->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-wrap z-index-common">
            <div class="container th-container4">
                <div class="row justify-content-center gy-3 align-items-center">
                    <div class="col-md-7">
                        <p class="copyright-text">
                            <i class="fal fa-copyright"></i> Copyright 2026 <a href="{{ url('/') }}">skillvarsity</a>. All
                            Rights Reserved.
                        </p>
                    </div>
                    <div class="col-md-5 text-md-end text-center">
                        <div class="th-social">
                            <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.youtube.com/"><i class="fa-brands fa-instagram"></i></a>
                            <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>
@endsection