@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($faqs)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($faqs) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="dt-buttons btn-group flex-wrap mb-0 gap-3">
							<a class="btn create-new btn-primary" href="{{ route('admin-add-faq') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-plus icon-sm"></i>
										<span class="d-none d-sm-inline-block">Add New Record</span>
									</span>
								</span>
							</a>
							<a class="btn create-new btn-danger" href="{{ route('admin-trash-faqs') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-trash icon-sm"></i>
										<span class="d-none d-sm-inline-block">Trash</span>
									</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="" class="table">
							<thead>
								<tr>
									<th>Question</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($faqs as $value)
									<tr>
										<td>{{ $value->question }}</td>
										<td>{{ $value->status }}</td>
										<td>
											<div class="d-flex text-nowrap">
												@can('update')
													<a href="{{ route('admin-show-faq', $value->uuid) }}" class="btn btn-sm btn-icon"><i
															class="bx bx-edit"></i></a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-faq') }}"
														onsubmit="return confirm('Do you really want to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button class="btn btn-sm btn-icon">
															<i class="bx bx-trash"></i>
														</button>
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
	<!-- ============================================================== -->
	<!-- CHARTS -->
@endsection