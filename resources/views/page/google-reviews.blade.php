@extends('layouts.main')
@section('content')
@php 
    $selectedCenterId = request('center_id', '');
    $selectedCourseId = request('course_id', '');
    $selectedRating   = request('rating', '');
    $googleReviews    = getGoogleReviews($selectedCenterId, $selectedCourseId, 27, 0, ['rating' => $selectedRating]);
    $filterCenters    = getInstitutes();
    $filterCourses    = get_courses();
    $avatarColors     = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];
@endphp

<!-- Start of Breadcrumb Banner Section -->
<section id="breadcrumb" class="inner-banner relative-position backgroud-style {{ $contentMain->banner_image }}" style="background-image: url({{ getSizedImage('',$contentMain->banner_image) }});">
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="inner-banner-breadcrumb">
                    <span class="breadcrumbElement"> 
                        <a href="{{ url('/') }}">Home</a> 
                    </span>
                    <span class="breadcrumbElement"> 
                        <i class="fas fa-chevron-right"></i>
                    </span> 
                    <span class="breadcrumbElement"> 
                        Google Reviews
                    </span>
                </div>
                <div class="inner-banner-content">
                    <div class="inner-banner-title">
                        <h1>Google Reviews & Ratings</h1>
                    </div>
                    <div class="inner-banner-description">
                        Discover authentic Google reviews, placement journeys, and ratings from our verified students across India.
                    </div>
                </div>
            </div>
            <div class="col-md-3">
            </div>
        </div>
    </div>
</section>
<!-- End of Breadcrumb Banner Section -->

