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
						<h5 class="mb-1">{{ count($blogs) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-sync-blogs') }}" class="btn btn-secondary add-new btn-info me-2"
								tabindex="0">
								<span>
									<i class="bx bx-refresh me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Sync Blogs</span>
								</span>
							</a>
							<a href="{{ route('admin-sync-blog-categories') }}" class="btn btn-secondary add-new btn-warning me-2"
								tabindex="0">
								<span>
									<i class="bx bx-category me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Sync Categories</span>
								</span>
							</a>
							<a href="{{ route('admin-add-blog') }}" class="btn btn-secondary add-new btn-primary me-2"
								tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Blog</span>
								</span>
							</a>
							<a href="{{ route('admin-trash-blogs') }}" class="btn btn-secondary add-new btn-danger"
								tabindex="0">
								<span>
									<i class="bx bx-trash me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Trash</span>
								</span>
							</a>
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
									<th>Date</th>
									<th>Created At</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($blogs as $value)
									<tr>
										<td>{{ $value->title }}</td>
										<td>{{ $value->author ?? 'N/A' }}</td>
										<td>{{ $value->categories ?? 'N/A' }}</td>
										<td>{{ $value->date ?? 'N/A' }}</td>
										<td>{{ $value->created_at ? $value->created_at->format('d M, Y') : 'N/A' }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<a href="{{ route('admin-view-blog', $value->uuid) }}"
														class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-blog') }}"
														onsubmit="return confirm('Are you sure you want to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon"><i
																class="bx bx-trash"></i></button>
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
