@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-blog') }}">
				@csrf
				@method('PUT')
				<input type="hidden" name="uuid" value="{{ $blog->uuid }}">
				<div class="card-body">
					<h4 class="card-title"> Edit Blog </h4>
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
						<div class="col-md-8">
							<div class="form-group row mb-3">
								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="title" id="title"
										placeholder="Enter Blog Title" value="{{ old('title', $blog->title) }}" required>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="excerpt" class="col-sm-3 text-right control-label col-form-label">Excerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="excerpt" id="mceEditor" rows="5"
										placeholder="Enter Excerpt / Summary">{{ old('excerpt', $blog->excerpt) }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="link" class="col-sm-3 text-right control-label col-form-label">Blog Link</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="link" id="link"
										placeholder="Enter Link URL" value="{{ old('link', $blog->link) }}">
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="author" class="col-sm-3 text-right control-label col-form-label">Author</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="author" id="author"
										placeholder="Enter Author Name" value="{{ old('author', $blog->author) }}">
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="categories" class="col-sm-3 text-right control-label col-form-label">Categories</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="categories" id="categories"
										placeholder="Enter Categories" value="{{ old('categories', $blog->categories) }}">
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group row mb-3">
								<label for="date" class="col-sm-4 text-right control-label col-form-label">Date</label>
								<div class="col-sm-8">
									<input type="date" class="form-control" name="date" id="date" value="{{ old('date', $blog->date) }}">
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="featured_image" class="col-md-4 text-left control-label col-form-label">Featured Image</label>
								<div class="col-sm-8 text-center">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="{{ $blog->featured_image ? asset($blog->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="Featured Image">
										<input type="hidden" name="featured_image" id="featured_image" value="{{ old('featured_image', $blog->featured_image) }}">
									</a>
									@if(isset($blog->featured_image))
										<a href="javascript:void(0)" class="removeImage d-block mt-2"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Update</button>
						<a href="{{ route('admin-blogs') }}" class="btn btn-secondary">Back</a>
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection
