@if($contentMain->faqs != null)
    <section class="faq-area-1 position-relative space overflow-hidden">
        <div class="faq-shape1 shape-mockup" data-top="0%" data-left="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-home-1.png')}}" alt="shape">
        </div>
        <div class="faq-shape2 shape-mockup" data-bottom="0%" data-right="0%">
            <img src="{{ url('assets/frontend/img/shape/feature-shep-2-home-1.png')}}" alt="shape">
        </div>
        <div class="faq-shape3 movingX shape-mockup" data-bottom="0%" data-right="2%">
            <img src="{{ url('assets/frontend/img/shape/faq-1-1.png')}}" alt="shape">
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
                    <div class="faq-tab-box">
                        <div class="tab-menu">
                            @if(count(getFaqCategories(json_decode($contentMain->faqs))) > 1)
                            <ul class="nav nav-tabs" role="tablist">
                                @foreach (getFaqCategories(json_decode($contentMain->faqs)) as $category)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-menu" id="pills-{{ $category->slug }}-tab" data-bs-toggle="pill" data-bs-target="#pills-{{ $category->slug }}"
                                        type="button" role="tab" aria-controls="pills-{{ $category->slug }}" aria-selected="false">{{ explode('-',$category->name)[1] ?? $category->name }}</button>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                            <div class="tab-content" id="pills-tabContent">
                                @foreach (getFaqCategories(json_decode($contentMain->faqs)) as $key => $category)
                                <div class="tab-pane fade {{ $key == 0 ? 'active show' : '' }}" id="pills-{{ $category->slug }}" role="tabpanel" aria-labelledby="pills-{{ $category->slug }}-tab">
                                    <div class="faq-box">
                                        <div class="faq-wrap1">
                                            <div class="accordion" id="faqAccordion">
                                                @foreach(getFaqs(null, $category->id) as $faqkey => $faq)
                                                    <div class="accordion-card" data-wow-delay=".1s">
                                                        <div class="accordion-header" id="collapse-item-{{$faqkey}}">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse-{{ $faqkey }}"
                                                                aria-expanded="true"
                                                                aria-controls="collapse-{{ $faqkey }}">{{$faq->question}}</button>
                                                        </div>
                                                        <div id="collapse-{{ $faqkey }}"
                                                            class="accordion-collapse collapse {{ ($faqkey == 0)?'show':'' }}"
                                                            aria-labelledby="collapse-item-{{ $faqkey }}"
                                                            data-bs-parent="#faqAccordion">
                                                            <div class="accordion-body">
                                                                <p class="faq-text">{!! $faq->answer !!}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif