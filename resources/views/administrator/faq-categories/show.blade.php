@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				@if(session()->has('message'))
					<div class="alert alert-success">
						{{ session()->get('message') }}
					</div>
				@endif
				@if($category)
					
						<div class="card-body">
							@if ($errors->any())
								<div class="alert alert-danger">
									<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								</div>
							@endif
							<div class="row">
								<div class="col-md-7">
									<form class="form-horizontal" method="post" action="{{ route('admin-update-faq-category') }}">
										@csrf
										@method('PUT')
										<div class="form-group row mb-2">
											<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="name" id="name"
													placeholder="Enter Course Name Here" value="{{ $category->name }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="slug" id="slug"
													placeholder="Slug Here" value="{{ $category->slug }}">
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="description"
												class="col-sm-3 text-right control-label col-form-label">Description</label>
											<div class="col-sm-9">
												<textarea class="form-control editor" name="description" id="description"
													placeholder="Enter description Here">
													{{ $category->description }}
												</textarea>
											</div>
										</div>
										<div class="form-group row mb-2">
											<label for="state"
												class="col-sm-3 text-right control-label col-form-label">Status</label>
											<div class="col-sm-9">
												<select name="status" id="status" class="select2 form-control custom-select"
													style="width: 100%; height:36px;">
													<option value="">Update Status</option>
													<option value="1" {{ ($category->status == '1') ? 'selected' : '' }}> Publish
													</option>
													<option value="0" {{ ($category->status == '0') ? 'selected' : '' }}> Private
													</option>
												</select>
											</div>
										</div>

										<h4 class="card-title"> Search Engine Options </h4>
										<div class="form-group row mb-2">
											<label for="meta_title"
												class="col-sm-3 text-right control-label col-form-label">Meta Title</label>
											<div class="col-sm-9">
												<input type="text" class="form-control" name="meta_title" id="meta_title"
													placeholder="Meta Title Here" value="{{ $category->meta_title }}">
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="meta_description"
												class="col-sm-3 text-right control-label col-form-label">Meta Description</label>
											<div class="col-sm-9">
												<textarea class="form-control" name="meta_description" id="meta_description"
													placeholder="Enter Meta Description Here">{{ $category->meta_description }}</textarea>
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
												Code</label>
											<div class="col-sm-9">
												<textarea class="form-control" name="schema" id="schema"
													placeholder="Enter Schema Code">{{ $category->schema }}</textarea>
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="utm_campaign"
												class="col-sm-3 text-right control-label col-form-label">Campaign</label>
											<div class="col-sm-9">
												<input type="text" value="{{ $category->utm_campaign }}" class="form-control"
													name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here">
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="utm_source"
												class="col-sm-3 text-right control-label col-form-label">Source</label>
											<div class="col-sm-9">
												<input type="text" value="{{ $category->utm_source }}" class="form-control"
													name="utm_source" id="utm_source" placeholder="Enter Utm Source Here">
											</div>
										</div>

										<div class="form-group row mb-2">
											<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
												Content</label>
											<div class="col-sm-9">
												<input type="text" value="{{ $category->robots }}" class="form-control"
													name="robots" id="robots" value="index, follow" placeholder="Enter Robots Here">
											</div>
										</div>
										<div class="border-top">
											<div class="card-body">
												<button type="submit" class="btn btn-primary">Submit</button>
												<input type="hidden" name="uuid" id="uuid" value="{{ $category->uuid }}">
											</div>
										</div>
							</form>
						</div>

								<div class="col-md-5">
									<div class="table-responsive">
										<table id="zero_config" class="table table-striped table-bordered">
											<thead>
												<tr>
													<th>Name</th>
													<th>Slug</th>
													<th>Actions</th>
												</tr>
											</thead>
											<tbody>
												@foreach ($all_categories as $value)
													<tr>
														<td>{{ $value->name }}
														</td>
														<td>{{ $value->slug }}</td>
														<td>
															<div class="d-flex">
																<a href="{{ route('admin-show-faq-category', $value->uuid) }}"
																	class=""><i class="bx bx-edit"></i></a>
																@can('delete')
																	<form method="post"
																		action="{{ route('admin-delete-faq-category') }}"
																		onsubmit="return confirm('Are you sure to delete this record?')">
																		@csrf
																		@method('delete')
																		<input type="hidden" name="uuid" value="{{ $value->uuid }}">
																		<button type="submit" class="btn btn-sm btn-icon">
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

							
						</div>
				@endif
			</div>
		</div>
	</div>
@endsection
@section('script')
	<!-- ============================================================= -->
	<!-- CHARTS -->
@endsection