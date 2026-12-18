@extends('layouts.main')
@section('content')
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
        <div class="container th-container4">
            <div class="row justify-content-center">

                <div class="col-lg-8 my-4">
                    @foreach($universities as $key => $university)
                        <div class="university-card">
                            <!-- Left: Image -->
                            <div class="card-image">
                                <img src="{{ (($university->featured_image !== null)) ? getSizedImage($university->featured_image) : '' }}"
                                    alt="{{$university->name}}" />
                            </div>
                            <!-- Middle: Content -->
                            <div class="card-content">
                                <!-- Star Rating -->
                                <div class="rating-star">
                                    <div class="stars">
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-half-fill"></i>
                                    </div>
                                    <span class="rating-text">(3.5/5 Ratings)</span>
                                </div>
                                <!-- University Name -->
                                <h2 class="university-name">
                                    <a href="{{  route('university', $university->slug) }}">{{$university->name}}</a>
                                </h2>
                                <!-- Info Pills Row 1 -->
                                <div class="info-pills">
                                    <span class="pill">
                                        <i class="ri-map-pin-2-line"></i> {{$university->city}}, {{$university->state}}
                                    </span>
                                    <span class="pill">
                                        <i class="ri-building-2-line"></i> Private
                                    </span>
                                </div>

                                <!-- Info Pills Row 2 -->
                                <div class="info-pills">
                                    <span class="pill">
                                        <i class="ri-medal-line"></i> 3 Scholarship
                                    </span>
                                    <span class="pill">
                                        <i class="ri-book-2-line"></i> 4 Courses
                                    </span>
                                </div>

                                <!-- Bottom Tags -->
                                <div class="tags-row">
                                    <span class="tag">
                                        <i class="ri-global-line"></i> IELTS, TOEFL, +2
                                    </span>
                                    <span class="tag">
                                        <i class="ri-money-rupee-circle-line"></i> FEE: ₹20.11 L – 40.88 L
                                    </span>
                                </div>

                            </div>

                            <!-- Right: Action Buttons -->
                            <div class="card-actions">
                                <a href="#lead-generate-popup" class="action-btn popup-content">
                                    <i class="ri-file-text-line"></i> Brochure
                                </a>
                                <a href="#lead-generate-popup" class="action-btn popup-content">
                                    <i class="ri-headphone-line"></i> Talk to Expert
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="col-xl-3 my-4">
                    <div class="side-wrapper">
                        <aside class="sidebar-area">
                            <div class="widget-shell">
                                <div class="widget-header-bar">
                                    <i class="ri-building-4-line"></i>
                                    <h3 class="widget-header-title">Select Course</h3>
                                </div>
                                <div class="widget-body-wrap">
                                    <div class="dropdown-field-wrap">
                                        <div class="dropdown-field-label">
                                            <i class="ri-school-line"></i>
                                            Select Course
                                        </div>
                                        <select class="dropdown-select-input">
                                            <option value="">-- Select Course --</option>
                                            <option value="du">B.Com</option>
                                            <option value="mu">BBA</option>
                                            <option value="jnu">BCA</option>
                                            <option value="cu">B.A</option>
                                            <option value="pu">B.Sc</option>
                                            <option value="bhu">B.Ed</option>
                                            <option value="au">B.Tech</option>
                                            <option value="hy">B.Pharm</option>
                                            <option value="uu">B.Des</option>
                                        </select>
                                        <i class="ri-arrow-down-s-line dropdown-chevron-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-shell">
                                <div class="widget-header-bar">
                                    <i class="ri-building-4-line"></i>
                                    <h3 class="widget-header-title">Select Location</h3>
                                </div>
                                <div class="widget-body-wrap">
                                    <div class="dropdown-field-wrap">
                                        <div class="dropdown-field-label">
                                            <i class="ri-school-line"></i>
                                            Choose a Location
                                        </div>
                                        <select class="dropdown-select-input">
                                            <option value="" disabled selected>-- Select Location --</option>
                                            <option value="du">Kolkata</option>
                                            <option value="mu">Mumbai</option>
                                            <option value="jnu">Delhi</option>
                                            <option value="cu">Bangalore</option>
                                            <option value="pu">Pune</option>
                                            <option value="bhu">Varanasi</option>
                                            <option value="au">Aligarh</option>
                                            <option value="hy">Hyderabad</option>
                                            <option value="uu">Utkal</option>
                                            <option value="su">Shobhit</option>
                                        </select>
                                        <i class="ri-arrow-down-s-line dropdown-chevron-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="widget-shell">
                                <div class="widget-header-bar">
                                    <i class="ri-book-3-line"></i>
                                    <h3 class="widget-header-title">Filter by Subject</h3>
                                </div>
                                <div class="widget-body-wrap">

                                    <div class="subject-list-group">

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Financial Accounting</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Business Mathematics</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Corporate Law</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Managerial Economics</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Cost Accounting</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Income Tax Law</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Statistics for Business</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Auditing &amp; Assurance</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">Financial Management</span>
                                        </label>

                                        <label class="subject-check-item">
                                            <input type="checkbox" />
                                            <span class="subject-checkbox-box"><i class="ri-check-line"></i></span>
                                            <span class="subject-check-name">E-Commerce &amp; Digital Finance</span>
                                        </label>

                                    </div>

                                    <br />

                                    <button class="filter-apply-btn">
                                        <i class="ri-filter-3-line"></i>
                                        Apply Filters
                                    </button>
                                    <a class="filter-reset-link">
                                        <i class="ri-refresh-line"></i> Reset all filters
                                    </a>

                                </div>
                            </div>
                        </aside>
                    </div>
                </div>




            </div>
        </div>
    </section>
    @include('common.faqs')

    <section class="faq-area-1 position-relative space overflow-hidden">
        <div class="faq-shape1 shape-mockup" data-top="0%" data-left="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-home-1.png') }}" alt="shape">
        </div>
        <div class="faq-shape2 shape-mockup" data-bottom="0%" data-right="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-2-home-1.png') }}" alt="shape">
        </div>
        <div class="faq-shape3 movingX shape-mockup" data-bottom="0%" data-right="2%">
            <img src="{{ url('assets/frontend/img/shape/faq-1-1.png') }}" alt="shape">
        </div>
        <div class="ripple-shape d-none d-xl-block">
            <span class="ripple-1"></span>
            <span class="ripple-2"></span>
            <span class="ripple-3"></span>
            <span class="ripple-4"></span>
            <span class="ripple-5"></span>
        </div>
        <div class="container">
            <div class="row gy-30 gx-30 align-items-center justify-content-center">
                <div class="col-lg-6">
                    <div class="text-center">
                        <span class="sub-title text-anim">FAQ</span>
                        <h2 class="sec-title mb-3 text-anim2">Frequently Ask Questions</h2>
                        <p class="box-text mb-5 wow fadeInUp" data-wow-delay=".3s">We are committed to leaving
                            the world a better place. We pursue new technology, encourage creativity, </p>
                    </div>
                </div>
                <div class="col-xxl-12">
                    <div class="faq-content">
                        <div class="faq-box">
                            <div class="faq-wrap1">
                                <div class="accordion" id="faqAccordion">


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".1s">
                                        <div class="accordion-header" id="collapse-item-1">
                                            <button class="accordion-button " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse-1" aria-expanded="true"
                                                aria-controls="collapse-1">01. How this Stadum works?</button>
                                        </div>
                                        <div id="collapse-1" class="accordion-collapse collapse show"
                                            aria-labelledby="collapse-item-1" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".2s">
                                        <div class="accordion-header" id="collapse-item-2">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false"
                                                aria-controls="collapse-2">02. How can i make
                                                Cancel here?</button>
                                        </div>
                                        <div id="collapse-2" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-2" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".3s">
                                        <div class="accordion-header" id="collapse-item-3">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false"
                                                aria-controls="collapse-3">03. What services do yo
                                                offer?</button>
                                        </div>
                                        <div id="collapse-3" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-3" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".4s">
                                        <div class="accordion-header" id="collapse-item-4">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false"
                                                aria-controls="collapse-4">04. How can consultant
                                                benefits in my business?</button>
                                        </div>
                                        <div id="collapse-4" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-4" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".5s">
                                        <div class="accordion-header" id="collapse-item-5">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false"
                                                aria-controls="collapse-5">05. How to get all
                                                programs?</button>
                                        </div>
                                        <div id="collapse-5" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-5" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".6s">
                                        <div class="accordion-header" id="collapse-item-6">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false"
                                                aria-controls="collapse-6">06. When available
                                                community join?</button>
                                        </div>
                                        <div id="collapse-6" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-6" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">At stadum eductin, we redefine consultancy through a
                                                    dynamic fusion of innovation, expertise, and strategic vision. Our
                                                    dedicated team is committed to delivering tailored solutions that
                                                    transcend traditional consulting boundaries.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection