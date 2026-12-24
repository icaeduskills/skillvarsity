@extends('layouts.main')

@section('style')
    <style>
        .uni-directory {
            --ud-red: #d3224d;
            --ud-red-dark: #b5193c;
            --ud-navy: #081933;
            --ud-muted: #586171;
            --ud-line: #e7e9ed;
            --ud-bg: #f7f8fa;
            color: var(--ud-navy);
            background: var(--ud-bg);
            font-size: 14px;
            line-height: 1.6;
        }
        .uni-directory *,
        .uni-directory *::before,
        .uni-directory *::after {
            box-sizing: border-box;
        }
        .uni-directory a {
            color: inherit;
            text-decoration: none;
        }
        .uni-directory a:focus-visible,
        .uni-directory button:focus-visible,
        .uni-directory input:focus-visible,
        .uni-directory select:focus-visible,
        .uni-directory summary:focus-visible {
            outline: 3px solid #a6123b;
            outline-offset: 3px;
        }
        .ud-wrap {
            width: min(1240px, calc(100% - 48px));
            margin: 0 auto;
        }
        .ud-hero {
            padding: 34px 0 38px;
            border-bottom: 1px solid #f1e1e6;
            background: linear-gradient(115deg, #fff 5%, #fff3f6 100%);
        }
        .ud-breadcrumb {
            margin-bottom: 12px;
            color: var(--ud-muted);
            font-size: 12px;
        }
        .ud-breadcrumb a:hover,
        .ud-card-title a:hover,
        .ud-source-link:hover {
            text-decoration: underline;
        }
        .ud-eyebrow {
            margin: 0 0 5px;
            color: var(--ud-red);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .ud-hero h1 {
            margin: 0 0 10px;
            color: var(--ud-navy);
            font-size: clamp(28px, 4vw, 43px);
            font-weight: 700;
            letter-spacing: -1.3px;
            line-height: 1.2;
        }
        .ud-hero h1 span {
            color: var(--ud-red);
        }
        .ud-hero-copy {
            max-width: 740px;
            margin: 0;
            color: var(--ud-muted);
        }
        .ud-directory {
            padding: 30px 0 48px;
        }
        .ud-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 260px;
            gap: 23px;
            align-items: start;
        }
        .ud-listing {
            min-width: 0;
        }
        .ud-list-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }
        .ud-list-head h2 {
            margin: 0;
            font-size: 19px;
        }
        .ud-result-count {
            color: var(--ud-muted);
            font-size: 12px;
        }
        .ud-cards {
            display: grid;
            gap: 16px;
        }
        .ud-card {
            display: grid;
            grid-template-columns: clamp(170px, 23%, 240px) minmax(0, 1fr) 150px;
            gap: 18px;
            align-items: center;
            padding: 12px;
            border: 1px solid var(--ud-line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(8, 25, 51, .025);
            transition: border-color .2s, box-shadow .2s;
        }
        .ud-card:hover {
            border-color: #edc9d4;
            box-shadow: 0 7px 22px rgba(8, 25, 51, .06);
        }
        .ud-photo {
            position: relative;
            display: grid;
            min-height: 210px;
            overflow: hidden;
            place-items: center;
            border-radius: 10px;
            background: #edf0f4;
        }
        .ud-photo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .ud-photo-placeholder {
            padding: 16px;
            color: var(--ud-muted);
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }
        .ud-photo-placeholder i {
            display: block;
            margin-bottom: 5px;
            color: var(--ud-red);
            font-size: 25px;
        }
        .ud-card-main {
            min-width: 0;
            padding: 5px 0;
        }
        .ud-location {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--ud-muted);
            font-size: 11px;
        }
        .ud-location i,
        .ud-programs-heading i {
            color: var(--ud-red);
        }
        .ud-card-title {
            margin: 0 0 8px;
            color: #c51e48;
            font-size: clamp(18px, 2vw, 22px);
            letter-spacing: -.3px;
            line-height: 1.3;
        }
        .ud-excerpt {
            display: -webkit-box;
            overflow: hidden;
            margin: 0 0 12px;
            color: var(--ud-muted);
            font-size: 12px;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
        .ud-programs-heading {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0 0 7px;
            font-size: 12px;
            font-weight: 600;
        }
        .ud-program-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .ud-program-list li {
            padding: 4px 8px;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            background: #f7f8fa;
            color: #3a4658;
            font-size: 10px;
            line-height: 1.5;
        }
        .ud-no-programs {
            margin: 0;
            color: var(--ud-muted);
            font-size: 11px;
        }
        .ud-actions {
            display: grid;
            gap: 9px;
            align-content: center;
        }
        .ud-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 10px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.4;
            text-align: center;
            transition: background .18s, color .18s;
        }
        .ud-button-primary {
            background: var(--ud-red);
            color: #fff !important;
        }
        .ud-button-primary:hover {
            background: var(--ud-red-dark);
        }
        .ud-button-outline {
            border-color: var(--ud-red);
            background: #fff;
            color: var(--ud-red) !important;
        }
        .ud-button-outline:hover {
            background: #fff4f6;
        }
        .ud-expert {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 4px;
            color: var(--ud-red) !important;
            font-size: 12px;
            font-weight: 600;
        }
        .ud-expert:hover {
            text-decoration: underline;
        }
        .ud-filter {
            position: sticky;
            top: 16px;
            padding: 19px;
            border: 1px solid var(--ud-line);
            border-radius: 14px;
            background: #fff;
        }
        .ud-filter h2 {
            margin: 0 0 14px;
            font-size: 17px;
        }
        .ud-filter label {
            display: block;
            margin: 14px 0 6px;
            font-size: 12px;
            font-weight: 600;
        }
        .ud-filter input,
        .ud-filter select {
            width: 100%;
            min-width: 0;
            min-height: 42px;
            padding: 9px 10px;
            border: 1px solid #dfe3e9;
            border-radius: 8px;
            background: #fff;
            color: var(--ud-navy);
            font-size: 12px;
        }
        .ud-reset {
            width: 100%;
            margin-top: 18px;
            padding: 10px;
            border: 1px solid #f0ccd6;
            border-radius: 8px;
            background: #fff4f6;
            color: var(--ud-red);
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }
        .ud-reset:hover {
            background: #ffeaef;
        }
        .ud-filter-note {
            margin: 12px 0 0;
            color: var(--ud-muted);
            font-size: 11px;
        }
        .ud-empty {
            padding: 40px 20px;
            border: 1px dashed #d7dbe3;
            border-radius: 12px;
            background: #fff;
            color: var(--ud-muted);
            text-align: center;
        }
        .ud-empty i {
            display: block;
            margin-bottom: 7px;
            color: var(--ud-red);
            font-size: 28px;
        }
        .ud-faq {
            padding: 42px 0 48px;
            border-top: 1px solid var(--ud-line);
            background: #fff;
        }
        .ud-faq h2 {
            margin: 0 0 20px;
            font-size: clamp(23px, 3vw, 31px);
        }
        .ud-faq-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            align-items: start;
        }
        .ud-faq details {
            padding: 0 16px;
            border: 1px solid var(--ud-line);
            border-radius: 10px;
        }
        .ud-faq summary {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            list-style: none;
        }
        .ud-faq summary::-webkit-details-marker {
            display: none;
        }
        .ud-faq summary::after {
            color: var(--ud-red);
            content: '+';
            font-size: 20px;
            line-height: 1;
        }
        .ud-faq details[open] summary::after {
            content: '−';
        }
        .ud-faq details p {
            margin: 0 0 14px;
            color: var(--ud-muted);
            font-size: 12px;
        }
        .ud-cta {
            padding: 25px 0;
            background: var(--ud-red);
            color: #fff;
        }
        .ud-cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .ud-cta h2 {
            margin: 0;
            font-size: 22px;
        }
        .ud-cta p {
            margin: 3px 0 0;
            font-size: 13px;
        }
        .ud-cta .ud-button {
            min-width: 160px;
            background: #fff;
            color: var(--ud-red) !important;
        }
        .ud-source-link {
            color: #a6123b !important;
            text-decoration: underline !important;
        }
        [hidden] {
            display: none !important;
        }
        @media (max-width: 1050px) {
            .ud-layout {
                grid-template-columns: minmax(0, 1fr) 230px;
                gap: 15px;
            }
            .ud-card {
                grid-template-columns: 155px minmax(0, 1fr);
                gap: 14px;
            }
            .ud-photo {
                min-height: 190px;
                grid-row: span 2;
            }
            .ud-actions {
                grid-column: 2;
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 8px;
            }
            .ud-button {
                padding: 8px 11px;
            }
        }
        @media (max-width: 800px) {
            .ud-wrap {
                width: min(100% - 32px, 1240px);
            }
            .ud-layout {
                display: flex;
                flex-direction: column;
            }
            .ud-filter {
                position: static;
                display: grid;
                width: 100%;
                grid-template-columns: 1fr 1fr;
                gap: 6px 12px;
                padding: 15px;
                order: -1;
            }
            .ud-filter h2,
            .ud-filter-note,
            .ud-reset {
                grid-column: 1 / -1;
            }
            .ud-filter h2 {
                margin-bottom: 0;
            }
            .ud-filter label {
                margin-top: 4px;
            }
            .ud-reset {
                margin-top: 5px;
            }
            .ud-listing {
                width: 100%;
            }
        }
        @media (max-width: 540px) {
            .ud-wrap {
                width: calc(100% - 28px);
            }
            .ud-hero {
                padding: 25px 0;
            }
            .ud-directory {
                padding: 18px 0 34px;
            }
            .ud-list-head {
                align-items: flex-start;
                flex-direction: column;
                gap: 3px;
            }
            .ud-card {
                grid-template-columns: minmax(0, 1fr);
                gap: 9px;
                padding: 10px;
            }
            .ud-photo {
                min-height: 0;
                aspect-ratio: 16 / 9;
                grid-row: auto;
            }
            .ud-card-main {
                padding: 5px 5px 0;
            }
            .ud-card-title {
                font-size: 21px;
            }
            .ud-excerpt {
                font-size: 13px;
            }
            .ud-program-list li {
                font-size: 11px;
            }
            .ud-actions {
                display: grid;
                grid-column: 1;
                grid-template-columns: 1fr 1fr;
                padding: 3px 4px 5px;
            }
            .ud-expert {
                grid-column: 1 / -1;
            }
            .ud-filter {
                grid-template-columns: 1fr;
            }
            .ud-filter h2,
            .ud-filter-note,
            .ud-reset {
                grid-column: 1;
            }
            .ud-faq-grid {
                grid-template-columns: 1fr;
            }
            .ud-cta-inner {
                align-items: flex-start;
                flex-direction: column;
            }
            .ud-cta .ud-button {
                width: 100%;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .uni-directory *,
            .uni-directory *::before,
            .uni-directory *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $directoryStates = $universities->pluck('state')->filter()->unique()->sort();
        $directoryCourseIds = $universities->flatMap(function ($university) {
            $ids = json_decode($university->courses, true);

            return is_array($ids) ? $ids : [];
        })->unique();
        $directoryCourses = $courses->whereIn('id', $directoryCourseIds)->sortBy('name');
    @endphp

    <main class="uni-directory">
        <section class="ud-hero">
            <div class="ud-wrap">
                <nav class="ud-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('website') }}">Home</a>
                    <span aria-hidden="true"> / </span>
                    <span>Universities</span>
                </nav>
                <p class="ud-eyebrow">Our university partners</p>
                <h1>Explore Our <span>Partner Universities</span></h1>
                <p class="ud-hero-copy">
                    Find your preferred university, compare locations and explore industry-integrated degree programmes offered in collaboration with SkillVarsity.
                </p>
            </div>
        </section>

        <section class="ud-directory" aria-label="Partner university directory">
            <div class="ud-wrap ud-layout">
                <div class="ud-listing">
                    <div class="ud-list-head">
                        <h2>Partner universities</h2>
                        <span class="ud-result-count" id="ud-result-count" role="status" aria-live="polite">
                            {{ $universities->count() }} {{ \Illuminate\Support\Str::plural('university', $universities->count()) }}
                        </span>
                    </div>

                    <div class="ud-cards" id="ud-cards">
                        @foreach ($universities as $university)
                            @php
                                $universityCourseIds = json_decode($university->courses, true);
                                $universityCourseIds = is_array($universityCourseIds) ? $universityCourseIds : [];
                                $universityCourses = $directoryCourses->whereIn('id', $universityCourseIds);
                                $universityImage = $university->featured_image ? getSizedImage($university->featured_image) : false;
                                $universitySearchText = trim(implode(' ', array_filter([
                                    $university->name,
                                    $university->city,
                                    $university->state,
                                    $universityCourses->pluck('name')->implode(' '),
                                ])));
                            @endphp

                            <article
                                class="ud-card"
                                data-state="{{ strtolower($university->state ?? '') }}"
                                data-courses="{{ implode(',', $universityCourseIds) }}"
                                data-search="{{ $universitySearchText }}"
                            >
                                <a class="ud-photo" href="{{ route('university', $university->slug) }}" aria-label="Explore {{ $university->name }}">
                                    @if ($universityImage)
                                        <img src="{{ $universityImage }}" alt="{{ $university->name }} campus" loading="lazy" width="320" height="240">
                                    @else
                                        <span class="ud-photo-placeholder">
                                            <i class="ri-building-4-line" aria-hidden="true"></i>
                                            {{ $university->name }}
                                        </span>
                                    @endif
                                </a>

                                <div class="ud-card-main">
                                    <div class="ud-location">
                                        <i class="ri-map-pin-2-line" aria-hidden="true"></i>
                                        <span>{{ collect([$university->city, $university->state])->filter()->implode(', ') ?: 'Location not listed' }}</span>
                                    </div>
                                    <h3 class="ud-card-title">
                                        <a href="{{ route('university', $university->slug) }}">{{ $university->name }}</a>
                                    </h3>
                                    @if ($university->excerpt)
                                        <p class="ud-excerpt">{{ strip_tags($university->excerpt) }}</p>
                                    @endif

                                    <p class="ud-programs-heading">
                                        <i class="ri-book-2-line" aria-hidden="true"></i>
                                        <span>{{ $universityCourses->count() }} {{ \Illuminate\Support\Str::plural('degree programme', $universityCourses->count()) }} with SkillVarsity</span>
                                    </p>
                                    @if ($universityCourses->isNotEmpty())
                                        <ul class="ud-program-list" aria-label="Programmes">
                                            @foreach ($universityCourses as $course)
                                                <li>{{ $course->name }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="ud-no-programs">Programme details are being updated.</p>
                                    @endif
                                </div>

                                <div class="ud-actions">
                                    <a class="ud-button ud-button-primary" href="{{ route('university', $university->slug) }}">
                                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                        View University
                                    </a>
                                    <a class="ud-button ud-button-outline popup-content" href="#lead-generate-popup">
                                        <i class="ri-file-text-line" aria-hidden="true"></i>
                                        Request Brochure
                                    </a>
                                    <a class="ud-expert popup-content" href="#lead-generate-popup">
                                        <i class="ri-headphone-line" aria-hidden="true"></i>
                                        Talk to Expert
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="ud-empty" id="ud-empty" hidden>
                        <i class="ri-search-line" aria-hidden="true"></i>
                        No universities match your filters. Try another search or reset the filters.
                    </div>
                </div>

                <aside class="ud-filter" aria-label="University filters">
                    <h2>Find your university</h2>
                    <div>
                        <label for="ud-query">University, city or state</label>
                        <input id="ud-query" type="search" placeholder="Search universities">
                    </div>
                    <div>
                        <label for="ud-state">Location</label>
                        <select id="ud-state">
                            <option value="">All states</option>
                            @foreach ($directoryStates as $state)
                                <option value="{{ strtolower($state) }}">{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ud-program">Degree programme</label>
                        <select id="ud-program">
                            <option value="">All programmes</option>
                            @foreach ($directoryCourses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="ud-reset" id="ud-reset" type="button">Reset all filters</button>
                    <p class="ud-filter-note">Search by university, location or programme, or narrow the list using the filters.</p>
                </aside>
            </div>
        </section>

        <section class="ud-faq">
            <div class="ud-wrap">
                <p class="ud-eyebrow">Frequently asked questions</p>
                <h2>Find the right university for your degree</h2>
                <div class="ud-faq-grid">
                    <details>
                        <summary>Who awards the degree?</summary>
                        <p>The respective university awards the degree. SkillVarsity provides industry-focused learning and skills support.</p>
                    </details>
                    <details>
                        <summary>What does the programme count mean?</summary>
                        <p>It counts the programmes currently associated with each university in the SkillVarsity course listings.</p>
                    </details>
                    <details>
                        <summary>How can I find programme details?</summary>
                        <p>Open a university page to explore the available programme information, or contact SkillVarsity for help.</p>
                    </details>
                    <details>
                        <summary>How can I ask about fees and eligibility?</summary>
                        <p>Use the brochure request or talk-to-expert option to ask for current intake information and eligibility requirements.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="ud-cta">
            <div class="ud-wrap ud-cta-inner">
                <div>
                    <h2>Not sure which university to choose?</h2>
                    <p>Speak with a SkillVarsity expert about programmes, eligibility and admissions.</p>
                </div>
                <a class="ud-button popup-content" href="#lead-generate-popup">
                    <i class="ri-headphone-line" aria-hidden="true"></i>
                    Talk to Expert
                </a>
            </div>
        </section>
    </main>

    <script>
        (function () {
            'use strict';

            var cards = Array.prototype.slice.call(document.querySelectorAll('.ud-card'));
            var search = document.getElementById('ud-query');
            var state = document.getElementById('ud-state');
            var program = document.getElementById('ud-program');
            var count = document.getElementById('ud-result-count');
            var empty = document.getElementById('ud-empty');
            var reset = document.getElementById('ud-reset');

            function applyFilters() {
                var term = search.value.trim().toLowerCase();
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var matchesSearch = !term || card.dataset.search.toLowerCase().indexOf(term) !== -1;
                    var matchesState = !state.value || card.dataset.state === state.value;
                    var cardCourses = card.dataset.courses ? card.dataset.courses.split(',') : [];
                    var matchesProgram = !program.value || cardCourses.indexOf(program.value) !== -1;
                    var visible = matchesSearch && matchesState && matchesProgram;

                    card.hidden = !visible;
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                count.textContent = visibleCount + ' ' + (visibleCount === 1 ? 'university' : 'universities');
                empty.hidden = visibleCount !== 0;
            }

            search.addEventListener('input', applyFilters);
            state.addEventListener('change', applyFilters);
            program.addEventListener('change', applyFilters);
            reset.addEventListener('click', function () {
                search.value = '';
                state.value = '';
                program.value = '';
                applyFilters();
            });
        }());
    </script>
@endsection
