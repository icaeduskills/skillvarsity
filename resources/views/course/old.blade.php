@extends('layouts.main')
@section('content')
  <div class="skill-inner-courses-banner d-flex align-items-center"
    style="background-image: url('assets/img/shape/breadcrumb-shep.png');">
    <div class="container th-container4">
      <div class="row justify-content-between align-items-center">
        <div class="col-lg-8">
          <div class="breadcumb-content">
            <h1 class="breadcumb-title">{{ $contentMain->name }}</h1>
            <ul class="breadcumb-menu mb-4">
              <li><a href="{{ route('website') }}">Home</a></li>
              <li><a href="{{ route('page', 'courses') }}">Courses</a></li>
              <li>{{ $contentMain->name }}</li>
            </ul>
            <p>{!! $contentMain->excerpt !!}</p>

            <h2 class="sec-title text-anim2 mb-2 fs-3">Highlights</h2>
            <div class="checklist-wrap">
              <div class="checklist list-two-column style1">
                {!! $contentMain->highlights !!}
              </div>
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


  <section class="th-program-wrapper program-details space-top space-extra2-bottom overflow-hidden">
    <div class="container th-container4">
      <div class="row gy-4 gx-60">
        <div class="col-xl-8">
          <div class="peogram-area">
            <h2 class="sec-title text-anim2">Summary</h2>
            {!! $contentMain->summary !!}

            <div class="syllabus-wrapper">
              <div class="accordion" id="syllabusAccordion">
                @foreach (getSemesters($contentMain->id) as $key => $semester)
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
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
            </div>




            <h3 class="text-title fs-3 mt-5">Courses Descriptions</h3>
            {!! $contentMain->description!!}

          </div>
        </div>
        <div class="col-xl-4 sticky-top">
          <aside class="sidebar-area">
            <div class="widget widget_info  ">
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
                  <li>
                    <strong>Students :</strong>
                    <span>{{ $contentMain->number_of_enrolled }}</span>
                  </li>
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
  </section>

  @include('common.faqs')
@endsection