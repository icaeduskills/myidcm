<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}</title>
    <meta name="description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{url()->current()}}"/>
    <meta name="author" content="MyIdcm">
    <meta property="og:locale" content="en_IN" />
	<meta name="p:domain_verify" content="2757c24fbba370f3d146a24c9c17d66a"/>
	<meta name="google-site-verification" content="37KdQ39QcywGtqdFHMds0Q9LCbypRJICjnGKONQbLqU" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="IDCM: Institute of Digital & Content Marketing">
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="Institute of Digital & Content Marketing" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}" />
    <meta property="og:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@IDCM_dmtraining" />
    <meta name="twitter:title" content="{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}" />
    <meta name="twitter:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
    <meta name="twitter:creator" content="@IDCM_dmtraining" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="2 minute" />
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">
    <!-- Fonts and Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Alex+Brush&family=Cormorant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/bootstrap/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/bootstrap-select/bootstrap-select.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/animate/animate.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/fontawesome/css/all.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/jquery-ui/jquery-ui.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/jarallax/jarallax.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/nouislider/nouislider.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/nouislider/nouislider.pips.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/tiny-slider/tiny-slider.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/eduhive-icons/style.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css')}}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css')}}" />
    <!-- <link  rel="stylesheet" href="{{ url('assets/frontend/css/ad-style.css') }}"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
    <link  rel="stylesheet" href="{{ url('assets/frontend/digital-nomad/css/ad-style.css') }}">
    <link  rel="stylesheet" href="{{ url('assets/frontend/css/eduhive.css') }}">
    @yield('style')    
    <script>
        let popUp = 1
	</script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TR496XN');</script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://web.archive.org/web/20250514003503if_/https://www.googletagmanager.com/ns.html?id=GTM-TR496XN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->  
     
    <div class="page-wrapper">
<!-- Start of Header section
	============================================= -->
	<div class="home-main-header bg-white">
		<div class="topbar">
			<div class="container-fluid">
				<div class="topbar__inner">
					<ul class="list-unstyled topbar__info">
						<li>
							<span class="topbar__info__icon topbar__info__icon--email">
								<i class="icon-email"></i>
							</span>
							<a href="mailto:info@myidcm.com">info@myidcm.com</a>
						</li>
						<li>
							<span class="topbar__info__icon">
								<i class="icon-telephone"></i>
							</span>
							<a href="tel:8100704878">+91 8100704878</a>
						</li>
						
					</ul><!-- /.list-unstyled topbar__info -->
					<div class="topbar__social social-links">
						<a href="https://www.facebook.com/Instituteofdigitalandcontentmarketing/">
							<i class="fab fa-facebook-f" aria-hidden="true"></i>
							<span class="sr-only">Facebook</span>
						</a>
						<a href="https://twitter.com/IDCM_dmtraining">
							<i class="icon-twitter" aria-hidden="true"></i>
							<span class="sr-only">Twitter</span>
						</a>
						<a href="https://www.linkedin.com/company/idcm-institute-of-digital-content-marketing/">
							<i class="fab fa-linkedin-in" aria-hidden="true"></i>
							<span class="sr-only">Linkedin</span>
						</a>
						<a href="https://www.youtube.com/channel/UCCrUO2AR1hNsT8uimO3q6Rg/videos?view=0&amp;sort=p&amp;flow=grid">
							<i class="fab fa-youtube" aria-hidden="true"></i>
							<span class="sr-only">Youtube</span>
						</a>
					</div><!-- /.topbar__social social-links -->
				</div><!-- /.topbar__inner -->
			</div><!-- /.container-fluid -->
		</div><!-- /.topbar -->
		<header class="main-header main-header--two sticky-header sticky-header--normal">
			<div class="container-fluid">
				<div class="main-header__inner">
					<div class="main-header__left">
						<div class="main-header__logo logo-retina">
							<a href="https://www.myidcm.com">
								<img src="https://www.myidcm.com/assets/logo/logo.gif" alt="eduhive HTML" width="209">
							</a>
						</div><!-- /.main-header__logo -->
					</div>
					
					<!-- <div class="main-header__right">
						<div class="mobile-nav__btn mobile-nav__toggler">
							<span></span>
							<span></span>
							<span></span>
						</div>
					</div> -->
				</div>
			</div><!-- /.container-fluid -->
		</header><!-- /.main-header -->
	</div><!-- /.home-main-header -->
