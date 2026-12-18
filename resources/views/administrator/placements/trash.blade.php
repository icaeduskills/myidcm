@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($placements)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($placements) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							@can('update')
								<form method="post" action="{{ route('admin-restore-all-placement') }}"
									onsubmit="return confirm('Are you sure you want to restore all records?')">
									@csrf
									@method('PUT')
									<button type="submit" class="btn btn-secondary add-new btn-danger" tabindex="0">
										<span>
											<i class="bx bx-refresh me-0 me-sm-1"></i>
											<span class="d-none d-sm-inline-block">Restore All</span>
										</span>
									</button>
								</form>
							@endcan
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="zero_config" class="table">
							<thead>
								<tr>
									<th>Name</th>
									<th>Dasignation</th>
									<th>Placed At</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($placements as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->dasignation }}</td>
										<td>{{ $value->placed_at }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<form method="post" action="{{ route('admin-restore-placement') }}"
														onsubmit="return confirm('Are you sure you want to restore this record?')">
														@csrf
														@method('put')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon"><i
																class="bx bx-refresh"></i></button>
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