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
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/css/magnific-popup.css">
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/tiny-slider/tiny-slider.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/eduhive-icons/style.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css" />
    <link  rel="stylesheet" href="https://www.myidcm.com/assets/frontend/css/ad-eduhive.css">
    <link  rel="stylesheet" href="{{ url('assets/frontend/digital-marketing-institute-v4/css/ad-style.css') }}">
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
		<header class="main-header main-header--two sticky-header sticky-header--normal bg-white">
			<div class="container-fluid">
				<div class="main-header__inner">
					<div class="main-header__left">
						<div class="main-header__logo logo-retina">
							<a href="https://www.myidcm.com">
								<img src="https://www.myidcm.com/assets/logo/logo.gif" alt="eduhive HTML" width="209">
							</a>
						</div><!-- /.main-header__logo -->
					</div>
				</div>
			</div><!-- /.container-fluid -->
		</header><!-- /.main-header -->
	</div><!-- /.home-main-header -->
<!-- Start of Header section
	============================================= -->        

<div class="main-banner d-flex align-items-lg-center align-items-md-start" style="background-image: url(/assets/frontend/digital-marketing-institute-v4/images/banner-bg.jpg);">
    <div class="obj-banner-top"><img src="https://www.icajobguarantee.com/assets/frontend/theme-v5/images/obj-banner.svg" alt="Video" class="img-fluid"></div>
    <div class="obj-banner-bottom"><img src="https://www.icajobguarantee.com/assets/frontend/theme-v5/images/obj-banner.svg" alt="Video" class="img-fluid"></div>
    <div class="banner-right-bar"><img src="/assets/frontend/digital-marketing-institute-v4/images/banner-right-landing.webp" alt="Video" class="img-fluid"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 col-md-12">
                  <h2 class="mb-4 banner-heading">85% of freshers struggle to get their first job</h2>
                  <h6 class="text-white mb-3 mt-3">Don’t become part of that statistics. Become a Digital Marketer with IDCM.</h6>
               
                  <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                     <span>Enroll Now</span>
                     <span class="eduhive-btn__icon">
                           <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                     </span>
                  </a>
            </div>
        </div>
    </div>
</div>


<div class="section-first-job">
   <div class="ice-left-bar"><img src="/assets/frontend/digital-marketing-institute-v4/images/first-job.svg" alt="Video" class="img-fluid first-job-bar"></div>
   <div class="ice-left-bar"><img src="/assets/frontend/digital-marketing-institute-v4/images/first-job-md.svg" alt="Video" class="img-fluid first-job-md"></div>
   <div class="ice-left-bar"><img src="/assets/frontend/digital-marketing-institute-v4/images/first-job-sm.svg" alt="Video" class="img-fluid first-job-sm-bar"></div>
</div>



<div class="section-experience">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 mb-3 text-center">
                <h2>Get Paid While You<br><span>Gain Real Experience</span></h2>
                <h6>No unpaid internships. IDCM ensures you get <span class="fw-bold">hands on experience + a stipend</span> before your first job.</h6>
                <img src="/assets/frontend/digital-marketing-institute-v4/images/action.svg" alt="" class="img-fluid">

                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                  <span>Start Your Journey</span>
                  <span class="eduhive-btn__icon">
                        <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                  </span>
               </a>
            </div>
        </div>
    </div>
</div>





<div class="section-number">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <img src="/assets/frontend/digital-marketing-institute-v4/images/placement.svg" alt="" class="img-fluid number-images">
            </div>
        </div>
    </div>
</div>


<div class="section-outcomes2">
  <div class="container">
    <div class="row justified-content-center">
      <div class="col-lg-11">
        <div class="text-center mb-5">
          <!-- <h6 class="text-white h5">Video story</h6> -->
          <h3 class="text-white h1">Our Students</h3>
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
  </div>
</div>





<div class="section-courses">
    <div class="container">
        <div class="row box-center">
            <div class="col-lg-11">
                <div class="mb-5">
                    <h2 class="text-highlight fw-bold">Our Courses</h2>
                </div>

                <div class="row mt-4">
                    <!-- Card 1 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="/assets/frontend/digital-marketing-course-v3/images/advanced-digital-marketing-course.gif" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Advanced Diploma in Digital Marketing</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 9 Months</span>
                            <span><i class="fas fa-book"></i> 22 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('plus')" class="btn btn-landing w-100">View More</a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="/assets/frontend/digital-marketing-course-v3/images/advanced-digital-marketing-course.gif" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Diploma in Digital Marketing</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 15 Months</span>
                            <span><i class="fas fa-book"></i> 6 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('main')" class="btn btn-landing w-100 mt-4">View More</a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="/assets/frontend/digital-marketing-institute-v4/images/digital-marketing-certification.gif" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Certificate in Digital Marketing</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 3 Months</span>
                            <span><i class="fas fa-book"></i> 9 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('express')" class="btn btn-landing w-100">View More</a>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- === COURSE DETAILS SECTIONS === -->

                <div id="course-plus" class="custom-container my-5">
                    <h1 class="main-title mb-4">Course Overview</h1>
                    <p class="intro-text mb-5">
                        Today, the demand for digital marketing professionals is increasing rapidly. So, in ICA we offer an Advanced Diploma in Digital Marketing to boost your career. From our digital marketing courses, you will receive comprehensive training. This Advanced digital marketing course will offer you comprehensive training in digital marketing. This course has been built with some advanced certifications so that working professionals can avail this course to boost their career. This advanced course can change the course of your career once you complete its certification from a reputed institute. Working professionals, and techies always look for advanced digital marketing courses in India as they have hands-on experience. Additionally, it can boost the scope of your career to a greater level.
                    </p>

                    <h2 class="objective-title mb-4">Why Advanced Diploma In Digital Marketing?</h2>
                    <p class="intro-text mb-5">A career in digital marketing has a huge scope in upcoming years. In the upcoming decade, the demand for digital marketing professionals will rise at a faster pace. Every company needs professionals with sound knowledge in digital marketing. If you want to stay ahead in the growing competition, then you must obtain an advanced diploma in digital marketing.</p>
                    <ul>
                        <li>100% placement assurance</li>
                        <li>You can join industry experts as faculty</li>
                        <li>6 months of paid internship</li>
                        <li>First-hand practical classes for students</li>
                        <li>Hybrid learning opportunity</li>
                        <li>Hands-on training is possible</li>
                     </ul>
                    <h2 class="objective-title mb-4">Who Can Join?</h2>
                    <p>Now most of the candidates have this question in their mind who can join our advanced diploma in digital marketing? The answer is:</p>

                     <ul>
                        <li>Working professionals who want to upskill themselves in the field of digital marketing can join this course</li>
                        <li>General students who have completed 10+2, graduate, and post-graduate certifications can join this course</li>
                        <li>Freelancers and entrepreneurs can join this course as well</li>
                     </ul>

                    <h2 class="objective-title mb-4">What You Will Learn?</h2>
                    <p>This advanced diploma in digital marketing course will help you to learn lots of things. The entire course is divided into three sub-parts. So, let’s get into the details to have a clear insight into it.</p>
                    <h2 class="objective-title mb-4">Introduction To Digital Marketing</h2>
                    <p>t is one of the basic courses that you will learn from this advanced diploma in digital marketing course. Some of the key concepts that you will learn from here are as follows:-</p>
                    <ul>
                        <li>Introduction to the course and work plan.</li>
                        <li>What is marketing?</li>
                        <li>4P’s of marketing</li>
                        <li>Digital vs Traditional marketing</li>
                        <li>What is digital marketing?</li>
                        <li>Different channels of digital marketing</li>
                        <li>The buyer funnel</li>
                        <li>Components of digital marketing.</li>
                     </ul>

                    <h2 class="objective-title mb-4">Elements Of Brand Positioning</h2>
                    <p>Brand positioning is essential for business development. It can help your brand to stay different from the crowd so that it can have a unique brand identity. Some of the core elements of brand positioning concepts you will learn from this chapter are as follows:-</p>
                    <ul>
                        <li>Introduction to the course and work plan</li>
                        <li>What is marketing?</li>
                        <li>4P’s Of Marketing</li>
                        <li>What is digital marketing?</li>
                        <li>Digital vs Traditional marketing</li>
                        <li>Different digital marketing channels</li>
                        <li>Components of digital marketing</li>
                        <li>The buyer funnel</li>
                     </ul>
                    <h2 class="objective-title mb-4">Canva Fundamentals + Branding</h2>
                    <p>A brand logo and tagline create the identity of any brand. Concepts of Canva fundamentals are essential to boost your brand image using some interactive symbols and logos. So, students cannot ignore the importance of Canva fundamentals. Some of its key concepts that you need to be well aware of are as follows:-</p>
                    <ul>
                        <li>Components of brand logo and taglines.</li>
                        <li>How to define your brand</li>
                        <li>Identifying and understanding the competitors</li>
                        <li>Conducting competitor research</li>
                        <li>Creation of buyer persona</li>
                        <li>SWOT analysis</li>
                        <li>Using Hubspot buyer persona creator</li>
                     </ul>

                    <div class="row">
                        <div class="col-md-12 mt10 mb20 text-center">
                           <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                              <span>Enroll now</span>
                              <span class="eduhive-btn__icon">
                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                              </span>
                           </a>
                        </div>
                    </div>
                </div>

                <div id="course-main" class="custom-container my-5">
                    <div class="couse_description">
                           <h2>Course Overview</h2>
                           <p>IDCM experts have curated the diploma in a digital marketing course to meet the growing demand of students and professionals. The course ideally covers all the latest topics from SEO and content marketing to social media, AI, and paid advertising. The course gives you a strong foundation and equips you with all the necessary skills and knowledge to help you stand out. Embrace yourself with the most in-demand skill that paves the way for your future success with our diploma in digital marketing program.</p>
                           <h2>Why Choose a Diploma in Digital Marketing?</h2>
                           <ul>
                           <li><strong>Career Advancement:</strong> After completing a diploma in digital marketing course, numerous career options open for you with better salaries.</li>
                           <li><strong>In-Demand Skills:</strong> If you want to thrive in the digital era, then you must equip yourself with the necessary digital marketing skills.</li>
                           <li><strong>Industry-Recognized Certification:</strong> The digital marketing diploma course rewards you with certification that will validate your expertise.</li>
                           </ul>
                           <h3>Who Can Join?</h3>
                           <p>Anyone after completing the 12th can join the diploma in a digital marketing course. Checkout if you are:</p>
                           <ul>
                           <li>A college graduate and want to start a career in the digital marketing industry.</li>
                           <li>A professional looking to upgrade their skills and knowledge.</li>
                           <li>Working Professionals who want to switch their career to a digital marketing role</li>
                           <li>Enhance their existing marketing knowledge</li>
                           <li>Business Owners who want to boost their business in the digital landscape.</li>
                           </ul>
                           <h2>What You Will Learn</h2>
                           <ul>
                           <li><strong>Introduction to Digital Marketing:</strong> The course starts with the foundational knowledge of marketing, like the 4Ps, components of digital marketing, and more.</li>
                           <li><strong>Elements of Brand Positioning:</strong> Here you will learn about brand identity, competitor analysis, SWOT analysis, and buyer persona.</li>
                           <li><strong>Canva Fundamentals and Branding:</strong> Learn how to design logos and other things with Canva.</li>
                           <li><strong>Web Development:</strong> A diploma in digital marketing course gives you complete insight into website development, from hosting to domain and CMS.</li>
                           <li><strong>Web Content Creation:</strong> Master the art of content creation by learning Content Types, tools for content writing, and more.</li>
                           <li><strong>Search Engine Optimization (SEO):</strong> From basic to advanced, this diploma in digital marketing course allows you to learn SEO skills.</li>
                           <li><strong>Content Marketing:</strong> You can learn how to develop and implement effective content marketing strategies. Social Media Marketing: Get the right skill set on how to run ads on Facebook, LinkedIn, and more.</li>
                           <li><strong>Pay-per-click advertising:</strong> Master paid advertising techniques like keyword research, ad targeting, conversion tracking, ad extension, and more with this digital marketing diploma course.</li>
                           <li><strong>Email Marketing:</strong> Equip you with the knowledge of email campaign types, email design, and email marketing tools like MailChimp.</li>
                           <li><strong>Web Analytics:</strong> Analyze website data to track performance and make data-driven decisions.</li>
                           <li><strong>AI in Digital Marketing:</strong> The most important lesson where you can explore the role of artificial intelligence and video generation through it.</li>
                           </ul>
                           <h3>Skills You Gain</h3>
                           <ul>
                           <li><strong>Strategic Thinking:</strong> The course not only enriches you with technical knowledge but also makes you a strategic thinker in planning and execution.</li>
                           <li><strong>Analytical Skills:</strong> By the end of the diploma in digital marketing, you will be capable of analyzing data to make informed decisions and optimize campaigns.</li>
                           <li><strong>Creative Thinking:</strong> The course covers you as a creative thinker so that you can create content for digital marketing.</li>
                           <li><strong>Technical Proficiency:</strong> Get technical excellence in digital marketing tools and platforms.</li>
                           </ul>
                           <h3>Why Choose IDCM's Diploma in Digital Marketing?</h3>
                           <p>The IDCM diploma in a digital marketing course becomes unique due to offerings like: ✔️Practical Training. ✔️Industry Expert Faculty. ✔️Work on Industry-Relevant Projects. ✔️Affordable Learning Option. ✔️Placement Assistance. ✔️Doubt-Clearing Session. ✔️Mock Interviews. ✔️Group Discussions. ✔️Networking Opportunities.</p>
                           <h3>How Can a DDM Certification Boost Career Prospects?</h3>
                           <p>A diploma in digital marketing certification can:</p>
                           <ul>
                           <li><strong>Increase your employability:</strong> Certified professionals earn a better salary than non-certified candidates.</li>
                           <li><strong>Enhance your earning potential:</strong> Command higher salaries and better job opportunities.</li>
                           <li><strong>Advance your career:</strong> You have all the skill sets that allow you to grab leadership roles and specialized positions.</li>
                           </ul>
                        </div>



                        <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                           <span>Select Your Designation</span>
                           <span class="eduhive-btn__icon">
                                 <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                           </span>
                        </a>

                </div>

                <div id="course-express" class="custom-container my-5">
                    <div class="couse_description">
                                        <h2>Course Overview</h2>
                                        <p>Accelerate your career with a digital marketing certification course. Designed by expert instructors that cover the latest industry trends, practical training, real-world case studies, and more. This digital marketing course with a certificate program covers all essential aspects of digital marketing, from SEO and content creation to social media and paid advertising. This digital marketing certification course is a perfect fit for business owners who are looking to grow online and students who want to grow careers in digital marketing.</p>
                                        <h2>Why Digital Marketing Certification?</h2>
                                        <p>A digital marketing certification course opens the door to a thriving career. In the growing digital landscape, every company needs sound professionals with a solid understanding of online marketing. If you want to stay ahead in your career or with your competitors, you must join a digital marketing course with a certificate program.</p>
                                        <h2>Checkout What it Offers:</h2>
                                        <ul>
                                        <li><strong>Enhanced Job Prospects:</strong> Become a top applicant with the most in-demand skills.</li>
                                        <li><strong>Career Advancement:</strong> If you are a freelancer or beginner, digital marketing certification can push you to higher-level digital marketing roles.</li>
                                        <li><strong>Higher Earning Potential:</strong> A certified digital marketer has the right skill set and knowledge that command attractive salaries.</li>
                                        <li><strong>Entrepreneurial Opportunities:</strong> Looking to start your digital marketing firm, join the digital marketing certification course to learn in-depth concepts that help you to start.</li>
                                        <li><strong>Stay Ahead of the Curve:</strong> It always helps you to stay one step ahead, whether it's your career or business.</li>
                                        </ul>
                                        <h2>Who Can Join?</h2>
                                        <p>We invite diversified audiences to join the digital marketing certification course that includes:</p>
                                        <ul>
                                        <li>Aspiring candidates who want to become digital marketers.</li>
                                        <li>Entrepreneurs and business owners</li>
                                        <li>Digital marketing professionals who want to upgrade their skills and knowledge.</li>
                                        </ul>
                                        <h2>What You Will Learn</h2>
                                        <ul>
                                        <li><strong>Foundations of Digital Marketing:</strong> The course starts with the basic concepts of marketing, digital vs traditional marketing, components of digital marketing, and more.</li>
                                        <li><strong>Brand Building:</strong> Learn how to build and grow your brand with basic elements like a logo, tagline, SWOT analysis, and buyer persona creation.</li>
                                        <li><strong>Canva:</strong> This digital marketing certification course equips you with graphic designing skills by using Canva. Website Development: Get an in-depth understanding of website development that teaches you about hosting vs domain, CMS vs framework, WordPress setup, and customization.</li>
                                        <li><strong>Web Content Creation:</strong> Learn about the various types of content like blogs, landing pages, infographics, and more. Master the art of creating engaging content by using different tools.</li>
                                        <li><strong>Search Engine Optimization (SEO):</strong> From keyword research to SEO audits, gain the skills to optimize your website and content. Explore tools like the search console, Yoast, and more.</li>
                                        <li><strong>Content Marketing:</strong> This course helps you learn how to promote your content, use content marketing tools, conduct content audits, and more.</li>
                                        <li><strong>Pay-Per-Click (PPC) Advertising:</strong> This digital marketing certification course also increases your skills in PPC ads.</li>
                                        <li><strong>Social Media Marketing:</strong> Accelerate your social media advertisements by learning social media marketing to build brand awareness and engage with audiences.</li>
                                        </ul>
                                        <h2>Skills You Gain</h2>
                                        <p>Ready to excel in your knowledge by acquiring different skills with this digital marketing certification course:</p>
                                        <ul>
                                        <li>Digital Marketing Strategies</li>
                                        <li>Digital Marketing Tools Utilization</li>
                                        <li>Data Analysis Skills</li>
                                        <li>Optimization Techniques for both Paid and Organic Search</li>
                                        <li>Data-Driven Decision Making Skills</li>
                                        </ul>
                                        <h2>Why Choose IDCM for the Digital Marketing Certification Course?</h2>
                                        <ul>
                                        <li>Industry Expert Faculty</li>
                                        <li>Flexible Learning</li>
                                        <li>20+ Digital Automation Tools</li>
                                        <li>15 LIVE Projects</li>
                                        <li>100% Practical Training</li>
                                        <li>Mock Interview Sessions</li>
                                        <li>Personality Development Sessions</li>
                                        <li>Flexible Learning</li>
                                        <li>Mock Interviews.</li>
                                        <li>Group Discussions.</li>
                                        </ul>
                                        <h2>Career Opportunities</h2>
                                        <p>With a digital marketing certification, you can explore various career paths, including:</p>
                                        <ul>
                                        <li>Digital Marketing Analyst</li>
                                        <li>Digital Marketing Manager</li>
                                        <li>SEO Specialist</li>
                                        <li>Social Media Manager</li>
                                        <li>PPC Specialist</li>
                                        <li>Content Marketing Manager</li>
                                        <li>Web Analyst</li>
                                        </ul>
                            </div>

                    


                    


                  <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                     <span>Select Your Designation</span>
                     <span class="eduhive-btn__icon">
                           <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                     </span>
                  </a>


                </div>



            </div>
        </div>
    </div>
</div>



<div class="section-opportunity">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4">
                <h2 class="mb-4">Every Month You Delay, <span>You Lose an Opportunity!</span></h2>
                <h6 class="mb-2">Next hiring cycle starts soon. Delaying decisions can lead to missed opportunities</h6>
                  <a href="#lead-generate-popup" class="eduhive-btn open-popup-link mt-5">
                     <span>Become Job Ready</span>
                     <span class="eduhive-btn__icon">
                           <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                     </span>
                  </a>
            </div>
            <div class="col-lg-7 mb-4">
                <img src="https://www.icajobguarantee.com/assets/frontend/theme-v5/images/lose-img.svg" alt="" class="img-fluid number-images">
            </div>
        </div>
    </div>
</div>



<footer class="main-footer section-space-top">
    <div class="main-footer__bottom">
        <div class="container">
            <div class="main-footer__bottom__inner">
                <p class="main-footer__copyright">
                    &copy; Copyright <span class="dynamic-year"></span> by Institute of Digital & Content Marketing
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

    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery/jquery-3.7.0.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jarallax/jarallax.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-ui/jquery-ui.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-appear/jquery.appear.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/js/jquery.magnific-popup.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-validate/jquery.validate.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/tiny-slider/tiny-slider.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/wnumb/wNumb.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owl.carousel.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owlcarousel2-filter.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owlcarousel2-progressbar.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/wow/wow.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/imagesloaded/imagesloaded.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/isotope/isotope.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/countdown/countdown.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-circleType/jquery.circleType.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-lettering/jquery.lettering.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/js/eduhive.js"></script>
    <!-- template js -->
    <script src="{{ url('/assets/frontend/digital-marketing-institute-v4/js/ads.js')}}"></script>
</body>

</html>