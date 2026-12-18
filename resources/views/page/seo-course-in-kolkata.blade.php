@extends('layouts.main')
@section('content')


	<div class="banner-city-page" id="brochure"
		style="background-image: url('{{ asset('assets/frontend/images/seo-course-in-kolkata-banner-img.jpg') }}');">
		<img src="{{ asset('assets/frontend/images/seo-course-in-kolkata-banner-left-obj.png') }}" alt=""
			class="img-fluid seo-course-in-kolkata-banner-left-obj">
		<img src="{{ asset('assets/frontend/images/seo-course-in-kolkata-banner-right-obj.png') }}" alt=""
			class="img-fluid seo-course-in-kolkata-banner-right-obj">
		<div class="container">
			<div class="row d-flex justify-content-between">
				<div class="col-lg-7">
					<div class="my-4">
						<div class="inner-banner-breadcrumb">
							<span class="breadcrumbElement">
								<a href="{{url('/')}}"> Home </a>
							</span>
							<span class="breadcrumbElement">
								<i class="fas fa-chevron-right"> </i>
							</span>
							<span class="breadcrumbElement">
								<a href="{{url('/courses')}}"> Courses </a>
							</span>
							<span class="breadcrumbElement">
								<i class="fas fa-chevron-right"> </i>
							</span>
							<span class="breadcrumbElement">
								{{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
							</span>
						</div>
						<div class="banner-city-page-content">
							<h1>SEO Course in<span> Kolkata</span></h1>
							<p>Learn SEO from professionals. Build real websites. Get placed. Work on real Kolkata
								businesses. Rank actual websites. Show employers what you can do.</p>

							<ul>
								<li>AI Basics in
									Accounting
								</li>
								<li>How AI saves time &
									reduces errors</li>
							</ul>
						</div>


						<div class="row mt-3">
							<div class="col-lg-5">
								<div class="d-flex align-items-center rating-wrapper">
									<div class="flex-shrink-0">
										<h5 class="mt-0 text-dark mr-4">Rating: 4.7</h5>
									</div>
									<div class="flex-grow-1 ms-3">
										<div class="media-body">
											<i class="fas fa-star"></i>
											<i class="fas fa-star"></i>
											<i class="fas fa-star"></i>
											<i class="fas fa-star"></i>
											<i class="fas fa-star"></i>
										</div>
									</div>
								</div>
								<p class="text-dark rating-wrapper-text">11028 Votes | 13683 Enrolled</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class=" form-one">
						<div class="form-one__group">
							<form id="bannerLeadCaptureForm" class="contact-page__form" action="{{ route('capture-lead')}}"
								method="post">
								@csrf
								@include('common.leadCaptureFormField')
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="city-course-overview" id="about">
		<img src="assets/frontend/images/ed_cap1.png" class="course-overview-1">
		<img src="assets/frontend/images/dots1.png" class="course-overview-2">
		<div class="container">

			<div class="row">
				<div class="col-lg-12">
					<h2 class="course-overview-heading">Course <span>Overview</span></h2>
				</div>
			</div>
			<div class="course-overview-content">
				<ul>
					<li>
						<h3>About SAP Training in Bangalore:</h3>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<h3>Industry-Oriented Curriculum:</h3>
						<p>Learn real-time SAP modules with hands-on practical exposure.</p>
					</li>

					<li>
						<h3>Placement Assistance:</h3>
						<p>Get 100% placement support with resume building.</p>
					</li>

					<li>
						<h3>Expert Trainers:</h3>
						<p>Learn from certified professionals with industry experience.</p>
					</li>

					<li>
						<h3>Flexible Learning:</h3>
						<p>Weekday & weekend batches available.</p>
					</li>

					<li>
						<h3>Certification Support:</h3>
						<p>Prepare for SAP global certification.</p>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<section class="cta-one">
		<div class="container">
			<div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">
				<h2 class="cta-one__title">Become a confident digital marketer<br />
					Grab A job or be a freelancer </h2><!-- /.cta-one__title -->
				<a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
					<span>get started now</span>
					<span class="eduhive-btn__icon">
						<span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
					</span>
				</a><!-- /.eduhive-btn -->
			</div><!-- /.cta-one__conten -->
		</div>
		<img src="assets/frontend/images/resources/cta-1-1.webp" alt="shape" class="cta-one__image-one">
		<img src="assets/frontend/images/resources/cta-1-2.webp" alt="shape" class="cta-one__image-two">
		<div class="cta-one__shape-box-one"></div><!-- /.cta-one__shape-box-one -->
		<div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
		<!-- /.cta-one__shape-box-two -->
	</section>




	<section class="subject-demand-wrapper" style="background-color: #39d4d612;">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-12 text-center">
					<h2 class="page-wrapper-heading mb-5">Demand for SAP Courses in Kolkata</h2>
				</div>
				<div class="col-lg-6">
					<div class="demand-box-img">
						<img src="{{ asset('assets/frontend/images/faq-1-1.webp') }}" class="page-cta-wrapper-obj1">
						<img src="{{ asset('assets/frontend/images/demand-img-dm.webp') }}"
							class="img-fluid page-cta-wrapper-obj">
					</div>
				</div>
				<div class="col-lg-6">
					<div class="demand-box">
						<ul>
							<li>
								<img src="{{ asset('assets/frontend/images/demand-courses-icon.png') }}" alt="">
								<h3>Lorem ipsum dolor sit amet.</h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod adipisicing elit.
									Quisquam, quod.</p>
							</li>

							<li>
								<img src="{{ asset('assets/frontend/images/demand-courses-icon.png') }}" alt="">
								<h3>Lorem ipsum dolor sit amet.</h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod adipisicing elit.
									Quisquam, quod.</p>
							</li>

							<li>
								<img src="{{ asset('assets/frontend/images/demand-courses-icon.png') }}" alt="">
								<h3>Lorem ipsum dolor sit amet.</h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod adipisicing elit.
									Quisquam, quod.</p>
							</li>

							<li>
								<img src="{{ asset('assets/frontend/images/demand-courses-icon.png') }}" alt="">
								<h3>Lorem ipsum dolor sit amet.</h3>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod adipisicing elit.
									Quisquam, quod.</p>
							</li>
						</ul>
					</div>

				</div>

			</div>
		</div>
	</section>


	<section class="career-section">
		<div class="scroll-icon">
			<i class="fas fa-scroll"></i>
		</div>
		<div class="container px-0">
			<div class="row">
				<div class="col-12">
					<h2 class="section-title">Career <strong>Opportunities</strong></h2>
				</div>
			</div>

			<div class="career-opportunities-content">
				<ul>
					<li>
						<h6>Full time</h6>
						<h3>Accounting Executive</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 40,000–40,000 <small>Month</small></h4>
						<p>Delhi, India</p>
					</li>

					<li>
						<h6>Full time</h6>
						<h3>Senior Accountant</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 45,000–55,000 <small>Month</small></h4>
						<p>Mumbai, India</p>
					</li>

					<li>
						<h6>Full time</h6>
						<h3>GST Executive</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 30,000–38,000 <small>Month</small></h4>
						<p>Bangalore, India</p>
					</li>

					<li>
						<h6>Full time</h6>
						<h3>Accounts Manager</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 60,000–70,000 <small>Month</small></h4>
						<p>Delhi, India</p>
					</li>

					<li>
						<h6>Full time</h6>
						<h3>Payroll Executive</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 35,000–42,000 <small>Month</small></h4>
						<p>Pune, India</p>
					</li>

					<li>
						<h6>Full time</h6>
						<h3>Tax Consultant</h3>
						<p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
						<h4>₹ 50,000–65,000 <small>Month</small></h4>
						<p>Hyderabad, India</p>
					</li>
				</ul>
			</div>
		</div>
	</section>




	<section class="section-salary-insights">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 class="section-salary-insights-heading mb-5">Salary <span>Insights</span></h2>
				</div>
				<div class="col-lg-6">
					<div class="list-box">
						<h2>Course Benefits</h2>
						<div class="modern-list">
							<ul>
								<li>
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
								</li>

								<li>
									<p>Lorem ipsum dolor sit amet, sed do eiusmod tempor incididunt ut labore.</p>
								</li>

								<li>
									<p>Lorem ipsum dolor sit amet, ut enim ad minim veniam quis nostrud.</p>
								</li>

								<li>
									<p>Lorem ipsum dolor sit amet, laboris nisi ut aliquip ex ea commodo consequat.</p>
								</li>

								<li>
									<p>Lorem ipsum dolor sit amet, duis aute irure dolor in reprehenderit.</p>
								</li>
							</ul>
						</div>
					</div>

				</div>

				<div class="col-lg-6">

					<div class="course-benefits-img">
						<!-- Legend -->
						<div class="legend">
							<span><i class="min"></i>Min salary</span>
							<span><i class="max"></i>Max salary</span>
						</div>

						<!-- Chart -->
						<div class="chart-wrapper">

							<!-- Y Axis -->
							<div class="y-axis">
								<span>₹24L</span>
								<span>₹20L</span>
								<span>₹15L</span>
								<span>₹10L</span>
								<span>₹5L</span>
								<span>₹0L</span>
							</div>

							<!-- Bars -->
							<div class="chart">

								<div class="item">
									<div class="bars">
										<div class="bar min fresher-min"></div>
										<div class="bar max fresher-max"></div>
									</div>
									<div class="label">Fresher<br>(0–1 yr)</div>
								</div>


								<div class="item">
									<div class="bars">
										<div class="bar min mid-min"></div>
										<div class="bar max mid-max"></div>
									</div>
									<div class="label">Mid-level<br>(3–7 yrs)</div>
								</div>

								<div class="item">
									<div class="bars">
										<div class="bar min senior-min"></div>
										<div class="bar max senior-max"></div>
									</div>
									<div class="label">Senior<br>(7+ yrs)</div>
								</div>

							</div>

						</div>

					</div>



				</div>
			</div>
		</div>
	</section>



	<section class="center-info-section">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<h2 class="section-heading mb-5">Center <strong>Info</strong></h2>
				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-xl-7 col-lg-7 col-md-7 col-sm-7 col-12">
					<div class="center-card">
						<img src="assets/frontend/images/digital-marketing-institute-in-kolkata-chowringhee-exide.jpg"
							alt="ICA Salt Lake" class="card-img" />
						<div class="card-overlay"></div>
						<div class="card-body-custom">
							<div class="card-title-name">IDCM-Chowringhee-Exide</div>
							<div class="card-location">
								<i class="fas fa-map-marker-alt"></i> 60 B Chowringhee Road, Rabindra Sadan, near Exide
								More, Kolkata, West Bengal 700020
							</div>
							<div class="card-btns">
								<a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
								<a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="events-section">
		<div class="container">

			<!-- Heading -->
			<div class="row">
				<div class="col-12">
					<h2 class="section-heading">
						<span class="bold-word">Events</span> and <span class="bold-word">Activities</span>
					</h2>
				</div>
			</div>


			<div class="events-activities-post">
				<ul>
					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>

					<li>
						<img src="assets/frontend/images/kolkata/students.jpg" alt="">
						<h4>Lorem Ipsum is simply dummy text</h4>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
					</li>
				</ul>
			</div>




		</div><!-- /container -->
	</section>


	<div class="section-comments">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 class="heading text-dark mb-5">What Our <span>Students' Says</span></h2>
				</div>
				<div class="col-lg-4 px-2">

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>What impressed me most is the program’s 360-degree approach—combining technical analysis, macro
							insights, and fundamental analysis into clear, actionable strategies. It offers a complete
							roadmap for building a disciplined trading career</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>Unlike most surface-level programs, this 5-course track delivers a true market-ready
							journey—seamlessly moving from macro fundamentals to advanced F&O strategies. It’s the most
							complete roadmap I’ve seen for anyone serious about trading at a professional level.</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>This program stands out for its professional approach to derivatives trading. It seamlessly
							integrates Technical Analysis with Futures & Options, focusing on risk-defined strategies,
							Greeks, and volatility—rather than directional gambling. A clear roadmap for trading with
							discipline and a professional mindset.</p>
					</div>
				</div>

				<div class="col-lg-4 px-2">
					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>Successful investing isn’t about chasing hot tips—it’s about understanding intrinsic value. This
							curriculum’s strong focus on Fundamental Analysis equips students to cut through market noise,
							analyze balance sheets, assess management quality, and build a solid foundation for
							Macroeconomics, equity advisory</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>Having seen the markets from inside HDFC Securities, I find this 5-course curriculum
							exceptionally structured. It goes beyond trading to build strong analytical skills by
							integrating Macroeconomics and Technical Analysis—ideal for anyone aiming for consistent,
							data-driven investing over speculation.</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>These courses effectively bridge academic theory and real-world trading by integrating
							Macroeconomics with Technical Analysis. Instead of treating them separately, the program shows
							how macro shifts impact market charts.</p>
					</div>
				</div>

				<div class="col-lg-4 px-2">
					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>Most traders struggle by relying on a single indicator. What stands out about this program is its
							integration of Macroeconomics with Technical Analysis—teaching the global why before the
							chart-based when. Working at Tradebulls, I see the value of this structured approach every day.
						</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>Institutional research is driven by data, not guesswork. This 5-course program delivers the rigor
							used by firms like HDFC Securities, integrating Macroeconomics and Fundamental Analysis into a
							professional framework that most retail courses miss. It’s a clear roadmap to understanding how
							big players evaluate the market.</p>
					</div>

					<div class="comments-box mb-3">
						<div class="d-flex justify-content-between">
							<div class="item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<img src="assets/frontend/images/rayna.webp"
											class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
									</div>
									<div class="flex-grow-1 ms-3">
										<h5 class="mt-0 mb-0">Vikash Srivastava</h5>
									</div>
								</div>
							</div>
							<div class="item">
								<img src="assets/frontend/images/google-img.webp" class="align-self-start mr-3" alt="..."
									style="width: 23px;">
							</div>
						</div>
						<div class="mb-4">
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
							<i class="fas fa-star text-warning"></i>
						</div>
						<p>This 5-course program is a highly practical toolkit for real-time trading. The Technical Analysis
							and F&O modules offer a proven framework to spot high-probability trades and manage risk—perfect
							for anyone ready to trade professionally, not gamble.</p>
					</div>
				</div>

				<div class="col-lg-12 text-center mt-5">
					<a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn dfm-btn-2 text-white">Take a
						FREE Demo Class<i class="ri-arrow-right-up-line"></i></a>
				</div>

			</div>
		</div>
	</div>


	<section class="cta-one">
		<div class="container">
			<div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">
				<h2 class="cta-one__title">Become a confident digital marketer<br />
					Grab A job or be a freelancer </h2><!-- /.cta-one__title -->
				<a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
					<span>get started now</span>
					<span class="eduhive-btn__icon">
						<span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
					</span>
				</a><!-- /.eduhive-btn -->
			</div><!-- /.cta-one__conten -->
		</div>
		<img src="assets/frontend/images/resources/cta-1-1.webp" alt="shape" class="cta-one__image-one">
		<img src="assets/frontend/images/resources/cta-1-2.webp" alt="shape" class="cta-one__image-two">
		<div class="cta-one__shape-box-one"></div><!-- /.cta-one__shape-box-one -->
		<div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
		<!-- /.cta-one__shape-box-two -->
	</section>









@endsection
@section('script')
@endsection