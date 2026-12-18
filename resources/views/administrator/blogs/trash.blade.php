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
		@if($blogs)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1">{{ count($blogs) }} Trashed Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-blogs') }}" class="btn btn-secondary add-new btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-arrow-back me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Back to Blogs</span>
								</span>
							</a>
							<form method="post" action="{{ route('admin-restore-all-blog') }}" class="d-inline">
								@csrf
								@method('PUT')
								<button type="submit" class="btn btn-secondary add-new btn-success" tabindex="0">
									<span>
										<i class="bx bx-undo me-0 me-sm-1"></i>
										<span class="d-none d-sm-inline-block">Restore All</span>
									</span>
								</button>
							</form>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="zero_config" class="table">
							<thead>
								<tr>
									<th>Title</th>
									<th>Author</th>
									<th>Categories</th>
									<th>Deleted At</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($blogs as $value)
									<tr>
										<td>{{ $value->title }}</td>
										<td>{{ $value->author ?? 'N/A' }}</td>
										<td>{{ $value->categories ?? 'N/A' }}</td>
										<td>{{ $value->deleted_at ? $value->deleted_at->format('d M, Y') : 'N/A' }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<form method="post" action="{{ route('admin-restore-blog') }}">
														@csrf
														@method('PUT')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon" title="Restore"><i
																class="bx bx-undo"></i></button>
													</form>
												@endcan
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