<!-- Start of Google Reviews Main Section -->
<section class="google-reviews-section">
    <div class="container">
        <div class="g-summary-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-4 col-md-5 text-center text-md-start">
                    <div class="g-brand-badge">
                        <svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Google Business Profile </span>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-center justify-content-md-start gap-3">
                        <div class="g-rating-big">{{ $googleReviews->rating }}</div>
                        <div>
                            <div class="g-stars-row">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="g-total-label">Based on {{ number_format($googleReviews->total) }} reviews</div>
                        </div>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        <i class="fas fa-check-circle text-success me-1"></i> 100% Authentic Student Feedback Pan-India
                    </p>
                </div>
                <div class="col-lg-5 col-md-7">
                    <div class="g-histogram">
                        @foreach($googleReviews->starCountsinPercents as $key => $value)
                            <div class="g-hist-row" data-rating="{{ $key }}" style="cursor: pointer;" title="Click to filter by {{ $key }} stars">
                                <span class="g-hist-num">{{ $key }}</span>
                                <i class="fas fa-star g-hist-star"></i>
                                <div class="g-hist-track">
                                    <div class="g-hist-fill" style="width: {{ $value }}%;"></div>
                                </div>
                                <span class="g-hist-pct">{{ $value }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-3 col-md-12">
                    <div class="g-action-box">
                        <a href="https://search.google.com/local/writereview?placeid={{ $placeData['place_id'] ?? 'ChIJZy0u3W53AjoRQ1ZJpw_lQGY' }}" target="_blank" rel="noopener noreferrer" class="g-btn-write-review">
                            <i class="fas fa-pen"></i> Write a Review
                        </a>
                        <ul class="g-trust-list">
                            <li><i class="fas fa-check"></i> 100+ Centers Across India </li>
                            <li><i class="fas fa-check"></i> 30+ Years Educational Legacy </li>
                            <li><i class="fas fa-check"></i> Any Time Job (ATJ) Card </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="g-toolbar">
            <!-- Top Row: Center, Course, Rating Dropdown Filters -->
            <div class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-4 col-12">
                    <label for="centerFilterSelect" class="g-filter-label">
                        <i class="fas fa-map-marker-alt text-danger"></i> Center
                    </label>
                    <div class="g-select-wrap">
                        <select id="centerFilterSelect" name="center_id" class="g-filter-select">
                            <option value="">All Centers</option>
                            @foreach($filterCenters as $c)
                                <option value="{{ $c->id }}" {{ ($selectedCenterId == $c->id || $selectedCenterId == ($c->uuid ?? '')) ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down g-select-arrow"></i>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-12">
                    <label for="courseFilterSelect" class="g-filter-label">
                        <i class="fas fa-graduation-cap text-primary"></i> Course
                    </label>
                    <div class="g-select-wrap">
                        <select id="courseFilterSelect" name="course_id" class="g-filter-select">
                            <option value="">All Courses</option>
                            @foreach($filterCourses as $course)
                                <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down g-select-arrow"></i>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-12">
                    <label for="ratingFilterSelect" class="g-filter-label">
                        <i class="fas fa-star text-warning"></i> Rating
                    </label>
                    <div class="g-select-wrap">
                        <select id="ratingFilterSelect" name="rating" class="g-filter-select">
                            <option value="">All Ratings</option>
                            @for($star = 5; $star >= 1; $star--)
                                <option value="{{ $star }}" {{ (string) $selectedRating === (string) $star ? 'selected' : '' }}>
                                    {{ $star }} {{ $star === 1 ? 'Star' : 'Stars' }}
                                </option>
                            @endfor
                        </select>
                        <i class="fas fa-chevron-down g-select-arrow"></i>
                    </div>
                </div>

                <div class="col-lg-2 col-md-12 col-12">
                    <button type="button" id="resetFiltersBtn" class="g-reset-btn w-100" onclick="resetAllFilters()">
                        <i class="fas fa-undo-alt"></i> Reset
                    </button>
                </div>
            </div>

            <div class="g-toolbar-divider"></div>

            <!-- Bottom Row: Quick Filter Chips -->
            <div class="g-chips-container">
                <span class="g-chips-label">Quick Filters:</span>
                <span class="g-chip active" data-filter="all">
                    All Reviews ({{ $googleReviews->total }})
                </span>
                <span class="g-chip" data-filter="5star">
                    <i class="fas fa-star text-warning"></i> 5 Stars Only
                </span>
                <span class="g-chip" data-filter="rating" data-rating-val="4">
                    <i class="fas fa-star text-warning"></i> 4 Stars
                </span>
                <span class="g-chip" data-filter="photos">
                    <i class="fas fa-camera text-primary"></i> With Photos
                </span>
                <span class="g-chip" data-filter="course" data-keyword="digital marketing">
                    Digital Marketing
                </span>
                <span class="g-chip" data-filter="course" data-keyword="seo">
                    SEO
                </span>
                <span class="g-chip" data-filter="course" data-keyword="social media">
                    Social Media
                </span>
                <span class="g-chip" data-filter="course" data-keyword="google ads">
                    Google Ads
                </span>
                <span class="g-chip" data-filter="course" data-keyword="performance marketing">
                    Performance Marketing
                </span>
            </div>
        </div>

        <div class="g-reviews-wrapper">
            <div id="reviewsFilterLoader" class="g-filter-loader d-none" aria-live="polite">
                <div class="g-filter-loader-box">
                    <span class="spinner-border text-primary" role="status" aria-hidden="true"></span>
                    <span>Loading reviews...</span>
                </div>
            </div>

            <div class="g-reviews-grid" id="reviewsContainer">
                @foreach($googleReviews->reviews as $index => $rev)
                    @include('components.google-review-card', ['rev' => $rev, 'index' => $index, 'avatarColors' => $avatarColors])
                @endforeach
            </div>
        </div>

        <!-- Hidden Empty Search Result Indicator -->
        <div id="noMatchMessage" class="g-empty-state d-none mt-4">
            <i class="fas fa-search"></i>
            <h5>No matching Google reviews found</h5>
            <p class="text-muted">Try clearing your search keyword or selecting a different filter.</p>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill mt-2" onclick="resetAllFilters()">
                Reset All Filters
            </button>
        </div>

        <!-- Load More Pagination Button (at end of section) -->
        <div class="text-center mt-5 mb-3"
             id="loadMoreSection"
             data-url="{{ route('index-reviews') }}"
             data-center-id="{{ $selectedCenterId }}"
             data-course-id="{{ $selectedCourseId }}"
             data-rating="{{ $selectedRating }}"
             data-limit="27"
             data-offset="{{ $googleReviews->reviews->count() }}"
             data-total="{{ $googleReviews->total }}">
            <button type="button" class="g-load-more-btn {{ !$googleReviews->has_more ? 'd-none' : '' }}" id="loadMoreBtn" onclick="loadMoreReviews()">
                <span class="spinner-border spinner-border-sm d-none me-2" id="loadMoreSpinner" role="status" aria-hidden="true"></span>
                <span id="loadMoreBtnText"><i class="fas fa-sync-alt me-2"></i> Load More Reviews</span>
            </button>
            <div class="g-pagination-status" id="paginationStatus">
                Showing <span id="displayedCount">{{ $googleReviews->reviews->count() }}</span> of <span id="totalFilteredCount">{{ $googleReviews->total }}</span> reviews
            </div>
        </div>
    </div>
</section>
<!-- End of Google Reviews Main Section -->

<!-- Photo Lightbox Modal -->
<div id="photoLightbox" class="g-photo-lightbox" onclick="closeLightbox(event)">
    <div class="g-lightbox-content">
        <button type="button" class="g-lightbox-close" onclick="closeLightboxDirect()">&times;</button>
        <img id="lightboxImg" src="" alt="Google Review Photo">
    </div>
</div>
@endsection
@section('script')
<script src="{{ url('/assets/frontend/js/google-reviews.js') }}"></script>
@endsection
