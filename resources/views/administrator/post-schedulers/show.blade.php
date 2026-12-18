@extends('administrator.layouts.admin')

@section('content')
<div class="col-12">
	<div class="card shadow-sm border-0">
		<div class="card-header d-flex justify-content-between align-items-center py-3 border-bottom">
			<div>
				<h5 class="card-title mb-1 fw-bold text-dark">
					<i class="bx bx-edit text-primary me-2"></i> Edit Post Scheduler
				</h5>
				<small class="text-muted">
					UUID: <code>{{ $postScheduler->uuid }}</code> &middot; Created {{ $postScheduler->created_at->format('M d, Y h:i A') }}
				</small>
			</div>
			<div class="d-flex align-items-center gap-2">
				<a href="{{ route('admin-post-schedulers') }}" class="btn btn-outline-secondary btn-sm">
					<i class="bx bx-arrow-back me-1"></i> Back to List
				</a>
				<form method="POST" action="{{ route('admin-delete-post-scheduler') }}" onsubmit="return confirm('Move this post scheduler to trash?')">
					@csrf
					@method('DELETE')
					<input type="hidden" name="uuid" value="{{ $postScheduler->uuid }}">
					<button type="submit" class="btn btn-outline-danger btn-sm">
						<i class="bx bx-trash me-1"></i> Delete
					</button>
				</form>
			</div>
		</div>

		<form class="form-horizontal" method="POST" action="{{ route('admin-update-post-scheduler') }}">
			@csrf
			@method('PUT')
			<input type="hidden" name="uuid" value="{{ $postScheduler->uuid }}">

			<div class="card-body p-4">
				@if ($errors->any())
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<ul class="mb-0">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
				@endif

				@if(session()->has('message'))
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<i class="bx bx-check-circle me-1"></i> {{ session()->get('message') }}
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
				@endif

				<div class="row g-4">
					<!-- LEFT COLUMN: Primary Details & Keywords -->
					<div class="col-lg-6">
						<div class="p-3 bg-light rounded border mb-3">
							<h6 class="fw-bold text-primary mb-3">
								<i class="bx bx-detail me-1"></i> 1. Core Post Details
							</h6>

							<!-- Topic -->
							<div class="mb-3">
								<label for="topic" class="form-label fw-semibold">
									Topic <span class="text-danger">*</span>
								</label>
								<input type="text" class="form-control" name="topic" id="topic" 
								       value="{{ old('topic', $postScheduler->topic) }}" required>
							</div>

							<!-- Category & Type in 1 row -->
							<div class="row g-2 mb-3">
								<div class="col-md-6">
									<label for="category" class="form-label fw-semibold">Category</label>
									<input type="text" class="form-control" name="category" id="category" 
									       value="{{ old('category', $postScheduler->category) }}" list="categoryList">
									<datalist id="categoryList">
										<option value="Admissions">
										<option value="Placements">
										<option value="Workshops">
										<option value="Course Highlights">
										<option value="Offers">
										<option value="Testimonials">
										<option value="General">
									</datalist>
								</div>
								<div class="col-md-6">
									<label for="type" class="form-label fw-semibold">Type</label>
									<select name="type" id="type" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Select Post Type</option>
										<option value="Blog">Blog</option>
										<option value="Linkedin">Linkedin</option>
										<option value="Facebook">Facebook</option>
										<option value="Instagram">Instagram</option>
									</select>
								</div>
							</div>

							<!-- URL -->
							<div class="mb-3">
								<label for="url" class="form-label fw-semibold">Target / Landing URL</label>
								<input type="url" class="form-control" name="url" id="url" 
								       value="{{ old('url', $postScheduler->url) }}">
							</div>

							<!-- Image Type & Image Count -->
							<div class="row g-2 mb-3">
								<div class="col-md-6">
									<label for="image_type" class="form-label fw-semibold">Image Type</label>
									<select name="image_type" id="image_type" class="form-select">
										<option value="single" {{ old('image_type', $postScheduler->image_type) === 'single' ? 'selected' : '' }}>Single Image</option>
										<option value="carasol" {{ old('image_type', $postScheduler->image_type) === 'carasol' ? 'selected' : '' }}>Carousel (Multiple)</option>
									</select>
								</div>
								<div class="col-md-6">
									<label for="image_count" class="form-label fw-semibold">Image Count</label>
									<input type="text" class="form-control" name="image_count" id="image_count" 
									       value="{{ old('image_count', $postScheduler->image_count) }}">
								</div>
							</div>
						</div>

						<!-- Keywords & Competitor Section -->
						<div class="p-3 bg-light rounded border">
							<h6 class="fw-bold text-primary mb-3">
								<i class="bx bx-search-alt me-1"></i> 2. SEO &amp; Keywords
							</h6>

							<div class="row g-2 mb-3">
								<div class="col-md-6">
									<label for="primary_keyword" class="form-label fw-semibold">Primary Keyword</label>
									<input type="text" class="form-control" name="primary_keyword" id="primary_keyword" 
									       value="{{ old('primary_keyword', $postScheduler->primary_keyword) }}">
								</div>
								<div class="col-md-6">
									<label for="secondary_keyword" class="form-label fw-semibold">Secondary Keyword</label>
									<input type="text" class="form-control" name="secondary_keyword" id="secondary_keyword" 
									       value="{{ old('secondary_keyword', $postScheduler->secondary_keyword) }}">
								</div>
							</div>

							<div class="mb-0">
								<label for="competitor_url" class="form-label fw-semibold">Competitor Reference URL</label>
								<input type="url" class="form-control" name="competitor_url" id="competitor_url" 
								       value="{{ old('competitor_url', $postScheduler->competitor_url) }}">
							</div>
						</div>
					</div>

					<!-- RIGHT COLUMN: Timing, Audience & Context -->
					<div class="col-lg-6">
						<div class="p-3 bg-light rounded border mb-3">
							<h6 class="fw-bold text-primary mb-3">
								<i class="bx bx-time me-1"></i> 3. Schedule &amp; Status
							</h6>

							<div class="row g-2 mb-3">
								<div class="col-md-6">
									<label for="schedule_date" class="form-label fw-semibold">Schedule Date &amp; Time</label>
									<input type="datetime-local" class="form-control" name="schedule_date" id="schedule_date" 
									       value="{{ old('schedule_date', optional($postScheduler->schedule_date)->format('Y-m-d\TH:i')) }}">
								</div>
								<div class="col-md-6">
									<label for="status" class="form-label fw-semibold">Status</label>
									<select name="status" id="status" class="form-select">
										<option value="pending" {{ old('status', $postScheduler->status) === 'pending' ? 'selected' : '' }}>Pending</option>
										<option value="scheduled" {{ old('status', $postScheduler->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
										<option value="published" {{ old('status', $postScheduler->status) === 'published' ? 'selected' : '' }}>Published</option>
										<option value="failed" {{ old('status', $postScheduler->status) === 'failed' ? 'selected' : '' }}>Failed</option>
									</select>
								</div>
							</div>

							<!-- Audience -->
							<div class="mb-3">
								<label for="audience" class="form-label fw-semibold">Target Audience</label>
								<textarea class="form-control" name="audience" id="audience" rows="2">{{ old('audience', $postScheduler->audience) }}</textarea>
							</div>

							<!-- Hashtags -->
							<div class="mb-3">
								<label for="hashtags" class="form-label fw-semibold">Hashtags</label>
								<textarea class="form-control" name="hashtags" id="hashtags" rows="2">{{ old('hashtags', $postScheduler->hashtags) }}</textarea>
							</div>

							<!-- Pain Points -->
							<div class="mb-0">
								<label for="pain_points" class="form-label fw-semibold">Audience Pain Points</label>
								<textarea class="form-control" name="pain_points" id="pain_points" rows="2">{{ old('pain_points', $postScheduler->pain_points) }}</textarea>
							</div>
						</div>
					</div>

					<!-- FULL WIDTH: Prompts & Instructions -->
					<div class="col-12">
						<div class="p-3 bg-light rounded border">
							<h6 class="fw-bold text-primary mb-3">
								<i class="bx bx-code-curly me-1"></i> 4. AI Prompt, Instructions &amp; Settings
							</h6>

							<div class="row g-3">
								<div class="col-md-6">
									<label for="final_prompt" class="form-label fw-semibold">Final Prompt</label>
									<textarea class="form-control" name="final_prompt" id="final_prompt" rows="4">{{ old('final_prompt', $postScheduler->final_prompt) }}</textarea>
								</div>
								<div class="col-md-6">
									<label for="instruction" class="form-label fw-semibold">Instructions / Guidelines</label>
									<textarea class="form-control" name="instruction" id="instruction" rows="4">{{ old('instruction', $postScheduler->instruction) }}</textarea>
								</div>
								<div class="col-12">
									<label for="settings" class="form-label fw-semibold">Settings (JSON / Custom Metadata)</label>
									<textarea class="form-control font-monospace" name="settings" id="settings" rows="3">{{ old('settings', !empty($postScheduler->settings) ? json_encode($postScheduler->settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
									<small class="text-muted">Optional valid JSON string for extra configuration or tags.</small>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Footer Actions -->
			<div class="card-footer bg-light py-3 d-flex justify-content-between align-items-center">
				<a href="{{ route('admin-post-schedulers') }}" class="btn btn-outline-secondary">
					<i class="bx bx-x me-1"></i> Cancel
				</a>
				<button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
					<i class="bx bx-save me-1"></i> Update Post Scheduler
				</button>
			</div>
		</form>
	</div>
</div>
@endsection
