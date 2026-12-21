@extends('layouts.main')
@section('content')
    <div class="skill-inner-banner space d-flex align-items-center"
        style="background-image: url('{{ asset('assets/frontend/img/shape/breadcrumb-shep.png') }}');">
        <div class="container th-container4">
            <div class="row">
                <div class="col-lg-8">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $contentMain->name}}</h1>
                        <ul class="breadcumb-menu mb-4">
                            <li><a href="{{ route('website') }}">Home</a></li>
                            <li><a href="{{ route('page', 'universities') }}">Universities</a></li>
                            <li>{{ $contentMain->name}}</li>
                        </ul>
                        <p>{{ $contentMain->excerpt}}</p>

                        <h2 class="sec-title mb-2 fs-3">Highlights</h2>
                        <div class="checklist-wrap">
                            <div class="checklist list-two-column style1">
                                {!! $contentMain->highlights !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-gray">
                        <img src="{{ isset($contentMain->featured_image) ? getSizedImage($contentMain->featured_image) : asset('assets/frontend/img/university/' . $contentMain->slug . '.webp') }}"
                            class="card-img-top" alt="...">
                        <div
                            class="d-flex justify-content-between align-items-center university-featured-buttons text-center px-2">
                            <a href="#lead-generate-popup" class="popup-content">
                                <i class="fas fa-heart"></i>
                                <p>Shortlist</p>
                            </a>
                            <a href="#lead-generate-popup" class="popup-content">
                                <i class="fas fa-play-circle"></i>
                                <p>Book Your Seat</p>
                            </a>
                            <a href="#contact" class="">
                                <i class="fas fa-image"></i>
                                <p>Gallery</p>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <section class="space overflow-hidden about-university" id="about-university">
        <div class="container th-container4">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-9 col-12">
                    <div class="title-area text-center text-lg-start mb-75">
                        <span class="sub-title text-uppercase">About Us</span>
                        <h2 class="sec-title">About <span class="primary">University</span></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="about-university-content">
                        {!! $contentMain->description !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('common.courses')

    <section class="space overflow-hidden university-facilities" id="university-facilities">
        <div class="container th-container4">
            <div class="row gy-30 gx-30 align-items-center justify-content-center">
                <div class="col-xl-6">
                    <div class="ps-xl-8 ms-xl-5 pe-xl-3 text-center">
                        <div class="title-area mb-3">
                            <span class="sub-title text-anim">Our Speciality</span>
                            <h2 class="sec-title text-anim2">{{ $contentMain->facility_title }}</h2>
                            <p class="mt-25 wow fadeInUp" data-wow-deelay=".4s">{{ $contentMain->facility_sub_title }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="university-facilities-content">
                        {!! $contentMain->facilities !!}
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
                            <span class="sub-title text-anim"></span>
                            <h2 class="sec-title text-anim2">1:1 Career Counselling</h2>
                            <p class="sec-text mt-25 wow fadeInUp" data-wow-delay=".3s">Personalised guidance to help you
                                choose the right career path and the course that suits you best.</p>
                        </div>
                        <div class="btn-wrap wow fadeInUp justify-content-center justify-content-lg-start"
                            data-wow-delay=".4s">
                            <a href="#lead-generate-popup" class="th-btn th-icon popup-content">Talk To Expert</a>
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

    @if(getPlacements('', $contentMain->id)->count() > 0)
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
                    @foreach(getPlacements('', $contentMain->id) as $value)
                        <div class="col-lg-3 col-md-6">
                            <div class="student-card">
                                <img src="https://placehold.co/100x100" class="student-img">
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
                                                class="fa-sharp fa-solid fa-star"></i><i
                                                class="fa-sharp fa-solid fa-star"></i><i class="fa-sharp fa-solid fa-star"></i>
                                            <span class="rating">(4.8)</span>
                                        </div>
                                        <div class="quote-icon"
                                            data-mask-src="{{ asset('assets/frontend/img/icon/quote.svg') }}"></div>
                                    </div>
                                    <p class="box-text">{!! $value->comment !!}</p>
                                    <div class="testi-card_profile">
                                        <div>
                                            <h3 class="box-title">{{ $value->name }}</h3>
                                            <p class="box-desig">{{ $value->dasignation }}</p>
                                        </div>
                                        <div class="testi-card-thumb">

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