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
    <link  rel="stylesheet" href="{{ url('assets/frontend/digital-marketing-course-v3/css/ad-style.css') }}">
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
	<div class="home-main-header">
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
							<a href="tel:8335011110">+91 8335011110</a>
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

<div class="main-banner" style="background-image: url(/assets/frontend/images/landing-banner-back.webp);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 text-center text-lg-start">
                <h2 class="mb-4 fs-1 fw-bold">Best AI Enabled Digital Marketing Courses In India</h2>
                <h6 class="text-black">Join the Top Digital Marketing Courses offering hands-on training in India.</h6>
                <h6 class="text-black fw-bold my-3">Online or Offline. Choose What Works for You.</h6>
                <h6 class="text-black">Learn from Industry Experts from brands like</h6>

                <div class="info-banner mt-4">
                    <div class="info-item">70+<br>Tools</div>
                    <div class="info-item">100% Placement<br>Support</div>
                    <div class="info-item">Govt.<br>Recognised<br>Certifications</div>
                </div>

                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-2">
                     <span>Enroll Nown</span>
                     <span class="eduhive-btn__icon">
                           <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                     </span>
                  </a>
                <!-- <a href="#" class="btn btn-landing mt-lg-5 mt-4">Download Placement Report</a> -->

            </div>
            <div class="col-xl-5 my-4 text-center">
                <div class="video-thumbnail">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/landing banner.webp" alt="Video" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>


<section class="section-certificates">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h6>Skyrocket Your Career with Our AI Enabled Digital Marketing Course</h6>
                    <h3 class="text-highlight fw-bold">Where Talent Meets Opportunities</span></h3>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-md-4">
                        <div class="number-box">
                            <h2>600K<span>+</span></h2>
                            <p>Trained & Placed</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4">
                        <div class="number-box">
                            <h2>30<span>+</span></h2>
                            <p>Placement Offices</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4">
                        <div class="number-box">
                            <h2>40<span>%</span></h2>
                            <p>Avg Salary Hike</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="container py-5">
                            <div class="owl-carousel owl-theme student-slider">
                                <!-- Slide 1 -->
                                <div class="card rounded-4">
                                <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Sthita Patnaik</h5>
                                        <p class="card-text mb-0">works at</p>
                                    </div>
                                    <div>
                                        <img src="https://placehold.co/100x20" alt="...">
                                    </div>
                                    </div>
                                </div>
                                </div>

                                <!-- Slide 2 -->
                                <div class="card rounded-4">
                                <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Rahul Verma</h5>
                                        <p class="card-text mb-0">works at</p>
                                    </div>
                                    <div>
                                        <img src="https://placehold.co/100x20" alt="...">
                                    </div>
                                    </div>
                                </div>
                                </div>

                                <!-- Slide 3 -->
                                <div class="card rounded-4">
                                    <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h5 class="card-title mb-0">Neha Gupta</h5>
                                            <p class="card-text mb-0">works at</p>
                                        </div>
                                        <div>
                                            <img src="https://placehold.co/100x20" alt="...">
                                        </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 4 -->
                                <div class="card rounded-4">
                                    <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h5 class="card-title mb-0">Neha Gupta</h5>
                                            <p class="card-text mb-0">works at</p>
                                        </div>
                                        <div>
                                            <img src="https://placehold.co/100x20" alt="...">
                                        </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justified-content-center">
            <div class="col-lg-8 text-center">
                <div class="text-center my-5">
                    <h6>Land Your Dream Job with Expert Guidance</h6>
                    <h3 class="text-black fw-bold mt-3 mb-4">Our Alumni work with <span class="text-primary">Brands Like</span></h3>    
                    <p>We ensure that our students are placed among the best companies in the industry to have a bright future in their career. So we offer grooming and best in class placement opportunities for our students.</p>                
                </div>
                <div class="row row-cols-2 row-cols-md-5 g-4">
                    <div class="slider-container">
                        <div class="slider-track" id="logo-track">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-1.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-2.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-3.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-4.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-5.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-6.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-8.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-9.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-10.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-11.webp" alt="logo">
                        </div>
                    </div>
                    <div class="slider-left">
                        <div class="slider-track-left" id="logo-track">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-12.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-13.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-14.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-15.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-16.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-17.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-19.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-20.webp" alt="logo">
                            
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-21.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/logo-22.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/tcs.webp" alt="logo">
                        </div>
                    </div>
                </div>
                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-5 text-center">
                     <span>Enroll Nown</span>
                     <span class="eduhive-btn__icon">
                           <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                     </span>
                  </a>
            </div>
        </div>
    </div>
