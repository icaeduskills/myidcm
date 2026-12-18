@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-location') }}">
				@csrf
				@method('put')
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

					<div class="row">
						<div class="col-md-7">
							<div class="mb-3 row">
								<label for="name" class="col-sm-3 control-label col-form-label">Name</label>
								<div class="col-md-9">
									<input name="name" class="form-control" type="text" value="{{ $location->name }}"
										id="name" placeholder="Enter Location Name Here">
								</div>
							</div>
							<div class="mb-3 row">
								<label for="name" class="col-sm-3 control-label col-form-label">Slug</label>
								<div class="col-md-9">
									<input name="slug" class="form-control" type="text" value="{{ $location->slug }}"
										id="name" placeholder="Enter Page Slug Here">
								</div>
							</div>
							<div class="mb-3 row">
								<label for="excerpt" class="col-sm-3 control-label col-form-label">Excerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="excerpt" id="excerpt"
										placeholder="Enter excerpt Here">{{ $location->excerpt }}</textarea>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="overview" class="col-sm-3 control-label col-form-label">Overview</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="overview" id="overview"
										placeholder="Enter overview Here">{{ $location->overview }}</textarea>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="opportunities"
									class="col-sm-3 control-label col-form-label">Opportunities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="opportunities" id="opportunities"
										placeholder="Enter opportunities Here">{{ $location->opportunities }}</textarea>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="course_demand" class="col-sm-3 control-label col-form-label">Course
									Demand</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="course_demand" id="course_demand"
										placeholder="Enter Course Demand Here">{{ $location->course_demand }}</textarea>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="insights" class="col-sm-3 control-label col-form-label">Insights</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="insights" id="insights"
										placeholder="Enter insights Here">{{ $location->insights }}</textarea>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="activities" class="col-sm-3 control-label col-form-label">Activities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="activities" id="activities"
										placeholder="Enter activities Here">{{ $location->activities }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="faqs"
									class="col-sm-3 text-right control-label col-form-label">Faqs</label>
								<div class="col-sm-9">
									<div class="multiselect-checkbox">
										@foreach ($faqs as $faq)
											<div class="checkbox">
												<input type="checkbox" name="faqs[]" value="{{ $faq->id }}"
													@foreach ($location->faqs ? json_decode($location->faqs) : [] as $faqCourse)
														@if ($faq->id == $faqCourse)
															checked="checked"
														@endif
													@endforeach>
												<label for="faqs[]">{{ $faq->name }}</label>
											</div>
										@endforeach
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-5">
							<div class="form-group row mb-2">
								<label for="course_id" class="col-sm-3 control-label col-form-label"> Course</label>
								<div class="col-sm-9">
									<select name="course_id" id="course_id" class="select2 form-control custom-select">
										<option value="">Select Course</option>
										@foreach ($courses as $value)
											<option value="{{ $value->id }}" {{ $location->course_id == $value->id ? 'selected' : '' }}>
												{{ $value->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="city_id" class="col-sm-3 control-label col-form-label"> City</label>
								<div class="col-sm-9">
									<select name="city_id" id="city_id" class="select2 form-control custom-select">
										<option value="">Select City</option>
										@foreach ($cities as $value)
											<option value="{{ $value->id }}" {{ $location->city_id == $value->id ? 'selected' : '' }}>
												{{ $value->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="template" class="col-md-3 col-form-label">Template</label>
								<div class="col-md-9">
									<input name="template" class="form-control" type="text" id="template"
										placeholder="Enter Template Here" value="{{ $location->template }}">
								</div>
							</div>

							<div class="mb-2 row">
								<label for="state" class="col-sm-3 text-left control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1" {{ $location->status == 1 ? 'selected' : '' }}> Publish</option>
										<option value="0" {{ $location->status == 0 ? 'selected' : '' }}> Private </option>
									</select>
								</div>
							</div>

							<div class="mb-2 row">
								<label for="tags" class="col-sm-3 text-left control-label col-form-label">Banner</label>
								<div class="col-sm-9">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="https://dummyimage.com/550x550?text=Add%20Image" alt=""
											style="width:100%">
										<input type="hidden" name="banner_image" id="banner_image" value="">
									</a>
								</div>
							</div>
						</div>
					</div>

					<h4 class="card-title"> Search Engine Options </h4>
					<div class="row">
						<div class="col-md-7">
							<div class="mb-2 row">
								<label for="title" class="col-sm-3 control-label col-form-label">Meta Title</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="title" id="title"
										placeholder="Enter Meta Title Here" value="{{ $location->title }}">
								</div>
							</div>
							<div class="mb-2 row">
								<label for="meta_description" class="col-sm-3 control-label col-form-label">Meta
									Description</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here">{{ $location->meta_description }}</textarea>
								</div>
							</div>

							<div class="mb-2 row">
								<label for="schema" class="col-sm-3 control-label col-form-label">Schema Code</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code">{{ $location->schema }}</textarea>
								</div>
							</div>
							<div class="mb-2 row">
								<label for="utm_campaign" class="col-sm-3 control-label col-form-label">Campaign</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here" value="{{ $location->utm_campaign }}">
								</div>
							</div>
							<div class="mb-2 row">
								<label for="utm_source" class="col-sm-3 control-label col-form-label">Source</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here" value="{{ $location->utm_source }}">
								</div>
							</div>

							<div class="mb-2 row">
								<label for="robots" class="col-sm-3 control-label col-form-label">Robots Content</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Page Pincode Here" value="{{ $location->robots }}">
								</div>
							</div>
						</div>
						<div class="col-md-5">
						</div>
					</div>
				</div>
				@include('administrator.custom-fields.form-fields', ['model' => $location])
				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<input type="hidden" name="uuid" id="uuid" value="{{ $location->uuid }}">
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection