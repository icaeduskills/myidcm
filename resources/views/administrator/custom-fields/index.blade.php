@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1">{{ count($groups) }} Custom Field Groups</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
					<div class="position-relative">
						<a class="btn create-new btn-primary" href="{{ route('admin-add-custom-field') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i>
									<span class="d-none d-sm-inline-block">Add Field Group</span>
								</span>
							</span>
						</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				@if(session()->has('message'))
					<div class="alert alert-success">
						{{ session()->get('message') }}
					</div>
				@endif
				@if(session()->has('error'))
					<div class="alert alert-danger">
						{{ session()->get('error') }}
					</div>
				@endif

				<div class="table-responsive">
					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>Group Title</th>
								<th>Assigned Models</th>
								<th>Number of Fields</th>
								<th>Status</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($groups as $group)
								@php
									$modelNames = $group->models->map(function ($modelAssoc) {
										$name = class_basename($modelAssoc->model_type);
										if ($modelAssoc->model_id !== null) {
											$name .= ' (ID: ' . $modelAssoc->model_id . ')';
										}
										return $name;
									})->implode(', ');
								@endphp
								<tr>
									<td><strong>{{ $group->title }}</strong></td>
									<td>{{ $modelNames ?: 'None' }}</td>
									<td><span class="badge bg-label-info">{{ $group->fields->count() }} Fields</span></td>
									<td>
										@if($group->status === 'active')
											<span class="badge bg-label-success">Active</span>
										@else
											<span class="badge bg-label-secondary">Inactive</span>
										@endif
									</td>
									<td>
										<div class="d-flex align-items-center gap-2">
											<a href="{{ route('admin-show-custom-field', $group->uuid) }}" class="btn btn-sm btn-icon btn-label-secondary">
												<i class="bx bx-edit text-primary"></i>
											</a>
											<form action="{{ route('admin-delete-custom-field') }}" method="POST"
												onsubmit="return confirm('Are you sure you want to delete this custom field group? This will delete all fields inside this group and all their saved values!')">
												@csrf
												@method('DELETE')
												<input type="hidden" name="uuid" value="{{ $group->uuid }}">
												<button type="submit" class="btn btn-sm btn-icon btn-label-danger delete-record">
													<i class="bx bx-trash text-danger"></i>
												</button>
											</form>
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="5" class="text-center py-4">No custom field groups defined yet. Click "Add Field Group" to create one.</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection
