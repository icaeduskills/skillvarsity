<section class="academic1-area space bg-gray overflow-hidden" id="academics-sec">
    <div class="container">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
            <div class="col-lg-9 col-12">
                <div class="title-area text-center text-lg-start mb-75">
                    <span class="sub-title text-uppercase">Trending Courses</span>
                    <h2 class="sec-title">Popular Courses</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            @foreach(getCourses($contentMain->courses) as $course)
                <div class="col-lg-4 mb-3">
                    <div class="academic-card style2">
                        <div class="academic-img">
                            <img src="{{ asset('/assets/frontend/img/courses/' . $course->slug . '.webp') }}"
                                alt="{{ $course->name }}">
                            <div class="academic-tag">
                                <span><i class="fa-solid fa-tags"></i> Advanced</span>
                            </div>
                        </div>
                        <div class="py-3 px-3">
                            <div class="academic-content">
                                <h3 class="box-title">
                                    <a href="{{ route('course', $course->slug) }}">{{ $course->name }}</a>
                                </h3>
                                <div class="academic-review">
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <span><i class="fa-solid fa-star"></i></span>
                                    <p class="review-text"> ({{ $course->number_of_rating }}) Rating</p>
                                </div>
                                <div class="box-text style2">
                                    {!! strip_tags(substr($course->excerpt, 0, 130)) !!} ...
                                </div>
                            </div>
                            <div class="academic-meta-wrap">
                                <div class="academic-meta">
                                    <a href="#" class="subject">
                                        <i class="fa-solid fa-messages"></i> {{ $course->no_of_module }} Modules</a>
                                    <a href="#" class="duration"><i class="fa-solid fa-clock"></i>
                                        {{ $course->duration }}</a>
                                </div>
                                <a href="#lead-generate-popup" class="th-btn style-border1 th-icon popup-content">Enroll
                                    Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="about-shep-2 movingX shape-mockup d-none d-xxl-block" data-bottom="1%" data-left="1%">
        <img src="{{ url('assets/frontend/img/shape/shape-5.png') }}" alt="shape">
    </div>
</section>