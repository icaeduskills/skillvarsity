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
        <section class="directory" aria-label="Partner university directory">
            <div class="listing">
                <div class="list-head">
                    <h2 id="result-count" role="status" aria-live="polite">
                        {{ $directoryUniversityCount }} {{ \Illuminate\Support\Str::plural('university', $directoryUniversityCount) }}
                    </h2>
                    <div class="tabs" role="group" aria-label="Filter by learning mode">
                        <button type="button" data-filter="All" aria-pressed="true">All ({{ $directoryUniversityCount }})</button>
                        <button type="button" data-filter="Classroom" aria-pressed="false">Classroom ({{ $directoryModeCounts->get('classroom', 0) }})</button>
                        <button type="button" data-filter="Online" aria-pressed="false">Online ({{ $directoryModeCounts->get('online', 0) }})</button>
                    </div>
                </div>

                <div class="results" id="results">
                    @foreach ($universities as $university)
                        @php
                            $universityCourseIds = json_decode($university->courses, true);
                            $universityCourseIds = is_array($universityCourseIds) ? $universityCourseIds : [];
                            $universityCourses = $directoryCourses->whereIn('id', $universityCourseIds);
                            $universityImage = $university->featured_image ? getSizedImage($university->featured_image) : false;
                            $universityDetails = $directoryDetails[$university->slug] ?? [];
                            $directoryMode = $universityDetails['mode'] ?? '';
                            $displayLocation = $universityDetails['location'] ?? ($university->location ?: collect([$university->city, $university->state])->filter()->implode(', ') ?: 'Location not listed');
                            $displayProgrammes = collect($universityDetails['programmes'] ?? $universityCourses->pluck('name')->all());
                            $programCount = $displayProgrammes->count();
                        @endphp
                        <article
                            class="uni-card"
                            data-mode="{{ $directoryMode }}"
                            data-state="{{ $university->state }}"
                            data-programs="{{ $displayProgrammes->implode(' | ') }}"
                            id="{{ $university->slug }}"
                        >
                            <a class="photo" href="{{ route('university', $university->slug) }}" aria-label="Explore {{ $university->name }}">
                                @if ($universityImage)
                                    <img src="{{ $universityImage }}" alt="{{ $university->name }} campus" loading="lazy" width="320" height="240">
                                    <span class="photo-fallback" hidden>Campus photograph unavailable<br><small>{{ $university->name }}</small></span>
                                @else
                                    <span class="photo-fallback">{{ $university->name }}</span>
                                @endif
                            </a>
                            <div class="uni-main">
                                <div class="mode-line">
                                    @if ($directoryMode)
                                        <span class="mode {{ strtolower($directoryMode) }}">
                                            <i class="{{ strtolower($directoryMode) === 'online' ? 'ri-global-line' : 'ri-building-4-line' }}" aria-hidden="true"></i>
                                            {{ $directoryMode === 'Online' ? 'Online learning' : 'Classroom training' }}
                                        </span>
                                        <span class="dot" aria-hidden="true"></span>
                                    @endif
                                    <span>{{ $university->state ?: $university->city ?: 'Location not listed' }}</span>
                                </div>
                                <h2><a href="{{ route('university', $university->slug) }}">{{ $university->name }}</a></h2>
                                <p class="address">
                                    <i class="ri-map-pin-2-line" aria-hidden="true"></i>
                                    <span>{{ $displayLocation }}<span class="sr-only">, India</span></span>
                                </p>
                                <div class="partner">
                                    <i class="ri-book-2-line" aria-hidden="true"></i>
                                    <span><strong>{{ $programCount }} {{ \Illuminate\Support\Str::plural('degree programme', $programCount) }}</strong> with SkillVarsity</span>
                                </div>
                                <p class="program-names">
                                    @forelse ($displayProgrammes as $programme)
                                        @if (!$loop->first)<span class="sep">·</span>@endif
                                        {{ $programme }}
                                    @empty
                                        No programmes are currently listed.
                                    @endforelse
                                </p>
                                @if (!empty($universityDetails['credentials']))
                                    <div class="credentials" aria-label="Accreditations and recognitions">
                                        @foreach ($universityDetails['credentials'] as $credential)
                                            <span class="credential {{ $credential['type'] ?? '' }}">
                                                @if (in_array($credential['type'] ?? '', ['grade', 'unverified']))
                                                    <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                                                @endif
                                                {{ $credential['label'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                @if (!empty($universityDetails['sources']))
                                    <details class="sources">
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
                            <div class="actions">
                                <a class="btn primary" href="{{ route('university', $university->slug) }}">
                                    <i class="ri-arrow-right-line" aria-hidden="true"></i>View University
                                </a>
                                <a class="btn outline" href="mailto:{{ config('university-directory.contact.email') }}?subject={{ rawurlencode('Request brochure - ' . $university->slug) }}">
                                    <i class="ri-file-text-line" aria-hidden="true"></i>Request Brochure
                                </a>
                                <a class="expert" href="tel:{{ config('university-directory.contact.phone') }}">
                                    <i class="ri-headphone-line" aria-hidden="true"></i>Talk to Expert
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div id="empty" class="empty" hidden>No universities match your filters. Try another search or reset the filters.</div>
                <p class="footnote">{{ config('university-directory.footnote') }} <a href="https://deb.ugc.ac.in/" target="_blank" rel="noopener noreferrer">UGC-DEB</a>. Sources checked 21 December 2026.</p>
            </div>
        </section>
    </main>
@endsection

@section('scripts')
    <script>
        jQuery(function ($) {
            var $cards = $('.uni-directory .uni-card');
            var $tabs = $('.uni-directory .tabs button');
            var $count = $('#result-count');
            var $empty = $('#empty');
            var activeMode = 'All';

            function applyFilters() {
                var visibleCount = 0;

                $cards.each(function () {
                    var $card = $(this);
                    var visible = activeMode === 'All' || $card.attr('data-mode') === activeMode;

                    $card.prop('hidden', !visible);
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                $count.text(visibleCount + ' ' + (visibleCount === 1 ? 'university' : 'universities'));
                $empty.prop('hidden', visibleCount !== 0);
            }

            $tabs.on('click', function () {
                activeMode = $(this).attr('data-filter');
                $tabs.attr('aria-pressed', 'false');
                $(this).attr('aria-pressed', 'true');
                applyFilters();
            });

            $('.uni-directory .photo img').each(function () {
                var $image = $(this);

                function showFallback() {
                    $image.prop('hidden', true);
                    $image.next('.photo-fallback').prop('hidden', false);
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