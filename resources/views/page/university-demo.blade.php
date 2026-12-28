@extends('layouts.main')
@section('content')
    @php
        $directoryStates = $universities->pluck('state')->filter()->unique()->sort();
        $directoryCourseIds = $universities->flatMap(function ($university) {
            $ids = json_decode($university->courses, true);

            return is_array($ids) ? $ids : [];
        })->unique();
        $directoryCourses = $courses->whereIn('id', $directoryCourseIds)->sortBy('name');
        $directoryUniversityCount = $universities->count();
    @endphp

    <main class="uni-directory">
        <section class="ud-hero">
            <div class="ud-wrap">
                <nav class="ud-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('website') }}">Home</a>
                    <span aria-hidden="true"> / </span>
                    <span>{{ $contentMain->name }}</span>
                </nav>
                <p class="ud-eyebrow">Our university partners</p>
                <h1>{{ $contentMain->name }}</h1>
                <p class="ud-hero-copy">{{ $contentMain->excerpt ?: 'Find your preferred university, compare campus locations and explore the degree programmes listed with SkillVarsity.' }}</p>
            </div>
        </section>

        <section class="ud-directory" aria-label="Partner university directory">
            <div class="ud-wrap ud-layout">
                <div class="ud-listing">
                    <div class="ud-list-head">
                        <h2 id="ud-result-count" role="status" aria-live="polite">
                            {{ $directoryUniversityCount }} {{ \Illuminate\Support\Str::plural('university', $directoryUniversityCount) }}
                        </h2>
                    </div>

                    <div class="ud-cards" id="ud-cards">
                        @foreach ($universities as $university)
                            @php
                                $universityCourseIds = json_decode($university->courses, true);
                                $universityCourseIds = is_array($universityCourseIds) ? $universityCourseIds : [];
                                $universityCourses = $directoryCourses->whereIn('id', $universityCourseIds);
                                $universityImage = $university->featured_image ? getSizedImage($university->featured_image) : false;
                                $programCount = $universityCourses->count();
                                $searchText = strtolower(implode(' ', array_filter([
                                    $university->name,
                                    $university->city,
                                    $university->state,
                                    $university->location,
                                    strip_tags($university->excerpt ?? ''),
                                    $universityCourses->pluck('name')->implode(' '),
                                ])));
                            @endphp
                            <article
                                class="ud-card"
                                data-state="{{ strtolower($university->state ?? '') }}"
                                data-programmes="{{ implode(',', $universityCourses->pluck('id')->all()) }}"
                                data-search="{{ $searchText }}"
                            >
                                <a class="ud-photo" href="{{ route('university', $university->slug) }}" aria-label="Explore {{ $university->name }}">
                                    @if ($universityImage)
                                        <img src="{{ $universityImage }}" alt="{{ $university->name }} campus" loading="lazy" width="320" height="240">
                                        <span class="ud-photo-placeholder" hidden>
                                            <i class="ri-building-4-line" aria-hidden="true"></i>
                                            Campus photograph unavailable<br>{{ $university->name }}
                                        </span>
                                    @else
                                        <span class="ud-photo-placeholder">
                                            <i class="ri-building-4-line" aria-hidden="true"></i>
                                            {{ $university->name }}
                                        </span>
                                    @endif
                                </a>

                                <div class="ud-card-main">
                                    <h3 class="ud-card-title">
                                        <a href="{{ route('university', $university->slug) }}">{{ $university->name }}</a>
                                    </h3>
                                    <p class="ud-address">
                                        <i class="ri-map-pin-2-line" aria-hidden="true"></i>
                                        <span>{{ $university->location ?: collect([$university->city, $university->state])->filter()->implode(', ') ?: 'Location not listed' }}<span class="sr-only">, India</span></span>
                                    </p>
                                    @if ($university->excerpt)
                                        <p class="ud-excerpt">{{ strip_tags($university->excerpt) }}</p>
                                    @endif
                                    <p class="ud-programs-heading">
                                        <i class="ri-book-2-line" aria-hidden="true"></i>
                                        <span><strong>{{ $programCount }} {{ \Illuminate\Support\Str::plural('degree programme', $programCount) }}</strong> with SkillVarsity</span>
                                    </p>
                                    <p class="ud-program-names">
                                        @forelse ($universityCourses as $course)
                                            @if (!$loop->first)<span class="ud-program-separator">·</span>@endif
                                            {{ $course->name }}
                                        @empty
                                            <span>No programmes are currently listed.</span>
                                        @endforelse
                                    </p>

                                    <div class="credentials">
                                        <ul aria-label="Accreditations and recognitions">
                                            <li data-status="grade">NAAC A</li>
                                            <li>UGC recognised</li>
                                            <li>AIU member</li>
                                            <li>AICTE*</li>
                                        </ul>
                                    </div>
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
                        <label for="ud-query">University name or city</label>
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
                    <p class="ud-filter-note">Search by university, location or programme, or reset filters to see all partners.</p>
                </aside>
            </div>
        </section>

    </main>

@endsection

@section('scripts')
    <script>
        jQuery(function ($) {
            var $cards = $('.ud-card');
            var $search = $('#ud-query');
            var $state = $('#ud-state');
            var $program = $('#ud-program');
            var $count = $('#ud-result-count');
            var $empty = $('#ud-empty');
            function applyFilters() {
                var term = $search.val().trim().toLowerCase();
                var visibleCount = 0;

                $cards.each(function () {
                    var $card = $(this);
                    var cardProgrammes = ($card.attr('data-programmes') || '').split(',');
                    var matchesSearch = !term || $card.attr('data-search').toLowerCase().indexOf(term) !== -1;
                    var matchesState = !$state.val() || $card.attr('data-state') === $state.val();
                    var matchesProgramme = !$program.val() || $.inArray($program.val(), cardProgrammes) !== -1;
                    var visible = matchesSearch && matchesState && matchesProgramme;

                    $card.prop('hidden', !visible);
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                $count.text(visibleCount + ' ' + (visibleCount === 1 ? 'university' : 'universities'));
                $empty.prop('hidden', visibleCount !== 0);
            }

            $search.on('input', applyFilters);
            $state.add($program).on('change', applyFilters);
            $('#ud-reset').on('click', function () {
                $search.val('');
                $state.val('');
                $program.val('');
                applyFilters();
            });

            $('.ud-photo img').each(function () {
                var $image = $(this);

                function showFallback() {
                    $image.prop('hidden', true);
                    $image.next('.ud-photo-placeholder').prop('hidden', false);
                }

                $image.on('error', showFallback);
                if (this.complete && this.naturalWidth === 0) {
                    showFallback();
                }
            });
        });
    </script>
@endsection
