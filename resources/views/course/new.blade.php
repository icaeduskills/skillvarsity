@extends('layouts.main')

@section('content')

  <div class="skill-inner-courses-banner d-flex align-items-center"

    style="background-image: url('assets/img/shape/breadcrumb-shep.png');">

    <div class="container th-container4">

      <div class="row justify-content-between align-items-center">



        <div class="col-lg-6">

          <div class="breadcumb-content">

            <ul class="breadcumb-menu mb-4">

              <li><a href="{{ route('website') }}">Home</a></li>

              <li><a href="{{ route('page', 'courses') }}">Courses</a></li>

              <li>{{ $contentMain->name }}</li>

            </ul>

            <div class="hero-badges">

                <ul>

                    <li>{{ $contentMain->internship }}</li>

                    <li>{{ $contentMain->placement }}</li>

                    <li>{{ $contentMain->class_mode }}</li>

                </ul>

            </div>

            <h1 class="breadcumb-title mb-4">{{ $contentMain->name }}</h1>

            <p>{!! $contentMain->excerpt !!}</p>



            <!-- <h2 class="sec-title text-anim2 mb-2 fs-3">Highlights</h2>

            <div class="checklist-wrap">

              <div class="checklist list-two-column style1">

                {!! $contentMain->highlights !!}

              </div>

            </div> -->



            <div class="hero-trust mt-5">

              <div><b>{{ $contentMain->full_degree }} Yrs</b><span>Full degree</span></div>

              <div><b>{{ $contentMain->industry_tools }}+</b><span>Industry tools</span></div>

              <div><b>UGC</b><span>Recognised degree</span></div>

            </div>





          </div>

        </div>



        <div class="col-lg-4">

          <div class="video-box">

            <img src="{{ asset('/assets/frontend/img/courses/' . $contentMain->slug . '.webp') }}"

              alt="{{ $contentMain->name }}">

            @if($contentMain->video_link)

              <a class="play-btn popup-video" href="{{ $contentMain->video }}">

                <i class="ri-play-fill"></i>

              </a>

            @endif

          </div>

        </div>

      </div>

    </div>

  </div>





  <section class="band">
    <div class="container">
        <ul>
            <li>
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <strong>Hands-On Skill Development</strong>
            </li>
            <li>
                <i class="fa-solid fa-compass"></i>
                <strong>Career Guidance</strong>
            </li>
            <li>
                <i class="fa-solid fa-language"></i>
                <strong>{{ $contentMain->additional_skill_training }}</strong>
            </li>
            <li>
                <i class="fa-solid fa-circle-question"></i>
                <strong>Doubt-Clearing Sessions</strong>
            </li>
        </ul>
    </div>
  </section>





  <section class="th-program-wrapper program-details space-top space-extra2-bottom overflow-hidden">
    <div class="container th-container4">
      <div class="row gy-4 gx-60">
        <div class="col-xl-8">
          <section class="overview">
            <div class="container">
                <div class="sec-head">
                    <h2>What You'll Learn in <span>{{ $contentMain->name }}</span></h2>
                </div>
                <p class="answer-box">{!! $contentMain->description !!}</p>
                {!! $contentMain->summary !!}

                <div class="text-center">
                  <a href="#lead-generate-popup" class="th-btn mt-5 popup-content">Get Brochure</a>
                </div>

            </div>
          </section>



          <section class="quick-facts">
            <div class="container">
                <div class="sec-head">
                    <h2>Duration, Eligibility and Admission Process</h2>
                    <p>The two things every applicant checks before enquiring, answered on the page.</p>
                </div>
                <div class="qf-duo">
                    <div class="qf-box">
                        <ul>
                            <li>
                                <span>Duration</span>
                                <h4>{{ $contentMain->duration_title }}</h4>
                                <p>{{ $contentMain->duration_dec }}</p>
                            </li>
                        </ul>
                    </div>

                    <div class="qf-box">
                        <ul>
                            <li>
                                <span>Eligibility</span>
                                <h4>{{ $contentMain->eligibility_title }}</h4>
                                <p>{{ $contentMain->eligibility_dec }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <h3 class="qf-title">Admission Process</h3>
                <div class="qf-steps">

                    <ul>



                        <li>

                            <h5>Enquire</h5>

                            <p>Submit the enquiry form or call the admission team.</p>

                        </li>



                        <li>

                            <h5>Counselling</h5>

                            <p>Receive free counselling regarding eligibility and fees.</p>

                        </li>



                        <li>

                            <h5>Documents</h5>

                            <p>Submit your marksheets, ID proof and passport-size photographs.</p>

                        </li>



                        <li>

                            <h5>Registration</h5>

                            <p>Complete registration and pay the admission fee.</p>

                        </li>



                        <li>

                            <h5>Onboarding</h5>

                            <p>Attend orientation and start your academic journey.</p>

                        </li>



                    </ul>

                </div>
                <div class="admission-process">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-12 text-center">
                        <img src="/assets/frontend/img/admission-process.webp" alt="" class="img-fluid">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="text-center">
                  <a href="#lead-generate-popup" class="th-btn popup-content">Book Your Seat</a>
                </div>
            </div>
          </section>



          
          

        <div class="semester-wrapper">
          <h2>Programme Curriculum</h2>

          <div class="peogram-area mt-5">

            <!-- <h2 class="sec-title text-anim2">Summary</h2>

            {!! $contentMain->summary !!} -->

            <!-- <div class="syllabus-wrapper">

              <div class="accordion" id="syllabusAccordion">

                @foreach (getSemesters($contentMain->id) as $key => $semester)

                  <div class="accordion-item">

                    <h2 class="accordion-header" id="headingOne">

                      <h4 class="accordion-time-duration">6 months</h4>

                      <button class="accordion-button {{$key != 0 ? 'collapsed' : ''}}" type="button"

                        data-bs-toggle="collapse" data-bs-target="#sem{{ $key }}">

                        {{ $semester->name }}

                      </button>

                    </h2>

                    <div id="sem{{ $key }}" class="accordion-collapse collapse {{$key == 0 ? 'show' : ''}}"

                      data-bs-parent="#syllabusAccordion">

                      <div class="accordion-body">

                        @foreach (getSubjects($semester->subjects) as $key => $subject)

                          <li>{{ $subject->name }} <span>{{ $subject->duration }}</span></li>

                        @endforeach

                      </div>

                    </div>

                  </div>

                @endforeach

              </div>

            </div> -->

            <div class="syllabus-wrapper">
                <div class="accordion" id="syllabusAccordion">
                    @foreach (getSemesters($contentMain->id) as $key => $semester)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $key }}">
                                <button class="accordion-button {{$key != 0 ? 'collapsed' : ''}}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#sem{{ $key }}"
                                >
                                    <span class="semester-name">
                                        {{ $semester->name }}
                                    </span>
                                    <span class="semester-duration">
                                        6 Months
                                    </span>
                                </button>
                            </h2>
                            <div
                                id="sem{{ $key }}" class="accordion-collapse collapse {{$key == 0 ? 'show' : ''}}"
                                data-bs-parent="#syllabusAccordion">
                                <div class="accordion-body">
                                    @foreach (getSubjects($semester->subjects) as $key => $subject)
                                        <li>
                                            {{ $subject->name }}
                                            <span>
                                                {{ $subject->duration }}
                                            </span>
                                        </li>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center">
                  <a href="#lead-generate-popup" class="th-btn mt-5 popup-content">Get Fee Structure</a>
                </div>
            </div>

            <!-- <h3 class="text-title fs-3 mt-5">Courses Descriptions</h3>

            {!! $contentMain->description!!} -->
          </div>
        </div>

        




          <section class="section-courses-university">

            <div class="university-bar">

              <ul>
              @foreach($courseUniversities as $university)
                <li>
                  <a href="{{ route('university', $university->slug) }}" >
                    <img src="{{ (($university->featured_image !== null)) ? getSizedImage($university->featured_image) : '' }}" alt="{{$university->name}}" />
                  </a>
                  <a href="{{ route('university', $university->slug) }}" >
                    <h4>{{ $university->name }}</h4>
                  </a>
                  <p>{{ substr($university->excerpt, 0, 100) }}...</p>
                  <a href="#lead-generate-popup" class="popup-content"> Download brochure</a>

                </li>
              @endforeach
              </ul>

            </div>

          </section>


          <section class="funnel">

            <div class="container">

                <div class="sec-head">


                    <h2>Your Career Journey, Step by Step</h2>

                    <p>{{ $contentMain->path_description }}</p>

                </div>

                <div class="funnel-track">

                    {!! $contentMain->semester_journey !!}

                </div>

                <div class="funnel-btn">

                    <a href="#lead-generate-popup" class="th-btn popup-content">

                        Talk to a Counsellor

                        <i class="ri-arrow-right-line"></i>

                    </a>

                </div>

            </div>

          </section>



          <!-- <section class="certification-section">

            <div class="container">

                <div class="sec-head">

                    <div class="eyebrow">What You Graduate With</div>

                    <h2>Degree Plus 4 Certifications</h2>

                    <p>Alongside the university degree you finish with four separate industry certifications.</p>

                </div>



                <div class="cert-grid">

                    <div class="cert-card">

                        <a href="https://placehold.co/1200x800" class="cert-popup">

                            <figure>

                                <img src="https://placehold.co/600x400" alt="">

                            </figure>

                        </a>



                        <div class="cert-content">

                            <h4>Industry Skill Certification</h4>

                        </div>

                    </div>

                    <div class="cert-card">

                        <a href="https://placehold.co/1200x800" class="cert-popup">

                            <figure>

                                <img src="https://placehold.co/600x400" alt="">

                            </figure>

                        </a>



                        <div class="cert-content">

                            <h4>SAP S/4HANA</h4>

                        </div>

                    </div>

                    <div class="cert-card">

                        <a href="https://placehold.co/1200x800" class="cert-popup">

                            <figure>

                                <img src="https://placehold.co/600x400" alt="">

                            </figure>

                        </a>



                        <div class="cert-content">

                            <h4>Zoho Books</h4>

                        </div>

                    </div>

                    <div class="cert-card">

                        <a href="https://placehold.co/1200x800" class="cert-popup">

                            <figure>

                                <img src="https://placehold.co/600x400" alt="">

                            </figure>

                        </a>

                        <div class="cert-content">

                            <h4>CA Firm Internship</h4>

                        </div>

                    </div>

                </div>

            </div>

          </section> -->

          <section class="career-options">

            <div class="sec-head">


                <h2>Career Options After the Degree</h2>

                <p>{{ $contentMain->career_options_description }}</p>

            </div>



            <div class="tier-grid">

                <div class="tier">

                    <h3>Entry Level</h3>

                    {!! $contentMain->entry_level !!}

                </div>

                <div class="tier">

                    <h3>Mid Level</h3>

                    {!! $contentMain->mid_level !!}

                </div>

                <div class="tier">

                    <h3>Senior Level</h3>

                    {!! $contentMain->senior_level !!}

                </div>

            </div>

          </section>



          <section class="section-salary-insights">

            <div class="container">

              <div class="row justify-content-center">

                <div class="col-lg-8 text-center">

                    <div class="sec-head">

                      <h2>{{ $contentMain->salary_insights_title }}</h2>

                    </div>

                </div>

              </div>

              <div class="row justify-content-center">

                <div class="col-lg-12">
                    <img src="{{ url('/public/custom-fields/images/' . $contentMain->salary_image) }}" class="center-img" />
                </div>

                <div class="col-lg-12">

                  <div class="salary-insights-bar">

                    {!! $contentMain->salary_description !!}

                    <p class="sal-cite">{!! $contentMain->insights_source !!}</p>

                  </div>

                </div>

              </div>

            </div>

          </section>


          <!-- <section class="section-apprenticeship">

            <div class="container">

                <div class="contact-box">

                    <div class="row align-items-center">

                        <div class="col-lg-7">

                            <h3>Want the Fee Structure and University Options for Your Profile?</h3>

                            <p>Share your details once. A counsellor will walk you through eligibility, university choice, the apprenticeship year and the fee structure that applies to you.</p>

                            <ul>

                                <li>

                                    <i class="fa-solid fa-check"></i>

                                    No Spam

                                </li>

                                <li>

                                    <i class="fa-solid fa-check"></i>

                                    One Callback

                                </li>

                                <li>

                                    <i class="fa-solid fa-check"></i>

                                    9 Partner Universities

                                </li>

                            </ul>

                        </div>



                        <div class="col-lg-5">

                            <div class="cta-box">

                                <a href="#lead-generate-popup" class="btn-yellow">

                                    Get Course Details

                                    <i class="fa-solid fa-arrow-right"></i>

                                </a>

                                <a href="tel:8100917985" class="btn-outline">

                                    <i class="fa-solid fa-phone"></i>

                                    Call 8100917985

                                </a>

                                <span>Mon to Sat, 10am to 7pm</span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

          </section> -->

          <!-- <section class="section-placement-wrapper">

            <div class="container">

              <div class="row">

                <div class="col-lg-12">

                  <div class="section-placement-bar">

                    <h2>Placement</h2>

                    <h3>Where Our Students Landed</h3>

                  </div>

                  <div class="placement-list">

                    <ul>

                      <li>

                        <img src="https://placehold.co/100x100" alt="">

                        <h4>Student Name</h4>

                        <h5>Company Name</h5>

                        <h6>₹ [ 0.0 ] LPA</h6>

                      </li>

                      <li>

                        <img src="https://placehold.co/100x100" alt="">

                        <h4>Student Name</h4>

                        <h5>Company Name</h5>

                        <h6>₹ [ 0.0 ] LPA</h6>

                      </li>

                      <li>

                        <img src="https://placehold.co/100x100" alt="">

                        <h4>Student Name</h4>

                        <h5>Company Name</h5>

                        <h6>₹ [ 0.0 ] LPA</h6>

                      </li>

                      <li>

                        <img src="https://placehold.co/100x100" alt="">

                        <h4>Student Name</h4>

                        <h5>Company Name</h5>

                        <h6>₹ [ 0.0 ] LPA</h6>

                      </li>

                    </ul>

                  </div>

                </div>

              </div>

            </div>

          </section> -->


        </div>

        <div class="col-xl-4">

          <aside class="sidebar-area">

            <div class="widget widget_info sticky-course course-fixed">

              <h3 class="widget_title">Courses Includes:</h3>

              <div class="info-list">

                <ul>

                  <li>

                    <strong>Total Modules :</strong>

                    <span>{{ $contentMain->no_of_module }} Modules</span>

                  </li>

                  <li>

                    <strong>Duration:</strong>

                    <span>{{ $contentMain->duration }}</span>

                  </li>

                  <!-- <li>

                    <strong>Students :</strong>

                    <span>{{ $contentMain->number_of_enrolled }}</span>

                  </li> -->

                  <li>

                    <strong>Language :</strong>

                    <span>English</span>

                  </li>

                  <li>

                    <strong>Certifications :</strong>

                    <span>Yes</span>

                  </li>

                </ul>

              </div>

              <a href="#lead-generate-popup" class="th-btn mt-5 popup-content">Enroll Now</a>

            </div>

          </aside>

        </div>

      </div>

    </div>

  </section>

  @if (count(getPlacements()) > 0)

    <section class="placement-bar">

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-6">

            <div class="text-center">

              <h2 class="sec-title mb-3 text-anim2">Students Placement Stories</h2>

              <p class="box-text mb-5 wow fadeInUp" data-wow-delay=".3s">We are committed to leaving

                the world a better place. We pursue new technology, encourage creativity, </p>

            </div>

          </div>

        </div>

        <div class="row text-center">

          @foreach(getPlacements() as $value)

            <div class="col-lg-3 col-md-6">

              <div class="student-card">

                <img

                  src="{{ ($value->featured_image) ? getSizedImage($value->featured_image) : "https://dummyimage.com/100x100" }}"

                  class="student-img">

                <div class="student-name">{{ $value->name }}</div>

                <div class="student-dept">{{ $value->dasignation }}</div>

                <div>{{ $value->placed_at }}</div>

              </div>

            </div>

          @endforeach

        </div>

      </div>

    </section>


  @endif

  <section class="section-apprenticeship">
      <div class="container">
          <div class="contact-box">
              <div class="row align-items-center justify-content-between">
                  <div class="col-lg-7">
                      <h3>Want the Fee Structure and University Options for Your Profile?</h3>
                      <p>Share your details once. A counsellor will walk you through eligibility, university choice, the apprenticeship year and the fee structure that applies to you.</p>
                      <!-- <ul>
                          <li>
                              <i class="fa-solid fa-check"></i>
                              No Spam
                          </li>
                          <li>
                              <i class="fa-solid fa-check"></i>
                              One Callback
                          </li>
                          <li>
                              <i class="fa-solid fa-check"></i>
                              9 Partner Universities
                          </li>
                      </ul> -->
                  </div>
                  <div class="col-lg-4">
                      <div class="cta-box">
                          <!-- <a href="#lead-generate-popup" class="btn-yellow">
                              
                              <i class="fa-solid fa-arrow-right"></i>
                          </a> -->
                          <a href="#lead-generate-popup" class="th-btn th-icon popup-content"> Get Course Details</a>
                          <a href="tel:8100917985" class="btn-outline">
                              <i class="fa-solid fa-phone"></i>
                              Call 8100917985
                          </a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </section>

  <!-- <section class="testi-area overflow-hidden space overflow-hidden">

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

                        class="fa-sharp fa-solid fa-star"></i><i class="fa-sharp fa-solid fa-star"></i><i

                        class="fa-sharp fa-solid fa-star"></i>

                      <span class="rating">(4.8)</span>

                    </div>

                    <div class="quote-icon" data-mask-src="{{ asset('assets/frontend/img/icon/quote.svg') }}"></div>

                  </div>

                  <p class="box-text">{!! $value->comment !!}</p>

                  <div class="testi-card_profile">

                    <div>

                      <h3 class="box-title">{{ $value->name }}</h3>

                      <p class="box-desig">{{ $value->dasignation }}</p>

                    </div>

                  </div>

                </div>

              </div>

            @endforeach

          </div>

          <div class="slider-pagination"></div>

        </div>

      </div>

    </div>

    <div class="shape-mockup movingX d-xl-block d-none" data-left="4%" data-bottom="0%">

      <img src="{{ asset('assets/frontend/img/shape/shape-8.png') }}" alt="img">

    </div>

    <div class="shape-mockup shape-ripple d-xl-block d-none" data-right="0%" data-top="0%">

      <div class="ripple-shape">

        <span class="ripple-1"></span>

        <span class="ripple-2"></span>

        <span class="ripple-3"></span>

        <span class="ripple-4"></span>

        <span class="ripple-5"></span>

      </div>

    </div>

  </section> -->




  @include('common.faqs')


  <div class="mobile-sticky-cta">

    <div class="mobile-sticky-cta-text">
      Get complete course details
    </div>

    <a href="#lead-generate-popup" class="popup-content mobile-sticky-cta-btn">Enquire Now</a>

  </div>

@endsection