<!-- Start of Header section
	============================================= -->  
    
    

    <div class="main-banner" style="background-image: url(/assets/frontend/digital-nomad/images/landing-banner.jpg);">
        <div class="wave"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Build A Career <span>Without Borders</span></h1>
                    <p>Learn digital marketing skills that help you earn, grow and work from anywhere.</p>
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                        <span class="text-white">Book Free Career Counseling</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
                <div class="col-lg-6"></div>
            </div>
        </div>
    </div>

    <!-- <section class="borders-banner">
        <img src="/assets/frontend/digital-nomad/images/banner-right.webp" alt="" class="borders-banner-right-img">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-6">
                    <h1>Build A Career <span>Without Borders</span></h1>
                    <p>Learn digital marketing skills that help you earn, grow and work from anywhere.</p>
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                        <span>Enroll Now</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
                <div class="col-lg-6"></div>
            </div>
        </div>
    </section> -->


      <section class="section-imagine-wrapper">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-12 text-center">
                  <h2>Imagine Your Work Life Like This</h2>


                    <!-- Owl Slider -->
                    <div class="owl-carousel imagine-slider">

                        <div class="item">
                            <div class="card imagine-card">
                                <img src="/assets/frontend/digital-nomad/images/work-from-places.webp">
                            </div>
                        </div>

                        <div class="item">
                            <div class="card imagine-card">
                                <img src="/assets/frontend/digital-nomad/images/imagine-2.webp">
                            </div>
                        </div>

                        <div class="item">
                            <div class="card imagine-card">
                                <img src="/assets/frontend/digital-nomad/images/imagine-3.webp">
                            </div>
                        </div>

                        <div class="item">
                            <div class="card imagine-card">
                                <img src="/assets/frontend/digital-nomad/images/imagine-4.webp">
                            </div>
                        </div>

                        <div class="item">
                            <div class="card imagine-card">
                                <img src="/assets/frontend/digital-nomad/images/imagine-5.webp">
                            </div>
                        </div>
                    </div>

               </div>
               
               <div class="col-lg-12 text-center">
                  <h3 class="mt-5">Sounds Like a Dream, Right?</h3>
                  <h4 class="mb-4">Just search <span>‘Digital Nomad Jobs’</span> on Google.</h4>
                  <h5 class="mb-5">You’ll find thousands of people already working this way.</h5>
                  <img src="/assets/frontend/digital-nomad/images/digital-nomad-jobs.webp" alt="" class="img-fluid find-img">
                  <p class="mt-4 text-white">But here’s the truth These opportunities don’t come easy.</p>
                  <p class="text-white">They need <span class="fw-bold text-black">real skills</span>, a <span class="fw-bold text-black">result-oriented mindset</span>, a <span class="fw-bold text-black">laptop</span> and a <span class="fw-bold text-black">stable internet connection</span>.</p>
               </div>
            </div>
         </div>
      </section>


      <section class="freedom-wrapper">
         <div class="container">

            <!-- <div class="row g-4 pb-5 justify-content-center">
               <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                  <a href="#" class="card-link" data-index="0">
                  <div class="card story-card">
                     <img src="https://placehold.co/400x600" class="card-img-top">
                     <div class="card-body">
                        <h5>No Specific Stream Required</h5>
                        <div class="story-date">No commerce or technical background needed to get started.</div>
                     </div>
                  </div>
                  </a>
               </div>

               <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                  <a href="#" class="card-link" data-index="1">
                  <div class="card story-card">
                     <img src="https://placehold.co/400x600" class="card-img-top">
                     <div class="card-body">
                        <h5>Easy To Learn & Start</h5>
                        <div class="story-date">Basic education and communication skills are enough to begin.</div>
                     </div>
                  </div>
                  </a>
               </div>

               <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                  <a href="#" class="card-link" data-index="2">
                  <div class="card story-card">
                     <img src="https://placehold.co/400x600" class="card-img-top">
                     <div class="card-body">
                        <h5>High Demand Skill</h5>
                        <div class="story-date">Every business today needs digital marketing to grow online.</div>
                     </div>
                  </div>
                  </a>
               </div>

               <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                  <a href="#" class="card-link" data-index="3">
                  <div class="card story-card">
                     <img src="https://placehold.co/400x600" class="card-img-top">
                     <div class="card-body">
                        <h5>Job + Freelance Options</h5>
                        <div class="story-date">Work full-time or take freelance projects — your choice.</div>
                     </div>
                  </div>
                  </a>
               </div>

               <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
                  <a href="#" class="card-link" data-index="3">
                  <div class="card story-card">
                     <img src="https://placehold.co/400x600" class="card-img-top">
                     <div class="card-body">
                        <h5>Work From Anywhere</h5>
                        <div class="story-date">All you need is a laptop and a stable internet connection.</div>
                     </div>
                  </div>
                  </a>
               </div>
            </div> -->

            <div class="training-process-bar mt-5">
               <div class="row">
                  <div class="col-lg-12 text-center">
                     <h2>So the real question is — which skill can actually give you this freedom?</h2>
                     <h3 class="mb-3">Among all career options, <span class="fw-bold">Digital Marketing</span> stands out for one reason, flexibility.</h3>
                  </div>
               </div>
               <div class="row justify-content-center mt-5">
                  <div class="col-lg-4">
                     <div class="process-box">
                        <h4>No Specific Stream Required</h4>
                        <div class="line"></div>
                        <p>No specific stream or technical background needed to get started.</p>
                     </div>                     
                  </div>
                  <div class="col-lg-4">
                    <div class="process-box">
                        <h4>Easy To Learn & Start</h4>
                        <div class="line"></div>
                        <p>Basic education and communication skills are enough to begin.</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="process-box">
                        <h4>High Demand Skill</h4>
                        <div class="line"></div>
                        <p>Every business today needs digital marketing to grow online.</p>
                     </div>                     
                  </div>
                  <div class="col-lg-4">
                     <div class="process-box">
                        <h4>Job + Freelance Options</h4>
                        <div class="line"></div>
                        <p>Work full-time or take freelance projects — your choice.</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="process-box">
                        <h4>Work From Anywhere</h4>
                        <div class="line"></div>
                        <p>All you need is a laptop and a stable internet connection.</p>
                     </div>
                  </div>
               </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9 text-center mb-5">
                    <h3 class="mb-3">So what exactly do you need to learn to build this kind of career?</h3>
                    <h2>Skills That Help You Earn From Anywhere</h2>
                    <h3 class="mb-3">These aren’t just topics these are real-world skills used to run businesses online.</h3>
                </div>
            </div>

            <div class="row pb-5">
                <!-- Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/performance-marketing.webp">
                        <div class="card-body p-3">
                            <h5>Performance Marketing (Ads)</h5>
                            <div class="story-date">
                                Run ads on platforms like Google & Meta to generate leads and sales.
                                This is where businesses spend money.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/social-media-marketing.webp">
                        <div class="card-body p-3">
                            <h5>Social Media Marketing</h5>
                            <div class="story-date">
                                Manage and grow brands on Instagram, Facebook & more.
                                Turn content into engagement, followers and business growth.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/search-engine-optimization.webp">
                        <div class="card-body p-3">
                            <h5>Search Engine Optimization (SEO)</h5>
                            <div class="story-date">
                                Help websites rank on Google and get organic traffic.
                                A long-term skill that brings consistent income opportunities.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/content-marketing.webp">
                        <div class="card-body p-3">
                            <h5>Content Marketing</h5>
                            <div class="story-date">
                                Create content that attracts, engages and converts audiences.
                                From posts to blogs — content drives everything online.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/ai-tools-for-marketing.webp">
                        <div class="card-body p-3">
                            <h5>AI Tools for Marketing</h5>
                            <div class="story-date">
                                Use AI tools to create content, ads and strategies faster.
                                Work smarter, deliver faster, stay ahead.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="story-card">
                        <div class="trending-badge">🔥 Trending</div>
                        <img src="/assets/frontend/digital-nomad/images/performance-marketing.webp">
                        <div class="card-body p-3">
                            <h5>Analytics & Tracking</h5>
                            <div class="story-date">
                                Understand what’s working and improve results using data.
                                Because results matter more than effort.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9 text-center mb-5">
                    <h3 class="mb-3">These skills don’t just get you a job — they give you the ability to earn from anywhere.</h3>
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                        <span class="text-white">Talk to Our Expert</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>
         </div>
      </section>
      <section class="section-welcome-gift">
		<div class="container">
			<div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2>How You’ll Actually Learn</h2>
                    <p>You Won’t Just Learn. You’ll Actually Do. Because watching videos doesn’t build skills. Doing the work does.</p>
                </div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>1</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Hands-On Practical Training:</h5>
							<p>Work on 70+ tools, platforms and campaigns — not just theory.</p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>2</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Live Projects:</h5>
							<p>Work on specially built live projects and see how businesses work.</p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>3</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Guided Mentorship:</h5>
							<p>Learn with expert guidance at every step — no confusion, no guesswork.</p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>4</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-3">Paid Internship:</h5>
							<p>Get a real work exposure in real company & earn even before course completion.</p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-12 text-center mt-4">
					<h4 class="gift-Welcome-text">By the time you finish, you won’t just know digital marketing — you’ll know how to use it.</h4>
				</div>
			</div>
		</div>
	</section>



      <section class="section-recognized-credentials">
         <h6 class="section-text">RECOGNIZED</h6>
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-9 text-center">
                  <h2>Turn Your Skills Into <span>Recognized Credentials</span></h2>
                  <h3>Your skills matter. But having proof of those skills gives you an edge. Get certified from...</h3>
               </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-2">
                    <div class="certification">
                        <img src="/assets/frontend/digital-nomad/images/certified-1.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="certification">
                        <img src="/assets/frontend/digital-nomad/images/certified-2.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="certification">
                        <img src="/assets/frontend/digital-nomad/images/certified-3.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="certification">
                        <img src="/assets/frontend/digital-nomad/images/certified-4.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-2">
                  <div class="certification">
                      <img src="/assets/frontend/digital-nomad/images/certified-5.webp" alt="" class="img-fluid">
                  </div>
               </div>
                <div class="col-lg-2">
                  <div class="certification">
                      <img src="/assets/frontend/digital-nomad/images/certified-6.webp" alt="" class="img-fluid">
                  </div>
               </div>
            </div>
         </div>
      </section>


      <section class="section-opportunities">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-9 text-center">
                  <h2>We Don’t Just Teach. <br>We Help You Start.</h2>
                  <h3>Learning a skill is step one. Turning it into a career is what really matters.</h3>
               </div>
            </div>
            <div class="row row-cols-1 row-cols-md-4">
               <div class="col">
                  <div class="opportunitie-box">
                     <img src="/assets/frontend/digital-nomad/images/guarantee-certificate.webp" alt="" class="img-fluid">
                     <h4 class="text-white">100% <br>Job Guarantee</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box">
                     <img src="/assets/frontend/digital-nomad/images/resume.webp" alt="" class="img-fluid">
                     <h4 class="text-white">Resume building & portfolio guidance</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box">
                     <img src="/assets/frontend/digital-nomad/images/interview.webp" alt="" class="img-fluid">
                     <h4 class="text-white">Interview preparation sessions</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box">
                     <img src="/assets/frontend/digital-nomad/images/evolve.webp" alt="" class="img-fluid">
                     <h4 class="text-white">Personality development sessions</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 text-center">
                  <h3 class="mt-5">Now it’s your turn to take the first step...</h3>
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                        <span class="text-white">Book Free Career Counseling</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
               </div>
            </div>
         </div>
      </section>



      <section class="section-trainers">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 mb-5">
                  <h2>People Who Started Just Like You</h2>
               </div>
            </div>


            <div class="row">
                <div class="col-lg-12">
                    <div class="swiper trainers-slider">
                        <div class="swiper-wrapper">
                            <!-- 6 SLIDES -->
                            <div class="swiper-slide">
                                <div class="trainers-bar">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                                    <img src="https://www.myidcm.com/public/upload/2025-05-31/shruti-shaw.webp" alt="" class="img-fluid trainers-img">
                                    <p>Practical Training & Live Projects at IDCM helped me learn better and get a good job</p>
                                    <h4 class="trainers-name">Mr. Anish Gandhi</h4>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="trainers-bar">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                                    <img src="https://www.myidcm.com/public/upload/2025-05-31/gourav-thapa.webp" alt="" class="img-fluid trainers-img">
                                    <p>Experienced and Engaging Faculty at IDCM made learning digital marketing practical, enjoyable, and career-launching.</p>
                                    <h4 class="trainers-name">Gourav Thapa</h4>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="trainers-bar">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                                    <img src="https://www.myidcm.com/public/upload/2025-05-31/khushboo-jain.webp" alt="" class="img-fluid trainers-img">
                                    <p>IDCM's Placement Assistance and Career Support were instrumental in launching my successful digital marketing career.</p>
                                    <h4 class="trainers-name">Khushboo Jain</h4>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="trainers-bar">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                                    <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                                    <img src="https://www.myidcm.com/public/upload/2025-07-18/1-aroni-ghosh.webp" alt="" class="img-fluid trainers-img">
                                    <p>Practical sessions and real projects at IDCM helped me understand SEO better and build real-world skills that boosted my confidence.</p>
                                    <h4 class="trainers-name">Nabanita Roy</h4>
                                </div>
                            </div>

                        </div>

                        <!-- CONTROLS -->
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>

                </div>
                <div class="col-lg-12 text-center">
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                        <span class="text-white">Book Free Career Counseling</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>



            <!-- <div class="row">
               <div class="col-lg-6">
                  <div class="trainers-bar">
                     <img src="images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                     <img src="images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                     <img src="https://placehold.co/100x100" alt="" class="img-fluid trainers-img">
                     <p>Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                     <h4 class="trainers-name">Mr. Anish Gandhi</h4>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="trainers-bar">
                     <img src="images/trainers-bar-obj.png" alt="" class="trainers-bar-obj-top">
                     <img src="images/trainers-bar-obj-1.png" alt="" class="trainers-bar-obj-bottom">
                     <img src="https://placehold.co/100x100" alt="" class="img-fluid trainers-img">
                     <p>Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                     <h4 class="trainers-name">Mr. Anish Gandhi</h4>
                  </div>
               </div>
            </div> -->
         </div>
      </section>

      



      




