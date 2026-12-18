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
                            <li><a href="home-university.html">Home</a></li>
                            <li>{{ $contentMain->name }}</li>
                        </ul>
                        <p>{{ $contentMain->excerpt }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="section-all-courses">
        <div class="container">
            <div class="row">
                <div class="col-xl-4">
                    <aside class="sidebar-area">
                        <div class="widget-shell">
                            <div class="widget-header-bar">
                                <i class="ri-building-4-line"></i>
                                <h3 class="widget-header-title">Select University</h3>
                            </div>
                            <div class="widget-body-wrap">
                                <div class="dropdown-field-wrap">
                                    <div class="dropdown-field-label">
                                        <i class="ri-school-line"></i>
                                        Choose a University
                                    </div>
                                    <select class="dropdown-select-input" onchange="window.location.href = this.value;">
                                        <option value="{{ url()->current() }}" {{ !request()->has('university') ? 'selected' : '' }}>All Universities</option>
                                        @foreach ($universities as $university)
                                            <option value="?university={{ $university->slug }}" {{ request()->get('university') == $university->slug || request()->get('university') == $university->name ? 'selected' : '' }}>{{ $university->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="ri-arrow-down-s-line dropdown-chevron-icon"></i>
                                </div>
                            </div>
                        </div>

                    </aside>

                </div>
                <div class="col-lg-8">
                    @foreach($courses as $key => $value)
                        <div class="programme-tile">
                            <div class="programme-details">
                                <a href="{{ route('course', $value->slug) }}" class="programme-heading">{{ $value->name }}
                                </a>
                                <div class="faculty-tag-group">
                                    <span class="faculty-tag-item"><i class="ri-group-line"></i>
                                        {{ $value->number_of_enrolled }} Enrolled</span>
                                    <span class="faculty-tag-item"><i class="ri-book-open-line"></i>
                                        {{ $value->no_of_module }}
                                        Modules</span>
                                </div>
                                <p class="programme-summary">{!! strip_tags(substr($value->excerpt, 0, 130)) !!}... <a
                                        href="{{ route('course', $value->slug) }}">Read More</a></p>

                                <div class="course-rating-row">
                                    <div class="course-stars-wrap">
                                        <div class="course-stars-empty">
                                            <i class="ri-star-line"></i>
                                            <i class="ri-star-line"></i>
                                            <i class="ri-star-line"></i>
                                            <i class="ri-star-line"></i>
                                            <i class="ri-star-line"></i>
                                        </div>
                                        <div class="course-stars-filled">
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                        </div>
                                    </div>
                                    <span class="course-rating-label">({{$value->number_of_rating}} Reviews)</span>
                                </div>

                                <a href="#lead-generate-popup" class="explore-link popup-content">
                                    Enroll Now
                                    <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 8h10M8 4l4 4-4 4" stroke="#d3224d" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                            <!-- RIGHT: Visual -->
                            <a href="{{ route('course', $value->slug) }}" class="programme-visual">
                                <div class="visual-label-badge">Advanced</div>
                                <img src="{{ asset('/assets/frontend/img/courses/' . $value->slug . '.webp') }}"
                                    alt="B.Ed. in Curriculum and Instruction" class="programme-visual-img" />
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @include('common.faqs')
@endsection