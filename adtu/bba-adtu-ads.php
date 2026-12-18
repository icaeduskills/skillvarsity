<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>form.onlinevgu.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/ads-style.css">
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
    

    <header class="main-navbar fixed-top">
        <div class="navbar-container">


            <!-- LOGO -->

            <a href="#" class="navbar-logo">
                <img
                    src="images/adtu-naac-logo-min.png"
                    alt="University Logo">

            </a>


            <!-- MOBILE TOGGLE -->

            <input
                type="checkbox"
                id="menu-toggle"
                class="menu-toggle">


            <label
                for="menu-toggle"
                class="mobile-menu-button">

                <i class="ri-menu-line"></i>

            </label>


            <!-- NAVIGATION -->

            <div class="navbar-menu-wrapper">

                <ul class="navbar-menu">
                    <!-- HOME -->
                    <li>
                        <a href="#">

                            <i class="ri-home-5-line"></i>

                            <span>Home</span>

                        </a>
                    </li>
                    <!-- ABOUT -->
                    <li>
                        <a href="#about">

                            <i class="ri-building-4-line"></i>

                            <span>About</span>

                        </a>
                    </li>
                    
                    <!-- ADMISSIONS -->
                    <!-- <li>
                        <a href="#specialization-bar">

                            <i class="ri-file-list-3-line"></i>

                            <span>specialization</span>

                        </a>
                    </li> -->
                    <!-- PLACEMENTS -->

                    <li>
                        <a href="#gallery">

                            <i class="ri-briefcase-4-line"></i>

                            <span>Gallery</span>

                        </a>
                    </li>
                    <!-- CONTACT -->
                    <li>
                        <a href="#testimonial">

                            <i class="ri-phone-line"></i>

                            <span>Testimonial</span>

                        </a>
                    </li>
                </ul>

            </div>

        </div>

    </header>




    <section class="career-hero" id="specialization-bar">
        <div class="career-hero-wrapper">
            <img class="career-hero-image" src="images/banner-image.jpg" alt="Student learning online">
            <div class="career-purple-overlay"></div>
            <div class="career-shape-two"></div>
            <div class="career-shape-three"></div>
            <div class="container">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-7">
                        <div class="career-hero-content">
                            <div class="career-content-inner">
                                <h1 class="career-title">Shape Your Business Future with a BBA Degree from AdtU!</h1>
                                <p class="career-description">Join Assam down town University for the Bachelor of Business Administration 2026-27 session and unlock industry-focused skills, top placements & a thriving business career.</p>
                                <h3>Our BBA Specializations</h3>
                                <ul class="specializations-list">
                                    <li>BBA</li>
                                    <li>BBA in Data Analysis</li>
                                    <li>BBA in Finance & Marketing</li>
                                    <li>BBA in Travel & Tourism</li>
                                    <li>BBA in FinTech</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-5">
                        <div class="form-container float-end z-3 position-reletive mb-5 mb-lg-0" id="banner-form">
                            <div class="alert alert-success response-message" style="display:none">

                            </div>

                            <div class="tabs">
                                <button class="tab active">Register</button>
                            </div>

                            <form method="post" action="https://www.skillvarsity.in/api/depricated-vgu-form"
                                id="vgu-lead-capture-form">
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

                            
                        </div>
                    </div> -->
        
                    <div class="col-lg-5 d-flex justify-content-end">
                    <div class="form-container" id="banner-form">
                        <div class="alert alert-success response-message" style="display:none">

                        </div>

                        <div class="tabs">
                            <button class="tab active">Register</button>
                        </div>

                        <form method="post" action="https://www.skillvarsity.in/api/depricated-vgu-form"
                            id="vgu-lead-capture-form">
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
        </div>
    </section>


    <section class="section-industry-wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <h4 class="text-white">Academic & Industry Partners</h4>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-3 my-3">
                            <img src="images/ibm-logo.png" alt="" class="img-fluid rounded-2">
                        </div>
                        <div class="col-lg-3 my-3">
                            <img src="images/sap-new.png" alt="" class="img-fluid rounded-2">
                        </div>
                        <div class="col-lg-3 my-3">
                            <img src="images/vfs-logo.png" alt="" class="img-fluid rounded-2">
                        </div>
                        <div class="col-lg-3 my-3">
                            <img src="images/deloitte-logo.png" alt="" class="img-fluid rounded-2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="about-adtu-wrapper" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 my-4">
                    <img src="images/about-13.jpg" alt="" class="img-fluid rounded-4 border">
                </div>
                <div class="col-lg-6 my-4"> 
                    <h2>About AdtU</h2>
                    <p>Assam down town University (or AdtU) is one of the major private universities of higher education in North East India. Located at Panikhaiti, which is at a distance of about 12 km from the city capital, Dispur, it overlooks the mighty river Brahmaputra, that adds to its pristine ambience. The university offers diploma, graduate and postgraduate studies. The varsity is well known for its distinguished, and highly qualified faculty members with the right mix of dynamic young faculty members and experienced senior professors in all its study programmes. AdtU has emerged as the leading centre of teaching and research, offering Ph.D. in different disciplines. Students not only flock here from the North East but also from the neighbouring countries, viz., Nepal, Bhutan, Bangladesh whereby it has established a strong international presence as well.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="section-landscape">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2>Our Educational Landscape Defined by Unmatched USPs</h2>
                </div>
                <div class="col-lg-12">
                    <ul class="landscape-box">
                        <li class="text-white">Simulation-led courses</li>
                        <li class="text-white">Embedded internship</li>
                        <li class="text-white">Case method-based pedagogy</li>
                        <li class="text-white">Digital classroom</li>
                        <li class="text-white">Social immersion projects</li>
                        <li class="text-white">Industry-led electives</li>
                        <li class="text-white">Global Immersion</li>
                        <li class="text-white">Live projects</li>
                        <li class="text-white">Incubation startup support</li>
                        <li class="text-white">Research-centric curriculum and patent support</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


        <!-- ==========================================
         ADMINISTRATION SECTION START
    =========================================== -->

    <section class="section-administration-wrapper">

        <div class="container">

            <div class="row align-items-center g-4 g-lg-5">


                <!-- ==============================
                     CONTENT
                =============================== -->

                <div class="col-lg-6">

                    <div class="administration-content">
                        <h2>Bachelor of Business Administration</h2>
                        <p>Graduating with a Bachelor Degree in Business Administration and BBA in International Business from Assam down town University will sculpt your skill sets and land you with high-level job opportunities. In this competitive world, be a step ahead of your fellow competitors.</p>

                        <p>The Faculty of Business Administration focuses on training the students to take business responsibilities, enhance business productivity and provide modern solutions. The faculty prepares the students to enter the business world and establish their position by strengthening their skills and talents.</p>


                        <div class="row g-3">
                            <div class="col-lg-6 col-12">
                                <div class="bba-info-card">
                                    <div class="bba-info-icon">
                                        <svg width="19"
                                            height="20"
                                            viewBox="0 0 24 25"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2.5C17.523 2.5 22 6.977 22 12.5C22 18.023 17.523 22.5 12 22.5C6.477 22.5 2 18.023 2 12.5C2 6.977 6.477 2.5 12 2.5ZM12 6.5C11.7348 6.5 11.4804 6.60536 11.2929 6.79289C11.1054 6.98043 11 7.23478 11 7.5V12.5C11.0001 12.7652 11.1055 13.0195 11.293 13.207L14.293 16.207C14.4816 16.3892 14.7342 16.49 14.9964 16.4877C15.2586 16.4854 15.5094 16.3802 15.6948 16.1948C15.8802 16.0094 15.9854 15.7586 15.9877 15.4964C15.99 15.2342 15.8892 14.9816 15.707 14.793L13 12.086V7.5C13 7.23478 12.8946 6.98043 12.7071 6.79289C12.5196 6.60536 12.2652 6.5 12 6.5Z"
                                                fill="white" />
                                        </svg>
                                    </div>
                                    <div class="bba-info-content">
                                        <span class="bba-info-label">
                                            Duration:
                                        </span>
                                        <span class="bba-info-value">
                                            3 years
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="bba-info-card">
                                    <div class="bba-info-icon">
                                        <svg width="18"
                                            height="20"
                                            viewBox="0 0 21 25"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg">

                                            <path
                                                d="M14.9719 15.5281L10.5 20L6.02813 15.5281C2.67656 15.6734 0 18.4156 0 21.8V22.25C0 23.4922 1.00781 24.5 2.25 24.5H18.75C19.9922 24.5 21 23.4922 21 22.25V21.8C21 18.4156 18.3234 15.6734 14.9719 15.5281ZM0.6375 4.24064L0.9375 4.31095V7.04845C0.609375 7.24532 0.375 7.58751 0.375 8.00001C0.375 8.39376 0.590625 8.72189 0.895313 8.92345L0.164062 11.8438C0.084375 12.1672 0.2625 12.5 0.520313 12.5H2.47969C2.7375 12.5 2.91563 12.1672 2.83594 11.8438L2.10469 8.92345C2.40938 8.72189 2.625 8.39376 2.625 8.00001C2.625 7.58751 2.39062 7.24532 2.0625 7.04845V4.58282L5.15625 5.32814C4.75313 6.13439 4.5 7.03439 4.5 8.00001C4.5 11.3141 7.18594 14 10.5 14C13.8141 14 16.5 11.3141 16.5 8.00001C16.5 7.03439 16.2516 6.13439 15.8438 5.32814L20.3578 4.24064C21.2109 4.03439 21.2109 2.97032 20.3578 2.76407L11.4328 0.607825C10.8234 0.462512 10.1812 0.462512 9.57187 0.607825L0.6375 2.75939C-0.210938 2.96564 -0.210938 4.03439 0.6375 4.24064Z"
                                                fill="white" />
                                        </svg>
                                    </div>
                                    <div class="bba-info-content">
                                        <span class="bba-info-label">
                                            Eligibility:
                                        </span>
                                        <span class="bba-info-value">
                                            50% in 12th from Any stream
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        

                    </div>

                </div>


                <!-- ==============================
                     IMAGE
                =============================== -->

                <div class="col-lg-6">

                    <div class="administration-image">

                        <img src="images/bachelor-of-business-administration.webp" alt="Bachelor of Business Administration">

                    </div>

                </div>


            </div>

        </div>

    </section>



    <section class="why-choose-section" id="whychoose">

        <div class="container">

            <div class="row g-4 g-xl-5 align-items-stretch">


                <!-- =================================================
                     LEFT CONTENT
                ================================================== -->

                <div class="col-lg-5">

                    <div class="why-intro">

                        <span class="why-label">
                            Why Choose Us
                        </span>


                        <h2>
                            5 More Reasons to
                            <br>
                            <span>Choose AdtU</span>
                        </h2>


                        <p>
                            Our Commitment to Quality and Overall Student
                            Grooming with best possible exposure.
                        </p>

                    </div>

                </div>


                <!-- =================================================
                     RIGHT FEATURE CARDS
                ================================================== -->

                <div class="col-lg-7">

                    <div class="why-feature-wrapper">

                        <div class="why-feature-grid">


                            <!-- ======================================
                                 01 - CAMPUS
                            ======================================= -->

                            <div class="why-feature-card">

                                <span class="why-number">
                                    01
                                </span>


                                <div class="why-icon">
                                    <img src="images/checkbox-circle-fill.webp" alt="50+ Acres Campus">
                                </div>


                                <div class="why-feature-content">
                                    <h5>50+ Acres Campus</h5>
                                    <p>
                                        50+ Acres eco friendly campus
                                        located at Panikhaiti, which is
                                        at a distance of about 12 km from
                                        the city capital, Dispur, Guwahati.
                                    </p>

                                </div>

                            </div>


                            <!-- ======================================
                                 02 - PLACEMENTS
                            ======================================= -->

                            <div class="why-feature-card">

                                <span class="why-number">
                                    02
                                </span>


                                <div class="why-icon">

                                    <img
                                        src="images/checkbox-circle-fill.webp"
                                        alt="85% Placements">

                                </div>


                                <div class="why-feature-content">

                                    <h5>
                                        85% Placements
                                    </h5>


                                    <p>
                                        Best Placement assisted University
                                        in North-east India.
                                    </p>

                                </div>

                            </div>


                            <!-- ======================================
                                 03 - AMAZON
                            ======================================= -->

                            <div class="why-feature-card">

                                <span class="why-number">
                                    03
                                </span>


                                <div class="why-icon">

                                    <img
                                        src="images/checkbox-circle-fill.webp"
                                        alt="Amazon Educate Campus">

                                </div>


                                <div class="why-feature-content">

                                    <h5>
                                        Amazon Educate Campus
                                    </h5>


                                    <p>
                                        Get international Certifications
                                        from Amazon Educate.
                                    </p>

                                </div>

                            </div>


                            <!-- ======================================
                                 04 - LIBRARY
                            ======================================= -->

                            <div class="why-feature-card">

                                <span class="why-number">
                                    04
                                </span>


                                <div class="why-icon">

                                    <img
                                        src="images/checkbox-circle-fill.webp"
                                        alt="Centralized Library">

                                </div>


                                <div class="why-feature-content">

                                    <h5>
                                        Centralized Library
                                    </h5>


                                    <p>
                                        A Centralized Library with a wide
                                        range of books and international
                                        journals.
                                    </p>

                                </div>

                            </div>


                            <!-- ======================================
                                 05 - FEES
                            ======================================= -->

                            <div class="why-feature-card">

                                <span class="why-number">
                                    05
                                </span>


                                <div class="why-icon">

                                    <img
                                        src="images/checkbox-circle-fill.webp"
                                        alt="Affordable Fees">

                                </div>


                                <div class="why-feature-content">

                                    <h5>
                                        Affordable Fees
                                    </h5>


                                    <p>
                                        We offer high quality and job ready
                                        education with lowest possible
                                        fee structure.
                                    </p>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>


            </div>

        </div>

    </section>


    <section class="bba-industry-section">

        <div class="container">


            <!-- =================================================
                 HEADING
            ================================================== -->

            <div class="industry-heading">

                <span class="industry-label">
                    Career Opportunities
                </span>


                <h2>
                    Top 10 Industries Actively Hiring
                    BBA Graduates
                </h2>


                <p>
                    BBA graduates can build careers across diverse
                    industries, from banking and finance to technology,
                    consulting, retail and more.
                </p>

            </div>


        </div>


        <!-- =====================================================
             LOGO SLIDER
        ====================================================== -->

        <div class="industry-slider">


            <div class="industry-track">


                <!-- =============================================
                     FIRST SET — 12 LOGOS
                ============================================== -->


                <div class="industry-logo-item">

                    <img
                        src="images/2.png"
                        alt="Company Logo 01"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/3.png"
                        alt="Company Logo 02"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/4.png"
                        alt="Company Logo 03"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/5.png"
                        alt="Company Logo 04"
                        loading="lazy">

                </div>


                <!-- <div class="industry-logo-item">

                    <img
                        src="images/6.png"
                        alt="Company Logo 05"
                        loading="lazy">

                </div> -->


                <div class="industry-logo-item">

                    <img
                        src="images/7.png"
                        alt="Company Logo 06"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/8.png"
                        alt="Company Logo 07"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/9.png"
                        alt="Company Logo 08"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/10.png"
                        alt="Company Logo 09"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/deloitte-logo.png"
                        alt="Company Logo 10"
                        loading="lazy">

                </div>


                <div class="industry-logo-item">

                    <img
                        src="images/ibm-logo.png"
                        alt="Company Logo 11"
                        loading="lazy">

                </div>
                <!-- =============================================
                     SECOND SET — DUPLICATE FOR INFINITE LOOP
                ============================================== -->

                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/2.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/3.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/4.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/5.png"
                        alt=""
                        loading="lazy">

                </div>


                <!-- <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/6.png"
                        alt=""
                        loading="lazy">

                </div> -->


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/7.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/8.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/9.png"
                        alt=""
                        loading="lazy">

                </div>


                <div class="industry-logo-item" aria-hidden="true">

                    <img
                        src="images/10.png"
                        alt=""
                        loading="lazy">

                </div>
                <div class="industry-logo-item" aria-hidden="true">
                    <img src="images/deloitte-logo.png" alt="" loading="lazy">
                </div>
                <div class="industry-logo-item" aria-hidden="true">
                    <img src="images/ibm-logo.png" alt="" loading="lazy">
                </div>
            </div>
        </div>
    </section>



    <section id="our-approach" class="our-approach-section">
        <div class="container">
            <div class="approach-heading">

                <span class="approach-label">
                    Our Approach
                </span>

                <h2>
                    Building Global
                    <br>
                    <strong>Business Leaders</strong>
                </h2>

                <p>
                    Our approach focuses on developing globally competent
                    management professionals with practical knowledge,
                    industry exposure and the skills required to succeed
                    across diverse business sectors.
                </p>

            </div>


            <!-- =====================================================
                 MAIN CARD
            ====================================================== -->

            <div class="approach-main-card">

                <div class="row g-4 g-lg-5 align-items-stretch">


                    <!-- =================================================
                         CONTENT
                    ================================================== -->

                    <div class="col-lg-7">

                        <div class="approach-content">

                            <div class="small-title">

                                <i class="bi bi-globe2"></i>

                                Global Perspective

                            </div>


                            <h3>
                                Global Education,
                                <span>Global Acceptance</span>
                            </h3>


                            <p>
                                We cultivate globally competent management
                                professionals who can excel in various
                                business sectors and contribute meaningfully
                                to societal progress.
                            </p>


                            <ul class="approach-list">


                                <li>

                                    <span class="approach-check">
                                        <i class="ri-check-line"></i>
                                    </span>

                                    <span>
                                        Cultivate globally competent
                                        management professionals who excel
                                        in various business sectors and
                                        contribute to societal progress.
                                    </span>

                                </li>


                                <li>

                                    <span class="approach-check">
                                        <i class="ri-check-line"></i>
                                    </span>

                                    <span>
                                        Graduates are prepared for success
                                        in specific fields like retail
                                        marketing, healthcare management,
                                        finance, business analytics, and
                                        entrepreneurship.
                                    </span>

                                </li>


                                <li>

                                    <span class="approach-check">
                                        <i class="ri-check-line"></i>
                                    </span>

                                    <span>
                                        Emphasis on quality, efficiency,
                                        sustainability, and resource
                                        utilization.
                                    </span>

                                </li>


                            </ul>

                        </div>

                    </div>


                    <!-- =================================================
                         VISUAL
                    ================================================== -->

                    <div class="col-lg-5">

                        <div class="approach-visual">


                            <span class="global-badge badge-1">
                                Finance
                            </span>


                            <span class="global-badge badge-2">
                                Analytics
                            </span>


                            <span class="global-badge badge-3">
                                Marketing
                            </span>


                            <span class="global-badge badge-4">
                                Entrepreneurship
                            </span>


                            <div class="global-circle">

                                <div class="global-circle-inner">

                                    <i class="bi bi-globe-americas"></i>

                                    <span>
                                        Global
                                        <br>
                                        Education
                                    </span>

                                </div>

                            </div>


                        </div>

                    </div>


                </div>

            </div>


            <!-- =====================================================
                 INDUSTRY ACADEMIA
            ====================================================== -->

            <div class="industry-academia">


                <div class="industry-title">

                    <span>
                        Industry Connect
                    </span>

                    <h3>
                        Industry-Academia Collaboration
                    </h3>

                </div>


            </div>

        </div>


        <!-- =====================================================
             LOGO SLIDER
        ====================================================== -->

        <div class="logo-slider">


            <div class="logo-track">


                <!-- ===============================================
                     ORIGINAL LOGOS
                ================================================ -->

                <div class="logo-card">

                    <img
                        src="https://adtu.in/assets/images/academia/IBM_logo.png"
                        alt="IBM">

                </div>


                <div class="logo-card">

                    <img
                        src="https://adtu.in/assets/images/academia/edutech_logo.png"
                        alt="Edutech">

                </div>


                <div class="logo-card">

                    <img
                        src="https://adtu.in/assets/images/academia/sap.png"
                        alt="SAP">

                </div>


                <div class="logo-card">

                    <img
                        src="https://adtu.in/assets/images/academia/vfs.png"
                        alt="VFS">

                </div>


                <div class="logo-card">

                    <img
                        src="https://adtu.in/assets/images/academia/ltm-logo.png"
                        alt="LTM">

                </div>


                <div class="logo-card">
                    <img src="https://adtu.in/assets/images/academia/Deloitte.png" alt="Deloitte">
                </div>

                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/IBM_logo.png" alt="">
                </div>
                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/edutech_logo.png" alt="">
                </div>
                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/sap.png" alt="">
                </div>
                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/vfs.png" alt="">
                </div>
                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/ltm-logo.png" alt="">
                </div>
                <div class="logo-card" aria-hidden="true">
                    <img src="https://adtu.in/assets/images/academia/Deloitte.png" alt="">
                </div>
            </div>
        </div>
    </section>


    <section id="specialization" class="specialization-section">
        <div class="container">
            <!-- ===================================================== SECTION HEADING ====================================================== -->
            <div class="specialization-heading">
                <div class="subtitle">
                    Programme Focus
                </div>
                <h2>Specialization</h2>
                <p>Choose from industry-focused specializations designed to build practical knowledge and develop the skills required for diverse business careers.</p>
            </div>
            <!-- ===================================================== MAIN CARD ====================================================== -->

            <div class="specialization-card">
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-4">
                        <div class="specialization-intro">
                            <div class="specialization-icon">
                                <i class="ri-graduation-cap-fill"></i>
                            </div>
                            <h3>
                                Programme Specialization
                            </h3>
                            <p>Explore focused areas of management and develop specialized knowledge aligned with today's business and industry requirements.</p>
                        </div>

                    </div>


                    <!-- =================================================
                         SPECIALIZATION ITEMS
                    ================================================== -->

                    <div class="col-lg-8">

                        <div class="specialization-list">


                            <!-- 01 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    01
                                </span>


                                <div class="specialization-item-icon">
                                    <i class="ri-store-2-line"></i>
                                </div>


                                <div class="specialization-item-content">
                                    <span>Specialization 01</span>
                                    <h4>
                                        Financial Management
                                    </h4>

                                </div>

                            </div>


                            <!-- 02 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    02
                                </span>


                                <div class="specialization-item-icon">

                                    <i class="ri-team-line"></i>

                                </div>


                                <div class="specialization-item-content">

                                    <span>
                                        Specialization 02
                                    </span>

                                    <h4>
                                        Marketing Management
                                    </h4>

                                </div>

                            </div>


                            <!-- 03 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    03
                                </span>


                                <div class="specialization-item-icon">

                                    <i class="ri-bank-fill"></i>

                                </div>


                                <div class="specialization-item-content">

                                    <span>
                                        Specialization 03
                                    </span>

                                    <h4>
                                        Human Resource Management
                                    </h4>

                                </div>

                            </div>


                            <!-- 04 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    04
                                </span>


                                <div class="specialization-item-icon">

                                    <i class="ri-store-2-fill"></i>

                                </div>


                                <div class="specialization-item-content">

                                    <span>
                                        Specialization 04
                                    </span>

                                    <h4>
                                        Retail Management
                                    </h4>

                                </div>

                            </div>


                            <!-- 05 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    05
                                </span>


                                <div class="specialization-item-icon">

                                    <i class="ri-bank-fill"></i>

                                </div>


                                <div class="specialization-item-content">

                                    <span>
                                        Specialization 05
                                    </span>

                                    <h4>
                                        Banking &amp; Insurance
                                    </h4>

                                </div>

                            </div>


                            <!-- 06 -->

                            <div class="specialization-item">

                                <span class="specialization-number">
                                    06
                                </span>


                                <div class="specialization-item-icon">

                                    <i class="ri-heart-pulse-fill"></i>

                                </div>


                                <div class="specialization-item-content">

                                    <span>
                                        Specialization 06
                                    </span>

                                    <h4>
                                        Healthcare Management
                                    </h4>

                                </div>

                            </div>


                        </div>

                    </div>


                </div>
            </div>


        </div>

    </section>





    <section class="campus-gallery-section" id="gallery">

        <div class="container">

            <!-- Section Heading -->
            <div class="gallery-heading">
                <h2>
                    Explore Our Campus
                </h2>

                <p>
                    Take a glimpse into campus life, learning,
                    activities and experiences.
                </p>

            </div>


            <!-- Gallery -->
            <div class="campus-gallery">


                <!-- Image 1 -->
                <div class="gallery-item">

                    <a href="images/gal1.jpg" data-fancybox="campus-gallery" data-caption="ADTU Campus Life">

                        <img src="images/gal1.jpg" alt="ADTU Campus Life" loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 2 -->
                <div class="gallery-item">

                    <a
                        href="images/gal2.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal2.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 3 -->
                <div class="gallery-item">

                    <a
                        href="images/gal3.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal3.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 4 -->
                <div class="gallery-item">

                    <a
                        href="images/gal4.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal4.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 5 -->
                <div class="gallery-item">

                    <a
                        href="images/gal4.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal4.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 6 -->
                <div class="gallery-item">

                    <a
                        href="images/gal5.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal5.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 7 -->
                <div class="gallery-item">

                    <a
                        href="images/gal6.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal6.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 8 -->
                <div class="gallery-item">

                    <a
                        href="images/gal7.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal7.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 9 -->
                <div class="gallery-item">

                    <a
                        href="images/gal8.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal8.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 10 -->
                <div class="gallery-item">

                    <a
                        href="images/gal9.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal9.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 11 -->
                <div class="gallery-item">

                    <a
                        href="images/gal10.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal10.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


                <!-- Image 12 -->
                <div class="gallery-item">

                    <a
                        href="images/gal11.jpg"
                        data-fancybox="campus-gallery"
                        data-caption="ADTU Campus Life">

                        <img
                            src="images/gal11.jpg"
                            alt="ADTU Campus Life"
                            loading="lazy">

                        <div class="gallery-overlay">

                            <span class="gallery-caption">
                                ADTU Campus Life
                            </span>


                        </div>

                    </a>

                </div>


            </div>

        </div>

    </section>



    <section class="student-testimonial-section" id="testimonial">

        <div class="container">


            <!-- Section Heading -->

            <div class="testimonial-heading">

                <div class="small-title">

                    <i class="ri-double-quotes-l"></i>

                    Student Testimonials

                </div>


                <h2>
                    What Our Students Say
                </h2>


                <p>
                    Hear from our students about their learning
                    experience, campus life and overall journey.
                </p>

            </div>


            <!-- =================================================
                 TESTIMONIAL SLIDER
            ================================================== -->

            <div class="owl-carousel owl-theme testimonial-slider">


                <!-- TESTIMONIAL 1 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>


                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            The university has provided me with an
                            excellent learning environment. The faculty
                            members are supportive and always encourage
                            students to explore new opportunities.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Priti Jain
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TESTIMONIAL 2 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>


                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            I really enjoyed my academic journey here.
                            The practical learning approach helped me
                            understand business concepts and develop
                            confidence for my future career.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Reshi Prasad Pokhrel
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TESTIMONIAL 3 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>


                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            The faculty and mentors have always been
                            approachable. The combination of classroom
                            learning, activities and industry exposure
                            has made my experience very valuable.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Debapriya Paul
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TESTIMONIAL 4 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>


                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            I am happy with the opportunities available
                            to students. From academic support to
                            extracurricular activities, there are many
                            ways to learn and grow.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Madhurya Bujar Barua
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TESTIMONIAL 5 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>
                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            The campus provides a positive atmosphere
                            for students. I have gained knowledge,
                            communication skills and valuable experiences
                            throughout my course.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Naeem Hussain
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TESTIMONIAL 6 -->

                <div class="item">

                    <div class="testimonial-card">

                        <div class="testimonial-quote">
                            <i class="ri-double-quotes-r"></i>
                        </div>


                        <div class="testimonial-stars">

                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>

                        </div>


                        <p class="testimonial-text">
                            My overall experience has been wonderful.
                            The learning environment, faculty guidance
                            and opportunities have helped me prepare
                            better for my professional career.
                        </p>


                        <div class="testimonial-user">

                            <div class="testimonial-user-info">

                                <h5>
                                    Nisha Nirola
                                </h5>

                                <span>
                                    Student
                                </span>

                            </div>

                        </div>

                    </div>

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
        <script src="custom.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script>
        const statesData = <?php echo file_get_contents(__DIR__ . '/states.json'); ?>;
        const citiesData = <?php echo file_get_contents(__DIR__ . '/cities.json'); ?>;

        $(document).ready(function () {
            const stateSelect = $('select[name="state"]');
            const citySelect = $('select[name="city"]');

            // Populate states
            statesData.forEach(function (state) {
                stateSelect.append(`<option value="${state.name}">${state.name}</option>`);
            });

            // Handle state change
            stateSelect.on('change', function () {
                const stateName = $(this).val();

                // Reset cities dropdown
                citySelect.html('<option value="">Select City *</option>');

                if (stateName) {
                    const selectedState = statesData.find(s => s.name === stateName);
                    if (selectedState) {
                        const filteredCities = citiesData.filter(city => city.state_id == selectedState.id);
                        filteredCities.forEach(function (city) {
                            citySelect.append(`<option value="${city.name}">${city.name}</option>`);
                        });
                    }
                }
            });

            const programLevelSelect = $('select[name="program_level"]');
            const programSelect = $('select[name="program"]');
            const allPrograms = [
                { id: 'bba', name: 'BACHELOR OF BUSINESS ADMINISTRATION' },
                { id: 'mba', name: 'MASTER OF BUSINESS ADMINISTRATION' }
            ];

            // Handle program level change
            programLevelSelect.on('change', function() {
                const selectedDataId = $(this).find('option:selected').attr('data-id');
                
                // Reset program dropdown
                programSelect.html('<option value="">Select Program Name *</option>');
                
                if (selectedDataId) {
                    const filteredPrograms = allPrograms.filter(p => p.id === selectedDataId);
                    filteredPrograms.forEach(function(p) {
                        programSelect.append(`<option value="${p.name}">${p.name}</option>`);
                    });
                }
            });

            // Handle form validation and AJAX submission
            $('#vgu-lead-capture-form').validate({
                rules: {
                    name: "required",
                    email: {
                        required: true,
                        email: true
                    },
                    mobile: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    state: "required",
                    city: "required",
                    program_level: "required",
                    program: "required",
                    terms: "required"
                },
                messages: {
                    name: "Please enter your full name",
                    email: "Please enter a valid email address",
                    mobile: {
                        required: "Please enter your mobile number",
                        digits: "Please enter only digits",
                        minlength: "Mobile number must be exactly 10 digits",
                        maxlength: "Mobile number must be exactly 10 digits"
                    },
                    state: "Please select your state",
                    city: "Please select your city",
                    program_level: "Please select a program level",
                    program: "Please select a program",
                    terms: "You must agree to the terms and conditions to proceed"
                },
                submitHandler: function (form) {
                    const submitBtn = $(form).find('button[type="submit"]');
                    const originalText = submitBtn.text();
                    submitBtn.text('Submitting...').prop('disabled', true);

                    $.ajax({
                        url: '/api/depricated-vgu-form',
                        type: 'POST',
                        data: $(form).serialize(),
                        success: function (response) {
                            jQuery(".response-message").html(response.message);
                            jQuery(".response-message").show();
                            form.reset();
                            citySelect.html('<option value="">Select City *</option>');
                            submitBtn.text(originalText).prop('disabled', false);
                        },
                        error: function () {
                            alert('There was an error submitting the form. Please try again.');
                            submitBtn.text(originalText).prop('disabled', false);
                        }
                    });

                    return false; // Prevent normal form submission
                }
            });
        });
    </script>
</body>

</html>