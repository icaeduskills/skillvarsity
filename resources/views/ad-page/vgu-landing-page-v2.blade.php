<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>form.onlinevgu.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/frontend/vgu-landing-page-v2/css/ads-style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        label.error {
            font-size: 12px;
            display: block;
            width: 100%;
            color: red;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-xl" id="navbar">
        <div class="container">
            <!-- Logo START -->
            <a class="navbar-brand me-0 d-flex gap-3" href="/">
                <img class="light-mode-item navbar-brand-item logo-height" src="{{ url('assets/frontend/vgu-landing-page-v2/img/vgu-logo.svg') }}" style="height: 40px;"
                    alt="logo">
                <img class="light-mode-item navbar-brand-item logo-height" src="{{ url('assets/frontend/vgu-landing-page-v2/img/naac.svg') }}" style="height: 40px;"
                    alt="logo">
            </a>
            

            <!-- Main navbar START -->
            <div class="navbar-collapse collapse" id="navbarCollapse">
                <ul class="navbar-nav navbar-nav-scroll ms-auto">
                    
                    <li class="nav-item"><a class="nav-link"
                            href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="#why-choose-us">Why choose us</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="#semester">Semester</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="#faq">Faq</a></li>
                </ul>
            </div>
            <!-- Profile START -->
        </div>
    </nav>

    <section class="hero-section-bba-banner" id="home"  style="background-image: url({{ url('assets/frontend/vgu-landing-page-v2/images/vgu-banner.jpg') }});
		   background-size: cover;
		   background-position: center;
		   background-repeat: no-repeat;
           padding: 5rem 0 10rem;">
        <div class="container">
            <div class="row align-items-center justify-content-between g-5">
                <!-- Left Content -->
                <div class="col-lg-7">
                    <span class="hero-badge">Online | U.G. Programme</span>
                    <h1 class="hero-title text-white">Online BBA in Accounting Analytics & Financial Technology</h1>
                    <p class="hero-subtitle text-white">Build a Future-Ready Finance Career with Industry Certifications, Paid Internship, AI-Powered Learning, ICA Edu Skills industry partner and Dedicated Placement Support</p>
                </div>
                <!-- Right Image -->
                <div class="col-lg-5 d-flex justify-content-end">
                    <div class="form-container" id="banner-form">
                        <div class="alert alert-success response-message" style="display:none">

                        </div>

                        <div class="tabs">
                            <button class="tab active">Register</button>
                        </div>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(session()->has('message'))
                            <div class="alert alert-success">
                                {{ session()->get('message') }}
                            </div>
                        @endif
                        <form method="post" action="{{ url('/api/depricated-vgu-form') }}"
                            id="vgu-lead-capture-form">
                            @csrf
                            <input type="text" name="name" placeholder="Enter Name *" required>
                            <input type="email" name="email" placeholder="Enter Email Address *" required>
                            <div class="mobile-group">
                                <span class="country-code">+91</span>
                                <input type="tel" name="mobile" placeholder="Enter Mobile Number *" required>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <select name="state" required>
                                        <option value="">Select State *</option>
                                        @foreach (getStates() as $state)
                                            <option value="{{ $state->name }}" data-id="{{ $state->id }}" >{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <select name="city" required>
                                        <option value="">Select City *</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <select name="program_level" required>
                                        <option value="">Select Program Level *</option>
                                        <option value="UG" data-id="bba">UG *</option>
                                        <option value="PG" data-id="mba">PG *</option>
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <select name="program" required>
                                        <option value="">Select Program Name *</option>
                                        <option value="BACHELOR OF BUSINESS ADMINISTRATION">BACHELOR OF
                                            BUSINESS
                                            ADMINISTRATION</option>
                                        <option value="MASTER OF BUSINESS ADMINISTRATION">MASTER OF
                                            BUSINESS
                                            ADMINISTRATION</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-3"></div>
                            </div>

                            <label class="checkbox mt-3">
                                <input type="checkbox" name="terms" required class="input-2" checked>
                                I agree to receive information by signing up on VGU ONLINE *
                            </label>

                            <button type="submit" class="submit-btn">Register</button>
                            <input type="hidden" name="utm_campaign"
                                value="<?php echo isset($_GET['utm_campaign']) ? $_GET['utm_campaign'] : 'Google-Organic'; ?>">
                            <input type="hidden" name="utm_source"
                                value="<?php echo isset($_GET['utm_source']) ? $_GET['utm_source'] : 'SEO'; ?>">
                        </form>

                        <!-- <p class="footer-link">Already have an Account? <span>Login</span></p> -->
                    </div>



                </div>
            </div>
        </div>
    </section>



    <section class="landing-about-section" id="about">
        <div class="container">
            <div class="row align-items-center g-4">
                <!-- Right Images -->
                <div class="col-lg-5">
                    <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/bba-accounting.jpg') }}" alt="" class="img-fluid rounded-4">
                </div>

                <!-- Left Content -->
                <div class="col-lg-7 ps-0 ps-lg-5">
                    <div class="landing-about-section__content">
                        <h2 class="landing-about-section__title">Know Your BBA in Accounting Analytics & Financial Technology</h2>
                        <h3>Build a Strong Foundation for a Successful Career in Finance, Accounting & Financial Technology</h3>

                        <p class="landing-about-section__description">The Online BBA in Accounting Analytics & Financial Technology is designed for students who want to go beyond traditional business education and build a career with practical, industry-ready skills. This three-year undergraduate program combines core business management concepts with modern accounting practices, financial analytics, taxation, AI-powered technologies, and digital finance tools to prepare graduates for today's rapidly evolving financial landscape. The curriculum also includes an Elective course, enabling students to specialize in emerging areas of accounting, financial technology, and business analytics based on their career aspirations.
                        </p>
                        <p class="landing-about-section__description">Throughout the program, students gain hands-on experience with 12+ industry-standard tools, including TallyPrime, Zoho Books, Advanced Excel, Power BI, GST, TDS, ITR, and AI-powered platforms such as ChatGPT, Claude, Gemini, and Copilot. Practical learning through real-world simulations enables students to understand financial reporting, taxation, compliance, payroll management, and business analytics in a professional environment.</p>

                        <p>To enhance career readiness, the program includes a 1-year paid internship, allowing students to apply their knowledge in real business settings while gaining valuable industry exposure. Along with a UGC-entitled Online BBA degree, students also earn multiple industry-recognized certifications, helping them stand out in today's competitive job market.</p>

                        <p>Delivered in collaboration with ICA Edu Skills, a trusted name in accounting and finance training, the program combines academic excellence with practical learning, industry mentorship, and placement support. Whether you aspire to become an accountant, financial analyst, tax consultant, payroll specialist, auditor, or finance technology professional, this Online BBA equips you with the knowledge, technical expertise, and confidence to succeed in the modern finance industry.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>




<section class="program-highlights-section" id="why-choose-us">
    <div class="container">

        <div class="program-highlights-section__heading">
            <h3 class="text-white">Program Highlights</h3>
            <p class="text-white">Everything you need to build practical skills and prepare yourself for a successful career.
            </p>
        </div>

        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="program-highlights-section__card">

                    <div class="program-highlights-section__icon">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/affordable.png') }}"
                             alt="UGC-Entitled Online BBA">
                    </div>

                    <div class="program-highlights-section__content">
                        <h5>UGC-Entitled Online BBA</h5>
                        <p>
                            Get access to a recognized online BBA program
                            designed for modern career opportunities.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Card 2 -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="program-highlights-section__card">

                    <div class="program-highlights-section__icon">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/careerassistance.png') }}" alt="12+ Industry Tools">
                    </div>

                    <div class="program-highlights-section__content">
                        <h5>12+ Industry Tools</h5>
                        <p>
                            Learn and work with essential tools used by
                            professionals across the industry.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Card 3 -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="program-highlights-section__card">

                    <div class="program-highlights-section__icon">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/settings.png') }}" alt="AI-Integrated Learning">
                    </div>

                    <div class="program-highlights-section__content">
                        <h5>AI-Integrated Learning</h5>
                        <p>
                            Build future-ready skills through practical
                            AI-integrated learning experiences.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Card 4 -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="program-highlights-section__card">

                    <div class="program-highlights-section__icon">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/globe.png') }}" alt="1-Year Paid Internship">
                    </div>

                    <div class="program-highlights-section__content">
                        <h5>1-Year Paid Internship</h5>
                        <p>
                            Gain real-world experience through a structured
                            paid internship opportunity.
                        </p>
                    </div>

                </div>
            </div>


            <!-- Card 5 -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="program-highlights-section__card">

                    <div class="program-highlights-section__icon">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/presentation.png') }}"
                             alt="Industry Certifications">
                    </div>

                    <div class="program-highlights-section__content">
                        <h5>Industry Certifications</h5>
                        <p>
                            Earn valuable certifications that strengthen
                            your professional profile.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>



<!-- ==========================================
     CERTIFICATION SECTION START
========================================== -->

<section class="certification-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                 
                <div class="certification-heading text-center">
                    <span class="certification-subtitle">
                        CERTIFICATIONS
                    </span>

                    <h2>
                        Industry Recognised
                        <span>Certifications</span>
                    </h2>

                    <p>
                        Get certified with industry-focused programs designed to
                        strengthen your professional skills.
                    </p>
                </div>

                <div class="certification-layout">

                    <!-- LEFT COLUMN -->
                    <div class="certification-left">

                        <!-- Card 01 -->
                        <div class="certification-card certification-horizontal">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/bba-in-finance-and-accounting-certificate.webp') }}"
                                alt="Certification 01">
                        </div>

                        <!-- Card 02 -->
                        <div class="certification-card certification-horizontal">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/zoho-books-certification.webp') }}"
                                alt="Certification 02">
                        </div>

                        <!-- Card 03 -->
                        <div class="certification-card certification-horizontal">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/internship-and-ca-certificate.jpg') }}"
                                alt="Certification 03">
                        </div>

                    </div>


                    <!-- RIGHT COLUMN -->
                    <div class="certification-right">

                        <div class="certification-card certification-vertical">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/cambridge-english-certificate.jpg') }}" alt="Certification 04">
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</section>




<section class="placement-network-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6">

                <div class="placement-content">

                    <span class="placement-eyebrow">
                        PLACEMENT NETWORKS
                    </span>

                    <h2 class="mb-5">Connecting You to Career <span>Opportunities Across India</span></h2>

                   
                    <!-- City Network -->
                    <div class="city-network">

                        <div class="city-network-header">
                            <div>
                                <span class="small-label">
                                    OUR NETWORK
                                </span>
                                <h3>Placement & Internship Cities</h3>
                            </div>

                            <span class="city-count">30+ Cities</span>
                        </div>


                        <div class="city-list">

                            <span>Ahmedabad</span>
                            <span>Allahabad</span>
                            <span>Alwar</span>
                            <span>Bengaluru</span>
                            <span>Bhubaneswar</span>
                            <span>Chandigarh</span>
                            <span>Chennai</span>
                            <span>Cochin</span>
                            <span>Coimbatore</span>
                            <span>Dehradun</span>
                            <span>Delhi</span>
                            <span>Gorakhpur</span>
                            <span>Gurgaon</span>
                            <span>Guwahati</span>
                            <span>Hyderabad</span>
                            <span>Indore</span>
                            <span>Jaipur</span>
                            <span>Jamshedpur</span>
                            <span>Kolkata</span>
                            <span>Lucknow</span>
                            <span>Madurai</span>
                            <span>Mumbai</span>
                            <span>Nagpur</span>
                            <span>Noida</span>
                            <span>Patna</span>
                            <span>Pune</span>
                            <span>Raipur</span>
                            <span>Ranchi</span>
                            <span>Siliguri</span>
                            <span>Thane</span>
                            <span>Udaipur</span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT IMAGE -->
            <div class="col-lg-6">

                <div class="placement-visual">

                    <div class="placement-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/placement-networks-img.png') }}" alt="Placement Network">

                        <div class="image-overlay"></div>
                    </div>


                    <!-- Floating Badge -->
                    <div class="placement-badge">

                        <div class="badge-icon">
                            ✓
                        </div>

                        <div>
                            <strong>Placement</strong>
                            <span>Network Across India</span>
                        </div>

                    </div>


                    <!-- Floating Location Card -->
                    <div class="location-card">

                        <span class="location-dot"></span>

                        <div>
                            <strong>30+ Locations</strong>
                            <small>Across India</small>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<section class="landing-stats-section" id="coursera">
    <div class="container">

        <div class="landing-stats-section__wrapper">

            <div class="row g-0 justify-content-center">

                <!-- Stat 1 -->
                <div class="col-6 col-lg">
                    <div class="landing-stats-section__item">

                        <div class="landing-stats-section__number">
                            <span>12</span>
                        </div>

                        <h6>
                            Industry Tech Tools Covered
                        </h6>

                    </div>
                </div>


                <!-- Stat 2 -->
                <div class="col-6 col-lg">
                    <div class="landing-stats-section__item">

                        <div class="landing-stats-section__number">
                            <span>4</span>
                        </div>

                        <h6>
                            Certifications Earned
                        </h6>

                    </div>
                </div>


                <!-- Stat 3 -->
                <div class="col-6 col-lg">
                    <div class="landing-stats-section__item">

                        <div class="landing-stats-section__number">
                            <span>1 Year</span>
                        </div>

                        <h6>Paid Internship with Stipend</h6>

                    </div>
                </div>


                <!-- Stat 4 -->
                <div class="col-6 col-lg">
                    <div class="landing-stats-section__item">
                        <div class="landing-stats-section__number">
                            <span>100%</span>
                        </div>
                        <h6>Industries Need Finance Professionals</h6>
                    </div>
                </div>


                <!-- Stat 5 -->
                <div class="col-6 col-lg">
                    <div class="landing-stats-section__item">
                        <div class="landing-stats-section__number">
                            <span>22%</span>
                        </div>
                        <h6>Handsome salary growth</h6>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>


<section class="landing-why-choose-section">

    <div class="container">

        <div class="row g-4 align-items-stretch">

            <!-- LEFT INTRODUCTION -->
            <div class="col-lg-4">

                <div class="landing-why-choose-section__intro">

                    <span class="landing-why-choose-section__eyebrow">
                        WHY CHOOSE US
                    </span>

                    <h2>Why Choose Our Online BBA in Accounting, Analytics & Financial Technology?</h2>

                    <p>Gain Industry-Relevant Skills, Practical Experience, Professional Certifications, and Career Support to Build a Successful Future in Finance</p>

                    <div class="landing-why-choose-section__intro-line"></div>

                    <h4>
                        Online BBA in Accounting,
                        Analytics &amp; Financial Technology
                    </h4>

                    <div class="landing-why-choose-section__intro-badge">
                        <span>6</span>
                        <small>Key Program Benefits</small>
                    </div>

                </div>

            </div>


            <!-- RIGHT FEATURES -->
            <div class="col-lg-8">

                <div class="landing-why-choose-section__features">

                    <!-- FEATURE 01 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            01
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/26.png') }}"
                                 alt="Industry-Focused Curriculum">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                Industry-Focused Curriculum
                            </h5>

                            <p>
                                Learn beyond traditional business concepts
                                with a curriculum that combines accounting,
                                finance, taxation, business analytics,
                                financial technology, and AI-driven learning
                                to prepare you for today's workplace.
                            </p>

                        </div>

                    </div>


                    <!-- FEATURE 02 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            02
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/28.png') }}"
                                 alt="Hands-On Training with 12+ Industry Tools">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                Hands-On Training with 12+ Industry Tools
                            </h5>

                            <p>
                                Gain practical expertise in leading finance
                                and accounting software, including TallyPrime,
                                Zoho Books, Power BI, Advanced Excel, GST,
                                TDS, ITR, and AI-powered productivity tools
                                used by professionals.
                            </p>

                        </div>

                    </div>


                    <!-- FEATURE 03 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            03
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/31.png') }}"
                                 alt="Career Support and Placement Assistance">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                Career Support &amp; Placement Assistance
                            </h5>

                            <p>
                                Receive dedicated career guidance,
                                resume-building support, interview preparation,
                                internship opportunities, and placement
                                assistance to help you confidently begin your
                                professional journey.
                            </p>

                        </div>

                    </div>


                    <!-- FEATURE 04 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            04
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/27.png') }}"
                                 alt="1-Year Paid Internship">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                1-Year Paid Internship
                            </h5>

                            <p>
                                Build real-world experience through a paid
                                internship integrated into the program,
                                allowing you to apply classroom learning in
                                professional finance and accounting environments.
                            </p>

                        </div>

                    </div>


                    <!-- FEATURE 05 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            05
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/29.png') }}"
                                 alt="Multiple Industry Certifications">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                Multiple Industry Certifications
                            </h5>

                            <p>
                                Graduate with an Online BBA degree along with
                                valuable industry-recognized certifications
                                that strengthen your resume and enhance your
                                career opportunities in accounting and finance.
                            </p>

                        </div>

                    </div>


                    <!-- FEATURE 06 -->
                    <div class="landing-why-choose-section__feature">

                        <div class="landing-why-choose-section__feature-number">
                            06
                        </div>

                        <div class="landing-why-choose-section__feature-icon">
                            <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/30.png') }}"
                                 alt="AI-Integrated Learning Experience">
                        </div>

                        <div class="landing-why-choose-section__feature-content">

                            <h5>
                                AI-Integrated Learning Experience
                            </h5>

                            <p>
                                Develop future-ready skills by learning how
                                Artificial Intelligence supports accounting,
                                financial reporting, taxation, analytics,
                                and business decision-making using modern
                                AI technologies.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="landing-career-section">

    <div class="container">

        <!-- Section Header -->
        <div class="landing-career-section__header">

            <span class="landing-career-section__eyebrow">
                CAREER PATHWAYS
            </span>

            <h2>
                Career Opportunities After an
                <span>Online BBA in Accounting Analytics &amp; Financial Technology</span>
            </h2>

            <p>
                Open the Door to High-Growth Careers in Accounting, Finance,
                Taxation, Auditing, Business Analytics, Compliance, and
                Financial Technology with Industry-Focused Skills and
                Practical Experience.
            </p>

        </div>


        <!-- Career Level Navigation -->
        <div class="landing-career-section__nav">

            <ul class="nav" id="career-level-tabs" role="tablist">

                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link active"
                        id="career-entry-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#career-entry"
                        type="button"
                        role="tab"
                        aria-controls="career-entry"
                        aria-selected="true">

                        <span class="landing-career-section__nav-number">
                            01
                        </span>

                        <span>
                            <small>START YOUR CAREER</small>
                            Entry-Level
                        </span>

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="career-mid-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#career-mid"
                        type="button"
                        role="tab"
                        aria-controls="career-mid"
                        aria-selected="false">

                        <span class="landing-career-section__nav-number">
                            02
                        </span>

                        <span>
                            <small>GROW YOUR CAREER</small>
                            Mid-Level
                        </span>

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="career-senior-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#career-senior"
                        type="button"
                        role="tab"
                        aria-controls="career-senior"
                        aria-selected="false">

                        <span class="landing-career-section__nav-number">
                            03
                        </span>

                        <span>
                            <small>LEAD &amp; SPECIALIZE</small>
                            Senior-Level
                        </span>

                    </button>
                </li>

            </ul>

        </div>


        <!-- Tab Content -->
        <div class="tab-content landing-career-section__content">


            <!-- =================================================
                 ENTRY LEVEL
            ================================================== -->

            <div
                class="tab-pane fade show active"
                id="career-entry"
                role="tabpanel"
                aria-labelledby="career-entry-tab">

                <div class="landing-career-section__level-header">

                    <div>
                        <span>CAREER LEVEL 01</span>
                        <h3>Entry-Level Career Opportunities</h3>
                    </div>

                    <p>
                        Start your professional journey with practical
                        accounting, finance and business roles.
                    </p>

                </div>


                <div class="landing-career-section__career-list">

                    <!-- 01 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            01
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Accounts Executive</h4>

                            <p>
                                Manage daily accounting transactions,
                                financial records, and bookkeeping activities
                                for businesses.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 02 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            02
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Accounts Associate</h4>

                            <p>
                                Support finance teams by maintaining accurate
                                accounts, invoices, and financial documentation.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 03 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            03
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Junior Accountant</h4>

                            <p>
                                Assist in preparing financial statements,
                                recording transactions, and ensuring compliance
                                with accounting standards.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 04 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            04
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Accounts Payable (AP) Executive</h4>

                            <p>
                                Process vendor payments, verify invoices,
                                and maintain accurate payable records.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 05 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            05
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Accounts Receivable (AR) Executive</h4>

                            <p>
                                Manage customer invoices, monitor incoming
                                payments, and ensure timely collections.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 06 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            06
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Bookkeeping Associate</h4>

                            <p>
                                Maintain organized financial records and
                                accurately record daily business transactions.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 07 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            07
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Payroll Executive</h4>

                            <p>
                                Process employee salaries, tax deductions,
                                and statutory compliance with payroll
                                regulations.
                            </p>

                        </div>

                        

                    </div>


                    <!-- 08 -->
                    <div class="landing-career-section__career-card">

                        <div class="landing-career-section__career-number">
                            08
                        </div>

                        <div class="landing-career-section__career-info">

                            <h4>Audit Assistant (Offshore Support)</h4>

                            <p>
                                Assist audit teams with financial reviews,
                                documentation, and compliance for domestic
                                and international clients.
                            </p>

                        </div>

                        

                    </div>

                </div>

            </div>


            <!-- =================================================
                 MID LEVEL
            ================================================== -->

            <div
                class="tab-pane fade"
                id="career-mid"
                role="tabpanel"
                aria-labelledby="career-mid-tab">

                <div class="landing-career-section__level-header">

                    <div>
                        <span>CAREER LEVEL 02</span>
                        <h3>Mid-Level Career Opportunities</h3>
                    </div>

                    <p>
                        Progress into analytical, taxation, reporting and
                        senior accounting positions.
                    </p>

                </div>


                <div class="landing-career-section__career-list">

                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">01</div>

                        <div class="landing-career-section__career-info">
                            <h4>Senior Accountant</h4>
                            <p>
                                Oversee financial reporting, budgeting,
                                taxation, and accounting operations within
                                an organization.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">02</div>

                        <div class="landing-career-section__career-info">
                            <h4>Senior Accounts Executive</h4>
                            <p>
                                Lead accounting functions while ensuring
                                accurate financial records and regulatory
                                compliance.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">03</div>

                        <div class="landing-career-section__career-info">
                            <h4>Financial Analyst</h4>
                            <p>
                                Analyze financial data to support strategic
                                planning, budgeting, and business
                                decision-making.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">04</div>

                        <div class="landing-career-section__career-info">
                            <h4>Tax Associate</h4>
                            <p>
                                Prepare tax returns and assist clients or
                                organizations in meeting tax compliance
                                requirements.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">05</div>

                        <div class="landing-career-section__career-info">
                            <h4>Tax Analyst</h4>
                            <p>
                                Evaluate tax regulations, optimize tax
                                planning strategies, and ensure statutory
                                compliance.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">06</div>

                        <div class="landing-career-section__career-info">
                            <h4>Payroll Specialist</h4>
                            <p>
                                Manage end-to-end payroll operations while
                                ensuring compliance with labor and tax laws.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">07</div>

                        <div class="landing-career-section__career-info">
                            <h4>Audit Associate</h4>
                            <p>
                                Conduct internal and external audits to
                                evaluate financial accuracy and business
                                compliance.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">08</div>

                        <div class="landing-career-section__career-info">
                            <h4>MIS Analyst</h4>
                            <p>
                                Generate business reports and analyze
                                operational data to support informed
                                management decisions.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">09</div>

                        <div class="landing-career-section__career-info">
                            <h4>Reporting Analyst</h4>
                            <p>
                                Create financial and performance reports
                                that help organizations track key business
                                metrics.
                            </p>
                        </div>

                        
                    </div>

                </div>

            </div>


            <!-- =================================================
                 SENIOR LEVEL
            ================================================== -->

            <div
                class="tab-pane fade"
                id="career-senior"
                role="tabpanel"
                aria-labelledby="career-senior-tab">

                <div class="landing-career-section__level-header">

                    <div>
                        <span>CAREER LEVEL 03</span>
                        <h3>Senior-Level Career Opportunities</h3>
                    </div>

                    <p>
                        Move toward leadership, financial planning,
                        compliance and specialist roles.
                    </p>

                </div>


                <div class="landing-career-section__career-list">

                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">01</div>

                        <div class="landing-career-section__career-info">
                            <h4>Forensic Accountant (Support Roles)</h4>
                            <p>
                                Investigate financial records to identify
                                fraud, financial discrepancies, and
                                regulatory violations.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">02</div>

                        <div class="landing-career-section__career-info">
                            <h4>
                                FP&amp;A Analyst
                                <small>(Financial Planning &amp; Analysis)</small>
                            </h4>

                            <p>
                                Develop budgets, financial forecasts, and
                                business insights to support organizational
                                growth.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">03</div>

                        <div class="landing-career-section__career-info">
                            <h4>
                                Compliance &amp; Regulatory Reporting Specialist
                            </h4>

                            <p>
                                Ensure financial operations comply with
                                statutory regulations and prepare regulatory
                                reports.
                            </p>
                        </div>

                        
                    </div>


                    <div class="landing-career-section__career-card">
                        <div class="landing-career-section__career-number">04</div>

                        <div class="landing-career-section__career-info">
                            <h4>Accounts Manager</h4>

                            <p>
                                Lead accounting teams, oversee financial
                                operations, and drive effective financial
                                management strategies.
                            </p>
                        </div>

                        
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>




<section class="modern-curriculum" id="semester">

    <div class="container">

        <!-- Heading -->
        <div class="curriculum-heading">

            <span class="curriculum-eyebrow">
                COURSE CURRICULUM
            </span>

            <h2 class="text-white">Online BBA in Accounting Analytics Financial Technology</h2>

            <p class="text-white">Explore a 6-Semester Industry-Focused Curriculum Designed to Build
                Expertise in Accounting, Finance, Taxation, Business Analytics,
                AI, and Financial Technology</p>

        </div>


        <!-- Curriculum List -->
        <div class="curriculum-list">


            <!-- =========================================
                 SEMESTER 1
            ========================================== -->
            <div class="semester-card active">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>01</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 1
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>21</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item">

                            <span class="subject-icon">
                                01
                            </span>

                            <span>
                                Fundamentals of Management
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                02
                            </span>

                            <span>
                                Business Accounting
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                03
                            </span>

                            <span>
                                Business Law
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                04
                            </span>

                            <span>
                                Entrepreneurship Development
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                05
                            </span>

                            <span>
                                Business Communication
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                06
                            </span>

                            <span>
                                Environmental Science
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">
                                07
                            </span>

                            <span>
                                Digital Accounting: Tally

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 SEMESTER 2
            ========================================== -->
            <div class="semester-card">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>02</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 2
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>22</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item">

                            <span class="subject-icon">01</span>

                            <span>
                                Managerial Economics
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">02</span>

                            <span>
                                Statistics for Business Decision
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">03</span>

                            <span>
                                Organizational Behavior
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">04</span>

                            <span>
                                Human Resource Management
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">05</span>

                            <span>
                                Principles of Marketing
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">06</span>

                            <span>
                                Business Analytics
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">07</span>

                            <span>
                                GST with Simulation

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 SEMESTER 3
            ========================================== -->
            <div class="semester-card">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>03</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 3
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>19</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item">

                            <span class="subject-icon">01</span>

                            <span>
                                Macroeconomics for Managers
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">02</span>

                            <span>
                                Business Environment
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">03</span>

                            <span>
                                System Analysis and Design
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">04</span>

                            <span>
                                Business Ethics and Corporate Social Responsibility
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">05</span>

                            <span>
                                Business Policy and Strategic Management
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">06</span>

                            <span>
                                Business Analytics II — Advance MS Excel

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">07</span>

                            <span>
                                Direct Tax

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 SEMESTER 4
            ========================================== -->
            <div class="semester-card">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>04</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 4
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>21</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item">

                            <span class="subject-icon">01</span>

                            <span>
                                Business Research Methods
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">02</span>

                            <span>
                                Operations Research
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">03</span>

                            <span>
                                E-Commerce
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">04</span>

                            <span>
                                Cyber Crimes and Law
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">05</span>

                            <span>
                                International Business
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">06</span>

                            <span>
                                English and Communication Skills — Cambridge

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">07</span>

                            <span>
                                Digital Accounting: ZOHO Books

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 SEMESTER 5
            ========================================== -->
            <div class="semester-card">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>05</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 5
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>22</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item">

                            <span class="subject-icon">01</span>

                            <span>
                                Quantitative Techniques
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">02</span>

                            <span>
                                Production and Operation Management
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">03</span>

                            <span>
                                Enterprise Resource Planning
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">04</span>

                            <span>
                                Total Quality Management
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">05</span>

                            <span>
                                Project Management
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">06</span>

                            <span>
                                Finalization of Accounts

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">07</span>

                            <span>
                                AI for Finance

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 SEMESTER 6
            ========================================== -->
            <div class="semester-card">

                <div class="semester-header">

                    <div class="semester-number">
                        <span>06</span>
                    </div>

                    <div class="semester-title">

                        <span class="semester-label">
                            SEMESTER
                        </span>

                        <h3>
                            Semester 6
                        </h3>

                    </div>

                    <div class="semester-credits">

                        <strong>19</strong>

                        <span>
                            Credits
                        </span>

                    </div>

                </div>


                <div class="semester-content">

                    <div class="subject-grid">

                        <div class="subject-item major">

                            <span class="subject-icon">01</span>

                            <span>
                                Graduation / Internship Project
                            </span>

                            <b>8</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">02</span>

                            <span>
                                Corporate Tax Management
                            </span>

                            <b>4</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">03</span>

                            <span>
                                Corporate Readiness
                            </span>

                            <b>3</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">04</span>

                            <span>
                                Costing &amp; Auditing

                                <small>
                                    AAFT Elective
                                </small>

                            </span>

                            <b>2</b>

                        </div>


                        <div class="subject-item">

                            <span class="subject-icon">05</span>

                            <span>
                                Business Analytics III — Power BI

                                <small>
                                    AAFT Elective
                                </small>

                            </span>
                            <b>2</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>



<section class="admission-process-section">
    <div class="admission-container">

        <!-- Section Header -->
        <div class="admission-heading">
            <div class="heading-label">ADMISSION PROCESS</div>

            <div class="heading-content">
                <h2>Your Finance Career Starts Here</h2>

                <p>
                    Complete your admission in just a few simple steps and begin your
                    journey with an industry-focused Online BBA featuring practical
                    learning, professional certifications, internship opportunities,
                    and dedicated career support.
                </p>
            </div>
        </div>


        <!-- Process Steps -->
        <div class="admission-timeline">

            <!-- Step 1 -->
            <div class="admission-step">
                <div class="step-number">01</div>

                <div class="step-card">
                    <div class="step-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/5.png') }}" alt="Application Form">
                    </div>

                    <div class="step-info">
                        <span class="step-tag">STEP 01</span>

                        <h3>Application Form</h3>

                        <p>
                            Locate the Registration Portal at apply.onlinevgu.com
                            and fill in your personal details.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Step 2 -->
            <div class="admission-step">
                <div class="step-number">02</div>

                <div class="step-card">
                    <div class="step-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/4.png') }}" alt="Registration Fee">
                    </div>

                    <div class="step-info">
                        <span class="step-tag">STEP 02</span>

                        <h3>Registration Fee</h3>

                        <p>
                            Pay the one-time ₹1,000 registration fee to secure
                            your seat.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Step 3 -->
            <div class="admission-step">
                <div class="step-number">03</div>

                <div class="step-card">
                    <div class="step-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/3.png') }}" alt="Academic Fee">
                    </div>

                    <div class="step-info">
                        <span class="step-tag">STEP 03</span>

                        <h3>Academic Fee</h3>

                        <p>
                            Pay the academic fee for your chosen payment plan —
                            semester-wise, annual, or one-time full payment.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Step 4 -->
            <div class="admission-step">
                <div class="step-number">04</div>

                <div class="step-card">
                    <div class="step-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/2.png') }}" alt="Document Verification">
                    </div>

                    <div class="step-info">
                        <span class="step-tag">STEP 04</span>

                        <h3>Document Verification</h3>

                        <p>
                            Upload all mandatory documents including your
                            Class 12 marksheet and submit your application.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Step 5 -->
            <div class="admission-step">
                <div class="step-number">05</div>

                <div class="step-card">
                    <div class="step-image">
                        <img src="{{ url('assets/frontend/vgu-landing-page-v2/images/1.png') }}" alt="Admission Confirmation">
                    </div>

                    <div class="step-info">
                        <span class="step-tag">STEP 05</span>

                        <h3>Admission Confirmation</h3>

                        <p>
                            VGU verifies your documents and sends you your
                            official admission confirmation.
                        </p>
                    </div>
                </div>
            </div>

        </div>


        <!-- CTA -->
        <div class="admission-cta">
            <div class="cta-content">
                <h3>Ready to Begin Your Finance Career?</h3>

                <p>
                    Take the first step towards a career-ready Online BBA.
                </p>
            </div>

            <a href="https://www.skillvarsity.in/vgu/vgu-ads.html"
               class="admission-btn">
                Apply Now
                <span>→</span>
            </a>
        </div>

    </div>
</section>




<!-- FAQ SECTION START -->
<section class="custom-faq-section" id="faq">

    <div class="container">

        <div class="row g-4 g-xl-5 align-items-start">

            <!-- LEFT CONTENT -->
            <div class="col-lg-4">

                <div class="faq-intro">

                    <span class="faq-label">FAQ</span>

                    <h2>
                        Frequently Asked
                        <span>Questions</span>
                    </h2>

                    <p>
                        Find answers to the most common questions about our
                        Online BBA in Accounting Analytics &amp; Financial Technology.
                    </p>

                    <div class="faq-help-box">

                        <div class="faq-help-icon">
                            ?
                        </div>

                        <div class="faq-help-content">

                            <strong>Still have questions?</strong>

                            <p>
                                Can't find what you are looking for?
                                Let's connect over a quick call.
                            </p>

                            <a href="https://www.skillvarsity.in/vgu/vgu-ads.html">
                                Contact our support
                                <span>→</span>
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- FAQ RIGHT SIDE -->
            <div class="col-lg-8">

                <!-- BOOTSTRAP 5 ACCORDION -->
                <div class="accordion custom-faq-accordion" id="accordionFaq">


                    <!-- FAQ 01 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingOne">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseOne"
                                aria-expanded="false"
                                aria-controls="collapseOne">

                                <span class="faq-number">
                                    01
                                </span>

                                <span class="faq-question-text">
                                    What is an Online BBA in Accounting Analytics &amp; Financial Technology?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseOne"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingOne"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                An Online BBA in Accounting Analytics &amp; Financial Technology is a three-year undergraduate degree that combines business management with accounting, taxation, financial analytics, AI, and digital finance. The program equips students with practical knowledge, industry-standard tools, and real-world skills required to build successful careers in accounting, finance, banking, taxation, auditing, and financial technology.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 02 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingTwo">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo"
                                aria-expanded="false"
                                aria-controls="collapseTwo">

                                <span class="faq-number">
                                    02
                                </span>

                                <span class="faq-question-text">
                                    Who is eligible to apply for this Online BBA program?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseTwo"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingTwo"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Students who have successfully completed their Class 12 (10+2) from a recognized board are eligible to apply. The program is open to students from Commerce, Science, and Arts streams who wish to pursue careers in finance, accounting, taxation, business analytics, or financial technology.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 03 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingThree">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseThree"
                                aria-expanded="false"
                                aria-controls="collapseThree">

                                <span class="faq-number">
                                    03
                                </span>

                                <span class="faq-question-text">
                                    What career opportunities are available after completing this program?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseThree"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingThree"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Graduates can pursue careers as Accounts Executive, Junior Accountant, Financial Analyst, Tax Associate, Payroll Specialist, Audit Associate, MIS Analyst, Reporting Analyst, Compliance Specialist, FP&amp;A Analyst, and Accounts Manager. Opportunities are available across banking, accounting firms, consulting, manufacturing, healthcare, retail, logistics, IT, and FinTech companies.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 04 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingFour">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseFour"
                                aria-expanded="false"
                                aria-controls="collapseFour">

                                <span class="faq-number">
                                    04
                                </span>

                                <span class="faq-question-text">
                                    What practical skills will I learn during the Online BBA?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseFour"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingFour"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                The program focuses on developing practical, job-ready skills in accounting, taxation, business analytics, financial reporting, payroll management, AI in finance, and digital accounting. Students also gain hands-on experience with tools such as TallyPrime, Zoho Books, GST, Advanced Excel, Power BI, and modern AI platforms used in the finance industry.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 05 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingFive">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseFive"
                                aria-expanded="false"
                                aria-controls="collapseFive">

                                <span class="faq-number">
                                    05
                                </span>

                                <span class="faq-question-text">
                                    Does the program include internship opportunities?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseFive"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingFive"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Yes. The program includes a one-year internship that provides valuable industry exposure and practical experience in accounting, finance, taxation, and compliance. Students can apply their classroom learning to real business environments while developing professional skills and workplace confidence.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 06 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingSix">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseSix"
                                aria-expanded="false"
                                aria-controls="collapseSix">

                                <span class="faq-number">
                                    06
                                </span>

                                <span class="faq-question-text">
                                    Will I receive industry-recognized certifications along with my degree?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseSix"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingSix"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Yes. Along with the Online BBA degree, students have the opportunity to earn industry-recognized certifications, including certifications in finance tools, communication, and practical training. These credentials strengthen your resume and improve your employability in the competitive finance job market.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 07 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingSeven">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseSeven"
                                aria-expanded="false"
                                aria-controls="collapseSeven">

                                <span class="faq-number">
                                    07
                                </span>

                                <span class="faq-question-text">
                                    Is this Online BBA suitable for students without a Commerce background?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseSeven"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingSeven"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Absolutely. Students from Commerce, Science, and Arts can pursue this program. The curriculum begins with business and accounting fundamentals before progressing to advanced topics such as taxation, financial analytics, AI in finance, and financial technology, making it suitable for beginners.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 08 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingEight">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseEight"
                                aria-expanded="false"
                                aria-controls="collapseEight">

                                <span class="faq-number">
                                    08
                                </span>

                                <span class="faq-question-text">
                                    What makes this Online BBA different from a traditional BBA?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseEight"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingEight"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Unlike a conventional BBA, this program combines academic learning with industry-standard finance tools, AI-integrated learning, practical simulations, internship opportunities, professional certifications, and career support. This approach helps students graduate with the practical knowledge and skills employers are looking for.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 09 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingNine">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseNine"
                                aria-expanded="false"
                                aria-controls="collapseNine">

                                <span class="faq-number">
                                    09
                                </span>

                                <span class="faq-question-text">
                                    Can I pursue higher education after completing this Online BBA?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseNine"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingNine"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                Yes. After successfully completing the Online BBA, you can pursue higher education such as an MBA, M.Com, or professional qualifications like CA, CMA, CS, ACCA, CFA, or CPA, depending on your career goals and eligibility requirements.

                            </div>

                        </div>

                    </div>


                    <!-- FAQ 10 -->
                    <div class="accordion-item">

                        <h2 class="accordion-header" id="headingTen">

                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseTen"
                                aria-expanded="false"
                                aria-controls="collapseTen">

                                <span class="faq-number">
                                    10
                                </span>

                                <span class="faq-question-text">
                                    Why should I choose an Online BBA in Accounting Analytics &amp; Financial Technology?
                                </span>

                                <span class="faq-toggle">
                                    <span class="faq-plus">+</span>
                                    <span class="faq-minus">−</span>
                                </span>

                            </button>

                        </h2>

                        <div
                            id="collapseTen"
                            class="accordion-collapse collapse"
                            aria-labelledby="headingTen"
                            data-bs-parent="#accordionFaq">

                            <div class="accordion-body">

                                This program is an excellent choice for students who want to build a career in the modern finance industry. It combines business education with practical accounting, taxation, AI-powered learning, business analytics, industry certifications, internship opportunities, and career support, helping graduates become job-ready and future-ready for diverse opportunities in finance and financial technology.

                            </div>

                        </div>

                    </div>

                </div>
                <!-- BOOTSTRAP 5 ACCORDION END -->

            </div>

        </div>

    </div>

</section>



<div class="vgu-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <p>© 2025 Online VGU. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</div>










    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="{{asset('assets/frontend/js/ad-custom.js')}}"></script>
    
</body>

</html>