@extends('layouts.main')
@section('content')


	<div class="city-banner-page" id="brochure">
		<div class="container">
			<div class="section-border">
				<div class="row d-flex justify-content-between">
					<div class="col-lg-7">
						<h1 class="hero-eyebrow">Kolkata's #1 Rated SEO Institute · 27 Years</h1>
						<h2>SEO Course in Kolkata <span>that gets you hired —</span> not just certified.</h2>
						<p class="hero-sub">Master on-page, off-page, technical SEO, local SEO, and the new wave of AI-SEO (GEO) with hands-on projects, real client work, and 100% placement assistance. Classroom + Online batches available.</p>
						
						<div class="hero-highlights">
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>100% Job Guarantee</b>
									<span>Written placement assurance</span>
								</div>
							</div>
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>AI-SEO &amp; GEO Module</b>
									<span>Rank on ChatGPT, Gemini, Perplexity</span>
								</div>
							</div>
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>NSDC &amp; Google Partner</b>
									<span>Govt-recognised SEO training</span>
								</div>
							</div>
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>Premium SEO Tools Free</b>
									<span>SEMrush, Ahrefs, Moz, Screaming Frog</span>
								</div>
							</div>
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>5 Live Client Projects</b>
									<span>Real websites, real rankings</span>
								</div>
							</div>
							<div class="hl-item">
							<div class="hl-check">✓</div>
								<div>
									<b>Monthly Mock Interviews</b>
									<span>SEO interview practice</span>
								</div>
							</div>
						</div>

						<div class="trust-row">
							<div><b>4.7★</b>Student Rating</div>
							<div><b>8,000+</b>Students Enrolled</div>
							<div><b>70,000+</b>Hiring Partners</div>
							<div><b>30+</b>Placement Offices</div>
							<div><b>27 Years</b>of Excellence</div>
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
	</div>


	<section class="section-city-alumni">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="section-border">
					<div class="row">
						<div class="col-lg-12">
							<h2>Our Alumni Work At · Hiring Partners</h2>
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-12">
							<h2 class="mt-4">Authorized Certification Partners</h2>
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
						<div class="col-lg-2 my-2">
							<img src="https://placehold.co/200x50" alt="" class="img-fluid">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="why-student-wrapper"> 
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="section-border">
					<div class="row">
						<div class="col-lg-12">
							<h2>Why 8,000+ students chose <span>IDCM</span> for SEO training</h2>
							<p>Not just theory. Not just slides. You learn SEO the way agencies actually do it — on live client websites, with industry mentors, and updated for 2026's AI-driven search landscape.</p>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>100% Practical, Zero Theory-Heavy</h3>
								<p>Work on 5+ live client websites during the course. Apply SEO on real businesses, track real rankings, see real revenue impact.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-location-curriculum">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="section-border">
					<div class="row">
						<div class="col-lg-12">
							<h2>The Complete SEO Curriculum <span>— 12 Modules · 80+ Hours</span></h2>
							<p>Designed by industry practitioners. Updated quarterly. Covers fundamentals to advanced GEO.</p>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>01</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>02</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>03</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>04</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>05</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>06</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>07</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>08</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>09</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>10</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>11</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-6 my-2 px-2">
							<div class="location-curriculum-bar">
								<div class="d-flex">
									<div class="flex-shrink-0">
										<h3>12</h3>
									</div>
									<div class="flex-grow-1 ms-3">
										<h4>SEO Fundamentals & Search Engine Mechanics</h4>
										<p>This is some content from a media component. You can replace this with any content and adjust it as needed.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-location-tools">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="section-border">
					<div class="row">
						<div class="col-lg-12">
							<h2>20+ Premium SEO Tools <span>— hands-on access included</span></h2>
							<p>Combined market value: ₹80,000+/year. Yours to use throughout the course.</p>
						</div>
						<ul class="tools-bar">
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
							<li><img src="https://placehold.co/100x100" alt="" class="img-fluid"></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="why-student-wrapper"> 
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="section-border">
					<div class="row">
						<div class="col-lg-12">
							<h2>Is this SEO course right for you?</h2>
							<p>Not just theory. Not just slides. You learn SEO the way agencies actually do it — on live client websites, with industry mentors, and updated for 2026's AI-driven search landscape.</p>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>College Students</h3>
								<p>BBA, BCom, BA, MBA students looking to build a high-paying digital career before graduation. Add SEO to your resume.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>Working Professionals</h3>
								<p>IT, sales, marketing professionals seeking a career switch into digital marketing. Weekend & evening batches available.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>Business Owners</h3>
								<p>Local shop owners, restaurants, clinics in Kolkata wanting to rank on Google and attract more local customers.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>Freelancers</h3>
								<p>Web designers, content writers, social media freelancers who want to add SEO services and increase per-client revenue.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>Entrepreneurs / Startups</h3>
								<p>Founders who want to grow their startup organically without burning cash on paid ads. Master SEO, save lakhs.</p>
							</div>
						</div>
						<div class="col-lg-4 px-2 my-2">
							<div class="why-student-bar">
								<div class="icon-bar">
									<img src="https://placehold.co/30x30" alt="" class="img-fluid">
								</div>
								<h3>Homemakers / Career Restarters</h3>
								<p>Women returning to work after a break. Work-from-home friendly skill with strong freelance & remote job potential.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	


	<section class="career-outcome-section">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="row align-items-center g-5 mt-2">
					<!-- Content -->
					<div class="col-lg-6">
						<h2 class="career-title">
							After this SEO course, you can earn
							<span>₹4–18 LPA</span>
						</h2>
						<p class="career-desc">
							India's digital marketing industry is projected to hit ₹540 crore by 2027.
							SEO specialists are among the top-3 most in-demand digital roles.
							Here's what IDCM alumni are earning:
						</p>
						<ul class="career-list">
							<li>
								SEO Executive (Fresher)
								<strong>₹3.5 – 5 LPA</strong>
							</li>
							<li>
								SEO Analyst (1–2 yrs)
								<strong>₹5 – 7.5 LPA</strong>
							</li>
							<li>
								SEO Specialist (3–5 yrs)
								<strong>₹8 – 12 LPA</strong>
							</li>
							<li>
								SEO Manager (5+ yrs)
								<strong>₹12 – 18 LPA</strong>
							</li>
							<li>
								Freelance SEO Consultant
								<strong>₹50K – 2L/month</strong>
							</li>
							<li>
								SEO Agency Owner
								<strong>Uncapped</strong>
							</li>
						</ul>
					</div>
					<!-- Image Area -->
					<div class="col-lg-6">
						<img src="https://placehold.co/600x800" alt="" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-journey-wrapper">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Career Outcomes & Salary Data
				</span>
				<div class="row">
					<div class="col-lg-12">
						<h2>Your 5-step <span>SEO journey</span> with IDCM</h2>
					</div>

					<ul class="journey-bar">
						<li class="journey-box">
							<div class="step-num">1</div>
							<h4>Free Demo</h4>
							<p>Attend a 60-min demo class — no obligation, no payment.</p>
						</li>
						<li class="journey-box">
							<div class="step-num">2</div>
							<h4>Enroll & Onboard</h4>
							<p>Attend a 60-min demo class — no obligation, no payment.</p>
						</li>
						<li class="journey-box">
							<div class="step-num">3</div>
							<h4>Learn & Build</h4>
							<p>Attend a 60-min demo class — no obligation, no payment.</p>
						</li>
						<li class="journey-box">
							<div class="step-num">4</div>
							<h4>Get Certified</h4>
							<p>Attend a 60-min demo class — no obligation, no payment.</p>
						</li>
						<li class="journey-box">
							<div class="step-num">5</div>
							<h4>Get Placed</h4>
							<p>Attend a 60-min demo class — no obligation, no payment.</p>
						</li>
					</ul>

				</div>
				
			</div>
		</div>
	</section>


	<section class="section-location-page-testimonial">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Student Testimonials & Success Stories
				</span>
				<div class="row">
					<div class="col-lg-12">
						<h2>What our students say</h2>
  						<p>Honest reviews from real students. Verified on Google, Justdial, and UrbanPro.</p>
					</div>
					<div class="col-lg-4">
						<div class="testimonial">
							<div class="stars">★★★★★</div>
							<p>"I joined IDCM right after my B.Com. Within 3 months of the SEO course, I got placed at a digital agency in Salt Lake at ₹4.2 LPA. The placement team is genuinely supportive."</p>
							<div class="testimonial-meta">
								<div class="avatar-ph">
									<img src="https://placehold.co/60x60" alt="" class="img-fluid rounded-circle">
								</div>
								<div>
									<b>Priya Saha</b><span>SEO Executive · Webskitters · 2025 batch</span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="testimonial">
							<div class="stars">★★★★★</div>
							<p>"I joined IDCM right after my B.Com. Within 3 months of the SEO course, I got placed at a digital agency in Salt Lake at ₹4.2 LPA. The placement team is genuinely supportive."</p>
							<div class="testimonial-meta">
								<div class="avatar-ph">
									<img src="https://placehold.co/60x60" alt="" class="img-fluid rounded-circle">
								</div>
								<div>
									<b>Priya Saha</b><span>SEO Executive · Webskitters · 2025 batch</span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="testimonial">
							<div class="stars">★★★★★</div>
							<p>"I joined IDCM right after my B.Com. Within 3 months of the SEO course, I got placed at a digital agency in Salt Lake at ₹4.2 LPA. The placement team is genuinely supportive."</p>
							<div class="testimonial-meta">
								<div class="avatar-ph">
									<img src="https://placehold.co/60x60" alt="" class="img-fluid rounded-circle">
								</div>
								<div>
									<b>Priya Saha</b><span>SEO Executive · Webskitters · 2025 batch</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-comparison-wrapper">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Student Testimonials & Success Stories
				</span>
				<div class="row">
					<div class="col-lg-12">
						<h2>Why we're different from <em>other SEO institutes in Kolkata</em></h2>
						<div class="comparison-table-wrap">
							<table class="compare">
								<thead>
									<tr>
										<th>Feature</th>
										<th>IDCM</th>
										<th>Average Institute</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td data-label="Feature">Live Client Projects</td>
										<td data-label="IDCM" class="check">✓ 5+ Projects</td>
										<td data-label="Average Institute" class="cross">✗ Dummy Projects Only</td>
									</tr>
									<tr>
										<td data-label="Feature">AI / GEO Module (2026)</td>
										<td data-label="IDCM" class="check">✓ Included</td>
										<td data-label="Average Institute" class="cross">✗ Not Taught</td>
									</tr>
									<tr>
										<td data-label="Feature">Premium Tools Access (₹80K Value)</td>
										<td data-label="IDCM" class="check">✓ Free</td>
										<td data-label="Average Institute" class="cross">✗ Demo Only</td>
									</tr>
									<tr>
										<td data-label="Feature">Placement Assistance</td>
										<td data-label="IDCM" class="check">✓ 70,000+ Partners</td>
										<td data-label="Average Institute" class="cross">✗ Limited</td>
									</tr>
									<tr>
										<td data-label="Feature">Industry Trainers (8+ Yrs Exp)</td>
										<td data-label="IDCM" class="check">✓ Yes</td>
										<td data-label="Average Institute" class="cross">✗ Freshers / Lecturers</td>
									</tr>
									<tr>
										<td data-label="Feature">Government Recognition</td>
										<td data-label="IDCM" class="check">✓ NSDC, Google Partner, MSME</td>
										<td data-label="Average Institute" class="cross">✗ None</td>
									</tr>
									<tr>
										<td data-label="Feature">EMI / Easy Payment</td>
										<td data-label="IDCM" class="check">✓ 0% EMI</td>
										<td data-label="Average Institute" class="cross">✗ Lump-sum Only</td>
									</tr>
									<tr>
										<td data-label="Feature">Money-back Guarantee</td>
										<td data-label="IDCM" class="check">✓ 7 Days</td>
										<td data-label="Average Institute" class="cross">✗ No Refund</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="section-kolkata-geographic">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Student Testimonials & Success Stories
				</span>
				<div class="row">
					<div class="col-lg-6">
						<h2>SEO classes near you in <span>Kolkata</span></h2>
						<p>Our flagship campus is in Salt Lake Sector V, with batches accessible from every corner of Kolkata, Howrah, and surrounding areas. Online live batches available pan-India and internationally.</p>

						<ul class="address-bar">
							<li><span>Address:</span><a href="">[Salt Lake Sector V, Kolkata – 700091]</a></li>
							<li></span>Phone:</span> <a href="">+91-XXXXX-XXXXX</a></li>
						</ul>
						<h3>Students join from these Kolkata areas:</h3>

						<div class="area-pills">
							<span class="pill">Salt Lake</span><span class="pill">Park Street</span><span class="pill">Howrah</span>
							<span class="pill">Garia</span><span class="pill">Tollygunge</span><span class="pill">Behala</span>
							<span class="pill">Dum Dum</span><span class="pill">Barrackpore</span><span class="pill">New Town</span>
							<span class="pill">Rajarhat</span><span class="pill">Ballygunge</span><span class="pill">Gariahat</span>
							<span class="pill">Jadavpur</span><span class="pill">Esplanade</span><span class="pill">Sealdah</span>
						</div>

					</div>
					<div class="col-lg-6">
						<img src="https://placehold.co/600x500" alt="" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-conversion-cta-wrapper">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Student Testimonials & Success Stories
				</span>
				<div class="row">
					<div class="col-lg-12">
						<div class="section-conversion">
							<div class="row align-items-center">
								<div class="col-lg-8">
									<h3>Next batch starts in <em>7 days</em> — only 8 seats left.</h3>
									<p>Lock in early-bird pricing + free certification voucher worth ₹4,999.</p>
								</div>
								<div class="col-lg-4 text-end">
									<a href="" class="location-page-btn">Reserve My Seat →</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>



	<section class="section-faq-style-2 py-5">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Student Testimonials & Success Stories
				</span>
				<div class="row">
					<div class="col-lg-12">			
						<div class="section-title mb-5">
							<h2>Frequently Asked Questions</h2>
							<p>Everything you need to know about the SEO Course in Kolkata.</p>
						</div>




						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
							<li class="nav-item" role="presentation">
								<button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Certification</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Placement</button>
							</li>
							<li class="nav-item" role="presentation">
								<button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Mode of Delivery</button>
							</li>
						</ul>
							<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
								<div class="accordion" id="faqAccordion">
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingOne">
											<button class="accordion-button" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseOne"
												aria-expanded="true">
												What is the fee for SEO course in Kolkata at IDCM?
											</button>
										</h2>
										<div id="faqCollapseOne"
											class="accordion-collapse collapse show"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course fee at IDCM Kolkata is affordable and varies by module —
												Basic, Advanced, or Combo with Digital Marketing. EMI options available
												with 0% interest. Request a callback to get the current fee structure
												and ongoing discounts.
											</div>
										</div>
									</div>
									<!-- FAQ 2 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingTwo">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseTwo">
												How long is the SEO course duration?
											</button>
										</h2>
										<div id="faqCollapseTwo"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course duration typically ranges from 3 to 6 months depending
												on the selected training module and learning schedule.
											</div>
										</div>
									</div>
									<!-- FAQ 3 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingThree">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseThree">
												Do you provide 100% placement assistance after the course?
											</button>
										</h2>
										<div id="faqCollapseThree"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. IDCM provides dedicated placement assistance, interview preparation,
												resume support, and access to hiring partner networks.
											</div>
										</div>
									</div>
									<!-- FAQ 4 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFour">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFour">
												Is prior coding or marketing experience required?
											</button>
										</h2>
										<div id="faqCollapseFour"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												No prior coding or marketing experience is required. The course starts
												from fundamentals and progresses to advanced SEO concepts.
											</div>
										</div>
									</div>

									<!-- FAQ 5 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFive">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFive">
												Will I learn AI-based SEO and Generative Engine Optimization?
											</button>
										</h2>
										<div id="faqCollapseFive"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. The curriculum includes AI-powered SEO workflows, ChatGPT usage,
												GEO, AI search optimization, and future-ready search strategies.
											</div>
										</div>
									</div>
									<!-- FAQ 6 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSix">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSix">
												What certifications will I receive after the course?
											</button>
										</h2>
										<div id="faqCollapseSix"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Students receive industry-recognized certification from IDCM along with
												guidance for Google certification exams.
											</div>
										</div>
									</div>
									<!-- FAQ 7 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSeven">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSeven">
												Are online live classes available, or only classroom?
											</button>
										</h2>
										<div id="faqCollapseSeven"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												Both options are available. Students can choose classroom training or
												instructor-led live online classes.
											</div>
										</div>
									</div>
									<!-- FAQ 8 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingEight">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseEight">
												What if I miss a class?
											</button>
										</h2>
										<div id="faqCollapseEight"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Backup sessions and trainer support are available so students can
												continue learning without missing important topics.
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
								<div class="accordion" id="faqAccordion">
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingOne">
											<button class="accordion-button" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseOne"
												aria-expanded="true">
												What is the fee for SEO course in Kolkata at IDCM?
											</button>
										</h2>
										<div id="faqCollapseOne"
											class="accordion-collapse collapse show"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course fee at IDCM Kolkata is affordable and varies by module —
												Basic, Advanced, or Combo with Digital Marketing. EMI options available
												with 0% interest. Request a callback to get the current fee structure
												and ongoing discounts.
											</div>
										</div>
									</div>
									<!-- FAQ 2 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingTwo">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseTwo">
												How long is the SEO course duration?
											</button>
										</h2>
										<div id="faqCollapseTwo"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course duration typically ranges from 3 to 6 months depending
												on the selected training module and learning schedule.
											</div>
										</div>
									</div>
									<!-- FAQ 3 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingThree">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseThree">
												Do you provide 100% placement assistance after the course?
											</button>
										</h2>
										<div id="faqCollapseThree"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. IDCM provides dedicated placement assistance, interview preparation,
												resume support, and access to hiring partner networks.
											</div>
										</div>
									</div>
									<!-- FAQ 4 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFour">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFour">
												Is prior coding or marketing experience required?
											</button>
										</h2>
										<div id="faqCollapseFour"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												No prior coding or marketing experience is required. The course starts
												from fundamentals and progresses to advanced SEO concepts.
											</div>
										</div>
									</div>

									<!-- FAQ 5 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFive">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFive">
												Will I learn AI-based SEO and Generative Engine Optimization?
											</button>
										</h2>
										<div id="faqCollapseFive"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. The curriculum includes AI-powered SEO workflows, ChatGPT usage,
												GEO, AI search optimization, and future-ready search strategies.
											</div>
										</div>
									</div>
									<!-- FAQ 6 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSix">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSix">
												What certifications will I receive after the course?
											</button>
										</h2>
										<div id="faqCollapseSix"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Students receive industry-recognized certification from IDCM along with
												guidance for Google certification exams.
											</div>
										</div>
									</div>
									<!-- FAQ 7 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSeven">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSeven">
												Are online live classes available, or only classroom?
											</button>
										</h2>
										<div id="faqCollapseSeven"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												Both options are available. Students can choose classroom training or
												instructor-led live online classes.
											</div>
										</div>
									</div>
									<!-- FAQ 8 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingEight">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseEight">
												What if I miss a class?
											</button>
										</h2>
										<div id="faqCollapseEight"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Backup sessions and trainer support are available so students can
												continue learning without missing important topics.
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
								<div class="accordion" id="faqAccordion">
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingOne">
											<button class="accordion-button" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseOne"
												aria-expanded="true">
												What is the fee for SEO course in Kolkata at IDCM?
											</button>
										</h2>
										<div id="faqCollapseOne"
											class="accordion-collapse collapse show"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course fee at IDCM Kolkata is affordable and varies by module —
												Basic, Advanced, or Combo with Digital Marketing. EMI options available
												with 0% interest. Request a callback to get the current fee structure
												and ongoing discounts.
											</div>
										</div>
									</div>
									<!-- FAQ 2 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingTwo">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseTwo">
												How long is the SEO course duration?
											</button>
										</h2>
										<div id="faqCollapseTwo"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												The SEO course duration typically ranges from 3 to 6 months depending
												on the selected training module and learning schedule.
											</div>
										</div>
									</div>
									<!-- FAQ 3 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingThree">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseThree">
												Do you provide 100% placement assistance after the course?
											</button>
										</h2>
										<div id="faqCollapseThree"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. IDCM provides dedicated placement assistance, interview preparation,
												resume support, and access to hiring partner networks.
											</div>
										</div>
									</div>
									<!-- FAQ 4 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFour">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFour">
												Is prior coding or marketing experience required?
											</button>
										</h2>
										<div id="faqCollapseFour"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												No prior coding or marketing experience is required. The course starts
												from fundamentals and progresses to advanced SEO concepts.
											</div>
										</div>
									</div>

									<!-- FAQ 5 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingFive">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseFive">
												Will I learn AI-based SEO and Generative Engine Optimization?
											</button>
										</h2>
										<div id="faqCollapseFive"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Yes. The curriculum includes AI-powered SEO workflows, ChatGPT usage,
												GEO, AI search optimization, and future-ready search strategies.
											</div>
										</div>
									</div>
									<!-- FAQ 6 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSix">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSix">
												What certifications will I receive after the course?
											</button>
										</h2>
										<div id="faqCollapseSix"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Students receive industry-recognized certification from IDCM along with
												guidance for Google certification exams.
											</div>
										</div>
									</div>
									<!-- FAQ 7 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingSeven">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseSeven">
												Are online live classes available, or only classroom?
											</button>
										</h2>
										<div id="faqCollapseSeven"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">

											<div class="accordion-body">
												Both options are available. Students can choose classroom training or
												instructor-led live online classes.
											</div>
										</div>
									</div>
									<!-- FAQ 8 -->
									<div class="accordion-item">
										<h2 class="accordion-header" id="faqHeadingEight">
											<button class="accordion-button collapsed" type="button"
												data-bs-toggle="collapse"
												data-bs-target="#faqCollapseEight">
												What if I miss a class?
											</button>
										</h2>
										<div id="faqCollapseEight"
											class="accordion-collapse collapse"
											data-bs-parent="#faqAccordion">
											<div class="accordion-body">
												Backup sessions and trainer support are available so students can
												continue learning without missing important topics.
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- <div class="accordion" id="faqAccordion">
							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingOne">
									<button class="accordion-button" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseOne"
										aria-expanded="true">
										What is the fee for SEO course in Kolkata at IDCM?
									</button>
								</h2>
								<div id="faqCollapseOne"
									class="accordion-collapse collapse show"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										The SEO course fee at IDCM Kolkata is affordable and varies by module —
										Basic, Advanced, or Combo with Digital Marketing. EMI options available
										with 0% interest. Request a callback to get the current fee structure
										and ongoing discounts.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingTwo">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseTwo">
										How long is the SEO course duration?
									</button>
								</h2>

								<div id="faqCollapseTwo"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										The SEO course duration typically ranges from 3 to 6 months depending
										on the selected training module and learning schedule.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingThree">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseThree">
										Do you provide 100% placement assistance after the course?
									</button>
								</h2>

								<div id="faqCollapseThree"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										Yes. IDCM provides dedicated placement assistance, interview preparation,
										resume support, and access to hiring partner networks.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingFour">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseFour">
										Is prior coding or marketing experience required?
									</button>
								</h2>

								<div id="faqCollapseFour"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										No prior coding or marketing experience is required. The course starts
										from fundamentals and progresses to advanced SEO concepts.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingFive">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseFive">
										Will I learn AI-based SEO and Generative Engine Optimization?
									</button>
								</h2>

								<div id="faqCollapseFive"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										Yes. The curriculum includes AI-powered SEO workflows, ChatGPT usage,
										GEO, AI search optimization, and future-ready search strategies.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingSix">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseSix">
										What certifications will I receive after the course?
									</button>
								</h2>

								<div id="faqCollapseSix"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										Students receive industry-recognized certification from IDCM along with
										guidance for Google certification exams.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingSeven">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseSeven">
										Are online live classes available, or only classroom?
									</button>
								</h2>

								<div id="faqCollapseSeven"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										Both options are available. Students can choose classroom training or
										instructor-led live online classes.
									</div>

								</div>
							</div>

							
							<div class="accordion-item">
								<h2 class="accordion-header" id="faqHeadingEight">
									<button class="accordion-button collapsed" type="button"
										data-bs-toggle="collapse"
										data-bs-target="#faqCollapseEight">
										What if I miss a class?
									</button>
								</h2>

								<div id="faqCollapseEight"
									class="accordion-collapse collapse"
									data-bs-parent="#faqAccordion">

									<div class="accordion-body">
										Backup sessions and trainer support are available so students can
										continue learning without missing important topics.
									</div>

								</div>
							</div>

						</div> -->
					</div>
				</div>
		</div>
	</section>




	<section class="final-conversion-block">
		<div class="container">
			<div class="section-border">
				<span class="section-border-tag">
					Final Conversion Block
				</span>
				<div class="row">
					<div class="col-lg-12">
						<div class="career-bar">
							<h2>Ready to start your SEO career?<span>
							The next batch won't wait.</span></h2>
							<p>Speak to our career counsellor for a free 30-min strategy session. Personalized roadmap, fee structure, scholarships.</p>
							<a href="#" class="location-page-btn">📞 Talk to a Counsellor</a>
							<a href="#" class="location-page-btn-green">📞 Talk to a Counsellor</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>








@endsection
@section('script')
@endsection