</section>


<section class="my-5">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-11">
                <div class="text-center mb-5">
                    <h6>See what suits your learning style, schedule & career path</h6>
                    <h3 class="text-highlight fw-bold">Which Digital Marketing Course is <span>Right for You?</span></h3>
                </div>
                
                <div class="row mt-4">
                    <div class="col-xl-4 col-md-6">
                        <div class="my-4">
                            <div class="card rounded-4 overflow-hidden">
                                <img src="/assets/frontend/digital-marketing-course-v3/images/advanced-digital-marketing-course.gif" class="card-img-top" alt="...">
                                <div class="card-body bg-light">
                                    <div class="course-meta justify-content-between mb-2">
                                        <span class="course-category bold-font"><i class="fas fa-user"></i> 279.3k Students</span>
                                        <div class="course-rate ul-li">
                                            <ul>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <h4 class="strategy-title">22 Modules</h4>
                                        <h4 class="strategy-title">9 Months</h4>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="item">
                                            <h5 class="card-title mb-0 fs-6 fw-semibold">Advanced Diploma in Digital Marketing</h5>
                                            <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-4">
                                                <span>Enroll Nown</span>
                                                <span class="eduhive-btn__icon">
                                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="my-4">
                            <div class="card rounded-4 overflow-hidden">
                                <img src="/assets/frontend/digital-marketing-course-v3/images/diploma-in-digital-marketing.gif" class="card-img-top" alt="...">
                                <div class="card-body bg-light">
                                    <div class="course-meta d-flex justify-content-between mb-2">
                                        <span class="course-category bold-font"><i class="fas fa-user"></i> 279.3k Students</span>
                                        <div class="course-rate ul-li">
                                            <ul>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <h4 class="strategy-title">15 Modules</h4>
                                        <h4 class="strategy-title">6 Months</h4>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="item">
                                            <h5 class="card-title mb-0 fs-6 fw-semibold">Diploma in Digital Marketing</h5>
                                            <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-4">
                                                <span>Enroll Nown</span>
                                                <span class="eduhive-btn__icon">
                                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="my-4">
                            <div class="card rounded-4 overflow-hidden">
                                <img src="/assets/frontend/digital-marketing-course-v3/images/certification.gif" class="card-img-top" alt="...">
                                <div class="card-body bg-light">
                                    <div class="course-meta d-flex justify-content-between mb-2">
                                        <span class="course-category bold-font"><i class="fas fa-user"></i> 279.3k Students</span>
                                        <div class="course-rate ul-li">
                                            <ul>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                                <li><i class="fas fa-star text-warning"></i></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <h4 class="strategy-title">15 Modules</h4>
                                        <h4 class="strategy-title">6 Months</h4>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="item">
                                            <h5 class="card-title mb-0 fs-6 fw-semibold">Certificate in Digital Marketing</h5>
                                            <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-4">
                                                <span>Enroll Nown</span>
                                                <span class="eduhive-btn__icon">
                                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-outcomes">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-11">
                <div class="text-center mb-5">
                    <h6>See what suits your learning style, schedule & career path</h6>
                    <h3 class="text-highlight fw-bold">Which Digital Marketing Course is <span>Right for You?</span></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card-container">
                    <div class="card">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/swastika.webp" alt="Card 1">
                    </div>
                    <div class="card">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/ashish.webp" alt="Card 2">
                    </div>
                    <div class="card">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/amit.webp" alt="Card 3">
                    </div>
                    <div class="card">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/sumana.webp" alt="Card 4">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-5">
                        <span>Enroll Nown</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="section-digital-marketing">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-10">
                <div class="text-center">
                    <h6>From fundamentals to strategy - build a complete digital foundation</h6>
                    <h3 class="text-highlight fw-bold mt-3 mb-4">Everything You Need to Know in <span>Digital Marketing</span></h3>    
                    <p>Our expert industry professionals train students to excel in their career on AI & Digital Marketing. We offer industry oriented application based courses to our students to make them job ready.</p>                
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/al.webp" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3 text-white">Generative AI</h4>
                    <p class="text-white">Learn prompt engineering, high-impact campaigns & Personalized automation.</p>
                    <a href="#" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/megaphone.webp" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3 text-white">Creative <br> Marketing</h4>
                    <p class="text-white">Learn storytelling, content strategy & social media that actually gets shared.</p>
                    <a href="#" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/seo.webp" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3 text-white">SEO</h4>
                    <p class="text-white">Master SEO fundamentals, ranking algorithms, best practices & real-world business applications.</p>
                    <a href="#" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="/assets/frontend/digital-marketing-course-v3/images/ppc.webp" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3 text-white">PPC </h4>
                    <p class="text-white">Master PPC strategies, campaign setup, ad optimization, and practical business applications.</p>
                    <a href="#" class="info-link">More Info</a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-person">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 my-4">
                <h6>Talk to us in-person</h6>
                <h3 class="text-highlight fw-bold mt-3 mb-4">Get the  IDCM Campus <span>Experience</span></h3>
                <p class="text-black">Walk into your nearest  IDCM Campus for a free 1:1 session</p>
                <p class="text-black">Chat with an expert about your career in digital</p>
                <p class="text-black">Experience the campus vibe before you commit</p>
            </div>
            <div class="col-lg-7 my-4">
                <img src="/assets/frontend/digital-marketing-course-v3/images/idcm-campus.webp" alt="" class="img-fluid rounded-4">
            </div>
        </div>
    </div>
