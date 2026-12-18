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
                    <li>1-Year Paid Internship</li>
                    <li>Placement Support</li>
                    <li>Offline Class Mode</li>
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
              <div><b>4 Yrs</b><span>Full degree</span></div>
              <div><b>10+</b><span>Industry tools</span></div>
              <div><b><i class="fa-solid fa-star"></i> 4.8</b><span>Student rating</span></div>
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
                <strong>Foreign Language Training</strong>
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
                    <div class="eyebrow">Course Overview</div>
                    <h2>What You'll Learn in <span>B.Com Accounting and Finance</span></h2>
                </div>
                <p class="answer-box">The B.Com Accounting and Finance programme gives you the knowledge and practical skills needed to build a successful career in accounting, finance, taxation, banking, and auditing. Along with classroom learning, you'll gain hands-on experience with industry-leading accounting software, business analytics tools, and a paid apprenticeship to become job-ready.</p>
                <ul>
                    <li>
                        <h4>Accounting Fundamentals</h4>
                        <p>Learn the core principles of accounting, including financial accounting, cost accounting, accounting standards, and financial reporting. Build a strong foundation for careers in finance and commerce.</p>
                    </li>
                    <li>
                        <h4>Taxation &amp; E-Filing</h4>
                        <p>Understand direct and indirect taxation, GST, Income Tax, TDS, and e-filing processes. Learn how businesses manage tax compliance and prepare statutory returns.</p>
                    </li>
                    <li>
                        <h4>Business Law &amp; Compliance</h4>
                        <p>Study business laws, corporate regulations, auditing, banking practices, and compliance requirements. Learn how companies follow legal and financial regulations.</p>
                    </li>
                    <li>
                        <h4>Finance &amp; Business Analytics</h4>
                        <p>Develop skills in financial management, budgeting, investment analysis, and business reporting. Learn to analyze business data using Power BI and Tableau for better decision-making.</p>
                    </li>
                    <li>
                        <h4>Industry Software Training</h4>
                        <p>Get practical training in TallyPrime, SAP FICO, Zoho Books, Advanced Excel, Power BI, and AI-powered accounting tools. These software skills are highly valued by employers.</p>
                    </li>
                    <li>
                        <h4>Practical Industry Experience</h4>
                        <p>Apply your classroom learning through simulations, live projects, and a paid apprenticeship. Gain real workplace experience before graduation and become confident in handling professional accounting tasks.</p>
                    </li>
                </ul>
            </div>
          </section>

          <section class="quick-facts">
            <div class="container">

                <div class="sec-head">
                    <div class="eyebrow">Quick Facts</div>
                    <h2>Duration, Eligibility and Admission Process</h2>
                    <p>The two things every applicant checks before enquiring, answered on the page.</p>
                </div>

                <div class="qf-duo">

                    <div class="qf-box">
                        <ul>
                            <li>
                                <span>Duration</span>
                                <h4>4 Years | 8 Semesters</h4>
                                <p>Complete the degree course over 8 semesters, including 6 academic semesters and 2 apprenticeship semesters. Gain classroom knowledge first, followed by practical industry experience through a paid apprenticeship.</p>
                            </li>
                        </ul>
                    </div>

                    <div class="qf-box">
                        <ul>
                            <li>
                                <span>Eligibility</span>
                                <h4>Class 12 (10+2) Pass</h4>
                                <p>From any recognised board. Commerce students are preferred. Science and Arts applicants are also considered. Final admission is subject to university guidelines.</p>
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

            </div>
          </section>




          <section class="admission-process">
            <div class="process-wrapper">

                <!-- Center Text -->
                <div class="center">
                    <h2>Admission</h2>
                    <h3>Process</h3>
                </div>

                <!-- Step 1 -->
                <div class="step step1">
                    <span>1</span>
                    <h4>Enquire</h4>
                </div>

                <!-- Step 2 -->
                <div class="step step2">
                    <span>2</span>
                    <h4>Counselling</h4>
                </div>

                <!-- Step 3 -->
                <div class="step step3">
                    <span>3</span>
                    <h4>Documents</h4>
                </div>

                <!-- Step 4 -->
                <div class="step step4">
                    <span>4</span>
                    <h4>Registration</h4>
                </div>

                <!-- Step 5 -->
                <div class="step step5">
                    <span>5</span>
                    <h4>Onboarding</h4>
                </div>
                <!-- Arrow 1 -->
                <div class="arrow arrow1">
                    <svg viewBox="0 0 320 120">
                        <defs>
                            <marker id="arrow1" markerWidth="12" markerHeight="12" refX="10" refY="6" orient="auto">
                                <path d="M0,0 L12,6 L0,12" fill="none" stroke="#d3224d" stroke-width="2"/>
                            </marker>
                        </defs>
                        <path d="M20 100 C90 10 210 10 290 60"
                            fill="none"
                            stroke="#d3224d"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-dasharray="8 8"
                            marker-end="url(#arrow1)"/>
                    </svg>
                </div>
                <!-- Arrow 2 -->
                <div class="arrow arrow2">
                    <svg viewBox="0 0 320 120">
                        <defs>
                            <marker id="arrow2" markerWidth="12" markerHeight="12" refX="10" refY="6" orient="auto">
                                <path d="M0,0 L12,6 L0,12" fill="none" stroke="#d3224d" stroke-width="2"/>
                            </marker>
                        </defs>
                        <path d="M20 100 C90 10 210 10 290 60"
                            fill="none"
                            stroke="#d3224d"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-dasharray="8 8"
                            marker-end="url(#arrow2)"/>
                    </svg>
                </div>
                <!-- Arrow 3 -->
                <div class="arrow arrow3">
                    <svg viewBox="0 0 320 120">
                        <defs>
                            <marker id="arrow3" markerWidth="12" markerHeight="12" refX="10" refY="6" orient="auto">
                                <path d="M0,0 L12,6 L0,12" fill="none" stroke="#d3224d" stroke-width="2"/>
                            </marker>
                        </defs>
                        <path d="M20 100 C90 10 210 10 290 60"
                            fill="none"
                            stroke="#d3224d"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-dasharray="8 8"
                            marker-end="url(#arrow3)"/>
                    </svg>
                </div>
                <!-- Arrow 4 -->
                <div class="arrow arrow4">
                    <svg viewBox="0 0 320 120">
                        <defs>
                            <marker id="arrow4" markerWidth="12" markerHeight="12" refX="10" refY="6" orient="auto">
                                <path d="M0,0 L12,6 L0,12" fill="none" stroke="#d3224d" stroke-width="2"/>
                            </marker>
                        </defs>

                        <path d="M20 100 C90 10 210 10 290 60"
                            fill="none"
                            stroke="#d3224d"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-dasharray="8 8"
                            marker-end="url(#arrow4)"/>
                    </svg>
                </div>
            </div>
        </section>















          <div class="peogram-area mt-5">
            <!-- <h2 class="sec-title text-anim2">Summary</h2>
            {!! $contentMain->summary !!} -->

            <div class="syllabus-wrapper">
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
            </div>




            <!-- <h3 class="text-title fs-3 mt-5">Courses Descriptions</h3>
            {!! $contentMain->description!!} -->

          </div>




          <section class="section-courses-university">
            <div class="university-bar">
              <ul>
                <li>
                  <img src="https://placehold.co/600x400" alt="">
                  <h4>Lorem ipsum dolor sit amet</h4>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique amet culpa aliquid necessitatibus modi explicabo.</p>
                  <a href="#">Download brochure</a>
                </li>
                <li>
                  <img src="https://placehold.co/600x400" alt="">
                  <h4>Lorem ipsum dolor sit amet</h4>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique amet culpa aliquid necessitatibus modi explicabo.</p>
                  <a href="#">Download brochure</a>
                </li>
                <li>
                  <img src="https://placehold.co/600x400" alt="">
                  <h4>Lorem ipsum dolor sit amet</h4>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique amet culpa aliquid necessitatibus modi explicabo.</p>
                  <a href="#">Download brochure</a>
                </li>
                <li>
                  <img src="https://placehold.co/600x400" alt="">
                  <h4>Lorem ipsum dolor sit amet</h4>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique amet culpa aliquid necessitatibus modi explicabo.</p>
                  <a href="#">Download brochure</a>
                </li>
              </ul>
            </div>
          </section>




          <section class="funnel">
            <div class="container">
                <div class="sec-head">
                    <div class="eyebrow">Your Path</div>
                    <h2>Your Career Journey, Step by Step</h2>
                    <p>From your first semester to your first offer letter, here is how the four years move you forward.</p>
                </div>
                <div class="funnel-track">
                    <ul>
                        <li>
                            <span>Semester 1 – 2</span>
                            <h4>Build the Base</h4>
                            <p>Learn accounting, taxation, and financial basics while developing practical skills in TallyPrime and Advanced Excel.</p>
                        </li>
                        <li>
                            <span>Semester 3 – 4</span>
                            <h4>Master Industry Tools</h4>
                            <p>Gain hands-on experience with SAP FICO, Zoho Books, Power BI, Tableau, auditing, and accounting standards.</p>
                        </li>
                        <li>
                            <span>Semester 5 – 6</span>
                            <h4>Paid Internship</h4>
                            <p>Work in a real business environment, apply your skills, and gain valuable industry experience with a paid internship.</p>
                        </li>
                        <li>
                            <span>Semester 7 – 8</span>
                            <h4>Advanced Learning</h4>
                            <p>Study advanced finance concepts, business strategy, and research while completing your final project.</p>
                        </li>
                        <li>
                            <span>After Graduation</span>
                            <h4>Become Job-Ready</h4>
                            <p>Graduate with a B.Com degree, industry certifications, and practical experience to start your career with confidence.</p>
                        </li>
                    </ul>
                </div>
                <div class="funnel-btn">
                    <a href="#apply" class="btn">
                        Start Your Journey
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
                <div class="eyebrow">Where You Can Work</div>
                <h2>Career Options After the Degree</h2>
                <p>How the roles typically progress, from your first accounts job to controllership.</p>
            </div>

            <div class="tier-grid">
                <div class="tier">
                    <h3>Entry Level</h3>
                    <h4>Your First Accounts Role</h4>
                    <ol>
                        <li>Accounts Executive</li>
                        <li>Payroll Executive</li>
                        <li>Billing Specialist</li>
                        <li>GST Filing Executive</li>
                        <li>Accounts Receivable / Payable Executive</li>
                    </ol>
                </div>
                <div class="tier">
                    <h3>Mid Level</h3>
                    <h4>With a Few Years Behind You</h4>
                    <ol>
                        <li>Tax Consultant</li>
                        <li>Cost Accountant</li>
                        <li>Internal Auditor</li>
                        <li>Compliance Officer</li>
                        <li>Financial Data Analyst</li>
                    </ol>
                </div>
                <div class="tier">
                    <h3>Senior Level</h3>
                    <h4>Where the Track Leads</h4>
                    <ol>
                        <li>Finance Controller</li>
                        <li>Head of Taxation</li>
                        <li>Audit Manager</li>
                        <li>Risk &amp; Compliance Manager</li>
                        <li>SAP FICO Lead Consultant</li>
                        <li>Fintech Operations Analyst</li>
                        <li>Accounts Automation Specialist</li>
                        <li>Chief Accountant</li>
                    </ol>
                </div>
            </div>
          </section>



          <section class="section-salary-insights">
            <div class="container">
              <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="sec-head">
                      <h2>Salary Insights for <span>Accounting and Finance</span> Graduates in India</h2>
                    </div>
                </div>
              </div>
              <div class="row justify-content-center">
                <div class="col-lg-12">
                  <img src="https://placehold.co/900x500" alt="" class="img-fluid">
                </div>
                <div class="col-lg-12">
                  <div class="salary-insights-bar">
                    <ul>
                      <li>Entry-level roles such as Accounts Executive, Finance Executive and Junior Accountant typically start at 2.5 4 LPA.</li>
                      <li>With 2 to 5 years of experience the range moves to 4 7 LPA, depending on skills, employer and city.</li>
                      <li>Working command of GST, TallyPrime, SAP and Advanced Excel is what separates the top of a band from the bottom of it.</li>
                      <li>MNCs, CA firms and BFSI employers generally pay above the market average for the same title.</li>
                    </ul>
                    <p class="sal-cite">Source: industry salary trends compiled from published accounting and finance hiring benchmarks for India.</p>
                  </div>
                </div>
              </div>
            </div>
          </section>


          <section class="section-apprenticeship">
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
          </section>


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