@extends('administrator.layouts.admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumbs & Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold py-1 mb-1">
                <span class="text-muted fw-light">Administrator /</span> Google My Business (GMB) Posts
            </h4>
            <p class="text-muted mb-0">Create bulk posts as drafts across business places, proofread, and publish live to Google Business Profile.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Bulk Post Modal Trigger Button -->
            <a href="#bulk-post-model" data-bs-toggle="modal" data-bs-target="#bulk-post-model" class="btn btn-primary shadow-sm" title="Create Bulk GMB Posts for Multiple Business Places">
                <i class="bx bx-plus-circle me-1"></i> Create Bulk Posts
            </a>

            @if($isConnected)
                <span class="badge bg-label-success py-2 px-3">
                    <i class="bx bx-check-circle me-1"></i> Google Connected
                </span>
                <a href="{{ route('admin-sync-posts') }}" class="btn btn-outline-primary" onclick="return confirm('Fetch and sync all live GMB posts across all locations?');">
                    <i class="bx bx-refresh me-1"></i> Sync Live Posts
                </a>
            @else
                <span class="badge bg-label-warning py-2 px-3">
                    <i class="bx bx-error-circle me-1"></i> Google Disconnected
                </span>
                <a href="{{ route('admin-google-auth') }}" class="btn btn-danger">
                    <i class="bx bxl-google me-1"></i> Connect Google Account
                </a>
            @endif

            <a href="{{ route('admin-reviews') }}" class="btn btn-outline-secondary" title="Go to Google Reviews Management">
                <i class="bx bxs-star me-1"></i> Google Reviews
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(!$isConnected)
        <div class="alert alert-warning alert-dismissible shadow-sm border-start border-warning border-4 mb-4" role="alert">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <i class="bx bxl-google fs-2 me-3 text-danger"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Google Business Profile Disconnected</h6>
                        <p class="mb-0 small">
                            Your Google account is not currently connected. Posts created or published now will be active on your <strong>website portal and center pages</strong> with Google Search fallback links, but <strong>will not appear on your Google Business Profile</strong> until you connect your Google Account.
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin-google-auth') }}" class="btn btn-danger btn-sm text-nowrap">
                    <i class="bx bxl-google me-1"></i> Connect Google Account
                </a>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bx bx-error me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ !request()->has('tab') && !request()->has('status') ? 'border-primary border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Total GMB Posts</span>
                            <div class="avatar avatar-sm bg-label-primary rounded p-2">
                                <i class="bx bxl-google fs-4"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-primary fw-bold">{{ number_format($stats['total_posts'] ?? 0) }}</h3>
                        <small class="text-muted">All posts in system</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts', ['tab' => 'drafts']) }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ request('tab') === 'drafts' ? 'border-warning border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Drafts (Proofreading)</span>
                            <div class="avatar avatar-sm bg-label-warning rounded p-2">
                                <i class="bx bx-edit-alt fs-4 text-warning"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-warning fw-bold">{{ number_format($stats['draft_posts'] ?? 0) }}</h3>
                        <small class="text-warning fw-semibold"><i class="bx bx-time-five"></i> Needs admin proofread &amp; publish</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin-gmb-posts', ['tab' => 'published']) }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 {{ request('tab') === 'published' ? 'border-success border-2' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold text-muted">Live / Published</span>
                            <div class="avatar avatar-sm bg-label-success rounded p-2">
                                <i class="bx bx-check-shield fs-4 text-success"></i>
                            </div>
                        </div>
                        <h3 class="card-title mb-1 text-success fw-bold">{{ number_format($stats['active_posts'] ?? 0) }}</h3>
                        <small class="text-success"><i class="bx bx-show"></i> Active on web portal</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">GBP Coverage</span>
                        <div class="avatar avatar-sm bg-label-info rounded p-2">
                            <i class="bx bx-buildings fs-4 text-info"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-info fw-bold">{{ count($businessPlaces) }} Places</h3>
                    <small class="text-muted">Across {{ $stats['total_accounts'] ?? 5 }} Google accounts</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Tabs (All, Drafts, Published, Offers, Events) -->
    <div class="nav-align-top mb-4">
        <ul class="nav nav-pills flex-column flex-md-row gap-2">
            <li class="nav-item">
                <a class="nav-link {{ !request()->has('tab') || request('tab') == 'all' ? 'active' : '' }}" href="{{ route('admin-gmb-posts') }}">
                    <i class="bx bx-list-ul me-1"></i> All Posts ({{ $stats['total_posts'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'drafts' ? 'active' : '' }} position-relative" href="{{ route('admin-gmb-posts', ['tab' => 'drafts']) }}">
                    <i class="bx bx-edit-alt me-1"></i> Drafts / Proofreading
                    @if(($stats['draft_posts'] ?? 0) > 0)
                        <span class="badge rounded-pill bg-danger ms-1">{{ $stats['draft_posts'] }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'published' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'published']) }}">
                    <i class="bx bx-check-circle me-1"></i> Live / Published ({{ $stats['active_posts'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'offers' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'offers']) }}">
                    <i class="bx bx-purchase-tag me-1"></i> Special Offers ({{ $stats['total_offers'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') === 'events' ? 'active' : '' }}" href="{{ route('admin-gmb-posts', ['tab' => 'events']) }}">
                    <i class="bx bx-calendar-event me-1"></i> Events / Workshops ({{ $stats['total_events'] ?? 0 }})
                </a>
            </li>
        </ul>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin-gmb-posts') }}" class="row g-3 align-items-end">
                @if(request()->has('tab'))
                    <input type="hidden" name="tab" value="{{ request('tab') }}">
                @endif
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search Posts</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by text, center name, post ID..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter by Center</label>
                    <select name="center_id" class="form-select">
                        <option value="">All Centers</option>
                        @foreach($institutes as $c)
                            <option value="{{ $c->id }}" {{ request('center_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Topic Type</label>
                    <select name="topic_type" class="form-select">
                        <option value="">All Topics</option>
                        <option value="STANDARD" {{ strtoupper(request('topic_type')) == 'STANDARD' ? 'selected' : '' }}>What's New (Standard)</option>
                        <option value="OFFER" {{ strtoupper(request('topic_type')) == 'OFFER' ? 'selected' : '' }}>Special Offer</option>
                        <option value="EVENT" {{ strtoupper(request('topic_type')) == 'EVENT' ? 'selected' : '' }}>Event / Workshop</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Live</option>
                        <option value="0" {{ request('status') === '0' || request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'center_id', 'topic_type', 'status', 'tab']))
                        <a href="{{ route('admin-gmb-posts') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Sticky Bulk Actions Floating Bar (Visible when rows are selected) -->
    <div id="bulkActionsBar" class="card shadow border-primary border-2 mb-4 d-none">
        <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2 bg-label-primary rounded">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-square fs-4 text-primary"></i>
                <span class="fw-bold text-dark"><span id="selectedCountSpan">0</span> post(s) selected</span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Bulk Publish (publist) Button -->
                <button type="button" class="btn btn-success btn-sm fw-bold shadow-sm" onclick="submitBulkAction('publish')">
                    <i class="bx bx-check-circle me-1"></i> Publish Selected (Publist)
                </button>
                <!-- Bulk Draft Button -->
                <button type="button" class="btn btn-warning btn-sm fw-bold shadow-sm" onclick="submitBulkAction('draft')">
                    <i class="bx bx-edit-alt me-1"></i> Move to Draft
                </button>
                <!-- Bulk Delete Button -->
                <button type="button" class="btn btn-outline-danger btn-sm shadow-sm" onclick="submitBulkAction('delete')">
                    <i class="bx bx-trash me-1"></i> Delete Selected
                </button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="clearAllSelections()">
                    Clear Selection
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Bulk Action Form -->
    <form id="bulkActionForm" method="POST" action="{{ route('admin-gmb-posts-bulk-action') }}" class="d-none">
        @csrf
        <input type="hidden" name="action" id="bulkActionType" value="publish">
        <div id="bulkSelectedPostsContainer"></div>
    </form>

    <!-- GMB Posts Table -->
    @php
        $totalPosts = !empty($posts) ? $posts->total() : 0;
    @endphp
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
            <div class="d-flex align-items-center gap-3">
                <h5 class="card-title mb-0">
                    GMB Posts List <span class="badge bg-label-primary ms-1">{{ $totalPosts }}</span>
                </h5>
                @if(($stats['draft_posts'] ?? 0) > 0)
                    <form method="POST" action="{{ route('admin-gmb-posts-bulk-publish') }}" class="d-inline" onsubmit="return confirm('Are you sure you want to publish ALL {{ $stats['draft_posts'] }} draft posts live to the portal?');">
                        @csrf
                        <input type="hidden" name="all_drafts" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="bx bx-check-double me-1"></i> Publish All Drafts ({{ $stats['draft_posts'] }})
                        </button>
                    </form>
                @endif
            </div>
            <small class="text-muted">Showing {{ $totalPosts > 0 ? ($posts->firstItem() ?? 0) : 0 }} - {{ $totalPosts > 0 ? ($posts->lastItem() ?? 0) : 0 }} of {{ $totalPosts }}</small>
        </div>

        @if($totalPosts > 0)
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">
                            <input type="checkbox" id="selectAllCheckbox" class="form-check-input" title="Select All Posts on this page">
                        </th>
                        <th style="width: 80px;">Media</th>
                        <th style="width: 140px;">Topic / Type</th>
                        <th>Summary &amp; Content (Proofread)</th>
                        <th style="width: 220px;">Center / Location</th>
                        <th style="width: 140px;">Call to Action</th>
                        <th style="width: 120px;">Date</th>
                        <th style="width: 130px;">State / Status</th>
                        <th style="width: 120px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        @php
                            $topic = strtoupper($post->topic_type ?? 'STANDARD');
                            $isOffer = ($topic === 'OFFER');
                            $isEvent = ($topic === 'EVENT');
                            $isDraft = (strtoupper($post->state ?? '') === 'DRAFT' || ($post->status ?? 1) == 0);
                            $isGroup = ($post->is_group && $post->places_count > 1);

                            $img = $post->featured_image ?: ($post->image_url ?? null);
                            $centerObj = $post->center ?? null;
                            $centerTitle = $centerObj ? $centerObj->name : ($post->centre_title ?? 'Global');
                            $centerSlug = $centerObj ? $centerObj->slug : null;

                            $eventData = is_array($post->event) ? $post->event : (is_string($post->event) ? json_decode($post->event, true) : null);
                            $offerData = is_array($post->offer) ? $post->offer : (is_string($post->offer) ? json_decode($post->offer, true) : null);

                            $ctaText = $post->cta_button_text ?? null;
                            $ctaUrl = $post->cta_button_url ?: ($post->cta_url ?? null);
                            if (!$ctaText && !empty($post->call_to_action)) {
                                $action = is_array($post->call_to_action) ? ($post->call_to_action['actionType'] ?? null) : null;
                                if ($action) {
                                    $labels = ['BOOK' => 'Book Now', 'ORDER' => 'Order Online', 'SHOP' => 'Shop Now', 'LEARN_MORE' => 'Learn More', 'SIGN_UP' => 'Sign Up', 'CALL' => 'Call Now'];
                                    $ctaText = $labels[$action] ?? ucwords(strtolower(str_replace('_', ' ', $action)));
                                }
                            }
                            if (!$ctaText) {
                                $ctaText = $isOffer ? 'Claim Offer' : ($isEvent ? 'Book Now' : 'Learn More');
                            }

                            $postDate = $post->create_time ?? null;
                            if ($postDate instanceof \Carbon\Carbon) {
                                $formattedDate = $postDate->format('d M, Y');
                                $humanDate = $postDate->diffForHumans();
                            } elseif ($postDate) {
                                try {
                                    $dt = \Carbon\Carbon::parse($postDate);
                                    $formattedDate = $dt->format('d M, Y');
                                    $humanDate = $dt->diffForHumans();
                                } catch (\Exception $e) {
                                    $formattedDate = 'Recently';
                                    $humanDate = '';
                                }
                            } else {
                                $formattedDate = 'Recently';
                                $humanDate = '';
                            }
                        @endphp
                        <tr class="{{ $isDraft ? 'table-warning bg-opacity-10' : '' }}" id="post-row-{{ $post->id }}">
                            <!-- Row Checkbox for Bulk Selection -->
                            <td class="text-center">
                                @if(!empty($post->id))
                                    <input type="checkbox" name="post_ids[]" value="{{ $post->id }}" class="form-check-input post-row-checkbox" onchange="onRowCheckboxChange()">
                                @endif
                            </td>

                            <!-- Media Thumbnail -->
                            <td>
                                @if($img)
                                    <img src="{{ $img }}" alt="Post Media" class="rounded border shadow-sm" style="width: 60px; height: 50px; object-fit: cover;" onerror="this.onerror=null; this.src='https://placehold.co/120x100?text=Post';">
                                @else
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 50px;">
                                        <i class="bx bx-image fs-4"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Topic / Type -->
                            <td>
                                @if($isOffer)
                                    <span class="badge bg-label-warning px-2 py-1">
                                        <i class="bx bx-purchase-tag me-1"></i> Offer
                                    </span>
                                @elseif($isEvent)
                                    <span class="badge bg-label-info px-2 py-1">
                                        <i class="bx bx-calendar-event me-1"></i> Event
                                    </span>
                                @else
                                    <span class="badge bg-label-primary px-2 py-1">
                                        <i class="bx bx-news me-1"></i> What's New
                                    </span>
                                @endif
                                <div class="mt-1">
                                    <code class="small text-muted" style="font-size: 11px;">{{ Str::limit($post->post_id ?? 'N/A', 14) }}</code>
                                </div>
                            </td>

                            <!-- Summary & Content Details -->
                            <td>
                                <div style="max-width: 440px; white-space: normal;">
                                    <p class="mb-1 text-dark" style="font-size: 13px; line-height: 1.4;">
                                        {{ Str::limit($post->summary, 160) }}
                                    </p>
                                    @if($isOffer && !empty($offerData['couponCode']))
                                        <div class="badge bg-label-warning text-dark me-1 mt-1">
                                            <i class="bx bx-barcode me-1"></i> Code: <strong>{{ $offerData['couponCode'] }}</strong>
                                        </div>
                                    @endif
                                    @if($isEvent && !empty($eventData['title']))
                                        <div class="badge bg-label-info text-dark me-1 mt-1">
                                            <i class="bx bx-calendar me-1"></i> {{ Str::limit($eventData['title'], 35) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Center / Location -->
                            <td>
                                <div style="max-width: 220px; white-space: normal;">
                                    @if($isGroup)
                                        <span class="badge bg-primary px-2 py-1 mb-1 shadow-sm d-inline-flex align-items-center">
                                            <i class="bx bx-buildings me-1"></i> {{ $post->places_count }} Places Selected
                                        </span>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 210px;" title="{{ $post->centre_title }}">
                                            {{ $post->centre_title }}
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                            <i class="bx bx-layer text-primary"></i> 1 Draft &rarr; Multi-Profile Publish
                                        </small>
                                    @elseif($centerObj)
                                        <a href="{{ url('/centers/' . $centerObj->slug) }}" target="_blank" class="fw-semibold text-primary d-inline-flex align-items-center" title="View Center Page">
                                            <i class="bx bx-building me-1"></i> {{ $centerObj->name }}
                                        </a>
                                    @elseif(!empty($post->centre_title))
                                        <span class="fw-semibold text-dark">
                                            <i class="bx bx-map-pin text-danger me-1"></i> {{ $post->centre_title }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Global Head Office</span>
                                    @endif

                                    @if(!$isGroup && !empty($post->place_id))
                                        <div class="small text-muted mt-1" style="font-size: 11px;">
                                            <i class="bx bxl-google text-muted"></i> {{ Str::limit($post->place_id, 16) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- CTA Button & Google Search Link -->
                            <td>
                                @if(!empty($ctaUrl))
                                    <a href="{{ $ctaUrl }}" target="_blank" class="btn btn-xs btn-outline-primary text-truncate d-inline-block mb-1" style="max-width: 135px;" title="{{ $ctaUrl }}">
                                        {{ $ctaText }} <i class="bx bx-link-external small ms-1"></i>
                                    </a>
                                @endif
                                @if(!empty($post->search_url))
                                    <div>
                                        <a href="{{ $post->search_url }}" target="_blank" class="badge bg-label-info text-primary d-inline-flex align-items-center text-truncate" style="max-width: 135px;" title="View on Google Maps / Search: {{ $post->search_url }}">
                                            <i class="bx bxl-google me-1"></i> Google Search
                                        </a>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td>
                                <small class="text-dark d-block fw-semibold">{{ $formattedDate }}</small>
                                @if($humanDate)
                                    <small class="text-muted" style="font-size: 11px;">{{ $humanDate }}</small>
                                @endif
                            </td>

                            <!-- State & Status Badge -->
                            <td>
                                @if($isDraft)
                                    @if($isGroup)
                                        <span class="badge bg-warning text-dark px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                            <i class="bx bx-layer me-1"></i> Group Draft ({{ $post->places_count }} Places)
                                        </span>
                                        <div>
                                            <span class="badge bg-label-primary py-0 px-2" style="font-size: 10px;" title="Proofread once, directly publishes across all {{ $post->places_count }} Google Profiles">
                                                <i class="bx bx-check-double me-1"></i> 1-Time Proofread
                                            </span>
                                        </div>
                                    @else
                                        <span class="badge bg-warning text-dark px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                            <i class="bx bx-edit-alt me-1"></i> Draft (Proofreading)
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-success px-2 py-1 shadow-sm d-inline-flex align-items-center mb-1">
                                        <i class="bx bx-check-circle me-1"></i> Live / Published
                                    </span>
                                @endif

                                <div>
                                    @if($post->is_google_synced)
                                        <span class="badge bg-label-success py-0 px-2" style="font-size: 10px;" title="Confirmed published to Google Business Profile">
                                            <i class="bx bxl-google me-1"></i> Live on GBP
                                        </span>
                                    @elseif(!$isGroup)
                                        <span class="badge bg-label-secondary py-0 px-2" style="font-size: 10px;" title="Published locally on website portal. Click Google button in actions to sync to GBP.">
                                            <i class="bx bx-globe me-1"></i> Web Portal
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <!-- Proofread / Edit Modal Button -->
                                    <button type="button" 
                                            class="btn btn-sm btn-icon {{ $isDraft ? 'btn-primary' : 'btn-outline-info' }}" 
                                            title="{{ $isDraft ? ($isGroup ? ('Proofread & Publish to ' . $post->places_count . ' Places') : 'Proofread & Publish') : 'View / Edit Post' }}"
                                            onclick='openProofreadModal(@json($post))'>
                                        <i class="bx {{ $isDraft ? 'bx-edit' : 'bx-show' }}"></i>
                                    </button>

                                    <!-- Push Directly to Google Business Profile Form -->
                                    @if(!empty($post->id))
                                        <form method="POST" action="{{ route('admin-publish-post-to-google', $post->id) }}" class="d-inline" onsubmit="return confirm('{{ $isGroup ? ('Publish this post directly to all ' . $post->places_count . ' selected Google Business Profiles?') : 'Publish this post directly to your live Google Business Profile listing?' }}');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-icon {{ $post->is_google_synced ? 'btn-outline-success' : 'btn-outline-danger' }}" title="{{ $isGroup ? ('Publish Directly Across All ' . $post->places_count . ' Google Profiles') : ($post->is_google_synced ? 'Re-sync live to Google Business Profile' : 'Publish Directly to Google Business Profile') }}">
                                                <i class="bx bxl-google"></i>
                                            </button>
                                        </form>

                                        <!-- Quick Toggle Status / Publish Form -->
                                        <form method="POST" action="{{ route('admin-toggle-post-status', $post->id) }}" class="d-inline" onsubmit="return confirm('{{ $isGroup ? ('Publish this group post to all ' . $post->places_count . ' selected places?') : 'Change status of this post?' }}');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-icon {{ $isDraft ? 'btn-outline-success' : 'btn-outline-warning' }}" title="{{ $isDraft ? ($isGroup ? ('Publish to All ' . $post->places_count . ' Places') : 'Publish Post (Live)') : 'Move to Draft' }}">
                                                <i class="bx {{ $isDraft ? 'bx-check' : 'bx-hide' }}"></i>
                                            </button>
                                        </form>

                                        <!-- Delete Post Form -->
                                        <form method="POST" action="{{ route('admin-delete-post', $post->id) }}" class="d-inline" onsubmit="return confirm('Delete this post? If live, it will also be automatically removed from Google Business Profile.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Post (also deletes from Google)">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Link to Google Search -->
                                    @if(!empty($post->search_url))
                                        <a href="{{ $post->search_url }}" target="_blank" class="btn btn-sm btn-icon btn-outline-secondary" title="View on Google Search / Maps">
                                            <i class="bx bx-link-external"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center py-3">
                <small class="text-muted">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</small>
                <div>
                    {{ $posts->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
        @else
        <div class="card-body text-center py-5">
            <div class="text-muted">
                <i class="bx bx-news fs-1 mb-2 d-block"></i>
                <h5>No Record Found</h5>
                <p class="mb-3">Sync your Google My Business posts or create bulk draft posts to get started.</p>
                <a href="{{ route('admin-sync-posts') }}" class="btn btn-primary me-2" onclick="return confirm('Fetch and sync all live GMB posts across all locations?');">
                    <i class="bx bx-refresh me-1"></i> Sync GMB Posts
                </a>
                <a href="#bulk-post-model" data-bs-toggle="modal" data-bs-target="#bulk-post-model" class="btn btn-outline-primary">
                    <i class="bx bx-plus-circle me-1"></i> Create Bulk Posts
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- =========================================================================
     BULK GMB POSTS POPUP MODAL (#bulk-post-model)
     ========================================================================= -->
<div class="modal fade" id="bulk-post-model" tabindex="-1" aria-labelledby="bulkPostModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="bulkPostModelLabel">
                    <i class="bx bx-layer-plus fs-4 me-2"></i> Create Bulk GMB Posts (Draft)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('admin-gmb-posts-bulk-draft') }}" enctype="multipart/form-data" id="bulkPostForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 px-3 mb-4 d-flex align-items-center gap-2 small">
                        <i class="bx bx-info-circle fs-5"></i>
                        <span>Select one or multiple business places below. Clicking <strong>"Make it Druft"</strong> creates <strong>one single grouped draft post</strong> for easy one-time proofreading. Once published, it will directly push across all selected Google Business Profiles simultaneously!</span>
                    </div>

                    <div class="row g-4">
                        <!-- LEFT COLUMN: Place Selection Options -->
                        <div class="col-lg-5 border-end">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold fs-6 text-dark mb-0">
                                    <i class="bx bx-map-pin text-primary me-1"></i> 1. Select Business Places
                                </label>
                                <span id="selectedPlacesBadge" class="badge bg-primary rounded-pill">0 selected</span>
                            </div>
                            <p class="text-muted small mb-3">Choose the training centers / business profiles to receive this post.</p>

                            <!-- Place Search & Zone Filters -->
                            <div class="mb-3">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                                    <input type="text" id="placeSearchInput" class="form-control" placeholder="Search center by name, city..." onkeyup="filterPlacesList()">
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-primary" onclick="selectAllPlaces(true)">Select All</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="selectAllPlaces(false)">Deselect All</button>
                                    </div>
                                    <select id="placeZoneFilter" class="form-select form-select-sm w-auto" onchange="filterPlacesList()">
                                        <option value="">All Zones</option>
                                        @foreach($accounts as $accId => $zName)
                                            <option value="{{ strtolower($zName) }}">{{ $zName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Scrollable Places List -->
                            <div class="border rounded p-2 bg-light" style="max-height: 400px; overflow-y: auto;" id="placesCheckboxContainer">
                                @forelse($businessPlaces as $place)
                                    @php
                                        $placeVal = !empty($place['id']) ? $place['id'] : ($place['place_id'] ?? '');
                                    @endphp
                                    <div class="form-check p-2 rounded mb-1 bg-white border place-item-row" 
                                         data-name="{{ strtolower($place['name']) }}" 
                                         data-city="{{ strtolower($place['city'] ?? '') }}"
                                         data-zone="{{ strtolower($place['zone'] ?? '') }}">
                                        <input class="form-check-input place-checkbox" 
                                               type="checkbox" 
                                               name="places[]" 
                                               value="{{ $placeVal }}" 
                                               id="place_check_{{ $loop->index }}" 
                                               onchange="updateSelectedPlacesCount()">
                                        <label class="form-check-label w-100 cursor-pointer" for="place_check_{{ $loop->index }}">
                                            <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $place['name'] }}">
                                                {{ $place['name'] }}
                                            </div>
                                            <div class="d-flex align-items-center gap-1 mt-1 small text-muted" style="font-size: 11px;">
                                                @if(!empty($place['city']))
                                                    <span><i class="bx bx-buildings"></i> {{ $place['city'] }}</span> &middot;
                                                @endif
                                                <span class="badge bg-label-info py-0 px-1">{{ $place['zone'] ?? 'ICA' }}</span>
                                            </div>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-muted small p-3 text-center mb-0">No business places found.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Post Content & Related Fields -->
                        <div class="col-lg-7">
                            <h6 class="fw-bold fs-6 text-dark mb-3">
                                <i class="bx bx-detail text-primary me-1"></i> 2. Post Details &amp; Fields
                            </h6>

                            <!-- Topic Type Selector -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Topic Type <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label active bg-label-primary">
                                            <input type="radio" name="topic_type" value="STANDARD" checked onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">What's New</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Standard update</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label">
                                            <input type="radio" name="topic_type" value="OFFER" onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">Special Offer</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Coupon &amp; discount</small>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="p-2 border rounded w-100 cursor-pointer d-flex align-items-center gap-2 topic-radio-label">
                                            <input type="radio" name="topic_type" value="EVENT" onchange="onTopicTypeChange(this.value)">
                                            <div>
                                                <div class="fw-bold small">Event / Workshop</div>
                                                <small class="text-muted" style="font-size: 10.5px;">Schedule &amp; dates</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Post Summary / Body -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-semibold text-dark mb-0">Summary / Body Text <span class="text-danger">*</span></label>
                                    <small class="text-muted"><span id="charCount">0</span> / 1500 chars</small>
                                </div>
                                <textarea name="summary" id="postSummaryInput" class="form-control" rows="5" placeholder="Share news, batch announcements, scholarships, placement updates with your prospective students..." maxlength="1500" required onkeyup="updateCharCount()"></textarea>
                            </div>

                            <!-- Featured Image / Media -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark">Featured Image / Creative</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="file" name="featured_image_file" class="form-control" accept="image/*" onchange="previewUploadImage(this)">
                                        <small class="text-muted" style="font-size: 11px;">Upload PNG / JPG file</small>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="url" name="featured_image_url" id="featuredImageUrlInput" class="form-control" placeholder="Or paste image URL (https://...)" oninput="previewUrlImage(this.value)">
                                        <small class="text-muted" style="font-size: 11px;">Direct web link to image</small>
                                    </div>
                                </div>
                                <div id="imagePreviewContainer" class="mt-2 d-none">
                                    <img id="imagePreviewEl" src="" alt="Image Preview" class="rounded border" style="max-height: 120px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Conditional Offer Fields -->
                            <div id="offerFieldsSection" class="p-3 bg-light rounded border mb-3 d-none">
                                <h6 class="fw-bold text-warning mb-2"><i class="bx bx-purchase-tag me-1"></i> Special Offer Details</h6>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Coupon Code</label>
                                        <input type="text" name="coupon_code" class="form-control form-control-sm" placeholder="e.g. ICAFALL2026">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Valid From</label>
                                        <input type="date" name="offer_valid_from" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Valid To</label>
                                        <input type="date" name="offer_valid_to" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label class="form-label small fw-semibold">Terms &amp; Conditions</label>
                                        <input type="text" name="terms_conditions" class="form-control form-control-sm" placeholder="e.g. Valid on spot registrations for CIA course.">
                                    </div>
                                </div>
                            </div>

                            <!-- Conditional Event Fields -->
                            <div id="eventFieldsSection" class="p-3 bg-light rounded border mb-3 d-none">
                                <h6 class="fw-bold text-info mb-2"><i class="bx bx-calendar-event me-1"></i> Event / Workshop Details</h6>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Event Title</label>
                                        <input type="text" name="event_title" class="form-control form-control-sm" placeholder="e.g. Pan-India Finance &amp; Accounting Placement Drive">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Start Date &amp; Time</label>
                                        <input type="datetime-local" name="event_start_date" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">End Date &amp; Time</label>
                                        <input type="datetime-local" name="event_end_date" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>

                            <!-- Call to Action (CTA) -->
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold text-dark">Call to Action (Button)</label>
                                    <select name="cta_action_type" class="form-select">
                                        <option value="LEARN_MORE" selected>Learn More</option>
                                        <option value="SIGN_UP">Sign Up</option>
                                        <option value="BOOK">Book Now</option>
                                        <option value="CALL">Call Now</option>
                                        <option value="ORDER">Order Online</option>
                                        <option value="SHOP">Shop Now</option>
                                        <option value="NONE">No Button</option>
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold text-dark">Button Link URL</label>
                                    <input type="url" name="cta_url" class="form-control" placeholder="https://www.icajobguarantee.com/courses" value="https://www.icajobguarantee.com/courses">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer with the User-Requested Submit Button -->
                <div class="modal-footer bg-light py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Will generate draft records for proofreading before publish.</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm" id="btnMakeItDraft">
                            <i class="bx bx-file me-1"></i> Make it Druft
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     PROOFREAD & EDIT POST MODAL (#proofreadPostModal)
     ========================================================================= -->
<div class="modal fade" id="proofreadPostModal" tabindex="-1" aria-labelledby="proofreadPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-label-primary py-3">
                <h5 class="modal-title fw-bold" id="proofreadPostModalLabel">
                    <i class="bx bx-edit text-primary me-1"></i> Proofread &amp; Edit Post
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="proofreadPostForm" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <!-- Group Target Places Container (shown when post is a group post) -->
                            <div id="proofreadGroupPlacesSection" class="p-3 bg-label-primary rounded border border-primary border-opacity-25 mb-3 d-none">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-primary">
                                        <i class="bx bx-buildings me-1"></i> Target Business Places (<span id="proofreadPlacesCount">0</span>)
                                    </span>
                                    <span class="badge bg-primary">Single Proofread &rarr; Multi-Publish</span>
                                </div>
                                <p class="small text-muted mb-2" style="font-size: 11.5px;">
                                    Proofread the content once below. Clicking <strong>"Publish Live Now"</strong> will simultaneously push this post to all <strong id="proofreadPlacesCountText">0</strong> Google Business Profiles:
                                </p>
                                <div id="proofreadPlacesBadgesContainer" class="d-flex flex-wrap gap-1 p-2 bg-white rounded border" style="max-height: 120px; overflow-y: auto;">
                                    <!-- Populated dynamically by JS -->
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Center / Business Place</label>
                                <input type="text" id="proofreadCenterTitle" class="form-control bg-light" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Topic Type</label>
                                <select name="topic_type" id="proofreadTopicType" class="form-select">
                                    <option value="STANDARD">What's New (Standard)</option>
                                    <option value="OFFER">Special Offer</option>
                                    <option value="EVENT">Event / Workshop</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Summary / Body Text</label>
                                <textarea name="summary" id="proofreadSummary" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">CTA Button</label>
                                    <select name="cta_action_type" id="proofreadCtaType" class="form-select">
                                        <option value="LEARN_MORE">Learn More</option>
                                        <option value="SIGN_UP">Sign Up</option>
                                        <option value="BOOK">Book Now</option>
                                        <option value="CALL">Call Now</option>
                                        <option value="NONE">None</option>
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold">Button URL</label>
                                    <input type="url" name="cta_url" id="proofreadCtaUrl" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Featured Image</label>
                                <div class="border rounded p-1 text-center bg-light mb-2">
                                    <img id="proofreadImagePreview" src="" alt="Post Image" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                                </div>
                                <input type="url" name="featured_image_url" id="proofreadImageUrl" class="form-control form-control-sm mb-2" placeholder="Image URL">
                                <input type="file" name="featured_image_file" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Google Search / Maps Link</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="proofreadSearchUrl" class="form-control bg-light" readonly>
                                    <a id="proofreadSearchUrlLink" href="#" target="_blank" class="btn btn-outline-primary" title="Open Google Search link">
                                        <i class="bx bx-link-external"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Current State</label>
                                <div id="proofreadStateBadge"></div>
                            </div>
                            @if(!$isConnected)
                                <div class="alert alert-warning py-2 px-2 small mb-0" style="font-size: 11px;">
                                    <i class="bx bx-info-circle me-1"></i> Google account is currently disconnected. "Publish Live Now" publishes on your website. Connect Google to sync directly to GBP.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light py-3 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="0" class="btn btn-outline-warning">
                            <i class="bx bx-save me-1"></i> Save Draft
                        </button>
                        <button type="submit" name="publish_now" value="1" class="btn btn-success fw-bold shadow-sm" id="proofreadPublishBtn">
                            <i class="bx bx-check-circle me-1"></i> <span id="proofreadPublishBtnText">Publish Live Now</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================================
     JAVASCRIPT LOGIC
     ========================================================================= -->
<script>
    // Update char counter
    function updateCharCount() {
        var input = document.getElementById('postSummaryInput');
        var counter = document.getElementById('charCount');
        if (input && counter) {
            counter.textContent = input.value.length;
        }
    }

    // Toggle Offer/Event conditional fields in Bulk Modal
    function onTopicTypeChange(topic) {
        var offerSection = document.getElementById('offerFieldsSection');
        var eventSection = document.getElementById('eventFieldsSection');

        document.querySelectorAll('.topic-radio-label').forEach(function(el) {
            el.classList.remove('active', 'bg-label-primary');
        });

        var checkedRadio = document.querySelector('input[name="topic_type"]:checked');
        if (checkedRadio) {
            checkedRadio.closest('.topic-radio-label').classList.add('active', 'bg-label-primary');
        }

        if (topic === 'OFFER') {
            offerSection.classList.remove('d-none');
            eventSection.classList.add('d-none');
        } else if (topic === 'EVENT') {
            eventSection.classList.remove('d-none');
            offerSection.classList.add('d-none');
        } else {
            offerSection.classList.add('d-none');
            eventSection.classList.add('d-none');
        }
    }

    // Filter places in modal
    function filterPlacesList() {
        var search = (document.getElementById('placeSearchInput').value || '').toLowerCase().trim();
        var zone = (document.getElementById('placeZoneFilter').value || '').toLowerCase().trim();
        var items = document.querySelectorAll('.place-item-row');

        items.forEach(function(row) {
            var name = row.getAttribute('data-name') || '';
            var city = row.getAttribute('data-city') || '';
            var rZone = row.getAttribute('data-zone') || '';

            var matchesSearch = (!search) || name.includes(search) || city.includes(search);
            var matchesZone = (!zone) || rZone.includes(zone);

            if (matchesSearch && matchesZone) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Select/Deselect all places
    function selectAllPlaces(select) {
        var checkboxes = document.querySelectorAll('.place-item-row:not([style*="display: none"]) .place-checkbox');
        checkboxes.forEach(function(cb) {
            cb.checked = select;
        });
        updateSelectedPlacesCount();
    }

    // Update places count badge
    function updateSelectedPlacesCount() {
        var checked = document.querySelectorAll('.place-checkbox:checked').length;
        var badge = document.getElementById('selectedPlacesBadge');
        if (badge) {
            badge.textContent = checked + ' selected';
            if (checked > 0) {
                badge.className = 'badge bg-success rounded-pill';
            } else {
                badge.className = 'badge bg-primary rounded-pill';
            }
        }
    }

    // Image previews
    function previewUploadImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('imagePreviewEl');
                var container = document.getElementById('imagePreviewContainer');
                preview.src = e.target.result;
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewUrlImage(url) {
        var preview = document.getElementById('imagePreviewEl');
        var container = document.getElementById('imagePreviewContainer');
        if (url && url.length > 5) {
            preview.src = url;
            container.classList.remove('d-none');
        } else {
            container.classList.add('d-none');
        }
    }

    // Table Row Checkboxes & Bulk Action Floating Bar
    document.addEventListener('DOMContentLoaded', function() {
        var selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                var checked = this.checked;
                document.querySelectorAll('.post-row-checkbox').forEach(function(cb) {
                    cb.checked = checked;
                });
                onRowCheckboxChange();
            });
        }
    });

    function onRowCheckboxChange() {
        var checkedBoxes = document.querySelectorAll('.post-row-checkbox:checked');
        var count = checkedBoxes.length;
        var bulkBar = document.getElementById('bulkActionsBar');
        var countSpan = document.getElementById('selectedCountSpan');

        if (countSpan) countSpan.textContent = count;

        if (count > 0) {
            bulkBar.classList.remove('d-none');
        } else {
            bulkBar.classList.add('d-none');
        }
    }

    function clearAllSelections() {
        document.querySelectorAll('.post-row-checkbox').forEach(function(cb) {
            cb.checked = false;
        });
        var selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (selectAllCheckbox) selectAllCheckbox.checked = false;
        onRowCheckboxChange();
    }

    function submitBulkAction(actionType) {
        var checkedBoxes = document.querySelectorAll('.post-row-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Please select at least one post.');
            return;
        }

        if (actionType === 'delete' && !confirm('Are you sure you want to delete ' + checkedBoxes.length + ' selected post(s)? Any live posts will also be automatically removed from Google Business Profile.')) {
            return;
        }

        var form = document.getElementById('bulkActionForm');
        var container = document.getElementById('bulkSelectedPostsContainer');
        document.getElementById('bulkActionType').value = actionType;

        container.innerHTML = '';
        checkedBoxes.forEach(function(cb) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_posts[]';
            input.value = cb.value;
            container.appendChild(input);
        });

        form.submit();
    }

    // Proofread / Edit Modal
    function openProofreadModal(post) {
        if (!post) return;

        var form = document.getElementById('proofreadPostForm');
        var updateUrlTemplate = '{{ route("admin-update-post", ["id" => "__POST_ID__"]) }}';
        form.action = updateUrlTemplate.replace('__POST_ID__', post.id);

        document.getElementById('proofreadCenterTitle').value = (post.center && post.center.name) ? post.center.name : (post.centre_title || 'Global Head Office');
        document.getElementById('proofreadTopicType').value = (post.topic_type || 'STANDARD').toUpperCase();
        document.getElementById('proofreadSummary').value = post.summary || '';

        // Check if post is a grouped draft targeting multiple places
        var isGroup = (post.is_group && (post.places_count > 1 || (post.places_details && post.places_details.length > 1)));
        var groupSec = document.getElementById('proofreadGroupPlacesSection');
        var countSpan = document.getElementById('proofreadPlacesCount');
        var countText = document.getElementById('proofreadPlacesCountText');
        var badgesCont = document.getElementById('proofreadPlacesBadgesContainer');
        var publishBtnText = document.getElementById('proofreadPublishBtnText');

        if (isGroup) {
            var pCount = post.places_count || (post.places_details ? post.places_details.length : 1);
            if (groupSec) groupSec.classList.remove('d-none');
            if (countSpan) countSpan.textContent = pCount;
            if (countText) countText.textContent = pCount;
            if (publishBtnText) publishBtnText.textContent = 'Publish Live to All ' + pCount + ' Profiles';

            if (badgesCont) {
                badgesCont.innerHTML = '';
                var places = post.places_details || [];
                if (places.length === 0 && post.target_places) {
                    places = post.target_places.map(function(t) { return { centre_title: 'Place: ' + t }; });
                }
                places.forEach(function(p) {
                    var badge = document.createElement('span');
                    badge.className = 'badge bg-light text-dark border px-2 py-1';
                    badge.innerHTML = '<i class="bx bx-map-pin text-danger me-1"></i>' + (p.centre_title || 'Center');
                    badgesCont.appendChild(badge);
                });
            }
        } else {
            if (groupSec) groupSec.classList.add('d-none');
            if (publishBtnText) publishBtnText.textContent = 'Publish Live Now';
        }

        var ctaType = post.cta_action_type || 'LEARN_MORE';
        document.getElementById('proofreadCtaType').value = ctaType;
        var ctaUrl = post.cta_button_url || post.cta_url || '';
        if (!ctaUrl || ctaUrl.includes('localhost') || ctaUrl.includes('127.0.0.1')) {
            ctaUrl = 'https://www.icajobguarantee.com/courses';
        }
        document.getElementById('proofreadCtaUrl').value = ctaUrl;

        var img = post.featured_image || post.image_url || '';
        document.getElementById('proofreadImageUrl').value = img;
        var imgPreview = document.getElementById('proofreadImagePreview');
        if (img) {
            imgPreview.src = img;
            imgPreview.style.display = 'block';
        } else {
            imgPreview.style.display = 'none';
        }

        var isDraft = (post.state === 'DRAFT' || post.status == 0);
        var badgeHtml = isDraft 
            ? (isGroup ? '<span class="badge bg-warning text-dark"><i class="bx bx-layer me-1"></i> Group Draft (' + (post.places_count || '') + ' Places)</span>' : '<span class="badge bg-warning text-dark"><i class="bx bx-edit-alt me-1"></i> Draft (Proofreading Required)</span>')
            : '<span class="badge bg-success"><i class="bx bx-check-circle me-1"></i> Live / Published</span>';
        document.getElementById('proofreadStateBadge').innerHTML = badgeHtml;

        var searchUrl = post.search_url || '';
        var searchUrlInput = document.getElementById('proofreadSearchUrl');
        var searchUrlLink = document.getElementById('proofreadSearchUrlLink');
        if (searchUrlInput) searchUrlInput.value = searchUrl;
        if (searchUrlLink) searchUrlLink.href = searchUrl || '#';

        var modal = new bootstrap.Modal(document.getElementById('proofreadPostModal'));
        modal.show();
    }
</script>
@endsection
