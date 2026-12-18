@php
    $colors = $avatarColors ?? ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];
    $cardIndex = $index ?? 0;
    $centerName = $rev->institute->name ?? 'IDCM';
    $centerSlug = $rev->institute->slug ?? null;
    $centerUrl = $centerSlug ? route('view-institute', $centerSlug) : 'javascript:void(0)';
    $reviewBody = $rev->comment ?: ($rev->review_text ?? '');
    $authorInitial = strtoupper(substr(trim($rev->author_name ?? 'G'), 0, 1)) ?: 'G';
@endphp

<div class="g-review-card" data-rating="{{ (int) round($rev->rating) }}">
    <div>
        <!-- Top Header: Reviewer Info + Google Icon -->
        <div class="g-card-top">
            <div class="g-reviewer-info">
                <div class="g-avatar">
                    @if(!empty($rev->profile_photo_url))
                        <img src="{{ $rev->profile_photo_url }}" alt="{{ $rev->author_name }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="g-avatar-letter" style="background: {{ $colors[$cardIndex % 7] }}; display: none;">{{ $authorInitial }}</div>
                    @else
                        <div class="g-avatar-letter" style="background: {{ $colors[$cardIndex % 7] }};">{{ $authorInitial }}</div>
                    @endif
                </div>
                <div class="g-rev-user">
                    <div class="g-author-name">{{ $rev->author_name }}</div>
                    <div class="g-author-badge">
                        <i class="fas fa-check-circle text-primary" style="font-size: 11px;"></i> {{ $rev->badge ?? 'Verified Student' }}
                        @if(!empty($rev->institute->name))
                            <span class="text-muted ms-1">&middot;
                                <a href="{{ $centerUrl }}" class="g-center-link text-decoration-none text-muted" title="View {{ $centerName }} Details">{{ $centerName }}</a>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <svg class="g-google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
            </svg>
        </div>

        <!-- Stars, Relative Time & Center Location -->
        <div class="g-card-stars-row">
            <div class="g-card-stars">
                @for($s = 1; $s <= 5; $s++)
                    @if($s <= $rev->rating)
                        <i class="fas fa-star"></i>
                    @elseif($s - 0.5 <= $rev->rating)
                        <i class="fas fa-star-half-alt"></i>
                    @else
                        <i class="far fa-star text-muted opacity-50"></i>
                    @endif
                @endfor
            </div>
            <span class="g-card-time">{{ !empty($rev->review_time) ? timeAgo($rev->review_time) : ($rev->relative_time_description ?? 'Recently') }}</span>
            @if(!empty($rev->institute->name))
                <a href="{{ $centerUrl }}" class="g-center-pill g-center-link" title="Training Center: {{ $centerName }}">
                    <i class="fas fa-map-marker-alt"></i> {{ $centerName }}
                </a>
            @endif
        </div>

        <!-- Center Name on Review Card -->
        <div class="g-review-center-bar">
            <i class="fas fa-map-marker-alt text-danger"></i>
            <span class="g-center-label">Center:</span>
            <a href="{{ $centerUrl }}" class="g-center-title g-center-link" title="View {{ $centerName }} Center Details">
                <strong class="g-center-title">{{ $centerName }}</strong>
            </a>
        </div>

        <!-- Course Tag -->
        @if(!empty($rev->course_tag))
            <div class="g-course-tag">
                <i class="fas fa-graduation-cap me-1"></i> {{ $rev->course_tag }}
            </div>
        @endif

        <!-- Review Text with Expand / Collapse -->
        <div class="g-review-body">
            @if(strlen($reviewBody) > 220)
                <span class="g-text-preview">{{ Str::limit($reviewBody, 200) }}</span>
                <span class="g-text-full d-none">{{ $reviewBody }}</span>
                <button type="button" class="g-read-more-btn" onclick="toggleReadMore(this)">More</button>
            @else
                {{ $reviewBody }}
            @endif
        </div>

        <!-- Response from Business Owner (Google My Business Style) -->
        @if(!empty($rev->response_from_owner))
            <div class="g-owner-reply-box">
                <div class="g-owner-reply-header">
                    <span class="g-owner-reply-title">
                        <i class="fas fa-reply"></i> Response from the owner
                    </span>
                    <span class="g-owner-reply-time">
                        {{ $rev->response_time instanceof \Carbon\Carbon ? $rev->response_time->diffForHumans() : ($rev->response_time ?? 'Owner') }}
                    </span>
                </div>
                <p class="g-owner-reply-text">{{ $rev->response_from_owner }}</p>
            </div>
        @endif
    </div>

    <!-- Card Footer -->
    <div class="g-card-footer">
        <button type="button" class="g-helpful-btn" onclick="toggleHelpful(this)">
            <i class="far fa-thumbs-up"></i> Helpful (<span class="g-helpful-count">{{ $rev->likes_count ?? 0 }}</span>)
        </button>
        <span class="g-card-google-verified">
            <i class="fab fa-google text-danger"></i> Verified Google Review
        </span>
    </div>
</div>
