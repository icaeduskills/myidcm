@extends('administrator.layouts.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumbs & Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold py-1 mb-1">
                <span class="text-muted fw-light">Administrator /</span> Google Reviews
            </h4>
            <p class="text-muted mb-0">Manage and sync live Google Business Profile reviews across all 5 zones and 139+ centers.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if($isConnected)
                <span class="badge bg-label-success py-2 px-3">
                    <i class="bx bx-check-circle me-1"></i> Google Connected
                </span>
                <a href="{{ route('admin-sync-reviews') }}" class="btn btn-primary">
                    <i class="bx bx-refresh me-1"></i> Sync Live Reviews
                </a>
            @else
                <span class="badge bg-label-warning py-2 px-3">
                    <i class="bx bx-error-circle me-1"></i> Google Disconnected
                </span>
                <a href="{{ route('admin-google-auth') }}" class="btn btn-danger">
                    <i class="bx bxl-google me-1"></i> Connect Google Account
                </a>
            @endif
            <a href="{{ route('admin-sync-posts') }}" class="btn btn-outline-primary" target="_blank" title="Fetch GMB Posts across all locations">
                <i class="bx bx-news me-1"></i> Sync GMB Posts
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Total Google Reviews</span>
                        <div class="avatar avatar-sm bg-label-primary rounded p-2">
                            <i class="bx bxl-google fs-4"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-primary fw-bold">{{ number_format($stats['total_reviews'] ?? 0) }}</h3>
                    <small class="text-muted">Live synced records</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">Average Rating</span>
                        <div class="avatar avatar-sm bg-label-warning rounded p-2">
                            <i class="bx bxs-star fs-4 text-warning"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-warning fw-bold">{{ $stats['avg_rating'] ?? '5.0' }} <span class="fs-6 text-muted">/ 5.0</span></h3>
                    <small class="text-success"><i class="bx bx-trending-up"></i> Top rated training institute</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold text-muted">5-Star Reviews</span>
                        <div class="avatar avatar-sm bg-label-success rounded p-2">
                            <i class="bx bx-badge-check fs-4 text-success"></i>
                        </div>
                    </div>
                    <h3 class="card-title mb-1 text-success fw-bold">{{ number_format($stats['five_star'] ?? 0) }}</h3>
                    <small class="text-muted">{{ number_format($stats['four_star'] ?? 0) }} 4-star reviews</small>
                </div>
            </div>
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
                    <h3 class="card-title mb-1 text-info fw-bold">{{ $stats['total_locations'] ?? 0 }} Centers</h3>
                    <small class="text-muted">Across {{ $stats['total_accounts'] ?? 5 }} Google accounts</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Connected Account Zones Breakdown -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fs-6 fw-bold">
                <i class="bx bx-map-pin text-primary me-1"></i> Google Business Profile Accounts & Zones
            </h5>
        </div>
        <div class="card-body pt-0">
            <div class="row g-2">
                @foreach($accounts as $accId => $zoneName)
                    @php
                        $zoneCount = count(array_filter($locations, fn($l) => $l['account_id'] == $accId));
                    @endphp
                    <div class="col-md-4 col-lg-2-4 col-sm-6">
                        <div class="p-3 border rounded bg-light d-flex flex-column justify-content-between h-100">
                            <div>
                                <div class="fw-bold text-dark">{{ $zoneName }}</div>
                                <code class="small text-muted" style="font-size: 11px;">{{ $accId }}</code>
                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary rounded-pill">{{ $zoneCount }} Centers</span>
                                @if($isConnected)
                                    <a href="{{ route('admin-sync-reviews', ['account_id' => $accId]) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Sync Reviews of this zone">
                                        <i class="bx bx-sync"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin-reviews') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search Review / Author</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by reviewer name, keywords..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter by Institute</label>
                    <select name="institute_id" class="form-select">
                        <option value="">All Institutes</option>
                        @foreach($centers as $c)
                            <option value="{{ $c->id }}" {{ (request('institute_id') ?? request('center_id')) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Rating</label>
                    <select name="rating" class="form-select">
                        <option value="">All Stars</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'institute_id', 'center_id', 'rating']))
                        <a href="{{ route('admin-reviews') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0">
                Reviews List <span class="badge bg-label-primary ms-1">{{ $reviews->total() }}</span>
            </h5>
            <small class="text-muted">Showing {{ $reviews->firstItem() ?? 0 }} - {{ $reviews->lastItem() ?? 0 }} of {{ $reviews->total() }}</small>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 220px;">Reviewer</th>
                        <th style="width: 120px;">Rating</th>
                        <th>Review Comment</th>
                        <th style="width: 200px;">Center / Locus</th>
                        <th style="width: 140px;">Date</th>
                        <th style="width: 80px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $rev)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        @if($rev->profile_photo_url)
                                            <img src="{{ $rev->profile_photo_url }}" alt="{{ $rev->author_name }}" class="rounded-circle" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($rev->author_name) }}&background=696cff&color=fff'">
                                        @else
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ strtoupper(substr($rev->author_name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 160px;" title="{{ $rev->author_name }}">
                                            {{ $rev->author_name }}
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">
                                            <i class="bx bxl-google text-danger"></i> Google Verified
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-label-warning me-1 fw-bold">{{ number_format($rev->rating, 1) }}</span>
                                    <div class="text-warning" style="font-size: 13px;">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $rev->rating)
                                                <i class="bx bxs-star"></i>
                                            @elseif($i - 0.5 <= $rev->rating)
                                                <i class="bx bxs-star-half"></i>
                                            @else
                                                <i class="bx bx-star text-muted opacity-50"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 480px; white-space: normal;">
                                    <p class="mb-1 text-dark" style="font-size: 13px; line-height: 1.4;">
                                        {{ Str::limit($rev->review_text ?: $rev->comment, 180) }}
                                    </p>
                                    @if($rev->response_from_owner)
                                        <div class="p-2 bg-light rounded mt-1 border-start border-primary border-3" style="font-size: 12px;">
                                            <span class="fw-bold text-primary"><i class="bx bx-reply"></i> Owner Response:</span>
                                            <span class="text-muted">{{ Str::limit($rev->response_from_owner, 140) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($rev->institute)
                                    <span class="badge bg-label-info text-truncate d-inline-block" style="max-width: 180px;" title="{{ $rev->institute->name }}">
                                        <i class="bx bx-building"></i> {{ $rev->institute->name }}
                                    </span>
                                @elseif($rev->place_id)
                                    <code class="small text-muted" title="{{ $rev->place_id }}">{{ Str::limit($rev->place_id, 16) }}</code>
                                @else
                                    <span class="text-muted small">Global / Head Office</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    {{ $rev->review_time ? $rev->review_time->format('d M, Y') : '-' }}
                                </small>
                                <small class="text-muted" style="font-size: 11px;">
                                    {{ $rev->review_time ? $rev->review_time->diffForHumans() : '' }}
                                </small>
                            </td>
                            <td>
                                @if($rev->status == 1)
                                    <span class="badge bg-label-success">Active</span>
                                @else
                                    <span class="badge bg-label-secondary">Hidden</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bx bx-message-square-dots fs-1 mb-2 d-block"></i>
                                    <h5>No reviews found</h5>
                                    <p class="mb-3">Connect your Google account and click "Sync Live Reviews", or click "Sync from Sheet" to import.</p>
                                    @if($isConnected)
                                        <a href="{{ route('admin-sync-reviews') }}" class="btn btn-primary">
                                            <i class="bx bx-refresh me-1"></i> Sync Live Reviews
                                        </a>
                                    @else
                                        <a href="{{ route('admin-google-auth') }}" class="btn btn-danger">
                                            <i class="bx bxl-google me-1"></i> Connect Google Account
                                        </a>
                                    @endif
                                    <a href="{{ route('admin-sync-reviews-sheet') }}" class="btn btn-outline-secondary ms-2">
                                        <i class="bx bx-spreadsheet me-1"></i> Sync from Sheet
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center py-3">
                <small class="text-muted">Page {{ $reviews->currentPage() }} of {{ $reviews->lastPage() }}</small>
                <div>
                    {{ $reviews->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