<footer class="main-footer section-space-top">
    <div class="main-footer__bottom">
        <div class="container">
            <div class="main-footer__bottom__inner">
                <p class="main-footer__copyright">
                    &copy; Copyright <span class="dynamic-year"></span> by MYDICM
                </p>
            </div><!-- /.main-footer__inner -->
        </div><!-- /.container -->
    </div><!-- /.main-footer__bottom -->
    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-1.png') }}" alt="shape" class="main-footer__shape-one">
    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-2.png') }}" alt="shape" class="main-footer__shape-two">
    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-3.png') }}" alt="shape" class="main-footer__shape-three">
    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-4.png') }}" alt="shape" class="main-footer__shape-four">
    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-5.png') }}" alt="shape" class="main-footer__shape-five">
</footer><!-- /.main-footer section-space-top -->

</div><!-- /.page-wrapper -->
    <div id="lead-generate-popup" class="white-popup mfp-hide">
        @include('common.leadCaptureForm')
    </div>
</div><!-- /.page-wrapper -->

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?get_theme_setting('enable_otp'):$contentMain->enable_otp }}
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="{{ url('/assets/frontend/vendors/jquery/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jarallax/jarallax.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-appear/jquery.appear.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-circle-progress/jquery.circle-progress.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-validate/jquery.validate.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/nouislider/nouislider.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/wnumb/wNumb.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owlcarousel2-filter.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owlcarousel2-progressbar.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/wow/wow.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/imagesloaded/imagesloaded.min.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/isotope/isotope.js') }}"></script>
    <script src="{{ url('/assets/frontend/vendors/countdown/countdown.min.js') }}"></script>
    <script src="{{ url('assets/frontend/vendors/jquery-circleType/jquery.circleType.js')}}"></script>
    <script src="{{ url('/assets/frontend/vendors/jquery-lettering/jquery.lettering.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <!-- template js -->
    <script src="{{ url('/assets/frontend/digital-nomad/js/ads.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive-landing.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive.js')}}"></script>
</body>

</html>