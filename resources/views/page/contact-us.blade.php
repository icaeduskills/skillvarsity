@extends('layouts.main')
@section('content')
  <!--============================== Breadcumb ============================== -->
  <div class="inner-banner-wrapper d-flex align-items-center"
    style="background-image: url('/assets/frontend/img/shape/breadcrumb-shep.png');">
    <div class="breadcumb-banner-right-img d-none d-lg-block"
      style="background-image: url('/assets/frontend/img/inner-banner-img-all.webp');"></div>
    <div class="container th-container4">
      <div class="row d-flex align-items-center">
        <div class="col-lg-6">
          <div class="breadcumb-content">
            <h1 class="breadcumb-title">{{ $contentMain->name }}</h1>
            <ul class="breadcumb-menu mb-4">
              <li><a href="{{ route('website')}}">Home</a></li>
              <li>{{ $contentMain->name }}</li>
            </ul>
            <p>{{ $contentMain->excerpt }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="space overflow-hidden">
    <div class="container th-container4">
      <div class="row justify-content-between">
        <div class="col-lg-6 col-xxl-4">
          <div class="title-area">
            <h2 class="sec-title">Get In Touch:</h2>
          </div>
        </div>
      </div>
      <div class="row gy-4 justify-content-center">
        <div class="col-lg-6 col-xl-4">
          <div class="contact-feature">
            <div class="box-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <div class="media-body">
              <h3 class="box-title">Address</h3>
              <p class="box-text">{{ get_theme_setting('address')}}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-xl-4">
          <div class="contact-feature">
            <div class="box-icon">
              <i class="fa-solid fa-phone-volume"></i>
            </div>
            <div class="media-body">
              <h3 class="box-title">Contact Number</h3>
              <p class="box-text">
                <a href="tel:+{{ get_theme_setting('mobile') }}">Phone: {{ get_theme_setting('mobile') }}</a>
                <a href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}">Whatsapp: {{ get_theme_setting('whatsapp') }}</a>
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-xl-4">
          <div class="contact-feature">
            <div class="box-icon">
              <i class="fa-light fa-envelope"></i>
            </div>
            <div class="media-body">
              <h3 class="box-title">Email Address</h3>
              <p class="box-text">
                <a href="mailto:{{ get_theme_setting('email') }}">{{ get_theme_setting('email') }}</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--==============================Contact Area==============================-->
  <div class="space-bottom overflow-hidden contact-area-1 position-relative z-index-common" id="contact-sec">
    <div class="container th-container4">
      <div class="row gx-0 gy-40">
        <div class="col-xl-6 col-lg-12">
          <!--==============================Contact Area==============================-->
          <div class="contact-form-v1 ">
            <form action="mail.php" method="POST" class="contact-form2 ajax-contact">
              <div class="title-area mb-60">
                <span class="sub-title">Contact Us</span>
                <h2 class="sec-title">Send Your Message</h2>
              </div>
              <div class="row">
                <div class="form-group style-border col-md-6">
                  <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter Your Name*">
                </div>
                <div class="form-group style-border col-md-6">
                  <input type="number" class="form-control" name="mobile" id="mobile" placeholder="Enter Your Phone*">
                </div>
                <div class="form-group style-border col-12">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email address*">
                </div>
                <div class="form-group style-border col-12">
                  <select name="university" id="university" class="form-select">
                    <option value="">Select University</option>
                    @foreach($universities as $university)
                      <option value="{{ $university->name }}">{{ $university->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group style-border col-12">
                  <textarea name="message" id="message" cols="30" rows="3" class="form-control"
                    placeholder="Write your message*"></textarea>
                </div>
                <div class="form-btn col-12 mt-15">
                  <button class="th-btn">Send Message</button>
                </div>
              </div>
              <p class="form-messages mb-0 mt-3"></p>
            </form>
          </div>
        </div>
        <div class="col-xl-6 col-lg-12">
          <div class="contact-img">
            <!-- <img src="assets/img/normal/contact-img.jpg" alt=""> -->
            <div class="contact-map style3">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3684.0582662401143!2d88.427976!3d22.576924!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0277febb11ee79%3A0x205e80384d040e8f!2sICA%20Edu%20Skills%20%7C%20Head%20Office!5e0!3m2!1sen!2sin!4v1736756477494!5m2!1sen!2sin"
                allowfullscreen="" loading="lazy"></iframe>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--==============================Map Area ==============================-->
@endsection