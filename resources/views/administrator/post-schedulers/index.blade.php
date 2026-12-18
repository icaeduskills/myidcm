@extends('administrator.layouts.admin')

@section('content')
<div class="col-12">
	<!-- Flash Messages -->
	@if(session()->has('message'))
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			<i class="bx bx-check-circle me-1"></i> {{ session()->get('message') }}
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
	@endif

	@if ($errors->any())
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
	@endif

	<!-- Statistics Summary Cards -->
	<div class="row g-3 mb-4">
		<div class="col-sm-6 col-xl-3">
			<a href="{{ route('admin-post-schedulers') }}" class="text-decoration-none">
				<div class="card h-100 shadow-sm border-0 {{ empty($status) ? 'border-primary border-2' : '' }}">
					<div class="card-body">
						<div class="d-flex align-items-center justify-content-between mb-2">
							<span class="fw-semibold text-muted">Total Posts</span>
							<div class="avatar avatar-sm bg-label-primary rounded p-2">
								<i class="bx bx-calendar fs-4"></i>
							</div>
						</div>
						<h3 class="card-title mb-1 text-primary fw-bold">{{ $stats['total'] ?? 0 }}</h3>
						<small class="text-muted">All post schedules</small>
					</div>
				</div>
			</a>
		</div>

		<div class="col-sm-6 col-xl-3">
			<a href="{{ route('admin-post-schedulers', ['status' => 'pending']) }}" class="text-decoration-none">
				<div class="card h-100 shadow-sm border-0 {{ ($status ?? '') === 'pending' ? 'border-warning border-2' : '' }}">
					<div class="card-body">
						<div class="d-flex align-items-center justify-content-between mb-2">
							<span class="fw-semibold text-muted">Pending</span>
							<div class="avatar avatar-sm bg-label-warning rounded p-2">
								<i class="bx bx-time-five fs-4 text-warning"></i>
							</div>
						</div>
						<h3 class="card-title mb-1 text-warning fw-bold">{{ $stats['pending'] ?? 0 }}</h3>
						<small class="text-muted">Waiting to be scheduled</small>
					</div>
				</div>
			</a>
		</div>

		<div class="col-sm-6 col-xl-3">
			<a href="{{ route('admin-post-schedulers', ['status' => 'scheduled']) }}" class="text-decoration-none">
				<div class="card h-100 shadow-sm border-0 {{ ($status ?? '') === 'scheduled' ? 'border-info border-2' : '' }}">
					<div class="card-body">
						<div class="d-flex align-items-center justify-content-between mb-2">
							<span class="fw-semibold text-muted">Scheduled</span>
							<div class="avatar avatar-sm bg-label-info rounded p-2">
								<i class="bx bx-calendar-check fs-4 text-info"></i>
							</div>
						</div>
						<h3 class="card-title mb-1 text-info fw-bold">{{ $stats['scheduled'] ?? 0 }}</h3>
						<small class="text-muted">Queued for publishing</small>
					</div>
				</div>
			</a>
		</div>

		<div class="col-sm-6 col-xl-3">
			<a href="{{ route('admin-post-schedulers', ['status' => 'published']) }}" class="text-decoration-none">
				<div class="card h-100 shadow-sm border-0 {{ ($status ?? '') === 'published' ? 'border-success border-2' : '' }}">
					<div class="card-body">
						<div class="d-flex align-items-center justify-content-between mb-2">
							<span class="fw-semibold text-muted">Published</span>
							<div class="avatar avatar-sm bg-label-success rounded p-2">
								<i class="bx bx-check-shield fs-4 text-success"></i>
							</div>
						</div>
						<h3 class="card-title mb-1 text-success fw-bold">{{ $stats['published'] ?? 0 }}</h3>
						<small class="text-muted">Successfully published</small>
					</div>
				</div>
			</a>
		</div>
	</div>

	<!-- Main Card with DataTable -->
	<div class="card shadow-sm border-0">
		<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
			<div class="card-title mb-0">
				<h5 class="mb-1 fw-bold text-dark">
					<i class="bx bx-calendar-event text-primary me-2"></i>Post Schedulers
				</h5>
				<small class="text-muted">{{ count($postSchedulers) }} records found {{ !empty($status) ? 'with status: ' . ucfirst($status) : '' }}</small>
			</div>
			<div class="d-flex align-items-center gap-2 flex-wrap">
				<a href="{{ route('admin-add-post-scheduler') }}" class="btn btn-primary shadow-sm">
					<i class="bx bx-plus me-1"></i> Add New Schedule
				</a>
				<a href="{{ route('admin-trash-post-schedulers') }}" class="btn btn-outline-danger">
					<i class="bx bx-trash me-1"></i> Trash ({{ $stats['trashed'] ?? 0 }})
				</a>
			</div>
		</div>

		<!-- Status Filter Pills -->
		<div class="card-body pb-0">
			<ul class="nav nav-pills gap-2 mb-3">
				<li class="nav-item">
					<a class="nav-link {{ empty($status) ? 'active' : '' }}" href="{{ route('admin-post-schedulers') }}">
						All ({{ $stats['total'] ?? 0 }})
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link {{ ($status ?? '') === 'pending' ? 'active' : '' }}" href="{{ route('admin-post-schedulers', ['status' => 'pending']) }}">
						Pending ({{ $stats['pending'] ?? 0 }})
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link {{ ($status ?? '') === 'scheduled' ? 'active' : '' }}" href="{{ route('admin-post-schedulers', ['status' => 'scheduled']) }}">
						Scheduled ({{ $stats['scheduled'] ?? 0 }})
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link {{ ($status ?? '') === 'published' ? 'active' : '' }}" href="{{ route('admin-post-schedulers', ['status' => 'published']) }}">
						Published ({{ $stats['published'] ?? 0 }})
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link {{ ($status ?? '') === 'failed' ? 'active' : '' }}" href="{{ route('admin-post-schedulers', ['status' => 'failed']) }}">
						Failed ({{ $stats['failed'] ?? 0 }})
					</a>
				</li>
			</ul>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table id="zero_config" class="table table-striped table-hover align-middle">
					<thead class="table-light">
						<tr>
							<th style="width: 50px;">#</th>
							<th>Topic &amp; Category</th>
							<th>Type</th>
							<th>Image</th>
							<th>Keywords</th>
							<th>Scheduled Date</th>
							<th>Status</th>
							<th style="width: 100px;">Actions</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($postSchedulers as $key => $item)
							<tr>
								<td>{{ $key + 1 }}</td>
								<td>
									<div class="fw-bold text-dark">{{ $item->topic }}</div>
									@if($item->category)
										<span class="badge bg-label-info py-0 px-2" style="font-size: 11px;">
											{{ $item->category }}
										</span>
									@endif
									@if($item->url)
										<div class="small text-truncate mt-1" style="max-width: 250px;">
											<a href="{{ $item->url }}" target="_blank" class="text-muted">
												<i class="bx bx-link-external"></i> {{ $item->url }}
											</a>
										</div>
									@endif
								</td>
								<td>
									<span class="badge bg-label-secondary">
										{{ $item->type ?? 'General' }}
									</span>
								</td>
								<td>
									<div>
										<span class="badge {{ $item->image_type === 'carasol' ? 'bg-label-primary' : 'bg-label-dark' }}">
											{{ ucfirst($item->image_type ?? 'Single') }}
										</span>
										@if($item->image_count)
											<small class="text-muted d-block">Count: {{ $item->image_count }}</small>
										@endif
									</div>
								</td>
								<td>
									@if($item->primary_keyword)
										<span class="badge bg-label-primary py-0 px-1" style="font-size: 11px;">
											{{ $item->primary_keyword }}
										</span>
									@endif
									@if($item->secondary_keyword)
										<div class="small text-muted text-truncate mt-1" style="max-width: 150px;">
											{{ $item->secondary_keyword }}
										</div>
									@endif
								</td>
								<td>
									@if($item->schedule_date)
										<div class="fw-semibold text-dark">
											<i class="bx bx-calendar me-1 text-primary"></i>{{ \Carbon\Carbon::parse($item->schedule_date)->format('M d, Y') }}
										</div>
										<small class="text-muted">
											<i class="bx bx-time me-1"></i>{{ \Carbon\Carbon::parse($item->schedule_date)->format('h:i A') }}
										</small>
									@else
										<span class="text-muted">&mdash;</span>
									@endif
								</td>
								<td>
									@php
										$statusClass = match(strtolower($item->status ?? 'pending')) {
											'published' => 'bg-label-success',
											'scheduled' => 'bg-label-info',
											'failed'    => 'bg-label-danger',
											default     => 'bg-label-warning',
										};
									@endphp
									<span class="badge {{ $statusClass }} text-uppercase">
										{{ $item->status ?? 'pending' }}
									</span>
								</td>
								<td>
									<div class="d-flex align-items-center gap-1">
										<a href="{{ route('admin-view-post-scheduler', $item->uuid) }}" 
										   class="btn btn-sm btn-icon btn-outline-primary" 
										   title="Edit Post Scheduler">
											<i class="bx bx-edit"></i>
										</a>
										<form method="POST" action="{{ route('admin-delete-post-scheduler') }}" 
										      onsubmit="return confirm('Move this scheduled post to trash?')">
											@csrf
											@method('DELETE')
											<input type="hidden" name="uuid" value="{{ $item->uuid }}">
											<button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete">
												<i class="bx bx-trash"></i>
											</button>
										</form>
									</div>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection

@section('script')
@endsection
