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
                        <a href="https://www.facebook.com/skillvarsity"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.linkedin.com/company/skill-varsity/"><i class="fab fa-linkedin-in"></i></a>                        
                        <a href="https://www.instagram.com/skillvarsity_official/"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!--********************************
Code End  Here 
******************************** -->

<!-- Scroll To Top -->
<div class="scroll-top">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
            style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
        </path>
    </svg>
</div>
<!--==============================
modal Area  
==============================-->
<div id="login-form" class="popup-login-register mfp-hide">
    <ul class="nav" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-menu" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                type="button" role="tab" aria-controls="pills-home" aria-selected="false">Login</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-menu active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                type="button" role="tab" aria-controls="pills-profile" aria-selected="true">Register</button>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <h3 class="box-title mb-30">Sign in to your account</h3>
            <div class="th-login-form">
                <form action="mail.php" method="POST" class="login-form ajax-contact">
                    <div class="row">
                        <div class="form-group col-12">
                            <label>Username or email</label>
                            <input type="text" class="form-control" name="email" id="email" required="required">
                        </div>
                        <div class="form-group col-12">
                            <label>Password</label>
                            <input type="password" class="form-control" name="pasword" id="pasword" required="required">
                        </div>

                        <div class="form-btn mb-20 col-12">
                            <button class="th-btn btn-fw th-radius2 ">Send Message</button>
                        </div>
                    </div>
                    <div id="forgot_url">
                        <a href="my-account.html">Forgot password?</a>
                    </div>
                    <p class="form-messages mb-0 mt-3"></p>
                </form>
            </div>
        </div>
        <div class="tab-pane fade active show" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
            <h3 class="th-form-title mb-30">Sign in to your account</h3>
            <form action="mail.php" method="POST" class="login-form ajax-contact">
                <div class="row">
                    <div class="form-group col-12">
                        <label>Username*</label>
                        <input type="text" class="form-control" name="usename" id="usename" required="required">
                    </div>
                    <div class="form-group col-12">
                        <label>First name*</label>
                        <input type="text" class="form-control" name="firstname" id="firstname" required="required">
                    </div>
                    <div class="form-group col-12">
                        <label>Last name*</label>
                        <input type="text" class="form-control" name="lastname" id="lastname" required="required">
                    </div>
                    <div class="form-group col-12">
                        <label for="new_email">Your email*</label>
                        <input type="text" class="form-control" name="new_email" id="new_email" required="required">
                    </div>
                    <div class="form-group col-12">
                        <label for="new_email_confirm">Confirm email*</label>
                        <input type="text" class="form-control" name="new_email_confirm" id="new_email_confirm"
                            required="required">
                    </div>
                    <div class="statement">
                        <span class="register-notes">A password will be emailed to you.</span>
                    </div>

                    <div class="form-btn mt-20 col-12">
                        <button class="th-btn btn-fw th-radius2 ">Sign up</button>
                    </div>
                </div>
                <p class="form-messages mb-0 mt-3"></p>
            </form>
        </div>
    </div>
</div>