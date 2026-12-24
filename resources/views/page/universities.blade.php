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

    @php
        $directoryDetails = config('university-directory.details', []);
        $directoryStates = $universities->pluck('state')->filter()->unique()->sort();
        $directoryCourseIds = $universities->flatMap(function ($university) {
            $ids = json_decode($university->courses, true);

            return is_array($ids) ? $ids : [];
        })->unique();
        $directoryCourses = $courses->whereIn('id', $directoryCourseIds)->sortBy('name');
        $directoryUniversityCount = $universities->count();
        $directoryModeCounts = $universities->countBy(function ($university) use ($directoryDetails) {
            return strtolower($directoryDetails[$university->slug]['mode'] ?? '');
        });
    @endphp

    <main class="uni-directory">
        <section class="ud-directory" aria-label="Partner university directory">
            <div class="ud-wrap ud-layout">
                <div class="ud-listing">
                    <div class="ud-list-head">
                        <h2 id="ud-result-count" role="status" aria-live="polite">
                            {{ $directoryUniversityCount }} {{ \Illuminate\Support\Str::plural('university', $directoryUniversityCount) }}
                        </h2>
                        <!-- <div class="ud-tabs" role="group" aria-label="Filter by learning mode">
                            <button type="button" data-filter="all" aria-pressed="true">All ({{ $directoryUniversityCount }})</button>
                            <button type="button" data-filter="classroom" aria-pressed="false">Classroom ({{ $directoryModeCounts->get('classroom', 0) }})</button>
                            <button type="button" data-filter="online" aria-pressed="false">Online ({{ $directoryModeCounts->get('online', 0) }})</button>
                        </div> -->
                    </div>

                    <div class="ud-cards" id="ud-cards">
                        @foreach ($universities as $university)
                            @php
                                $universityCourseIds = json_decode($university->courses, true);
                                $universityCourseIds = is_array($universityCourseIds) ? $universityCourseIds : [];
                                $universityCourses = $directoryCourses->whereIn('id', $universityCourseIds);
                                $universityImage = $university->featured_image ? getSizedImage($university->featured_image) : false;
                                $universityDetails = $directoryDetails[$university->slug] ?? [];
                                $directoryMode = strtolower($universityDetails['mode'] ?? '');
                                $displayLocation = $universityDetails['location'] ?? ($university->location ?: collect([$university->city, $university->state])->filter()->implode(', ') ?: 'Location not listed');
                                $displayProgrammes = collect($universityDetails['programmes'] ?? $universityCourses->pluck('name')->all());
                                $programCount = $displayProgrammes->count();
                                $searchText = strtolower(implode(' ', array_filter([
                                    $university->name,
                                    $university->city,
                                    $university->state,
                                    $displayLocation,
                                    $universityDetails['mode'] ?? '',
                                    strip_tags($university->excerpt ?? ''),
                                    $displayProgrammes->implode(' '),
                                    collect($universityDetails['credentials'] ?? [])->pluck('label')->implode(' '),
                                ])));
                            @endphp
                            <article
                                class="ud-card"
                                data-mode="{{ $directoryMode }}"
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
                                    <div class="ud-mode-line">
                                        @if ($directoryMode)
                                            <span class="ud-mode {{ $directoryMode }}">
                                                <i class="{{ $directoryMode === 'online' ? 'ri-global-line' : 'ri-building-4-line' }}" aria-hidden="true"></i>
                                                {{ $directoryMode === 'online' ? 'Online learning' : 'Classroom training' }}
                                            </span>
                                            <span class="ud-dot" aria-hidden="true"></span>
                                        @endif
                                        <span>{{ $university->state ?: $university->city ?: 'Location not listed' }}</span>
                                    </div>
                                    <h3 class="ud-card-title">
                                        <a href="{{ route('university', $university->slug) }}">{{ $university->name }}</a>
                                    </h3>
                                    <p class="ud-address">
                                        <i class="ri-map-pin-2-line" aria-hidden="true"></i>
                                        <span>{{ $displayLocation }}<span class="sr-only">, India</span></span>
                                    </p>
                                    @if ($university->excerpt)
                                        <p class="ud-excerpt">{{ strip_tags($university->excerpt) }}</p>
                                    @endif
                                    <p class="ud-programs-heading">
                                        <i class="ri-book-2-line" aria-hidden="true"></i>
                                        <span><strong>{{ $programCount }} {{ \Illuminate\Support\Str::plural('degree programme', $programCount) }}</strong> with SkillVarsity</span>
                                    </p>
                                    <p class="ud-program-names">
                                        @forelse ($displayProgrammes as $programme)
                                            @if (!$loop->first)<span class="ud-program-separator">·</span>@endif
                                            {{ $programme }}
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



                                    @if (!empty($universityDetails['credentials']))
                                        <div class="ud-credentials" aria-label="Accreditations and recognitions">
                                            @foreach ($universityDetails['credentials'] as $credential)
                                                <span class="ud-credential {{ $credential['type'] ?? '' }}">
                                                    @if (in_array($credential['type'] ?? '', ['grade', 'unverified']))
                                                        <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                                                    @endif
                                                    {{ $credential['label'] }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if (!empty($universityDetails['sources']))
                                        <details class="ud-sources">
                                            <summary>Sources &amp; verification notes</summary>
                                            <p>
                                                @foreach ($universityDetails['sources'] as $source)
                                                    @if (!$loop->first)<span aria-hidden="true"> · </span>@endif
                                                    <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer">{{ $source['label'] }}</a>
                                                @endforeach
                                            </p>
                                            @if (!empty($universityDetails['note']))
                                                <p>{{ $universityDetails['note'] }}</p>
                                            @endif
                                        </details>
                                    @endif
                                </div>

                                <div class="ud-actions">
                                    <a class="ud-button ud-button-primary" href="{{ route('university', $university->slug) }}">
                                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                                        View University
                                    </a>
                                    <a class="ud-button ud-button-outline" href="mailto:{{ config('university-directory.contact.email') }}?subject={{ rawurlencode('Request brochure - ' . $university->slug) }}">
                                        <i class="ri-file-text-line" aria-hidden="true"></i>
                                        Request Brochure
                                    </a>
                                    <a class="ud-expert" href="tel:{{ config('university-directory.contact.phone') }}">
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
                    <p class="ud-footnote">{{ config('university-directory.footnote') }} <a href="https://deb.ugc.ac.in/" target="_blank" rel="noopener noreferrer">UGC-DEB</a>.</p>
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
                    <p class="ud-filter-note">Search by university, location or programme, or filter by learning mode. Reset to see all partners.</p>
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
            var $modeTabs = $('.ud-tabs button');
            var activeMode = 'all';

            function applyFilters() {
                var term = $search.val().trim().toLowerCase();
                var visibleCount = 0;

                $cards.each(function () {
                    var $card = $(this);
                    var cardProgrammes = ($card.attr('data-programmes') || '').split(',');
                    var matchesSearch = !term || $card.attr('data-search').toLowerCase().indexOf(term) !== -1;
                    var matchesState = !$state.val() || $card.attr('data-state') === $state.val();
                    var matchesProgramme = !$program.val() || $.inArray($program.val(), cardProgrammes) !== -1;
                    var matchesMode = activeMode === 'all' || $card.attr('data-mode') === activeMode;
                    var visible = matchesSearch && matchesState && matchesProgramme && matchesMode;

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
            $modeTabs.on('click', function () {
                activeMode = $(this).attr('data-filter');
                $modeTabs.attr('aria-pressed', 'false');
                $(this).attr('aria-pressed', 'true');
                applyFilters();
            });
            $('#ud-reset').on('click', function () {
                $search.val('');
                $state.val('');
                $program.val('');
                activeMode = 'all';
                $modeTabs.attr('aria-pressed', 'false').filter('[data-filter="all"]').attr('aria-pressed', 'true');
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

            applyFilters();
        });
    </script>
@endsection