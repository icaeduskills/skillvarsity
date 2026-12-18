@extends('layouts.main')
@section('content')
    <div class="th-hero-wrapper hero-2 position-relative" id="hero"
        data-bg-src="{{ url('assets/frontend/img/bg/hero_bg_2_1.jpg') }}">
        <div class="swiper th-slider hero-slider2" id="heroSlide" data-slider-options='{"effect":"fade"}'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="container">
                        <div class="row align-items-end">
                            <div class="col-lg-8">
                                <div class="hero-style2">
                                    <h1 class="hero-title text-white" data-ani="slideinleft" data-ani-delay="0.3s">
                                        Step Into the World of Leading Universities.</h1>
                                    <p class="hero-text text-white" data-ani="slideinleft" data-ani-delay="0.4s">
                                        Explore industry-integrated programs in finance, accounting, data science, and
                                        digital marketing, built to make you job-ready from day one.</p>
                                    <div class="btn-wrap justify-content-center justify-content-lg-start"
                                        data-ani="slideinup" data-ani-delay="0.9s">
                                        <a href="{{ route('page', 'courses') }}" class="th-btn white-hover">find your
                                            program</a>
                                        <a href="#lead-generate-popup"
                                            class="th-btn style-border1 white-hover popup-content"><i
                                                class="fa-solid fa-download"></i>
                                            Download Brochure</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="hero-image" data-ani="slideinup" data-ani-delay="0.4s">
                                    <img src="{{ url('assets/frontend/img/hero/hero_2_1.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="slider-pagination"></div>
        </div>
        <div class="hero-2-social d-none d-xxl-block">
            <div class="th-social">
                <a href="{{ get_theme_setting('facebook') }}"><i class="fab fa-facebook-f"></i></a>
                <a href="{{ get_theme_setting('instagram') }}"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ get_theme_setting('linkedin') }}"><i class="fab fa-linkedin-in"></i></a>
                <a href="{{ get_theme_setting('youtube') }}"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!--======== / Hero Section ========-->
    <div class="feature-sec-1 position-relative overflow-hidden space-bottom">
        <div class="about-shep-2 shape-mockup  d-none d-xxl-block" data-top="19%" data-left="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-home-1.png') }}" alt="shape">
        </div>
        <div class="container th-container2">
            <div class="row gx-10 gy-10">
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-1.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">Industry-Integrated Learning</h3>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".4s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-2.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">100% Job Assurance</h3>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-3.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">1 year Paid Internship Opportunity</h3>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".8s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-4.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">Job Ready Curriculum</h3>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".4s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-2.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">Skill-Based Training</h3>
                    </div>
                </div>
                <div class="col-xl-2 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="box-icon">
                            <img src="{{ url('assets/frontend/img/icon/feature-icon1-3.svg') }}"" alt=" icon">
                        </div>
                        <h3 class="box-title">Academic Excellence</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--==============================About Area==============================-->
    <div class="about1-area position-relative overflow-hidden space-bottom" id="about-sec">
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-bottom="0%" data-right="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-2-home-1.png') }}" alt="shape">
        </div>
        <span class="about-shape-right shape-mockup jump-reverse" data-right="3%" data-top="2%"><img
                src="{{ url('assets/frontend/img/shape/ab-shape1-2.png') }}" alt=""></span>
        <div class="container">
            <div class="about-wrap1 position-relative z-index-2">
                <div class="row gy-60 align-items-center justify-content-center">
                    <div class="col-xl-6">
                        <div class="img-box1">
                            <div class="img1 text-center text-sm-start wow fadeInLeft" data-wow-delay=".2s">
                                <img src="{{ url('assets/frontend/img/about/home-1-about-thumb1-1.webp') }}"" alt=" About">
                            </div>
                            <div class="img2 wow fadeInUp" data-wow-delay=".3s">
                                <div class="position-relative">
                                    <img class="mb-25" src="{{ url('assets/frontend/img/about/home-1-about.webp') }}"" alt="
                                        About">
                                </div>
                                <div class="position-relative wow fadeInUp" data-wow-delay=".3s">
                                    <img src="{{ url('assets/frontend/img/about/home-1-about-thumb1-3.webp') }}"" alt="
                                        About">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-content ms-xxl-4 ps-xxl-2 ms-xl-2">
                            <div class="title-area">
                                <span class="sub-title text-anim">About Us</span>
                                <h2 class="sec-title text-anim2"> SkillVarsity is a forward-thinking initiative by ICA Edu
                                    Skills.
                                </h2>

                                <p class="sec-text mt-25 mb-0 wow fadeInUp" data-wow-delay=".2s">Skillvarsity, powered by
                                    ICA Edu Skills' expertise, is a next-generation academic initiative. We partner with top
                                    universities to deliver undergraduate programs that combine strong theoretical
                                    foundations with hands-on, job-focused training.</p>
                            </div>
                            <div class="about-feature-box">
                                <div class="about-feature wow fadeInUp" data-wow-delay=".3s">
                                    <span class="box-icon">
                                        <img src="{{ url('assets/frontend/img/icon/ab-users.svg') }}"" alt=" icon">
                                    </span>
                                    <div class="box-content">
                                        <h3 class="box-title">3 Year Program + 1-Year Paid Internship Opportunity</h3>
                                        <p class="box-text"></p>
                                    </div>
                                </div>
                                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                                    <span class="box-icon">
                                        <img src="{{ url('assets/frontend/img/icon/ab-message.svg') }}"" alt=" icon">
                                    </span>
                                    <div class="box-content">
                                        <h3 class="box-title"> Industry Ready Curriculum + 100% Job Assurance</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-wrap wow fadeInUp" data-wow-delay=".5s">
                                <a href="{{ route('page', 'about-us') }}" class="th-btn th-icon">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="about-shape-left shape-mockup movingX d-none d-xxl-block" data-bottom="0%" data-left="2%"><img
                src="{{ url('assets/frontend/img/shape/ab-shape1-1.png') }}" alt=""></span>
    </div>
    @include('common.courses')
    <section class="professor-area-1 position-relative space overflow-hidden shape-mockup-wrap">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-xl-6 col-md-6">
                    <div class="service-card">
                        <div class="box-content">
                            <h3 class="box-title"><a href="research-details.html">Commitment</a></h3>
                            <p class="box-text">We are dedicated to bridge the gap between academics and industry by
                                delivering education that leads to employability.</p>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon">
                                <img src="{{ url('assets/frontend/img/icon/service_card_1_1.svg') }}"" alt=" Icon">
                            </div>
                            <p class="box-number">01 </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="service-card">
                        <div class="box-content">
                            <h3 class="box-title"><a href="research-details.html">Experience</a></h3>
                            <p class="box-text">Backed by ICA’s 25+ years of expertise, we’ve helped 6000+ students achieve
                                their dream careers.</p>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon">
                                <img src="{{ url('assets/frontend/img/icon/service_card_1_2.svg') }}"" alt=" Icon">
                            </div>
                            <p class="box-number">02 </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="service-card">
                        <div class="box-content">
                            <h3 class="box-title"><a href="research-details.html">Relevance</a></h3>
                            <p class="box-text">Our curriculum is designed around current industry demands, ensuring
                                students learn what truly matters.</p>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon">
                                <img src="{{ url('assets/frontend/img/icon/service_card_1_3.svg') }}"" alt=" Icon">
                            </div>
                            <p class="box-number">03 </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="service-card">
                        <div class="box-content">
                            <h3 class="box-title"><a href="research-details.html">Support</a></h3>
                            <p class="box-text">From hands-on mentorship to internships and placement assistance, we are
                                with our students every step of the way.</p>
                        </div>
                        <div class="box-wrapp">
                            <div class="box-icon">
                                <img src="{{ url('assets/frontend/img/icon/service_card_1_3.svg') }}"" alt=" Icon">
                            </div>
                            <p class="box-number">03 </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="why-area why-bg position-relative space overflow-hidden">
        <div class="why-shape jump shape-mockup" data-left="0%" data-bottom="10%">
            <img src="{{ url('assets/frontend/img/shape/why-1-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-8">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">WHY CHOOSE US</span>
                        <h2 class="sec-title text-anim2">We help every student to <span class="d-block"> stantout from the
                                rest through</span></h2>
                    </div>
                    <div class="row gy-60">
                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".2s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">1</span>
                                        <h3 class="box-title">
                                            Industry-Aligned Curriculum
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Courses designed as per current industry standards and trends.
                                            Learn exactly what employers are looking for today</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".4s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">2</span>
                                        <h3 class="box-title">
                                            1-Year Paid Internship
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Gain real industry experience with a structured paid internship.
                                            Apply your skills in live environments while earning.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".6s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">3</span>
                                        <h3 class="box-title">
                                            100% Placement Assurance
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Dedicated placement support with guaranteed job opportunities.
                                            We ensure every student gets a strong career start.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".8s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">4</span>
                                        <h3 class="box-title">
                                            Mentorship & Career Support
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Learn from experts with continuous guidance and mentorship.
                                            Get support from training to final placement and beyond</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".6s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">5</span>
                                        <h3 class="box-title">
                                            Be Prepared for a Thriving Career
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Gain in-demand skills through practical training and real-world
                                            exposure.
                                            Build confidence and step into the job market fully prepared.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="why-card wow fadeInUp" data-wow-delay=".8s">
                                <div class="why-content">
                                    <div class="why-titlebox">
                                        <span class="why-number position-relative">6</span>
                                        <h3 class="box-title">
                                            Experience a Cost-Competitive Education
                                        </h3>
                                    </div>
                                    <div class="box-text-wrap">
                                        <p class="box-text">Get access to quality, career-focused education at an affordable
                                            cost.
                                            Achieve more with industry training, internships, and placement support.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="why-video">
                        <div class="why-video-bg overflow-hidden gsap-parallax">
                            <img src="{{ url('assets/frontend/img/why/why-video1-1.webp') }}"" alt=" image">
                            <div class="why-video-btn">
                                <a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video">
                                    <i class="fa-sharp fa-solid fa-play"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="alumni-area position-relative space overflow-hidden">
        <div class="alumni-shape shape-mockup jump-reverse" data-right="2%" data-top="15%">
            <img src="{{ url('assets/frontend/img/shape/alumni-2-1.png') }}" alt="shape">
        </div>
        <div class="container">
            <div class="row justify-content-center gy-40">
                <div class="col-xl-6">
                    <div class="ps-xl-8 ms-xl-5 pe-xl-3 text-center">
                        <div class="title-area mb-3">
                            <span class="sub-title text-anim">Our Recruiters</span>
                            <h2 class="sec-title text-anim2">List of Top Companies</h2>
                            <p class="mt-25 wow fadeInUp" data-wow-deelay=".4s">Skillvarsity equips university students with
                                hands-on training, paid internships, and placement support — so you graduate job-ready, not
                                just degree-ready.</p>
                        </div>
                    </div>
                </div>
                <div class="alumni-slider">
                    <div class="alumni-track">
                        <!-- ORIGINAL LOGOS -->
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-1.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-2.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-3.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-4.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-5.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-6.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-7.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-8.webp') }}">
                        </div>

                        <!-- DUPLICATE LOGOS (IMPORTANT FOR LOOP) -->
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-1.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-2.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-3.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-4.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-5.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-6.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-7.webp') }}">
                        </div>
                        <div class="alumni-img2"><img src="{{ url('assets/frontend/img/top-companies-logo/logo-8.webp') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="scholar-area scholar-style position-relative space-top overflow-hidden">
        <div class="container">
            <div class="row gy-60 justify-content-center">
                <div class="col-xl-6">
                    <div class="scholar-content z-index-common ms-xxl-4 ps-xxl-2 ms-xl-2">
                        <div class="title-area text-center text-lg-start">
                            <span class="sub-title text-anim">Get Expert Career Consultation</span>
                            <h2 class="sec-title text-anim2">What makes our programs unique?</h2>
                            <ul class="list-in-ribbon mt-3">
                                <li>
                                    <p class="sec-text mt-25">Hands-on Learning</p>
                                </li>
                                <li>
                                    <p class="sec-text mt-25">100% Job Guarantee</p>
                                </li>
                                <li>
                                    <p class="sec-text mt-25">Paid Internship</p>
                                </li>
                                <li>
                                    <p class="sec-text mt-25">Training on 10 Simulation Softwares</p>
                                </li>
                            </ul>

                        </div>
                        <div class="btn-wrap wow fadeInUp justify-content-center justify-content-lg-start"
                            data-wow-delay=".4s">
                            <a href="#lead-generate-popup" class="th-btn th-icon">Talk to Our Expert</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="scholar-right">
                        <div class="scholar-imgbox ms-xl-5 wow fadeInUp" data-wow-delay=".5s">
                            <img src="{{ url('assets/frontend/img/scholar-1-1.webp') }}" alt=" image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-top="0%" data-left="0%">
            <img src="{{ url('assets/frontend/img/shape/shape-3.png') }}" alt="shape">
        </div>
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-bottom="4%" data-left="0%">
            <img src="{{ url('assets/frontend/img/shape/shape-4.png') }}" alt="shape">
        </div>
    </section>

    <section class="campus-area-2 position-relative overflow-hidden space" id="campus-sec">
        <div class="container th-container3">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">CAMPUS LIFE</span>
                        <h2 class="sec-title text-anim2">Campus Life</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('page', 'gallery')}}" class="th-btn th-icon">Explore All </a>
                    </div>
                </div>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider campus-slider1" id="campusSlider1"
                    data-slider-options='{"breakpoints": {"0":{"slidesPerView": 1},"575":{"slidesPerView": 2},"768": {"slidesPerView":3}, "1199":   {"slidesPerView": 4}},"slidesPerView" :"4","loop": "true","autoplay" : "false"}'>
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-7.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-7.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-6.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-6.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-1.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-1.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-2.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-2.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-3.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-4.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-5.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-6.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-7.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-7.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="campus-card style2">
                                <div class="box-thumb">
                                    <img src="{{ url('assets/frontend/img/gallery-8.webp') }}"" alt=" Icon">
                                </div>
                                <div class="campus-content">
                                    <a href="{{ url('assets/frontend/img/gallery-8.webp') }}"" class=" popup-image">
                                        <i class="fa-light fa-plus"></i>
                                    </a>
                                </div>
                                <div class="box-title-wrap">
                                    <h3 class="box-title"><a href="javascript:void(0)">Library</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button data-slider-prev="#campusSlider1" class="slider-arrow style2 slider-prev">
                    <img src="{{ url('assets/frontend/img/icon/left-icon.svg') }}"" alt=" Stadum" class="th-arrow">
                </button>
                <button data-slider-next="#campusSlider1" class="slider-arrow style2 slider-next">
                    <img src="{{ url('assets/frontend/img/icon/right-icon.svg') }}"" alt=" Stadum" class="th-arrow">
                </button>
            </div>
        </div>
    </section>
    <section class="testi-area overflow-hidden space overflow-hidden">
        <div class="container th-container4">
            <div class="row">
                <div class="col-xl-4">
                    <div class="title-area text-center text-xl-start">
                        <span class="sub-title text-anim">TESTIMONIALS</span>
                        <h2 class="sec-title text-anim2">What our students say’s</h2>
                        <p class="mt-20 wow fadeInUp" data-wow-delay=".2s">We are committed to leaving the world a better
                            place. We pursue new technology, encourage
                            creativity, </p>
                    </div>
                </div>
            </div>
            <div class="slider-area">
                <div class="swiper th-slider testi-slider1" id="testiSlide1"
                    data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"1"},"992":{"slidesPerView":"1"},"1200":{"slidesPerView":"3"}}}'>
                    <div class="swiper-wrapper">
                        @foreach (getTestimonials() as $value)
                            <div class="swiper-slide">
                                <div class="testi-card">
                                    <div class="box-wrapp">
                                        <div class="testi-card_review">
                                            <i class="fa-sharp fa-solid fa-star"></i><i class="fa-sharp fa-solid fa-star"></i><i
                                                class="fa-sharp fa-solid fa-star"></i><i
                                                class="fa-sharp fa-solid fa-star"></i><i class="fa-sharp fa-solid fa-star"></i>
                                            <span class="rating">(4.8)</span>
                                        </div>
                                        <div class="quote-icon" data-mask-src="{{ url('assets/frontend/img/icon/quote.svg') }}">
                                        </div>
                                    </div>
                                    <p class=" box-text">{!! $value->comment !!}</p>
                                    <div class="testi-card_profile">
                                        <div>
                                            <h3 class="box-title">{{ $value->name }}</h3>
                                            <p class="box-desig">{{ $value->dasignation }}</p>
                                        </div>
                                        <div class="testi-card-thumb">
                                            <!--img class="avatar" src="{{ url('assets/frontend/img/testimonial/testi_1_1.jpg') }}"
                                                                                        alt="img"-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('common.faqs')
@endsection