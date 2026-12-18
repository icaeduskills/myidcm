@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if(session()->has('message'))
			<div class="alert alert-success">
				{{ session()->get('message') }}
			</div>
		@endif
		@if($errors->any())
			<div class="alert alert-danger">
				<ul>
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif
		@if($reviews)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1">{{ count($reviews) }} Trashed Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-reviews') }}" class="btn btn-secondary btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-arrow-back me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Back to Reviews</span>
								</span>
							</a>
							@if(count($reviews) > 0)
								<form method="post" action="{{ route('admin-restore-all-review') }}" class="d-inline">
									@csrf
									@method('PUT')
									<button type="submit" class="btn btn-secondary btn-success">
										<i class="bx bx-undo me-0 me-sm-1"></i>
										<span class="d-none d-sm-inline-block">Restore All</span>
									</button>
								</form>
							@endif
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="zero_config" class="table">
							<thead>
								<tr>
									<th>Name</th>
									<th>Rating</th>
									<th>Deleted At</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($reviews as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>
											@if($value->rating)
												{{ $value->rating }}/5
											@else
												N/A
											@endif
										</td>
										<td>{{ $value->deleted_at }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												<form method="post" action="{{ route('admin-restore-review') }}">
													@csrf
													@method('PUT')
													<input type="hidden" name="uuid" value="{{ $value->uuid }}">
													<button type="submit" class="btn btn-sm btn-icon" title="Restore"><i
															class="bx bx-undo"></i></button>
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
		@endif
	</div>
@endsection
@section('script')
@endsection
