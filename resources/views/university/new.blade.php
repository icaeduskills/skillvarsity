@extends('layouts.main')

@section('style')
    <style>
        .university-landing {
            --landing-red: var(--theme-color, #d3224d);
            --landing-navy: var(--title-color, #081933);
            --landing-muted: #637083;
            --landing-line: #e8edf3;
            color: var(--landing-muted);
        }

        .university-landing section {
            padding: 88px 0;
        }

        .university-landing .landing-container {
            width: min(1200px, calc(100% - 48px));
            margin: 0 auto;
        }

        .university-landing h1,
        .university-landing h2,
        .university-landing h3,
        .university-landing h4 {
            color: var(--landing-navy);
        }

        .university-landing .landing-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 16px;
            color: var(--landing-red);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .university-landing .landing-eyebrow::before {
            width: 25px;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .university-landing .landing-title {
            max-width: 760px;
            margin: 0 auto 16px;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 700;
            line-height: 1.15;
        }

        .university-landing .landing-heading {
            margin-bottom: 38px;
            text-align: center;
        }

        .university-landing .landing-heading p {
            max-width: 720px;
            margin: 0 auto;
        }

        .university-landing .landing-hero {
            overflow: hidden;
            padding: 0;
            background: #081a35;
        }

        .university-landing .hero-grid {
            min-height: 540px;
        }

        .university-landing .hero-copy {
            width: min(100% - 48px, 410px);
            margin: auto;
            padding: 48px 0;
        }

        .university-landing .hero-copy .landing-eyebrow {
            margin-bottom: 12px;
            color: #ffec40;
            font-size: 12px;
            letter-spacing: .13em;
        }

        .university-landing .hero-copy .landing-eyebrow::before {
            width: 18px;
        }

        .university-landing .hero-copy h1 {
            max-width: 440px;
            margin: 0 0 14px;
            color: #fff;
            font-size: clamp(30px, 3.2vw, 42px);
            font-weight: 700;
            letter-spacing: -.025em;
            line-height: 1.12;
        }

        .university-landing .hero-copy h1 span {
            color: inherit;
        }

        .university-landing .hero-copy > p {
            max-width: 440px;
            margin-bottom: 17px;
            color: #d3dced;
            font-size: 13px;
            line-height: 1.72;
        }

        .university-landing .hero-location {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            max-width: 350px;
            margin-bottom: 11px;
            padding: 12px;
            border: 1px solid rgba(212, 225, 247, .25);
            border-radius: 10px;
            background: rgba(255, 255, 255, .07);
            color: #d5deed;
            font-size: 10px;
            line-height: 1.5;
        }

        .university-landing .hero-location i {
            display: grid;
            width: 25px;
            height: 25px;
            flex: 0 0 25px;
            place-items: center;
            border-radius: 7px;
            background: var(--landing-red);
            color: #fff;
            font-size: 11px;
        }

        .university-landing .hero-location strong,
        .university-landing .hero-location small {
            display: block;
        }

        .university-landing .hero-location strong {
            margin-bottom: 2px;
            color: #fff;
            font-size: 10px;
        }

        .university-landing .hero-location small {
            color: #c4d0e2;
            font-size: 9px;
            line-height: 1.5;
        }

        .university-landing .hero-location .hero-location-link {
            display: inline-block;
            margin-top: 5px;
            color: #ffec40;
            font-size: 9px;
            font-weight: 700;
        }

        .university-landing .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .university-landing .landing-btn {
            display: inline-flex;
            min-height: 39px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 9px 17px;
            border: 1px solid #fff;
            border-radius: 24px;
            background: transparent;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.3;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .university-landing .landing-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(8, 25, 51, .14);
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .university-landing .landing-btn-outline {
            background: transparent;
            color: #fff;
        }

        .university-landing .landing-btn-outline:hover {
            background: rgba(255, 255, 255, .12);
            border-color: #fff;
            color: #fff;
        }

        .university-landing .hero-visual {
            height: 100%;
            min-height: 540px;
            overflow: hidden;
            background: #162944;
        }

        .university-landing .hero-visual > img {
            width: 100%;
            height: 100%;
            min-height: 540px;
            object-fit: cover;
            object-position: center;
        }

        .university-landing .hero-accreditations {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 27px;
        }

        .university-landing .hero-accreditation {
            display: inline-flex;
            min-height: 29px;
            align-items: center;
            gap: 7px;
            padding: 5px 9px;
            border-radius: 7px;
            background: #fff;
            color: #16233a;
            font-size: 9px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .university-landing .hero-accreditation i {
            color: var(--landing-red);
            font-size: 13px;
        }

        .university-landing .landing-about {
            background: #f8fafc;
        }

        .university-landing .about-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(280px, .9fr);
            gap: 55px;
            align-items: start;
        }

        .university-landing .about-copy .landing-title {
            margin: 0 0 20px;
        }

        .university-landing .about-copy p {
            line-height: 1.85;
        }

        .university-landing .about-highlights {
            padding: 28px;
            border: 1px solid var(--landing-line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 14px 40px rgba(8, 25, 51, .05);
        }

        .university-landing .about-highlights h3 {
            margin: 0 0 17px;
            font-size: 20px;
        }

        .university-landing .about-highlights .checklist-wrap {
            margin: 0;
        }

        .university-landing .about-highlights ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .university-landing .about-highlights li {
            position: relative;
            margin: 0 0 12px;
            padding-left: 27px;
            color: var(--landing-muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .university-landing .about-highlights li:last-child {
            margin-bottom: 0;
        }

        .university-landing .about-highlights li::before {
            position: absolute;
            top: 2px;
            left: 0;
            color: var(--landing-red);
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .university-landing .reason-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .university-landing .reason-card {
            display: flex;
            gap: 15px;
            min-height: 156px;
            padding: 23px;
            border: 1px solid var(--landing-line);
            border-radius: 12px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .university-landing .reason-card:hover,
        .university-landing .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 42px rgba(8, 25, 51, .1);
        }

        .university-landing .reason-number {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 50%;
            background: #fff0f3;
            color: var(--landing-red);
            font-size: 14px;
            font-weight: 700;
        }

        .university-landing .reason-card h3 {
            margin: 2px 0 8px;
            font-size: 16px;
            line-height: 1.4;
        }

        .university-landing .reason-card p {
            margin: 0;
            font-size: 13px;
            line-height: 1.65;
        }

        .university-landing .landing-cta-strip {
            padding: 38px 0;
            background: var(--landing-navy);
        }

        .university-landing .cta-strip-inner {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            align-items: center;
        }

        .university-landing .cta-strip-inner h2 {
            margin: 0;
            color: #fff;
            font-size: clamp(21px, 3vw, 30px);
        }

        .university-landing .cta-strip-inner .landing-btn {
            flex: 0 0 auto;
            border-color: #ffec40;
            background: #ffec40;
            color: var(--landing-navy);
        }

        .university-landing .landing-partners {
            background: #f8fafc;
        }

        .university-landing .partner-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .university-landing .partner-card {
            padding: 30px;
            border: 1px solid var(--landing-line);
            border-radius: 14px;
            background: #fff;
        }

        .university-landing .partner-card span {
            color: var(--landing-red);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .university-landing .partner-card h3 {
            margin: 10px 0;
            font-size: 22px;
        }

        .university-landing .partner-card p {
            margin: 0;
            font-size: 14px;
            line-height: 1.75;
        }

        .university-landing .tool-list {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }

        .university-landing .tool-item {
            display: grid;
            min-height: 88px;
            padding: 14px;
            place-items: center;
            border: 1px solid var(--landing-line);
            border-radius: 10px;
            background: #fff;
            color: var(--landing-navy);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .university-landing .tool-item i {
            display: block;
            margin-bottom: 5px;
            color: var(--landing-red);
            font-size: 20px;
        }

        .university-landing .landing-courses {
            background: #f8fafc;
        }

        .university-landing .course-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .university-landing .course-card {
            overflow: hidden;
            border: 1px solid var(--landing-line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(8, 25, 51, .04);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .university-landing .course-image {
            position: relative;
            height: 230px;
            overflow: hidden;
            background: #e8edf3;
        }

        .university-landing .course-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .university-landing .course-label {
            position: absolute;
            bottom: 14px;
            left: 14px;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff;
            color: var(--landing-navy);
            font-size: 12px;
            font-weight: 700;
        }

        .university-landing .course-body {
            padding: 24px;
        }

        .university-landing .course-body h3 {
            margin: 0 0 7px;
            font-size: 22px;
            line-height: 1.35;
        }

        .university-landing .course-body h3 a {
            color: inherit;
        }

        .university-landing .course-body h3 a:hover {
            color: var(--landing-red);
        }

        .university-landing .course-credential {
            margin-bottom: 14px;
            color: var(--landing-red);
            font-size: 13px;
            font-weight: 600;
        }

        .university-landing .course-body > p {
            min-height: 48px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.7;
        }

        .university-landing .course-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            margin-bottom: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--landing-line);
            color: var(--landing-navy);
            font-size: 13px;
            font-weight: 600;
        }

        .university-landing .course-meta i {
            margin-right: 5px;
            color: var(--landing-red);
        }

        .university-landing .career-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .university-landing .career-item {
            padding: 17px;
            border: 1px solid var(--landing-line);
            border-radius: 9px;
            background: #fff;
            color: var(--landing-navy);
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }

        .university-landing .career-note {
            max-width: 800px;
            margin: 26px auto 0;
            padding: 20px 24px;
            border-left: 3px solid var(--landing-red);
            background: #fff;
            font-size: 14px;
            line-height: 1.75;
        }

        .university-landing .experience-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .university-landing .experience-card {
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(8, 25, 51, .08);
        }

        .university-landing .experience-card img {
            width: 100%;
            height: 215px;
            object-fit: cover;
        }

        .university-landing .experience-card h3 {
            margin: 0;
            padding: 17px 19px;
            font-size: 16px;
        }

        .university-landing .landing-internship {
            background: var(--landing-navy);
        }

        .university-landing .landing-internship .landing-eyebrow,
        .university-landing .landing-internship .landing-title,
        .university-landing .landing-internship .landing-heading p {
            color: #fff;
        }

        .university-landing .internship-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .university-landing .internship-card {
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px;
            background: rgba(255, 255, 255, .07);
        }

        .university-landing .internship-card i {
            margin-bottom: 18px;
            color: #ffec40;
            font-size: 24px;
        }

        .university-landing .internship-card h3 {
            margin: 0 0 9px;
            color: #fff;
            font-size: 18px;
        }

        .university-landing .internship-card p,
        .university-landing .internship-note {
            margin: 0;
            color: rgba(255, 255, 255, .76);
            font-size: 14px;
            line-height: 1.7;
        }

        .university-landing .internship-note {
            margin-top: 18px;
            text-align: center;
        }

        .university-landing .faq-list {
            max-width: 850px;
            margin: 0 auto;
        }

        .university-landing .faq-list details {
            margin-bottom: 12px;
            padding: 18px 22px;
            border: 1px solid var(--landing-line);
            border-radius: 9px;
            background: #fff;
        }

        .university-landing .faq-list summary {
            position: relative;
            padding-right: 25px;
            color: var(--landing-navy);
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            list-style: none;
        }

        .university-landing .faq-list summary::-webkit-details-marker {
            display: none;
        }

        .university-landing .faq-list summary::after {
            position: absolute;
            top: 0;
            right: 0;
            color: var(--landing-red);
            content: "+";
            font-size: 21px;
            line-height: 1;
        }

        .university-landing .faq-list details[open] summary::after {
            content: "\2212";
        }

        .university-landing .faq-list details p {
            margin: 12px 0 0;
            font-size: 14px;
            line-height: 1.75;
        }

        .university-landing .landing-enquire {
            padding: 72px 0;
            background:
                radial-gradient(circle at 8% 20%, rgba(255, 236, 64, .17), transparent 28%),
                linear-gradient(125deg, #a6123b, #d3224d 62%, #e34b6e);
            text-align: center;
        }

        .university-landing .landing-enquire .landing-title,
        .university-landing .landing-enquire p {
            color: #fff;
        }

        .university-landing .landing-enquire p {
            max-width: 700px;
            margin: 0 auto 24px;
        }

        .university-landing .landing-enquire .landing-btn {
            border-color: #ffec40;
            background: #ffec40;
            color: var(--landing-navy);
        }

        @media (max-width: 991px) {
            .university-landing section {
                padding: 68px 0;
            }

            .university-landing .about-grid {
                grid-template-columns: 1fr;
            }

            .university-landing .hero-visual {
                min-height: 380px;
            }

            .university-landing .hero-visual > img {
                min-height: 380px;
            }

            .university-landing .reason-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .university-landing .tool-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .university-landing section {
                padding: 54px 0;
            }

            .university-landing .landing-container {
                width: min(100% - 32px, 560px);
            }

            .university-landing .hero-copy h1 {
                font-size: clamp(32px, 9vw, 42px);
            }

            .university-landing .hero-visual {
                min-height: 280px;
            }

            .university-landing .hero-visual > img {
                min-height: 280px;
            }

            .university-landing .landing-heading {
                margin-bottom: 28px;
            }

            .university-landing .reason-grid,
            .university-landing .partner-grid,
            .university-landing .course-grid,
            .university-landing .experience-grid,
            .university-landing .internship-grid {
                grid-template-columns: 1fr;
            }

            .university-landing .reason-card {
                min-height: 0;
            }

            .university-landing .cta-strip-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .university-landing .tool-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .university-landing .career-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
@endsection

@section('content')
    <main class="university-landing">
        <section class="landing-hero">
            <div class="container-fluid px-0">
                <div class="row g-0 align-items-stretch hero-grid">
                    <div class="col-lg-6 d-flex">
                        <div class="hero-copy">
                            <span class="landing-eyebrow">2022In association with SkillVarsity</span>
                            <h1>{{ $universityName ?? $contentMain->name }}</h1>
                            <p>
                                {{ $contentMain->excerpt ?: 'Build a strong academic foundation and practical, industry-ready skills through a university experience designed for your future.' }}
                            </p>
                            <div class="hero-location">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                <span>
                                    <strong>{{ $universityName ?? $contentMain->name }}</strong>
                                    @if(($contentMain->slug ?? '') === 'arka-jain-university')
                                        <small>Mohanpur, Gamharia, Dist. Saraikela-Kharsawan, Jharkhand, Pin 832108</small>
                                    @else
                                        <small>Explore programmes, campus life and admissions</small>
                                    @endif
                                    <a class="hero-location-link popup-content" href="#lead-generate-popup">Click here to enquire about admission</a>
                                </span>
                            </div>
                            <div class="hero-actions">
                                <a href="#landing-programmes" class="landing-btn landing-btn-outline">
                                    Explore Courses
                                </a>
                            </div>
                            <div class="hero-accreditations" aria-label="University recognitions">
                                @if(($contentMain->slug ?? '') === 'arka-jain-university')
                                    <span class="hero-accreditation"><i class="fa-solid fa-award" aria-hidden="true"></i>NAAC 'A' Grade</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-certificate" aria-hidden="true"></i>UGC Recognised</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-award" aria-hidden="true"></i>AICTE</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>BCI</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-certificate" aria-hidden="true"></i>PCI</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-globe" aria-hidden="true"></i>AIU Member</span>
                                @else
                                    <span class="hero-accreditation"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>University Degree</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-book-open" aria-hidden="true"></i>Campus Learning</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-laptop" aria-hidden="true"></i>Industry Skills</span>
                                    <span class="hero-accreditation"><i class="fa-solid fa-briefcase" aria-hidden="true"></i>Career Support</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <img
                                src="{{ isset($contentMain->featured_image) && $contentMain->featured_image ? getSizedImage($contentMain->featured_image) : asset('assets/frontend/img/pages/home-university.jpg') }}"
                                alt="{{ $universityName ?? $contentMain->name }} campus">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="landing-about" id="about">
            <div class="landing-container about-grid">
                <div class="about-copy">
                    <span class="landing-eyebrow">About the University</span>
                    <h2 class="landing-title">A modern university with a strong legacy</h2>
                    <div>{!! $contentMain->description !!}</div>
                </div>
                @if(!empty($contentMain->highlights))
                    <aside class="about-highlights">
                        <h3>University Highlights</h3>
                        <div class="checklist-wrap">
                            <div class="checklist list-two-column style1">
                                {!! $contentMain->highlights !!}
                            </div>
                        </div>
                    </aside>
                @endif
            </div>
        </section>

        <section id="why-choose-us">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Why Choose Us</span>
                    <h2 class="landing-title">A degree built around your next step</h2>
                    <p>Discover the strengths that make {{ $universityName ?? $contentMain->name }} a place to learn, grow and prepare for the world of work.</p>
                </div>
                <div class="reason-grid">
                    <article class="reason-card">
                        <span class="reason-number">01</span>
                        <div><h3>Recognised education</h3><p>Build your future on a university qualification and a strong academic foundation.</p></div>
                    </article>
                    <article class="reason-card">
                        <span class="reason-number">02</span>
                        <div><h3>Industry-connected learning</h3><p>Connect classroom concepts with practical tools, projects and current industry needs.</p></div>
                    </article>
                    <article class="reason-card">
                        <span class="reason-number">03</span>
                        <div><h3>Learn by doing</h3><p>Develop confidence through hands-on exercises and real-world learning experiences.</p></div>
                    </article>
                    <article class="reason-card">
                        <span class="reason-number">04</span>
                        <div><h3>Career preparation</h3><p>Strengthen communication, workplace readiness and professional skills alongside your studies.</p></div>
                    </article>
                    <article class="reason-card">
                        <span class="reason-number">05</span>
                        <div><h3>Guidance that supports you</h3><p>Get guidance as you explore programmes, plan your studies and prepare for your career.</p></div>
                    </article>
                    <article class="reason-card">
                        <span class="reason-number">06</span>
                        <div><h3>Skills for a changing world</h3><p>Graduate with a blend of subject knowledge and practical skills for a changing workplace.</p></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-cta-strip">
            <div class="landing-container cta-strip-inner">
                <h2>Ready to begin your journey at {{ $universityName ?? $contentMain->name }}?</h2>
                <a href="#lead-generate-popup" class="landing-btn popup-content">Enquire Now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>

        <section class="landing-partners">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">The SkillVarsity Alliance</span>
                    <h2 class="landing-title">One degree, two strengths</h2>
                    <p>Academic learning meets practical skilling to help you move from the classroom towards a confident career.</p>
                </div>
                <div class="partner-grid">
                    <article class="partner-card">
                        <span>The Academic Partner</span>
                        <h3>{{ $universityName ?? $contentMain->name }}</h3>
                        <p>Build a recognised academic foundation through university-led teaching, campus learning and a qualification designed for your next step.</p>
                    </article>
                    <article class="partner-card">
                        <span>The Skilling &amp; Career Partner</span>
                        <h3>SkillVarsity · ICA Edu Skills</h3>
                        <p>Develop practical skills through software-driven training, industry exposure, career guidance and placement support.</p>
                    </article>
                </div>
            </div>
        </section>

        <section>
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Hands-on from day one</span>
                    <h2 class="landing-title">Industry tools you will master</h2>
                    <p>Build familiarity with software and analytical tools used across finance and business teams.</p>
                </div>
                <div class="tool-list">
                    <div class="tool-item"><span><i class="fa-solid fa-calculator" aria-hidden="true"></i>TallyPrime</span></div>
                    <div class="tool-item"><span><i class="fa-solid fa-chart-line" aria-hidden="true"></i>SAP FICO</span></div>
                    <div class="tool-item"><span><i class="fa-solid fa-file-invoice" aria-hidden="true"></i>GST Simulation</span></div>
                    <div class="tool-item"><span><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Power BI</span></div>
                    <div class="tool-item"><span><i class="fa-solid fa-table" aria-hidden="true"></i>Tableau</span></div>
                    <div class="tool-item"><span><i class="fa-solid fa-brain" aria-hidden="true"></i>Python &amp; AI</span></div>
                </div>
            </div>
        </section>

        <section class="landing-courses" id="landing-programmes">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Course Details</span>
                    <h2 class="landing-title">Explore programmes offered by the alliance</h2>
                    <p>Choose a programme that combines university learning with practical skills and career preparation.</p>
                </div>
                @if(isset($universityCourses) && $universityCourses->count())
                    <div class="course-grid">
                        @foreach($universityCourses as $course)
                            <article class="course-card">
                                <div class="course-image">
                                    <img src="{{ asset('assets/frontend/img/courses/' . $course->slug . '.webp') }}" alt="{{ $course->name }}">
                                    <span class="course-label">University + SkillVarsity</span>
                                </div>
                                <div class="course-body">
                                    <h3><a href="{{ route('course', $course->slug) }}">{{ $course->name }}</a></h3>
                                    <div class="course-credential">University degree + professional skilling</div>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($course->excerpt ?? ''), 150) }}</p>
                                    <div class="course-meta">
                                        @if(!empty($course->duration))
                                            <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $course->duration }}</span>
                                        @endif
                                        @if(!empty($course->no_of_module))
                                            <span><i class="fa-solid fa-book-open" aria-hidden="true"></i>{{ $course->no_of_module }} Modules</span>
                                        @endif
                                        <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>Classroom</span>
                                    </div>
                                    <a href="#lead-generate-popup" class="landing-btn popup-content">Enquire about this programme</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="landing-heading">
                        <p>Programme details are being updated. Speak with an advisor to find the right option for you.</p>
                        <a href="#lead-generate-popup" class="landing-btn popup-content">Talk to an Advisor</a>
                    </div>
                @endif
            </div>
        </section>

        <section class="landing-about">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Career Opportunities</span>
                    <h2 class="landing-title">Where these degrees can take you</h2>
                    <p>Finance and business skills can open opportunities across banking, corporate finance, fintech and analytics.</p>
                </div>
                <div class="career-grid">
                    <div class="career-item">Accountant</div>
                    <div class="career-item">Financial Analyst</div>
                    <div class="career-item">Portfolio Manager</div>
                    <div class="career-item">Tax Consultant</div>
                    <div class="career-item">Banker</div>
                    <div class="career-item">Credit Analyst</div>
                    <div class="career-item">Investment Analyst</div>
                    <div class="career-item">FinTech Executive</div>
                </div>
                <div class="career-note"><strong>Why practical skills matter:</strong> Employers value graduates who can apply what they have learned. Combine your degree with hands-on tools, projects and workplace exposure.</div>
            </div>
        </section>

        <section id="campus-experience">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Campus Life &amp; Student Experience</span>
                    <h2 class="landing-title">A living campus, inside and outside class</h2>
                    <p>Make the most of an engaging student experience with opportunities to learn, connect and grow.</p>
                </div>
                <div class="experience-grid">
                    <article class="experience-card">
                        <img src="{{ asset('assets/frontend/img/campus/campus-3-1.jpg') }}" alt="Campus life at {{ $universityName ?? $contentMain->name }}">
                        <h3>Campus &amp; classroom learning</h3>
                    </article>
                    <article class="experience-card">
                        <img src="{{ asset('assets/frontend/img/campus/campus-2-1.jpg') }}" alt="Student activities and campus events">
                        <h3>Clubs, events &amp; student activities</h3>
                    </article>
                    <article class="experience-card">
                        <img src="{{ asset('assets/frontend/img/campus/campus-image.jpg') }}" alt="Learning and community at {{ $universityName ?? $contentMain->name }}">
                        <h3>Seminars &amp; industry interactions</h3>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-internship">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Internship &amp; Placement Support</span>
                    <h2 class="landing-title">Earn while you learn, then step into a career</h2>
                    <p>Build workplace confidence through experience, preparation and career support alongside your degree.</p>
                </div>
                <div class="internship-grid">
                    <article class="internship-card">
                        <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                        <h3>Paid Internship</h3>
                        <p>Gain practical experience through internship opportunities and live corporate projects.</p>
                    </article>
                    <article class="internship-card">
                        <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                        <h3>Pre-Placement Training</h3>
                        <p>Prepare with interview practice, career mentorship and workplace-readiness training.</p>
                    </article>
                    <article class="internship-card">
                        <i class="fa-solid fa-handshake" aria-hidden="true"></i>
                        <h3>Placement Assistance</h3>
                        <p>Access support to connect with recruiters and explore relevant career opportunities.</p>
                    </article>
                </div>
                <p class="internship-note">Internship and placement assistance are subject to programme terms and eligibility.</p>
            </div>
        </section>

        <section class="landing-about" id="landing-faq">
            <div class="landing-container">
                <div class="landing-heading">
                    <span class="landing-eyebrow">Frequently Asked Questions</span>
                    <h2 class="landing-title">Your questions, answered</h2>
                    <p>Learn more about admissions, study options and career support.</p>
                </div>
                <div class="faq-list">
                    <details>
                        <summary>What is the eligibility for these programmes?</summary>
                        <p>Applicants should have completed the Senior Secondary (10+2) examination from a recognised board. Contact an advisor for programme-specific eligibility details.</p>
                    </details>
                    <details>
                        <summary>How do I apply for admission?</summary>
                        <p>Submit an enquiry and a SkillVarsity career counsellor can guide you through the programme and application process.</p>
                    </details>
                    <details>
                        <summary>What will I learn alongside my university degree?</summary>
                        <p>Programmes combine academic study with practical training, industry tools and career preparation relevant to the chosen course.</p>
                    </details>
                    <details>
                        <summary>Is internship or placement support available?</summary>
                        <p>Career guidance, internship opportunities and placement assistance may be available subject to programme terms and eligibility.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="landing-enquire" id="landing-enquire">
            <div class="landing-container">
                <span class="landing-eyebrow">Start Your Application</span>
                <h2 class="landing-title">Take the first step toward a job-ready degree</h2>
                <p>Speak with a SkillVarsity career counsellor about {{ $universityName ?? $contentMain->name }}, available programmes, internships and career support.</p>
                <a href="#lead-generate-popup" class="landing-btn popup-content">Talk to a Career Advisor <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    </main>
@endsection
