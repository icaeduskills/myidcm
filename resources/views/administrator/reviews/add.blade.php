@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-create-review') }}">
				@csrf
				<div class="card-body">
					<h4 class="card-title"> Add Review </h4>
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
							<div class="form-group row mb-3">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Name Here" value="{{ old('name') }}" required>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="rating" class="col-sm-3 text-right control-label col-form-label">Rating</label>
								<div class="col-sm-9">
									<select name="rating" id="rating" class="form-control custom-select">
										<option value="">Select Rating</option>
										<option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
										<option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
										<option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
										<option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
										<option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 Star</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="review" class="col-sm-3 text-right control-label col-form-label">Review</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="review" id="mceEditor"
										placeholder="Enter Review Here">{{ old('review') }}</textarea>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="link" class="col-sm-3 text-right control-label col-form-label">Review Link</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="link" id="link"
										placeholder="Enter Review Link Here" value="{{ old('link') }}" required>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="gallery" class="col-sm-3 text-right control-label col-form-label">Gallery</label>
								<div class="col-sm-9">
									<div class="dropzone gallery_dropzone" id="reviewGallery"></div>
									<div id="galleryInputs"></div>
								</div>
							</div>
						</div>
						<div class="col-md-5">
							<div class="form-group row mb-3">
								<label for="institute_id" class="col-sm-3 text-right control-label col-form-label">Institute</label>
								<div class="col-sm-9">
									<select name="institute_id" id="institute_id" class="form-control custom-select" required>
										@foreach($institutes as $institute)
											<option value="{{ $institute->id }}">{{ $institute->name }}</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="course_id" class="col-sm-3 text-right control-label col-form-label">Course</label>
								<div class="col-sm-9">
									<select name="course_id" id="course_id" class="form-control custom-select">
										<option value="">Select Course</option>
										@foreach($courses as $course)
											<option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="status" class="col-sm-3 text-right control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="form-control custom-select" required>
										<option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Publish</option>
										<option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Private</option>
									</select>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="featured_image" class="col-md-6 text-left control-label col-form-label">Featured Image</label>
								<div class="col-sm-6 text-center">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="https://dummyimage.com/150x150?text=Add%20Image" alt="">
										<input type="hidden" name="featured_image" id="featured_image" value="{{ old('featured_image') }}">
									</a>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label for="created_at" class="col-sm-3 text-right control-label col-form-label">Created At</label>
								<div class="col-sm-9">
									<input type="datetime-local" class="form-control" name="created_at" id="created_at" value="{{ old('created_at') }}">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<a href="{{ route('admin-reviews') }}" class="btn btn-secondary ms-2">Cancel</a>
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
<script>
    Dropzone.options.reviewGallery = {
        url: "{{ route('admin-upload-review-gallery') }}",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        paramName: "file",
        maxFilesize: 10,
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        dictDefaultMessage: "Drop files here or click to upload gallery images",
        success: function(file, response) {
            if (response.success) {
                file.serverPath = response.filepath;
                var inputId = 'img_' + (file.upload ? file.upload.uuid : Math.random().toString(36).substring(7));
                file.inputId = inputId;
                $('#galleryInputs').append('<input type="hidden" name="gallery[]" id="' + inputId + '" value="' + response.filepath + '">');
            }
        },
        removedfile: function(file) {
            if (file.inputId) {
                $('#' + file.inputId).remove();
            } else if (file.serverPath) {
                $('input[value="' + file.serverPath + '"]').remove();
            }
            var _ref;
            return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
        }
    };
</script>
@endsection
