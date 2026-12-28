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

<!-- ================= BLOCK C: VISIBLE FAQ SECTION ================= -->
<section class="faq-area-1 position-relative space overflow-hidden" aria-labelledby="faq-page-title">
    <div class="faq-shape1 shape-mockup" data-top="0%" data-left="0%">
        <img src="https://www.skillvarsity.in/assets/frontend/img/shape/feature-shep-home-1.png" alt="">
    </div>
    <div class="faq-shape2 shape-mockup" data-bottom="0%" data-right="0%">
        <img src="https://www.skillvarsity.in/assets/frontend/img/shape/feature-shep-2-home-1.png" alt="">
    </div>
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="title-area text-center">
                    <span class="sub-title">FAQ</span>
                    <h2 class="sec-title" id="faq-page-title">SkillVarsity Frequently Asked Questions</h2>
                    <p class="box-text">Clear answers about SkillVarsity's industry-integrated, skill-based degree programmes, backed by ICA Edu Skills. Learn how our degrees work, what the paid internship and practical training involve, who awards the degree, and how placement assistance is offered.</p>
                </div>
            </div>
        </div>

        <!-- Category quick navigation -->
        <nav class="faq-category-nav mb-5" aria-label="FAQ categories">
            <div class="btn-group">
                <a href="#faq-cat-about" class="th-btn btn-sm style-border1">About SkillVarsity &amp; Skill-Based Degrees</a>
                            <a href="#faq-cat-recognition" class="th-btn btn-sm style-border1">Degree Recognition, University &amp; Higher Studies</a>
                            <a href="#faq-cat-choosing" class="th-btn btn-sm style-border1">Choosing the Right Course After Class 12</a>
                            <a href="#faq-cat-eligibility" class="th-btn btn-sm style-border1">Eligibility &amp; Admission</a>
                            <a href="#faq-cat-structure" class="th-btn btn-sm style-border1">Programme Structure &amp; Learning Model</a>
                            <a href="#faq-cat-simulation" class="th-btn btn-sm style-border1">Simulation Software &amp; Industry Tools</a>
                            <a href="#faq-cat-internship" class="th-btn btn-sm style-border1">Paid Internship</a>
                            <a href="#faq-cat-placements" class="th-btn btn-sm style-border1">Placements, Jobs &amp; Career Support</a>
                            <a href="#faq-cat-fees" class="th-btn btn-sm style-border1">Fees, Scholarships &amp; ROI</a>
                            <a href="#faq-cat-programme-specific" class="th-btn btn-sm style-border1">Programme-Specific FAQs</a>
                            <a href="#faq-cat-comparisons" class="th-btn btn-sm style-border1">BBA vs B.Com &amp; Course Comparisons</a>
                            <a href="#faq-cat-flexibility" class="th-btn btn-sm style-border1">Online, Classroom &amp; Learning Flexibility</a>
                            <a href="#faq-cat-concerns" class="th-btn btn-sm style-border1">Student &amp; Parent Concerns</a>
            </div>
        </nav>

        <!-- FAQ categories -->
        <div class="row">
            <div class="col-12">
                <div class="faq-category-block mb-5" id="faq-cat-about">
                                    <h2 class="h4 text-title mb-4">About SkillVarsity &amp; Skill-Based Degrees</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-about">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-0">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-0" aria-expanded="true" aria-controls="faq-collapse-0">What is SkillVarsity, and is it a university or a platform?</button>
                                                </h3>
                                                <div id="faq-collapse-0" class="accordion-collapse collapse show" aria-labelledby="faq-head-0" data-bs-parent="#faqAccordion-about">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">SkillVarsity is an industry-integrated education platform, backed by ICA Edu Skills, delivering university degrees combined with hands-on skill training. It is not a university itself; partner universities award the actual degree.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-1">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-1" aria-expanded="false" aria-controls="faq-collapse-1">What is a skill-based (industry-integrated) degree?</button>
                                                </h3>
                                                <div id="faq-collapse-1" class="accordion-collapse collapse" aria-labelledby="faq-head-1" data-bs-parent="#faqAccordion-about">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">A skill-based, industry-integrated degree combines a recognised academic degree with practical training on real industry tools, live projects, and workplace exposure, so learning maps directly to actual job requirements.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-2">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-2" aria-expanded="false" aria-controls="faq-collapse-2">How is it different from a traditional BBA, B.Com or B.Sc?</button>
                                                </h3>
                                                <div id="faq-collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-head-2" data-bs-parent="#faqAccordion-about">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Traditional degrees are largely theory-led with limited software use. SkillVarsity programmes centre on practical training, industry tools, and a paid internship, so you graduate with applied skills alongside the academic degree.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-3">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-3" aria-expanded="false" aria-controls="faq-collapse-3">Why choose a skill-based degree over a traditional degree?</button>
                                                </h3>
                                                <div id="faq-collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-head-3" data-bs-parent="#faqAccordion-about">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">A traditional degree proves you studied a subject; a skill-based degree adds tool proficiency, project experience, and internship exposure, helping you enter the workforce with demonstrable, job-relevant capability.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-4">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-4" aria-expanded="false" aria-controls="faq-collapse-4">What problem does SkillVarsity solve for students after Class 12?</button>
                                                </h3>
                                                <div id="faq-collapse-4" class="accordion-collapse collapse" aria-labelledby="faq-head-4" data-bs-parent="#faqAccordion-about">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Many graduates hold degrees but lack the practical skills employers want. SkillVarsity closes that gap by embedding software training, live projects, and a paid internship inside the degree itself.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-recognition">
                                    <h2 class="h4 text-title mb-4">Degree Recognition, University &amp; Higher Studies</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-recognition">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-5">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-5" aria-expanded="true" aria-controls="faq-collapse-5">Is a SkillVarsity degree recognised and UGC-recognised?</button>
                                                </h3>
                                                <div id="faq-collapse-5" class="accordion-collapse collapse show" aria-labelledby="faq-head-5" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Your degree is awarded by SkillVarsity&#x27;s partner university and carries that university&#x27;s recognition. The specific recognition status is stated on each programme page.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-6">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-6" aria-expanded="false" aria-controls="faq-collapse-6">Which university awards the degree, and does its name appear on the certificate?</button>
                                                </h3>
                                                <div id="faq-collapse-6" class="accordion-collapse collapse" aria-labelledby="faq-head-6" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">The partner university awards your degree, and its name appears on the final degree certificate. SkillVarsity provides the integrated skill training; the specific partner university per programme issues the credential.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-7">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-7" aria-expanded="false" aria-controls="faq-collapse-7">Can I pursue higher studies (MBA, M.Com, CA, CMA, CS) afterwards?</button>
                                                </h3>
                                                <div id="faq-collapse-7" class="accordion-collapse collapse" aria-labelledby="faq-head-7" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Because a recognised university awards the degree, you remain eligible for MBA, M.Com, and professional courses like CA, CMA, or CS, subject to each body&#x27;s own entry requirements.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-8">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-8" aria-expanded="false" aria-controls="faq-collapse-8">Is the degree valid for government jobs and competitive exams?</button>
                                                </h3>
                                                <div id="faq-collapse-8" class="accordion-collapse collapse" aria-labelledby="faq-head-8" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. A degree from a recognised partner university is generally accepted for government jobs and competitive examinations. Always verify specific eligibility against each recruiter&#x27;s or examination authority&#x27;s official notification.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-9">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-9" aria-expanded="false" aria-controls="faq-collapse-9">Who conducts examinations, and who provides practical training?</button>
                                                </h3>
                                                <div id="faq-collapse-9" class="accordion-collapse collapse" aria-labelledby="faq-head-9" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">The partner university conducts academic examinations and issues the degree. SkillVarsity delivers the practical training, simulation-based tool learning, and paid-internship components that run alongside the university&#x27;s academic curriculum.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-10">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-10" aria-expanded="false" aria-controls="faq-collapse-10">How can I verify the partner university&#x27;s recognition?</button>
                                                </h3>
                                                <div id="faq-collapse-10" class="accordion-collapse collapse" aria-labelledby="faq-head-10" data-bs-parent="#faqAccordion-recognition">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Check the university&#x27;s recognition on the UGC or relevant statutory regulator&#x27;s official website using the university name shown on your programme page. Our counsellors can also share verification links.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-choosing">
                                    <h2 class="h4 text-title mb-4">Choosing the Right Course After Class 12</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-choosing">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-11">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-11" aria-expanded="true" aria-controls="faq-collapse-11">What can I do after Class 12 for a job-oriented career?</button>
                                                </h3>
                                                <div id="faq-collapse-11" class="accordion-collapse collapse show" aria-labelledby="faq-head-11" data-bs-parent="#faqAccordion-choosing">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Choose a degree that pairs academics with practical skills, software training, and real work exposure. SkillVarsity&#x27;s industry-integrated BBA, B.Com, and B.Sc programmes are built specifically for job-oriented outcomes.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-12">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-12" aria-expanded="false" aria-controls="faq-collapse-12">Which skill-based degree should I choose, and how do I decide?</button>
                                                </h3>
                                                <div id="faq-collapse-12" class="accordion-collapse collapse" aria-labelledby="faq-head-12" data-bs-parent="#faqAccordion-choosing">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Match the degree to your interest and strengths: commerce and numbers point to B.Com; management and business to BBA; data and logic to B.Sc Data Science. Counselling helps confirm fit.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-13">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-13" aria-expanded="false" aria-controls="faq-collapse-13">BBA vs B.Com vs B.Sc Data Science: which suits me?</button>
                                                </h3>
                                                <div id="faq-collapse-13" class="accordion-collapse collapse" aria-labelledby="faq-head-13" data-bs-parent="#faqAccordion-choosing">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">B.Com suits accounting and finance careers; BBA suits management, marketing, and business roles; B.Sc Data Science suits analytical, technology-focused careers. Your aptitude and career goal should drive the choice.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-14">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-14" aria-expanded="false" aria-controls="faq-collapse-14">Is a skill-based degree suitable if I&#x27;m unsure about my career?</button>
                                                </h3>
                                                <div id="faq-collapse-14" class="accordion-collapse collapse" aria-labelledby="faq-head-14" data-bs-parent="#faqAccordion-choosing">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Broad-based practical training, exposure to several industry tools, and a real workplace internship help you discover your strengths and clarify direction while still earning a recognised university degree.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-eligibility">
                                    <h2 class="h4 text-title mb-4">Eligibility &amp; Admission</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-eligibility">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-15">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-15" aria-expanded="true" aria-controls="faq-collapse-15">Who can apply, and can Commerce, Science and Arts students join after Class 12?</button>
                                                </h3>
                                                <div id="faq-collapse-15" class="accordion-collapse collapse show" aria-labelledby="faq-head-15" data-bs-parent="#faqAccordion-eligibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Anyone who has completed Class 12 from a recognised board can apply. Students from Commerce, Science, and Arts streams are all eligible, though some programmes may prefer specific subjects.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-16">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-16" aria-expanded="false" aria-controls="faq-collapse-16">What are the eligibility criteria: percentage, Mathematics, entrance exam, age?</button>
                                                </h3>
                                                <div id="faq-collapse-16" class="accordion-collapse collapse" aria-labelledby="faq-head-16" data-bs-parent="#faqAccordion-eligibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">You need a Class 12 pass from a recognised board. Minimum percentage, Mathematics requirement, and any entrance step vary by programme. There is generally no upper age limit.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-17">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-17" aria-expanded="false" aria-controls="faq-collapse-17">Can I apply before results, or mid-year, and how do I apply?</button>
                                                </h3>
                                                <div id="faq-collapse-17" class="accordion-collapse collapse" aria-labelledby="faq-head-17" data-bs-parent="#faqAccordion-eligibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">You can usually apply while awaiting results, with admission confirmed on passing. Apply via the SkillVarsity website form or a counsellor. Mid-year entry depends on the academic calendar.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-18">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-18" aria-expanded="false" aria-controls="faq-collapse-18">What documents are required, and when do admissions open and close?</button>
                                                </h3>
                                                <div id="faq-collapse-18" class="accordion-collapse collapse" aria-labelledby="faq-head-18" data-bs-parent="#faqAccordion-eligibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Typically Class 10 and 12 marksheets, a photo ID, and passport photographs are needed. Admission windows follow the academic session, so apply early as seats are limited.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-19">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-19" aria-expanded="false" aria-controls="faq-collapse-19">Is counselling available before I choose a programme?</button>
                                                </h3>
                                                <div id="faq-collapse-19" class="accordion-collapse collapse" aria-labelledby="faq-head-19" data-bs-parent="#faqAccordion-eligibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Free counselling is available before admission to help you compare programmes, understand fees and outcomes, and select the course that matches your goals. Request it through the website.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-structure">
                                    <h2 class="h4 text-title mb-4">Programme Structure &amp; Learning Model</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-structure">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-20">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-20" aria-expanded="true" aria-controls="faq-collapse-20">How long are the programmes, and why the 3+1 / four-year structure?</button>
                                                </h3>
                                                <div id="faq-collapse-20" class="accordion-collapse collapse show" aria-labelledby="faq-head-20" data-bs-parent="#faqAccordion-structure">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Programmes typically run four years as a 3+1 model: academics with integrated skill training, followed by a one-year paid internship, so you gain workplace experience before graduating.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-21">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-21" aria-expanded="false" aria-controls="faq-collapse-21">How much is practical versus theory, and what does &quot;90% practical&quot; mean?</button>
                                                </h3>
                                                <div id="faq-collapse-21" class="accordion-collapse collapse" aria-labelledby="faq-head-21" data-bs-parent="#faqAccordion-structure">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Programmes are designed to be strongly practice-led, up to 90% practical for applicable programmes. It means most learning happens through software, simulations, and projects rather than only lectures and textbooks.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-22">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-22" aria-expanded="false" aria-controls="faq-collapse-22">How is practical training conducted, and how does it differ from normal college projects?</button>
                                                </h3>
                                                <div id="faq-collapse-22" class="accordion-collapse collapse" aria-labelledby="faq-head-22" data-bs-parent="#faqAccordion-structure">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Training uses industry software, simulation tools, live case studies, and capstone projects guided by trainers. Unlike occasional college labs, practical work is continuous and central to the entire programme.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-23">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-23" aria-expanded="false" aria-controls="faq-collapse-23">How does practical training make students job-ready?</button>
                                                </h3>
                                                <div id="faq-collapse-23" class="accordion-collapse collapse" aria-labelledby="faq-head-23" data-bs-parent="#faqAccordion-structure">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Working repeatedly on the actual tools and scenarios employers use builds confidence and portfolio evidence, so you can perform real tasks from day one instead of learning them after joining.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-24">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-24" aria-expanded="false" aria-controls="faq-collapse-24">How are students evaluated, and is attendance mandatory?</button>
                                                </h3>
                                                <div id="faq-collapse-24" class="accordion-collapse collapse" aria-labelledby="faq-head-24" data-bs-parent="#faqAccordion-structure">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Evaluation combines university examinations with practical assessments, project work, and internship performance. Attendance requirements follow the partner university&#x27;s and the programme&#x27;s norms.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-simulation">
                                    <h2 class="h4 text-title mb-4">Simulation Software &amp; Industry Tools</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-simulation">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-25">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-25" aria-expanded="true" aria-controls="faq-collapse-25">What is simulation software learning, and how is it more than demos?</button>
                                                </h3>
                                                <div id="faq-collapse-25" class="accordion-collapse collapse show" aria-labelledby="faq-head-25" data-bs-parent="#faqAccordion-simulation">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Simulation learning lets you actively perform real tasks in software-based environments, rather than watching demonstrations. You practise workflows repeatedly, make and correct mistakes safely, and build genuine hands-on competence.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-26">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-26" aria-expanded="false" aria-controls="faq-collapse-26">Why does SkillVarsity use simulation software?</button>
                                                </h3>
                                                <div id="faq-collapse-26" class="accordion-collapse collapse" aria-labelledby="faq-head-26" data-bs-parent="#faqAccordion-simulation">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Employers hire people who can use the tools, not just describe them. Simulation practice turns classroom knowledge into applied skill, making graduates productive faster in real finance, marketing, and data roles.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-27">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-27" aria-expanded="false" aria-controls="faq-collapse-27">Which tools will I learn (Tally, SAP FICO, Zoho Books, Excel, Power BI, GST)?</button>
                                                </h3>
                                                <div id="faq-collapse-27" class="accordion-collapse collapse" aria-labelledby="faq-head-27" data-bs-parent="#faqAccordion-simulation">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Depending on your programme, tools may include TallyPrime, SAP FICO, Zoho Books, Advanced Excel, Power BI, and GST and direct-tax simulations.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-28">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-28" aria-expanded="false" aria-controls="faq-collapse-28">Do I need prior coding knowledge, and is training included in the fee?</button>
                                                </h3>
                                                <div id="faq-collapse-28" class="accordion-collapse collapse" aria-labelledby="faq-head-28" data-bs-parent="#faqAccordion-simulation">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">No prior coding or advanced computer knowledge is required; training starts from fundamentals. Simulation and software training is included within the programme fee.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-29">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-29" aria-expanded="false" aria-controls="faq-collapse-29">Are these tools relevant across finance, marketing and data science careers?</button>
                                                </h3>
                                                <div id="faq-collapse-29" class="accordion-collapse collapse" aria-labelledby="faq-head-29" data-bs-parent="#faqAccordion-simulation">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Tools like Excel, Power BI, Tally, and GST simulations apply across accounting, finance, and analytics, while marketing and data programmes add role-specific platforms relevant to those career paths.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-internship">
                                    <h2 class="h4 text-title mb-4">Paid Internship</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-internship">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-30">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-30" aria-expanded="true" aria-controls="faq-collapse-30">What is the SkillVarsity paid internship, and is it really paid?</button>
                                                </h3>
                                                <div id="faq-collapse-30" class="accordion-collapse collapse show" aria-labelledby="faq-head-30" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">It is a structured internship built into the programme where you do real work at an organisation and receive a stipend. Yes, it is a genuinely paid internship, not unpaid shadowing.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-31">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-31" aria-expanded="false" aria-controls="faq-collapse-31">Is the internship part of the degree, when does it start, and how long is it?</button>
                                                </h3>
                                                <div id="faq-collapse-31" class="accordion-collapse collapse" aria-labelledby="faq-head-31" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">The internship is an integrated part of the programme, typically in the final year and running up to one year, with exact timing and duration confirmed per programme. It complements your academic study.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-32">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-32" aria-expanded="false" aria-controls="faq-collapse-32">What stipend can I expect, and does it vary by company or role?</button>
                                                </h3>
                                                <div id="faq-collapse-32" class="accordion-collapse collapse" aria-labelledby="faq-head-32" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">A monthly stipend is paid during the internship. The exact amount varies by company, role, and location. We do not promise a fixed figure across all placements.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-33">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-33" aria-expanded="false" aria-controls="faq-collapse-33">What work will I do, and will I get real experience and a certificate?</button>
                                                </h3>
                                                <div id="faq-collapse-33" class="accordion-collapse collapse" aria-labelledby="faq-head-33" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">You will do real, role-relevant work under supervision, gaining genuine industry experience. On completion you receive an internship certificate and experience documentation that strengthens your resume and placement profile.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-34">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-34" aria-expanded="false" aria-controls="faq-collapse-34">Can the internship lead to a full-time job or PPO?</button>
                                                </h3>
                                                <div id="faq-collapse-34" class="accordion-collapse collapse" aria-labelledby="faq-head-34" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">It can. Strong internship performance sometimes leads to a pre-placement offer or full-time role, though this depends on the company&#x27;s requirements and your performance. It is not automatically guaranteed.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-35">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-35" aria-expanded="false" aria-controls="faq-collapse-35">Do I pay extra for the internship, and will it affect my studies?</button>
                                                </h3>
                                                <div id="faq-collapse-35" class="accordion-collapse collapse" aria-labelledby="faq-head-35" data-bs-parent="#faqAccordion-internship">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">There is no separate fee for the internship; it is part of the programme. It is scheduled to work alongside your academics and examinations rather than disrupt them.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-placements">
                                    <h2 class="h4 text-title mb-4">Placements, Jobs &amp; Career Support</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-placements">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-36">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-36" aria-expanded="true" aria-controls="faq-collapse-36">Does SkillVarsity provide placement assistance, and what are the conditions?</button>
                                                </h3>
                                                <div id="faq-collapse-36" class="accordion-collapse collapse show" aria-labelledby="faq-head-36" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. SkillVarsity provides placement assistance subject to eligibility, including meeting attendance, academic, internship, and training benchmarks. Assistance means preparation and interview opportunities, based on your performance and readiness.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-37">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-37" aria-expanded="false" aria-controls="faq-collapse-37">Does SkillVarsity guarantee a job after graduation?</button>
                                                </h3>
                                                <div id="faq-collapse-37" class="accordion-collapse collapse" aria-labelledby="faq-head-37" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">SkillVarsity does not promise a guaranteed job. It provides structured placement assistance subject to eligibility, connecting eligible students with recruiters and interview opportunities. Final selection always rests with the hiring employer.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-38">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-38" aria-expanded="false" aria-controls="faq-collapse-38">What job roles can I target after a SkillVarsity degree?</button>
                                                </h3>
                                                <div id="faq-collapse-38" class="accordion-collapse collapse" aria-labelledby="faq-head-38" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Roles depend on your programme, for example accounting, taxation, finance, business development, digital marketing, or data analytics positions. Your degree, tools training, and internship together shape the roles you can pursue.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-39">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-39" aria-expanded="false" aria-controls="faq-collapse-39">Does internship experience improve my placement chances?</button>
                                                </h3>
                                                <div id="faq-collapse-39" class="accordion-collapse collapse" aria-labelledby="faq-head-39" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. Documented real work experience and an internship certificate make freshers more competitive, because recruiters value candidates who have already handled genuine industry tasks, software, and workplace responsibilities.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-40">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-40" aria-expanded="false" aria-controls="faq-collapse-40">What career-support services are offered?</button>
                                                </h3>
                                                <div id="faq-collapse-40" class="accordion-collapse collapse" aria-labelledby="faq-head-40" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Support typically includes interview preparation, mock interviews, aptitude training, resume and LinkedIn profile building, and one-to-one career counselling, helping eligible students present themselves effectively to potential employers during placement.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-41">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-41" aria-expanded="false" aria-controls="faq-collapse-41">Is placement assistance available across India, and is there an alumni network?</button>
                                                </h3>
                                                <div id="faq-collapse-41" class="accordion-collapse collapse" aria-labelledby="faq-head-41" data-bs-parent="#faqAccordion-placements">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Placement assistance is provided through SkillVarsity&#x27;s and ICA Edu Skills&#x27; recruiter network, which spans multiple locations. An alumni community also supports networking and referrals.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-fees">
                                    <h2 class="h4 text-title mb-4">Fees, Scholarships &amp; ROI</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-fees">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-42">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-42" aria-expanded="true" aria-controls="faq-collapse-42">How much does the degree cost, and what is included in the fee?</button>
                                                </h3>
                                                <div id="faq-collapse-42" class="accordion-collapse collapse show" aria-labelledby="faq-head-42" data-bs-parent="#faqAccordion-fees">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">The fee varies by programme and partner university. It typically covers academics, practical and simulation training, and the internship component. Confirm inclusions on your programme page.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-43">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-43" aria-expanded="false" aria-controls="faq-collapse-43">Are there hidden charges, and are EMI or instalment options available?</button>
                                                </h3>
                                                <div id="faq-collapse-43" class="accordion-collapse collapse" aria-labelledby="faq-head-43" data-bs-parent="#faqAccordion-fees">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Fees are shared transparently before admission; any university examination or certification costs are stated clearly. Instalment or EMI options are commonly available. You can confirm current plans with a counsellor.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-44">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-44" aria-expanded="false" aria-controls="faq-collapse-44">Are scholarships, financial aid, or education-loan support available?</button>
                                                </h3>
                                                <div id="faq-collapse-44" class="accordion-collapse collapse" aria-labelledby="faq-head-44" data-bs-parent="#faqAccordion-fees">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Scholarship, financial-aid, and education-loan support may be available depending on eligibility and current offers. A counsellor can guide you through the available options.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-45">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-45" aria-expanded="false" aria-controls="faq-collapse-45">What is the refund policy if I discontinue the programme?</button>
                                                </h3>
                                                <div id="faq-collapse-45" class="accordion-collapse collapse" aria-labelledby="faq-head-45" data-bs-parent="#faqAccordion-fees">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Refunds follow the published refund policy and the partner university&#x27;s rules, which depend on timing and stage of withdrawal as per the refund policy of the partner university. Review these terms carefully before enrolling.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-46">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-46" aria-expanded="false" aria-controls="faq-collapse-46">Is it worth the investment, and can the internship stipend offset the cost?</button>
                                                </h3>
                                                <div id="faq-collapse-46" class="accordion-collapse collapse" aria-labelledby="faq-head-46" data-bs-parent="#faqAccordion-fees">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Value comes from the degree, applied skills, and real work experience together. The paid internship stipend can partially offset overall cost, though it does not necessarily cover the full fee.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-programme-specific">
                                    <h2 class="h4 text-title mb-4">Programme-Specific FAQs</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-programme-specific">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-47">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-47" aria-expanded="true" aria-controls="faq-collapse-47">B.Com: What will I learn in Finance &amp; Accounts / Finance &amp; Taxation, and which software?</button>
                                                </h3>
                                                <div id="faq-collapse-47" class="accordion-collapse collapse show" aria-labelledby="faq-head-47" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">You study accounting, finance, and taxation with hands-on training in tools such as TallyPrime, Advanced Excel, Zoho Books, and GST and direct-tax simulations.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-48">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-48" aria-expanded="false" aria-controls="faq-collapse-48">B.Com: What careers follow, and can I pursue CA, CMA or CS?</button>
                                                </h3>
                                                <div id="faq-collapse-48" class="accordion-collapse collapse" aria-labelledby="faq-head-48" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Roles include accountant, tax assistant, finance executive, and audit support. You can also pursue CA, CMA, or CS after or alongside B.Com, subject to those bodies&#x27; registration and examination rules.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-49">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-49" aria-expanded="false" aria-controls="faq-collapse-49">BBA: What are Finance &amp; Accounting and Finance &amp; Marketing, and what careers follow?</button>
                                                </h3>
                                                <div id="faq-collapse-49" class="accordion-collapse collapse" aria-labelledby="faq-head-49" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">These BBA specialisations combine management fundamentals with finance, accounting, or marketing skills. Careers include business development, finance executive, marketing coordinator, and management-trainee roles, often as a foundation before an MBA.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-50">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-50" aria-expanded="false" aria-controls="faq-collapse-50">BBA Digital Marketing: What is it, which tools, and what careers or freelancing follow?</button>
                                                </h3>
                                                <div id="faq-collapse-50" class="accordion-collapse collapse" aria-labelledby="faq-head-50" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">It blends management with practical digital marketing: SEO, social media, ads, and analytics tools. Careers include digital marketing executive, SEO or social media specialist, and freelancing or running your own agency.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-51">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-51" aria-expanded="false" aria-controls="faq-collapse-51">BBA FinTech &amp; AI: What is it, will I learn AI/automation, and what jobs follow?</button>
                                                </h3>
                                                <div id="faq-collapse-51" class="accordion-collapse collapse" aria-labelledby="faq-head-51" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">It combines business and finance with financial technology, AI, and automation concepts. Yes, you learn relevant AI and automation tools. Roles include fintech analyst, operations, and technology-enabled finance positions.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-52">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-52" aria-expanded="false" aria-controls="faq-collapse-52">B.Sc (H) Data Science: Do I need Maths, can Commerce/Arts apply, and what tools and careers?</button>
                                                </h3>
                                                <div id="faq-collapse-52" class="accordion-collapse collapse" aria-labelledby="faq-head-52" data-bs-parent="#faqAccordion-programme-specific">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">It teaches data analysis, statistics, and programming. Mathematics aptitude helps and specific requirements vary. Tools will include Python, SQL, Excel, and Power BI. Careers include data analyst and related roles.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-comparisons">
                                    <h2 class="h4 text-title mb-4">BBA vs B.Com &amp; Course Comparisons</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-comparisons">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-53">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-53" aria-expanded="true" aria-controls="faq-collapse-53">BBA vs B.Com: which is better after Class 12 for jobs and careers?</button>
                                                </h3>
                                                <div id="faq-collapse-53" class="accordion-collapse collapse show" aria-labelledby="faq-head-53" data-bs-parent="#faqAccordion-comparisons">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Neither is universally better; they suit different goals. B.Com leans toward accounting and finance roles, BBA toward management and business roles. At SkillVarsity, both add practical skills and internship experience.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-54">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-54" aria-expanded="false" aria-controls="faq-collapse-54">BBA vs B.Com: which for finance/accounting, and which if I want an MBA?</button>
                                                </h3>
                                                <div id="faq-collapse-54" class="accordion-collapse collapse" aria-labelledby="faq-head-54" data-bs-parent="#faqAccordion-comparisons">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">For core accounting and taxation, B.Com is a natural fit. For a management path leading into an MBA, BBA builds directly relevant foundations. Both keep MBA and higher-study options open.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-55">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-55" aria-expanded="false" aria-controls="faq-collapse-55">BBA vs B.Com: which is more practical and better if I want to start working?</button>
                                                </h3>
                                                <div id="faq-collapse-55" class="accordion-collapse collapse" aria-labelledby="faq-head-55" data-bs-parent="#faqAccordion-comparisons">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">At SkillVarsity both are practice-led with software training and a paid internship, so either prepares you to start working. Choose by career interest rather than by which is &quot;more practical.&quot;</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-56">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-56" aria-expanded="false" aria-controls="faq-collapse-56">Is a skill-based degree better than a traditional degree plus separate short-term courses?</button>
                                                </h3>
                                                <div id="faq-collapse-56" class="accordion-collapse collapse" aria-labelledby="faq-head-56" data-bs-parent="#faqAccordion-comparisons">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">An integrated degree combines academics, tools, and internship in one structured programme, avoiding the cost, coordination, and timing gaps of stitching a traditional degree together with separate short courses.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-flexibility">
                                    <h2 class="h4 text-title mb-4">Online, Classroom &amp; Learning Flexibility</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-flexibility">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-57">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-57" aria-expanded="true" aria-controls="faq-collapse-57">Are programmes available online, and how does online differ from classroom?</button>
                                                </h3>
                                                <div id="faq-collapse-57" class="accordion-collapse collapse show" aria-labelledby="faq-head-57" data-bs-parent="#faqAccordion-flexibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Availability depends on the programme and partner university. Classroom offers in-person training and facilities; online offers flexibility. Both aim to include practical and skill components suited to their format.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-58">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-58" aria-expanded="false" aria-controls="faq-collapse-58">Do online students also get practical training and the paid internship?</button>
                                                </h3>
                                                <div id="faq-collapse-58" class="accordion-collapse collapse" aria-labelledby="faq-head-58" data-bs-parent="#faqAccordion-flexibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Where an online mode is offered, practical training is delivered digitally, and internship inclusion depends on the specific programme. Verify the exact practical and internship details before enrolling online.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-59">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-59" aria-expanded="false" aria-controls="faq-collapse-59">Are classes online, offline or hybrid, and can I manage other commitments?</button>
                                                </h3>
                                                <div id="faq-collapse-59" class="accordion-collapse collapse" aria-labelledby="faq-head-59" data-bs-parent="#faqAccordion-flexibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Delivery may be classroom, online, or hybrid depending on the programme. Online and hybrid formats offer more flexibility to balance other commitments, while classroom formats follow fixed schedules.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-60">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-60" aria-expanded="false" aria-controls="faq-collapse-60">Is attendance mandatory for online programmes?</button>
                                                </h3>
                                                <div id="faq-collapse-60" class="accordion-collapse collapse" aria-labelledby="faq-head-60" data-bs-parent="#faqAccordion-flexibility">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Online programmes usually have their own attendance and participation requirements set by the partner university and programme. Regular attendance is expected to complete practical and assessment components.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq-category-block mb-5" id="faq-cat-concerns">
                                    <h2 class="h4 text-title mb-4">Student &amp; Parent Concerns</h2>
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion-concerns">
                                            <div class="accordion-card show">
                                                <h3 class="accordion-header mb-0" id="faq-head-61">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-61" aria-expanded="true" aria-controls="faq-collapse-61">Will I receive a recognised university degree?</button>
                                                </h3>
                                                <div id="faq-collapse-61" class="accordion-collapse collapse show" aria-labelledby="faq-head-61" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. The degree is awarded by a recognised partner university whose name appears on the certificate; the specific university and its recognition are shown on each programme page. SkillVarsity adds the integrated skill and internship training.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-62">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-62" aria-expanded="false" aria-controls="faq-collapse-62">Will my child gain real, paid work experience before graduating?</button>
                                                </h3>
                                                <div id="faq-collapse-62" class="accordion-collapse collapse" aria-labelledby="faq-head-62" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. A paid internship is built into the programme, so your child does real industry work and earns a stipend before completing the degree, gaining experience many fresh graduates lack.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-63">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-63" aria-expanded="false" aria-controls="faq-collapse-63">What career support and jobs can be expected after graduation?</button>
                                                </h3>
                                                <div id="faq-collapse-63" class="accordion-collapse collapse" aria-labelledby="faq-head-63" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">SkillVarsity offers placement assistance subject to eligibility, plus interview preparation and counselling. Roles depend on the programme, spanning accounting, finance, marketing, or data fields. Selection always rests with employers.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-64">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-64" aria-expanded="false" aria-controls="faq-collapse-64">Can my child pursue higher studies after SkillVarsity?</button>
                                                </h3>
                                                <div id="faq-collapse-64" class="accordion-collapse collapse" aria-labelledby="faq-head-64" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Yes. With a recognised degree, your child can pursue an MBA, M.Com, or professional qualifications such as CA, CMA, or CS, subject to each institution&#x27;s own eligibility requirements.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-65">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-65" aria-expanded="false" aria-controls="faq-collapse-65">Is the programme affordable, and is it worth the investment?</button>
                                                </h3>
                                                <div id="faq-collapse-65" class="accordion-collapse collapse" aria-labelledby="faq-head-65" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">Fees vary by programme, and instalment and scholarship options may help. Value comes from the degree, practical skills, and paid internship together, which the stipend can partly offset.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-card">
                                                <h3 class="accordion-header mb-0" id="faq-head-66">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-66" aria-expanded="false" aria-controls="faq-collapse-66">What if my child doesn&#x27;t get a job, and why choose SkillVarsity over a traditional college?</button>
                                                </h3>
                                                <div id="faq-collapse-66" class="accordion-collapse collapse" aria-labelledby="faq-head-66" data-bs-parent="#faqAccordion-concerns">
                                                    <div class="accordion-body">
                                                        <p class="faq-text">There is no job guarantee, but placement assistance, applied skills, and internship experience improve employability. Versus a traditional college, SkillVarsity adds tools training and paid workplace experience inside the degree.</p>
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
<!-- ================= END BLOCK C ================= -->

    <div class="professor-shape1 shape-mockup movingX d-none d-xl-inline-block" data-bottom="0%" data-right="2%">
      <img src="{{ asset('assets/frontend/img/shape/professor-2-1.png') }}" alt="Stadum">
    </div>
  </section>
@endsection