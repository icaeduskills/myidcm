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

	<div class="card shadow-sm border-0">
		<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
			<div>
				<h5 class="card-title mb-1 fw-bold text-danger">
					<i class="bx bx-trash me-2"></i> Trashed Post Schedulers
				</h5>
				<small class="text-muted">{{ count($postSchedulers) }} deleted record(s) found</small>
			</div>
			<div>
				<a href="{{ route('admin-post-schedulers') }}" class="btn btn-outline-primary btn-sm">
					<i class="bx bx-arrow-back me-1"></i> Back to Active Schedulers
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table id="zero_config" class="table table-striped table-hover align-middle">
					<thead class="table-light">
						<tr>
							<th style="width: 50px;">#</th>
							<th>Topic &amp; Category</th>
							<th>Type</th>
							<th>Deleted At</th>
							<th>Status</th>
							<th style="width: 130px;">Actions</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($postSchedulers as $key => $item)
							<tr>
								<td>{{ $key + 1 }}</td>
								<td>
									<div class="fw-bold text-dark">{{ $item->topic }}</div>
									@if($item->category)
										<span class="badge bg-label-secondary py-0 px-2" style="font-size: 11px;">
											{{ $item->category }}
										</span>
									@endif
								</td>
								<td>
									<span class="badge bg-label-info">{{ $item->type ?? 'General' }}</span>
								</td>
								<td>
									<div class="small text-muted">
										{{ $item->deleted_at ? $item->deleted_at->format('M d, Y h:i A') : 'N/A' }}
									</div>
								</td>
								<td>
									<span class="badge bg-label-secondary text-uppercase">{{ $item->status }}</span>
								</td>
								<td>
									<div class="d-flex align-items-center gap-1">
										<!-- Restore Action -->
										<form method="POST" action="{{ route('admin-restore-post-scheduler') }}" 
										      onsubmit="return confirm('Restore this post scheduler?')">
											@csrf
											@method('PUT')
											<input type="hidden" name="uuid" value="{{ $item->uuid }}">
											<button type="submit" class="btn btn-sm btn-outline-success" title="Restore">
												<i class="bx bx-refresh me-1"></i> Restore
											</button>
										</form>

										<!-- Permanent Delete Action -->
										<form method="POST" action="{{ route('admin-destroy-post-scheduler') }}" 
										      onsubmit="return confirm('Permanently delete this record? This action cannot be undone!')">
											@csrf
											@method('DELETE')
											<input type="hidden" name="uuid" value="{{ $item->uuid }}">
											<button type="submit" class="btn btn-sm btn-outline-danger" title="Permanently Delete">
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