</section>

<section class="section-industry">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 my-4">
                <div class="sticky-top" data-sticky>
                    <h2 class="text-highlight mb-4">Why Digital Marketing is the most In-trend career option.</span></h2>
                    <p class="text-black">Because the global digital marketing market is already $410 billion and is projected to hit $1,190 billion by 2033 (CAGR ~11%)</p>
                    <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                        <span>Enroll Nown</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-lg-7 my-4">
                <div class="trend-bar border-bottom pb-5">
                    <div class="d-lg-flex mb-4">
                        <div class="flex-shrink-0">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/checklist.webp" alt="..." class="img-fluid">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Check current openings in Digital Marketing</h4>
                            <p class="text-black">As per naukri.com, currently there are 2 lakh+ job openings in Digital Marketing in India. <a href="javascript:void(0);" class="read-more" bis_skin_checked="1">Read more</a>
                            <span class="more-text" style="display: none;">
                                Here you can add more details, extra content, or hidden description.
                            </span>
                            </p>
                        </div>
                    </div>
                    <img src="/assets/frontend/digital-marketing-course-v3/images/job.png" alt="..." class="img-fluid">
                </div>
                <div class="trend-bar border-bottom py-5">
                    <div class="d-lg-flex mb-4">
                        <div class="flex-shrink-0">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/checklist.webp" alt="..." class="img-fluid">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Check Our Classrooms</h4>
                            <p class="text-black">You can visit our training centers to have a live insights about our classroom training.</p>
                        </div>
                    </div>
                    
                    <div class="img-container">
                        <div class="img-track" id="logo-track">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-1.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-2.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-3.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-4.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-5.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-6.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-7.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-8.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-9.webp" alt="logo">
                            <img src="/assets/frontend/digital-marketing-course-v3/images/slide-10.webp" alt="logo">
                        </div>
                    </div>    


                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-program-fees position-relative">
    <div class="container">
        <div class="industry-bar" style="background-image: url(/assets/frontend/images/learn-froem.webp);">
            <div class="row align-items-center justify-content-between justify-content-sm-center">
                <div class="col-xl-3 col-md-4">
                    <img src="/assets/frontend/images/learn-from2.webp" alt="" class="img-fluid left-img">
                </div>
                <div class="col-xl-5 col-md-4 text-center">
                    <h2 class="text-white mb-lg-0 mb-4">Become a Digital Marketing Expert</h2>
                </div>
                <div class="col-xl-4 col-md-4 d-flex justify-content-lg-end justify-content-sm-center">
                    <a href="#" class="btn btn-light rounded-pill px-4 py-3">Start your journey</a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-faq">
    <div class="container">
        <div class="row justify-content-center mb-lg-5">
            <div class="col-lg-12 text-center">
                <h2 class="text-highlight">Frequently Asked <span>Questions</span></h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="container faq-wrapper">
                    <div class="row">
                        <!-- Left Side Navigation -->
                        <div class="col-md-4 faq-left">
                            <div class="faq-nav">
                                <button class="active" data-tab="tab1">Digital Marketing Courses</button>
                            </div>
                        </div>

                        <!-- Right Side FAQ -->
                        <div class="col-md-8">
                            <div class="accordion aqua-accordion" id="aquaAccordion">
                                <!-- Item 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#itemOne">
                                            What is the mode of delivery of the program?
                                        </button>
                                    </h2>
                                    <div id="itemOne" class="accordion-collapse collapse show" data-bs-parent="#aquaAccordion">
                                        <div class="accordion-body">
                                            Our Program is completely Blended. That means it’s Online and classroom at the same time. Are you utterly confused? Well, it is quite simple. We let you choose between Online and classroom. Or if you want both, you got it!
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemTwo">
                                            What certificates will I receive for the Diploma Programs?
                                        </button>
                                    </h2>
                                    <div id="itemTwo" class="accordion-collapse collapse" data-bs-parent="#aquaAccordion">
                                        <div class="accordion-body">
                                           Our Digital Marketing Course has 21 Certifications.
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemThree">
                                            How do I get hands-on training during the Program?
                                        </button>
                                    </h2>
                                    <div id="itemThree" class="accordion-collapse collapse" data-bs-parent="#aquaAccordion">
                                        <div class="accordion-body">
                                            Live Sessions. classroom Sessions. Blended Sessions. Choose the one that you like! That is what you get. Hands-on Training is given in each of our sessions. As the tale of courses goes - any practical requires a theory first. Our pedagogy follows in the same footsteps. (There is a secret too, but that we can only tell in person) Once all theory classes are complete. Assignments are given out based on simulations. That, in summation, is your way of getting hands-on expertise!
                                        </div>
                                    </div>
                                </div>

                                <!-- Item 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemFour">
                                            Can I learn digital marketing in 1 year?
                                        </button>
                                    </h2>
                                    <div id="itemFour" class="accordion-collapse collapse" data-bs-parent="#aquaAccordion">
                                        <div class="accordion-body">
                                            Of course, you can. However, at IDCM, we do it in 9 Months with 6 Months of Paid Internship, 70 Tools and 100% Placement Assurance. Want to know more about how this course will work for you? Book a Demo Class Today.
                                        </div>
                                    </div>
                                </div>
                                <!-- Item 5 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemFive">
                                            What are the eligibility criteria for IDCM's Digital Marketing programs?
                                        </button>
                                    </h2>
                                    <div id="itemFive" class="accordion-collapse collapse" data-bs-parent="#aquaAccordion">
                                        <div class="accordion-body">
                                            Passed your 10+2? That's all we need from you for our Digital Marketing Courses. This advanced digital marketing course is set to arm you with advanced digital marketing skills. So, come on down and take a look at our digital marketing course syllabus.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-landig-about">
    <div class="container">
        <div class="industry-bar" style="background-image: url(/assets/frontend/images/learn-froem.webp);">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-3 col-md-4">
                    <img src="/assets/frontend/images/why-do.png" alt="" class="img-fluid left-img">
                </div>
                <div class="col-xl-6 col-md-4">
                    <h2 class="text-white text-start">Why Do Students Choose  IDCM?</h2>
                </div>
                <div class="col-xl-2 col-md-3 d-flex justify-content-lg-end ">
                    <a href="#" class="btn btn-light rounded-pill px-4 py-3">Find Out</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12" bis_skin_checked="1">
                <h2 class="about-heading mt-5 mt-lg-0">About IDCM</h2>
                <p class="text-black">IDCM (Institute of Digital &amp; Content Marketing) is a dedicated vertical of ICA Edu Skills, an organization established in 1999 by Dr. Narendra Kumar Shyamsukha. As one of India’s leading vocational training institutes, ICA’s mission has always been to make the youth employable through affordable and industry-relevant courses.</p>
                <p class="text-black">IDCM stands as a pioneer in AI-Enabled Digital Marketing education, offering practical, career-oriented training backed by a 100% placement guarantee. In partnership with the National Skill Development Corporation (NSDC), IDCM focuses on hands-on learning through real projects, simulation tools, and industry-driven modules to ensure students develop genuine, job-ready skills.</p>
                <p class="text-black">With a legacy of 600,000+ trained students and a network of 70,000+ registered employers, IDCM leverages ICA’s extensive placement ecosystem of 30+ offices across India. Students benefit from dedicated job fairs, internships, and assured placement support—making IDCM a trusted pathway to a successful career in digital marketing.</p>
            </div>
        </div>
    </div>
</div>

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
    <!-- template js -->
    <script src="{{ url('/assets/frontend/js/eduhive-landing.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive.js')}}"></script>
</body>

</html>