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
  <!--==============================
                                        About Area  
                                        ==============================-->
  <div class="about1-area position-relative overflow-hidden space overflow-hidden" id="about-sec">
    <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-bottom="0%" data-right="0%">
      <img src="{{ asset('assets/frontend/img/shape/feature-shep-2-home-1.png') }}" alt="shape">
    </div>
    <div class="about-shape-right shape-mockup jump-reverse" data-right="3%" data-top="2%"><img
        src="{{ asset('assets/frontend/img/shape/shape-7.png') }}" alt=""></div>
    <div class="container th-container4">
      <div class="about-wrap1 position-relative z-index-2">
        <div class="row gy-60 align-items-center justify-content-center">
          <div class="col-xl-5">
            <div class="about-content ms-xxl-4 pe-xxl-2 me-xl-2">
              <div class="title-area">
                <h2 class="sec-title text-anim2 pe-xl-5 me-xl-5">SkillVarsity is a forward-thinking initiative by ICA Edu
                  Skills</h2>

                <p class="sec-text mt-25 mb-0 wow fadeInUp" data-wow-delay=".2s">SkillVarsity is a career-focused
                  education platform built to solve one core problem, the gap between degrees and real employability.
                  Backed by the legacy of ICA Edu Skills, SkillVarsity partners with leading universities to deliver
                  industry-integrated undergraduate programs that go beyond traditional classroom learning.
                  Our approach is simple but powerful:
                  learn concepts → apply them on real tools → Do Paid internship → gain experience → get placed.
                </p>
              </div>
              <div class="about-feature-wrapp">
                <div class="about-feature wow fadeInUp" data-wow-delay=".3s">
                  <span class="box-icon">
                    <img src="{{ asset('assets/frontend/img/icon/ab-users.svg') }}" alt="icon">
                  </span>
                  <div class="box-content">
                    <h3 class="box-title">Practical, hands-on training</h3>
                  </div>
                </div>
                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                  <span class="box-icon">
                    <img src="{{ asset('assets/frontend/img/icon/ab-message.svg') }}" alt="icon">
                  </span>
                  <div class="box-content">
                    <h3 class="box-title">10 Real-world simulation tools</h3>
                  </div>
                </div>
                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                  <span class="box-icon">
                    <img src="{{ asset('assets/frontend/img/icon/ab-message.svg') }}" alt="icon">
                  </span>
                  <div class="box-content">
                    <h3 class="box-title">Industry-relevant curriculum</h3>
                  </div>
                </div>
                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                  <span class="box-icon">
                    <img src="{{ asset('assets/frontend/img/icon/ab-message.svg') }}" alt="icon">
                  </span>
                  <div class="box-content">
                    <h3 class="box-title">Paid Internship programme for gain</h3>
                  </div>
                </div>
                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                  <span class="box-icon">
                    <img src="{{ asset('assets/frontend/img/icon/ab-message.svg') }}" alt="icon">
                  </span>
                  <div class="box-content">
                    <h3 class="box-title">100% Placement Support</h3>
                  </div>
                </div>
              </div>
              <div class="btn-wrap wow fadeInUp" data-wow-delay=".5s">
                <a href="/programs" class="th-btn th-icon">Explore Programs</a>
              </div>
            </div>
          </div>
          <div class="col-xl-7">
            <div class="img-content position-relative">
              <div class="img-box4">
                <div class="img1 reveal">
                  <img src="{{ asset('assets/frontend/img/head.webp') }}" alt="Stadum">
                </div>
                <div class="img2 reveal">
                  <img src="{{ asset('assets/frontend/img/speaker.webp') }}" alt="Stadum">
                </div>
                <div class="counter-card3 wow fadeInUp" data-wow-delay=".3s">
                  <h3 class="box-number text-white">
                    <span class="counter-number">280</span> k+
                  </h3>
                  <p class="box-text text-white">World-wide Happy Students</p>
                </div>
              </div>

              <div class="shape-mockup jump" data-right="26%" data-top="0%"><img
                  src="{{ asset('assets/frontend/img/shape/about-3-2.png') }}" alt="Stadum"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <section class="overflow-hidden space" id="service-sec">
    <div class="container th-container4">
      <div class="row gy-4 justify-content-center">
        <div class="col-xl-4 col-md-6">
          <div class="service-card">
            <div class="box-content">
              <h3 class="box-title"><a href="research-details.html">Commitment</a></h3>
              <p class="box-text">We are dedicated to bridge the gap between academics and industry by delivering
                education that leads to employability.</p>
            </div>
            <div class="box-wrapp">
              <div class="box-icon">
                <img src="{{ asset('assets/frontend/img/icon/service_card_1_1.svg') }}" alt="Icon">
              </div>
              <p class="box-number">01 </p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-md-6">
          <div class="service-card">
            <div class="box-content">
              <h3 class="box-title"><a href="research-details.html">Experience</a></h3>
              <p class="box-text">Backed by ICA’s 27+ years of expertise, we’ve helped 6000+ students achieve their dream
                careers.</p>
            </div>
            <div class="box-wrapp">
              <div class="box-icon">
                <img src="{{ asset('assets/frontend/img/icon/service_card_1_2.svg') }}" alt="Icon">
              </div>
              <p class="box-number">02 </p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-md-6">
          <div class="service-card">
            <div class="box-content">
              <h3 class="box-title"><a href="research-details.html">Relevance</a></h3>
              <p class="box-text">Our curriculum is designed around current industry demands, ensuring students learn what
                truly matters.</p>
            </div>
            <div class="box-wrapp">
              <div class="box-icon">
                <img src="{{ asset('assets/frontend/img/icon/service_card_1_3.svg') }}" alt="Icon">
              </div>
              <p class="box-number">03 </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="counter-area1 overflow-hidden overflow-hidden">
    <div class="container th-container2">
      <div class="counter-wrap1">
        <div class="counter-card wow fadeInUp" data-wow-delay=".2s">
          <div class="box-icon">
            <img src="{{ asset('assets/frontend/img/icon/counter-icon1-1.svg') }}" alt="icon">
          </div>
          <div class="media-body">
            <h3 class="box-number"><span class="counter-number">157</span>+</h3>
            <p class="box-text">Total Programs</p>
          </div>
        </div>
        <div class="divider"></div>
        <div class="counter-card wow fadeInUp" data-wow-delay=".4s">
          <div class="box-icon">
            <img src="{{ asset('assets/frontend/img/icon/counter-icon1-2.svg') }}" alt="icon">
          </div>
          <div class="media-body">
            <h3 class="box-number"><span class="counter-number">18,250</span></h3>
            <p class="box-text">Faculty & Staff</p>
          </div>
        </div>
        <div class="divider"></div>
        <div class="counter-card wow fadeInUp" data-wow-delay=".6s">
          <div class="box-icon">
            <img src="{{ asset('assets/frontend/img/icon/counter-icon1-3.svg') }}" alt="icon">
          </div>
          <div class="media-body">
            <h3 class="box-number"><span class="counter-number">48</span>k</h3>
            <p class="box-text">Worldwide Alumni</p>
          </div>
        </div>
        <div class="divider"></div>
        <div class="counter-card wow fadeInUp" data-wow-delay=".7s">
          <div class="box-icon">
            <img src="{{ asset('assets/frontend/img/icon/counter-icon1-4.svg') }}" alt="icon">
          </div>
          <div class="media-body">
            <h3 class="box-number"><span class="counter-number">155</span>k</h3>
            <p class="box-text">Total Students</p>
          </div>
        </div>
        <div class="divider"></div>
      </div>
    </div>
  </div>

  <section class="professor-area-1 position-relative space overflow-hidden" id="professor-sec">
    <div class="shape-mockup" data-top="0%" data-left="0%">
      <img src="{{ asset('assets/frontend/img/shape/shape-6.png') }}" alt="Stadum">
    </div>
    <div class="container">
      <div class="row justify-content-lg-between justify-content-center align-items-center">
        <div class="col-lg-8 col-12">
          <div class="title-area text-center text-lg-start">
            <span class="sub-title text-anim">Meet our Team</span>
            <h2 class="sec-title text-anim2">Team Management</h2>
          </div>
        </div>
      </div>
      <div class="row gy-30">
        <div class="col-xl-6 col-md-6">
          <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
            <div class="professor-img global-img">
              <img src="{{ asset('assets/frontend/img/nks.webp') }}" alt="professor image">
            </div>
            <div class="professor-content">
              <h3 class="box-title">
                <a href="#">Dr.Narendra Shyamsukha</a>
              </h3>
              <p class="box-text">Chairman</p>
              <div class="professor-social-media">
                <div class="th-social style3">
                  <a href="https://www.linkedin.com/in/narendrashyamsukha/"><i class="fab fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="col-xl-6 col-md-6">
          <div class="professor-card wow fadeInRight" data-wow-delay=".4s">
            <div class="professor-img global-img">
              <img src="{{ asset('assets/frontend/img/ankit.webp') }}" alt="professor image">
            </div>
            <div class="professor-content">
              <h3 class="box-title">
                <a href="#">Ankit Shyamsukha</a>
              </h3>
              <p class="box-text">Chief executive officer</p>
              <div class="professor-social-media">
                <div class="th-social style3">
                  <a href="https://www.linkedin.com/in/ankitshyamsukha/"><i class="fab fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="col-xl-6 col-md-6">
          <div class="professor-card wow fadeInLeft" data-wow-delay=".6s">
            <div class="professor-img global-img">
              <img src="{{ asset('assets/frontend/img/kanhaiya.webp') }}" alt="professor image">
            </div>
            <div class="professor-content">
              <h3 class="box-title">
                <a href="#">Kanhaiya Poddar</a>
              </h3>
              <p class="box-text">Chief Financial Officer</p>
              <div class="professor-social-media">
                <div class="th-social style3">
                  <a href="https://www.linkedin.com/in/kanhaiya-poddar-0a094a23/"><i class="fab fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="col-xl-6 col-md-6">
          <div class="professor-card wow fadeInRight" data-wow-delay=".8s">
            <div class="professor-img global-img">
              <img src="{{ asset('assets/frontend/img/ganesh.webp') }}" alt="professor image">
            </div>
            <div class="professor-content">
              <h3 class="box-title">
                <a href="#">Ganesh Kumar Todi</a>
              </h3>
              <p class="box-text">Vice President</p>
              <div class="professor-social-media">
                <div class="th-social style3">
                  <a href="https://in.linkedin.com/in/ca-ganesh-todi-30a45740"><i class="fab fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
    <div class="professor-shape1 shape-mockup movingX d-none d-xl-inline-block" data-bottom="0%" data-right="2%">
      <img src="{{ asset('assets/frontend/img/shape/professor-2-1.png') }}" alt="Stadum">
    </div>
  </section>
@endsection