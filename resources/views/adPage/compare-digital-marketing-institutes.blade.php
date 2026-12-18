<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($contentMain->title) ? $contentMain->title : 'IDCM: Institute of Digital & Content Marketing' }}
    </title>
    <meta name="description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta name="author" content="MyIdcm">
    <meta property="og:locale" content="en_IN" />
    <meta name="p:domain_verify" content="2757c24fbba370f3d146a24c9c17d66a" />
    <meta name="google-site-verification" content="37KdQ39QcywGtqdFHMds0Q9LCbypRJICjnGKONQbLqU" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="IDCM: Institute of Digital & Content Marketing">
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="Institute of Digital & Content Marketing" />
    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'IDCM: Institute of Digital & Content Marketing' }}" />
    <meta property="og:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@IDCM_dmtraining" />
    <meta name="twitter:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'IDCM: Institute of Digital & Content Marketing' }}" />
    <meta name="twitter:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />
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
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Alex+Brush&family=Cormorant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ url('assets/frontend/compare-digital-marketing-institutes/css/ad-style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/eduhive.css') }}">
    <link rel="stylesheet" href="{{ url('/assets/frontend/css/ad-eduhive.css') }}">
    @yield('style')
    <script>
        let popUp = 1
    </script>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
                w[l] = w[l] || []; w[l].push({
                    'gtm.start':
                        new Date().getTime(), event: 'gtm.js'
                }); var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                        'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-TR496XN');</script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe
            src="https://web.archive.org/web/20250514003503if_/https://www.googletagmanager.com/ns.html?id=GTM-TR496XN"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div class="page-wrapper">
        <!-- Start of Header section
	============================================= -->
        <div class="home-main-header bg-white">
            <div class="topbar">
                <div class="container-fluid">
                    <div class="topbar__inner">
                        <ul class="list-unstyled topbar__info">
                            <!-- <li>
							<span class="topbar__info__icon topbar__info__icon--email">
								<i class="icon-email"></i>
							</span>
							<a href="mailto:info@myidcm.com">info@myidcm.com</a>
						</li> -->
                            <li>
                                <span class="topbar__info__icon">
                                    <i class="icon-telephone"></i>
                                </span>
                                <a href="tel:8100704878">+91 8100704878</a>
                            </li>

                        </ul><!-- /.list-unstyled topbar__info -->
                    </div><!-- /.topbar__inner -->
                </div><!-- /.container-fluid -->
            </div><!-- /.topbar -->
            <header class="main-header main-header--two sticky-header sticky-header--normal">
                <div class="container-fluid">
                    <div class="main-header__inner">
                        <div class="main-header__left">
                            <div class="main-header__logo logo-retina">
                                <a href="https://www.myidcm.com">
                                    <img src="https://www.myidcm.com/assets/logo/logo.gif" alt="eduhive HTML"
                                        width="209">
                                </a>
                            </div>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </header><!-- /.main-header -->
        </div><!-- /.home-main-header -->
        <!-- Start of Header section
	============================================= -->



        <div class="main-banner"
            style="background-image: url(/assets/frontend/compare-digital-marketing-institutes/images/banner-img-new-3.webp);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="fw-light text-black">Still <span class="fw-bold">Comparing Digital Marketing</span>
                            Institutes?</h1>
                        <p class="text-black">Before you pay anyone - see what 27 years of training excellence, 70,000+
                            employers, and a 100% job guarantee actually looks like.</p>
                    </div>
                    <div class="col-lg-6">
                        <div class=" form-one">
                            <div class="form-one__group">
                                <form id="bannerLeadCaptureForm" class="contact-page__form"
                                    action="{{ route('capture-lead')}}" method="post">
                                    @csrf
                                    @include('common.leadCaptureFormField')
                                </form>
                            </div>
                        </div><!-- /.main-slider-one__image__left -->
                        <img src="https://www.myidcm.com/assets/frontend/images/shapes/main-slider-shape-1-3.png"
                            alt="shape" class="main-slider-one__image__shape-one slider-image">
                        <img src="https://www.myidcm.com/assets/frontend/images/shapes/main-slider-shape-1-4.png"
                            alt="shape" class="main-slider-one__image__shape-two slider-image">
                        <img src="https://www.myidcm.com/assets/frontend/images/shapes/main-slider-shape-1-5.png"
                            alt="shape" class="main-slider-one__image__shape-three slider-image">
                        <div class="main-slider-one__image__shape-four"></div>
                    </div>
                </div>
            </div>
        </div>
        <section class="cta-one">
            <div class="container">
                <div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">
                    <h2 class="cta-one__title">Every institute promises a career. We have 27+ years of proof. </h2>
                    <!-- /.cta-one__title -->
                    <a href="#bannerLeadCaptureForm" class="eduhive-btn">
                        <span>Book My Free Demo Class</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>
            <img src="{{ url('/assets/frontend/images/shapes/cta-shape-1-1.png') }}" alt="shape"
                class="cta-one__shape-two">
            <div class="cta-one__shape-box-one"></div><!-- /.cta-one__shape-box-one -->
            <div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
        </section>
        <div class="comparison-table-wrapper">
            <div class="container">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th>What matters</th>
                            <th>IDCM</th>
                            <th>Online Platforms</th>
                            <th>Local Institutes</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td data-label="What matters">Experience</td>
                            <td data-label="IDCM">27+ Years via ICA*</td>
                            <td data-label="Online platforms">5–10 Years</td>
                            <td data-label="Local institutes">5–8 Years</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Learning Format</td>
                            <td data-label="IDCM">Live Classroom</td>
                            <td data-label="Online platforms">Pre-recorded</td>
                            <td data-label="Local institutes">Varies</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Employer Network</td>
                            <td data-label="IDCM">70,000+ Companies</td>
                            <td data-label="Online platforms">No Direct Network</td>
                            <td data-label="Local institutes">Limited</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Paid Internship</td>
                            <td data-label="IDCM"><span class="check">✓</span> Included</td>
                            <td data-label="Online platforms"><span class="cross">✗</span> Not offered</td>
                            <td data-label="Local institutes"><span class="cross">✗</span> Not offered</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Job Guarantee</td>
                            <td data-label="IDCM"><span class="check">✓</span> 100% Guaranteed</td>
                            <td data-label="Online platforms"><span class="cross">✗</span>No Placement Commitment</td>
                            <td data-label="Local institutes"><span class="cross">✗</span> Job Assistance only</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">AI & Automation tools</td>
                            <td data-label="IDCM">70+ Hands-on in Lab</td>
                            <td data-label="Online platforms">Self-Paced Online</td>
                            <td data-label="Local institutes">Limited Tools</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Global Certifications</td>
                            <td data-label="IDCM">21 Certifications</td>
                            <td data-label="Online platforms">3–5 Certificates</td>
                            <td data-label="Local institutes">3–5 Certificates</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Live Projects</td>
                            <td data-label="IDCM">36+ Projects</td>
                            <td data-label="Online platforms">Case Studies</td>
                            <td data-label="Local institutes">Limited</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Faculty</td>
                            <td data-label="IDCM">Working Marketers</td>
                            <td data-label="Online platforms">Course Creators</td>
                            <td data-label="Local institutes">Varies</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Physical Lab</td>
                            <td data-label="IDCM"><span class="check">✓</span> State-of-Art</td>
                            <td data-label="Online platforms"><span class="cross">✗</span> None</td>
                            <td data-label="Local institutes">Basic Setup</td>
                        </tr>

                        <tr>
                            <td data-label="What matters">Ask Doubts Live</td>
                            <td data-label="IDCM"><span class="check">✓</span> Every class</td>
                            <td data-label="Online platforms"><span class="cross">✗</span> Forum only</td>
                            <td data-label="Local institutes">Varies</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>






        <section class="section-opportunities">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9 text-center">
                        <h2>We Don’t Just Teach. <br>We Help You Start.</h2>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-md-4 mb-4">
                    <div class="col my-2">
                        <div class="opportunitie-box h-100">
                            <img src="/assets/frontend/digital-nomad/images/guarantee-certificate.webp" alt=""
                                class="img-fluid">
                            <h4 class="text-white fw-semibold">Paid Internship</h4>
                            <p class="text-white">You earn while you learn. Most call it a live project. We call it a
                                paid internship because our students actually get paid.</p>
                            <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                        </div>
                    </div>
                    <div class="col my-2">
                        <div class="opportunitie-box h-100">
                            <img src="/assets/frontend/digital-nomad/images/resume.webp" alt="" class="img-fluid">
                            <h4 class="text-white fw-semibold">100% Job Guarantee</h4>
                            <p class="text-white">Not assistance. A guarantee. IDCM students get placed - backed by
                                70,000+ hiring companies across India.</p>
                            <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                        </div>
                    </div>
                    <div class="col my-2">
                        <div class="opportunitie-box h-100">
                            <img src="/assets/frontend/digital-nomad/images/interview.webp" alt="" class="img-fluid">
                            <h4 class="text-white fw-semibold">27+ Year ICA Legacy</h4>
                            <p class="text-white">Backed by ICA Edu Skills - 27+ years of excellence. That network and
                                credibility now works for every IDCM student.</p>
                            <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                        </div>
                    </div>
                    <div class="col my-2">
                        <div class="opportunitie-box h-100">
                            <img src="/assets/frontend/digital-nomad/images/evolve.webp" alt="" class="img-fluid">
                            <h4 class="text-white fw-semibold">Real Lab. Real Tools.</h4>
                            <p class="text-white">State-of-art computer lab. Active internet. 70+ Al tools. Expert
                                instructor beside you not a pre-recorded video.</p>
                            <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <a href="#bannerLeadCaptureForm" class="eduhive-btn mt-2">
                            <span class="text-white">Book Free Career Counseling</span>
                            <span class="eduhive-btn__icon">
                                <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>



        <section class="faq-one--home section-space number-background pb-5">
            <div class="container">
                <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                    <div class="col">
                        <div class="funfact-one__item funfact-one__item--secondary bg-white wow fadeInUp"
                            data-wow-duration="1500ms" data-wow-delay="00ms">
                            <div class="funfact-one__icon">
                                <span class="funfact-one__icon__inner"><i class="icon-instructors"></i></span>
                            </div>
                            <h3 class="funfact-one__title count-box">27+</h3>
                            <p class="funfact-one__text">Years of ICA excellence</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="funfact-one__item funfact-one__item--primary bg-white wow fadeInUp"
                            data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="funfact-one__icon">
                                <span class="funfact-one__icon__inner p-3"><img
                                        src="{{ url('assets/frontend/digital-nomad/images/pen-tool.webp') }}" alt=""
                                        class="img-fluid"></span>
                            </div>
                            <h3 class="funfact-one__title count-box">70K+</h3>
                            <p class="funfact-one__text">Employer network</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="funfact-one__item funfact-one__item--secondary bg-white wow fadeInUp"
                            data-wow-duration="1500ms" data-wow-delay="00ms">
                            <div class="funfact-one__icon">
                                <span class="funfact-one__icon__inner p-3"><img
                                        src="{{ url('assets/frontend/digital-nomad/images/certificate-icon.webp') }}"
                                        alt="" class="img-fluid"></span>
                            </div>
                            <h3 class="funfact-one__title count-box">21</h3>
                            <p class="funfact-one__text">Global certifications</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="funfact-one__item funfact-one__item--primary bg-white wow fadeInUp"
                            data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="funfact-one__icon">
                                <span class="funfact-one__icon__inner p-3"><img
                                        src="{{ url('assets/frontend/compare-digital-marketing-institutes/images/ai-marketing-tools.webp') }}"
                                        alt="" class="img-fluid"></span>
                            </div><!-- /.funfact-one__icon -->
                            <h3 class="funfact-one__title count-box">70+</h3>
                            <p class="funfact-one__text">Al & marketing tools</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-12 text-center">
                        <h4 class="mb-5 fs-5">"Behind every number is a student who got placed, an employer who hired,
                            and a career that changed."</h4>
                    </div>
                </div>
            </div>
        </section>



        <section class="section-trainers2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7 mb-5 text-center">
                        <h2>Learn From Marketers Who Are Still in the Field</h2>
                        <p>At IDCM, you are not trained by career educators who stopped working in the industry years
                            ago. Our faculty are active digital marketing professionals — running campaigns, managing ad
                            budgets, and building strategies for real brands right now. What they teach on Monday, they
                            practised on Friday. That is the difference between knowing digital marketing and being able
                            to do it.</p>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-5 my-2">
                        <div class="trainers-bar h-100">
                            <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt=""
                                class="trainers-bar-obj-top">
                            <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt=""
                                class="trainers-bar-obj-bottom">
                            <img src="/assets/frontend/compare-digital-marketing-institutes/images/prasanta-saha.webp"
                                alt="" class="img-fluid trainers-img">
                            <h4 class="trainers-name">Prasanta Saha</h4>
                            <p>20+ Years of Experience in Digital Marketing, working with brands across Education, IT,
                                ERP, Jewellery, Travel & E-commerce. Expert in SEO, Lead Generation & Performance
                                Marketing, with 5+ years of experience training students and professionals.</p>
                        </div>

                    </div>
                    <div class="col-lg-5 my-2">
                        <div class="trainers-bar h-100">
                            <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj.png" alt=""
                                class="trainers-bar-obj-top">
                            <img src="/assets/frontend/digital-nomad/images/trainers-bar-obj-1.png" alt=""
                                class="trainers-bar-obj-bottom">
                            <img src="/assets/frontend/compare-digital-marketing-institutes/images/santosh-singh.webp"
                                alt="" class="img-fluid trainers-img">
                            <h4 class="trainers-name">Santosh Singh</h4>
                            <p>Digital Marketing Consultant & Trainer with 18+ years of industry experience. Trained
                                1000+ students & professionals and helped 100+ brands grow online with 2.5Cr+ ad spend
                                management. Specialized in Digital Marketing Strategy, Online Advertising, Media
                                Planning & Buying, WordPress Website Management, and practical industry-focused
                                training.</p>
                        </div>
                    </div>

                    <div class="col-lg-12 text-center">
                        <a href="#bannerLeadCaptureForm" class="eduhive-btn mt-5">
                            <span class="text-white">Book Free Career Counseling</span>
                            <span class="eduhive-btn__icon">
                                <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>


        <section class="instructors-one section-space2" id="instructors">

            <div class="container">

                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                    <h6 class="sec-title__tagline">Success Stories</h6><!-- /.sec-title__tagline -->

                    <h3 class="sec-title__title">Our <span class="sec-title__title__text color-primary"><span
                                class="sec-title__title__shape">students</span></span> say it best!</h3>
                    <!-- /.sec-title__title -->

                </div><!-- /.sec-title -->

                <div class="instructors-one__carousel eduhive-owl__carousel eduhive-owl__carousel--basic-nav owl-carousel owl-theme"
                    data-owl-options='{
                        "items": 1,
                        "margin": 10,
                        "loop": true,
                        "smartSpeed": 700,
                        "nav": false,
                        "dots": true,
                        "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],
                        "autoplay": false,
                        "responsive": {
                        "0": {
                        "items": 1,
                        "nav": true,
                        "dots": false,
                        "margin": 10
                    },
                    "576": { 
                        "items": 2,
                        "margin": 30
                    },
                    "992": {
                        "items": 3,
                        "margin": 30
                    },
                    "1200": {
                            "items": 4,
                            "dots": false,
                            "margin": 30
                        }
                    }
                }'>
                    <div class="item">

                        <div class="alumni-intro-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>

                            <div class="alumni-intro-card__video" onclick="playVideo(this)">

                                <img class="video-thumbnail" src="{{ url('assets/frontend/videos/swastika.webp') }}"
                                    alt="Video Thumbnail">

                                <a href="{{ url('assets/frontend/videos/IDCM_Swastika.mp4') }}"
                                    class="video-one__video-btn video-btn video-popup">

                                    <i class="icon-play"></i>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                </a>

                                <div class="alumni-intro-card__hover">



                                </div><!-- /.alumni-intro-card__hover -->

                            </div><!-- /.alumni-intro-card__image -->

                        </div><!-- /.alumni-intro-card -->

                    </div><!-- /.item -->

                    <div class="item">

                        <div class="alumni-intro-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>

                            <div class="alumni-intro-card__video">

                                <img class="video-thumbnail" src="{{ url('assets/frontend/videos/sumana.webp') }}"
                                    alt="Video Thumbnail">

                                <a href="{{ url('assets/frontend/videos/IDCM_Sumana.mp4') }}"
                                    class="video-one__video-btn video-btn video-popup">

                                    <i class="icon-play"></i>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                </a>

                                <div class="alumni-intro-card__hover">



                                </div><!-- /.alumni-intro-card__hover -->

                            </div><!-- /.alumni-intro-card__image -->

                        </div><!-- /.alumni-intro-card -->

                    </div>

                    <div class="item">

                        <div class="alumni-intro-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>

                            <div class="alumni-intro-card__video">

                                <img class="video-thumbnail" src="{{ url('assets/frontend/videos/amit.webp') }}"
                                    alt="Video Thumbnail">

                                <a href="{{ url('assets/frontend/videos/IDCM_Amit.mp4') }}"
                                    class="video-one__video-btn video-btn video-popup">

                                    <i class="icon-play"></i>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                </a>

                                <div class="alumni-intro-card__hover">



                                </div><!-- /.alumni-intro-card__hover -->

                            </div><!-- /.alumni-intro-card__image -->

                        </div><!-- /.alumni-intro-card -->

                    </div>

                    <div class="item">

                        <div class="alumni-intro-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>

                            <div class="alumni-intro-card__video">

                                <img class="video-thumbnail" src="{{ url('assets/frontend/videos/ashish.webp') }}"
                                    alt="Video Thumbnail">

                                <a href="{{ url('assets/frontend/videos/IDCM_Ashish.mp4') }}"
                                    class="video-one__video-btn video-btn video-popup">

                                    <i class="icon-play"></i>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                    <span></span>

                                </a>

                                <div class="alumni-intro-card__hover">



                                </div><!-- /.alumni-intro-card__hover -->

                            </div><!-- /.alumni-intro-card__image -->

                        </div><!-- /.alumni-intro-card -->

                    </div>

                </div><!-- /.instructors-one__carousel -->

            </div><!-- /.container -->

            <img src="{{ url('assets/frontend/images/shapes/instructors-shape-1-1.png') }}" alt="shape"
                class="instructors-one__shape-one">

            <img src="{{ url('assets/frontend/images/shapes/instructors-shape-1-2.png') }}" alt="shape"
                class="instructors-one__shape-two">

            <div class="instructors-one__box-one"></div><!-- /.instructors-one__box-one -->

            <div class="instructors-one__box-two"></div><!-- /.instructors-one__box-two -->

        </section><!-- /.instructors-one section-space2 -->




        <!-- <section class="section-student-testimonials">
    <div class="container">
        <div class="row justify-content-center">
            <div class="row">
               <div class="col-lg-12 mb-4 text-center">
                  <h2>They compared. They chose. Here is what they said.</h2>
               </div>
            </div>
            <div class="col-md-12">
                <div id="testimonial-slider" class="owl-carousel">
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/rayna-(1).webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Rayna Saha
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Content Marketing</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Great Faculties...Amazing Learning Experience...Highly recommended as it is an Institute with a difference!"</p>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/rishav.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Rishav Chowdhury
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Content Marketing</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Right course designed by the right people at the right time!"</p>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/subhangi.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Subhangi Sengupta
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Digital Marketing Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"I like the no jargon training-based approach of IDCM"</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/suchismita-mondal.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Suchismita Mondal
                        </h3>
                        <h4 class="testimonial-title">
                            <small>SEO Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"New innovation. Hope this would open a new door of opportunity...one more feather on the cap of IDCM."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/soumya.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Soumiya Nandi
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Digital Marketing Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Right course designed by the right people at the right time!"</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/md-saad.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            MD Saad
                        </h3>
                        <h4 class="testimonial-title">
                            <small>SEO Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"IDCM's training transformed my career, practical learning, expert guidance, and real opportunities in digital marketing"</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/sreeparna-das.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Sreeparna Das
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Digital Marketing Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"IDCM's expert training and support empowered me to launch a successful digital marketing career."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/shruti-shaw.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Shruti Shaw
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Social Media Intern</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Practical Training &amp; Live Projects at IDCM helped me learn better and get a good job"</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/gourav-thapa.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Gourav Thapa
                        </h3>
                        <h4 class="testimonial-title">
                            <small>PR Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Experienced and Engaging Faculty at IDCM made learning digital marketing practical, enjoyable, and career-launching."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/khushboo-jain.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Khushboo Jain
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Marketing and Content Writing</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"IDCM's Placement Assistance and Career Support were instrumental in launching my successful digital marketing career."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-05-31/nabanita-roy.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Nabanita Roy
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Digital Marketing Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"IDCM's flexible learning options enabled me to balance studies with work, enhancing my digital marketing skills."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-07-18/1-aroni-ghosh.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Aroni Ghosh
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Jr. SEO Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"Practical sessions and real projects at IDCM helped me understand SEO better and build real-world skills that boosted my confidence."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="pic">
                            <img src="https://www.myidcm.com/public/upload/2025-07-18/amritangshu-panja.webp">
                        </div>
                        <h3 class="testimonial-title fw-bold fs-4">
                            Amritangshu Panja
                        </h3>
                        <h4 class="testimonial-title">
                            <small>Digital Marketing Executive</small>
                        </h4>
                        <div class="testimonial-content">
                            <p>"At IDCM, practical classes and expert mentoring helped me learn website optimization, Google Ads, and social media marketing. It shaped my career."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  
</section>                           -->


        <section class="testimonials-three section-space2" id="testimonials">
            <div class="testimonials-three__bg"
                style="background-image: url(/assets/frontend/images/shapes/testimonials-bg-3-1.webp);"></div>
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <h6 class="sec-title__tagline">our Recruiters</h6><!-- /.sec-title__tagline -->
                    <h3 class="sec-title__title">Our <span class="sec-title__title__text color-primary">Top <span
                                class="sec-title__title__shape">Recruiters</span></span></h3>
                </div>
            </div><!-- /.container -->
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="recruiters p-0">
                            @foreach(getRecruiters() as $key => $recruiter)
                                <div class="placement-redious-grid">
                                    <a href="javascript:void(0)" class="placement-grid-img">
                                        <img src="{{ getSizedImage($recruiter->featured_image) }}" alt="" class="width-100">
                                    </a>
                                </div>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <img src="{{ url('assets/frontend/images/shapes/testimonial-shape-3-1.png') }}" alt="shape"
                class="testimonials-three__shape-one">
            <img src="{{ url('assets/frontend/images/shapes/testimonial-shape-3-2.png') }}" alt="shape"
                class="testimonials-three__shape-two">
            <img src="{{ url('assets/frontend/images/shapes/testimonial-shape-3-3.png') }}" alt="shape"
                class="testimonials-three__shape-three">
        </section>



        <section class="freedom-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12 text-center mb-5">
                        <h2>This is what learning at IDCM actually looks like</h2>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="story-card">
                            <img src="{{ asset('assets/frontend/digital-nomad/images/expert-faculty.webp') }}"
                                class="card-img-top" alt="...">
                            <div class="card-body p-3">
                                <h5>Expert Faculty</h5>
                                <div class="story-date">Get practical training from real digital marketers</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="story-card">
                            <img src="{{ asset('assets/frontend/digital-nomad/images/resume-building-activity.webp') }}"
                                class="card-img-top" alt="...">
                            <div class="card-body p-3">
                                <h5>Resume Building Activity</h5>
                                <div class="story-date">Preparing students for corporate presentation and resume
                                    building</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="story-card">
                            <img src="{{ asset('assets/frontend/digital-nomad/images/mock-interviews.webp') }}">
                            <div class="card-body p-3">
                                <h5>Mock Interviews</h5>
                                <div class="story-date">Mock interview session for placement preparation</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="story-card">
                            <img src="{{ asset('assets/frontend/digital-nomad/images/industry-visits.webp') }}">
                            <div class="card-body p-3">
                                <h5>Industry Visits</h5>
                                <div class="story-date">To give students practical exposure on workplace</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>














        <section class="faq-one my-5">
            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-12">
                        <div class="faq-one__content">
                            <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <h6 class="sec-title__tagline">faq’s</h6><!-- /.sec-title__tagline -->
                                <h3 class="sec-title__title">Got questions? <span
                                        class="sec-title__title__text color-primary">
                                        We’ve got answers.</h3>
                                <!-- /.sec-title__title -->
                            </div>
                            <div class="faq-one__accordion">
                                <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                    <div class="accordion">
                                        <div class="accordion-title">
                                            <h4>How is IDCM different from online course providers?</h4>
                                            <span class="accordion-title__icon">
                                                <i class="icon-double-arrow"></i>
                                            </span>
                                        </div><!-- /.accordion-title -->
                                        <div class="accordion-content">
                                            <div class="inner">
                                                Online courses give you recorded videos and soft copy certificates. IDCM
                                                gives you a live classroom, a working digital marketing lab, expert
                                                faculty you can ask questions to, 36+ live projects, a 6-month paid
                                                internship, and a 100% job guarantee backed by 70,000+ employers. One
                                                prepares you with theoretical knowledge. The other prepares you with a
                                                career.
                                            </div><!-- /.inner -->
                                        </div><!-- /.accordion-content -->
                                    </div>
                                    <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                        <div class="accordion">
                                            <div class="accordion-title">
                                                <h4>How is IDCM different from other local digital marketing institutes?
                                                </h4>
                                                <span class="accordion-title__icon">
                                                    <i class="icon-double-arrow"></i>
                                                </span>
                                            </div><!-- /.accordion-title -->
                                            <div class="accordion-content">
                                                <div class="inner">
                                                    Most local institutes offer classroom training and basic
                                                    certifications. IDCM is backed by ICA Edu Skills — 27+ years of
                                                    excellence in skill development, 30+ placement offices, and an
                                                    employer network of 70,000+ companies. The difference is not just
                                                    the curriculum — it is what happens after the course ends.
                                                </div><!-- /.inner -->
                                            </div><!-- /.accordion-content -->
                                        </div>
                                        <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                            <div class="accordion">
                                                <div class="accordion-title">
                                                    <h4>Cheaper digital marketing courses are available. Why choose
                                                        IDCM?</h4>
                                                    <span class="accordion-title__icon">
                                                        <i class="icon-double-arrow"></i>
                                                    </span>
                                                </div><!-- /.accordion-title -->
                                                <div class="accordion-content">
                                                    <div class="inner">
                                                        A cheaper course is cheaper for a reason — shorter curriculum,
                                                        limited tools, no internship, and job "assistance" instead of a
                                                        guarantee. IDCM's fee includes 70+ tools, 21 certifications, a
                                                        6-month paid internship, and 100% job guarantee. Calculate what
                                                        you get per rupee, not just the sticker price.
                                                    </div><!-- /.inner -->
                                                </div><!-- /.accordion-content -->
                                            </div>
                                            <div class="faq-one__accordion">
                                                <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                                    <div class="accordion">
                                                        <div class="accordion-title">
                                                            <h4>What is the course duration?</h4>
                                                            <span class="accordion-title__icon">
                                                                <i class="icon-double-arrow"></i>
                                                            </span>
                                                        </div><!-- /.accordion-title -->
                                                        <div class="accordion-content">
                                                            <div class="inner">
                                                                Our most in-demand course, the Advanced Diploma in
                                                                Digital Marketing, is a
                                                                9-month program. We also offer a 6-month Diploma program
                                                                and a 3-month
                                                                Certification program.
                                                            </div><!-- /.inner -->
                                                        </div><!-- /.accordion-content -->
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="accordion-title">
                                                            <h4>What certifications will I receive?</h4>
                                                            <span class="accordion-title__icon">
                                                                <i class="icon-double-arrow"></i>
                                                            </span>
                                                        </div><!-- /.accordion-title -->
                                                        <div class="accordion-content">
                                                            <div class="inner">
                                                                You will receive 21 industry-recognized certifications
                                                                from Google,
                                                                Meta,
                                                                LinkedIn, HubSpot, and NSDC.
                                                            </div><!-- /.inner -->
                                                        </div><!-- /.accordion-content -->
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="accordion-title">
                                                            <h4>Is placement guaranteed?</h4>
                                                            <span class="accordion-title__icon">
                                                                <i class="icon-double-arrow"></i>
                                                            </span>
                                                        </div><!-- /.accordion-title -->
                                                        <div class="accordion-content">
                                                            <div class="inner">
                                                                Yes, placement is guaranteed. We are a unit of ICA Edu
                                                                Skills, a pioneer in
                                                                training and skill development that offers job assurance
                                                                after course
                                                                completion. We have 30+ placement offices and a network
                                                                of 70,000+ employers,
                                                                through which we place our students after successful
                                                                completion of the course.
                                                            </div><!-- /.inner -->
                                                        </div><!-- /.accordion-content -->
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="accordion-title">
                                                            <h4>What is the eligibility criteria?</h4>
                                                            <span class="accordion-title__icon">
                                                                <i class="icon-double-arrow"></i>
                                                            </span>
                                                        </div><!-- /.accordion-title -->
                                                        <div class="accordion-content">
                                                            <div class="inner">
                                                                Any candidate who has completed 10+2 is eligible to
                                                                apply. No prior experience
                                                                or specific academic stream is required.
                                                            </div><!-- /.inner -->
                                                        </div><!-- /.accordion-content -->
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="accordion-title">
                                                            <h4>How do you prepare students for jobs and placements?
                                                            </h4>
                                                            <span class="accordion-title__icon">
                                                                <i class="icon-double-arrow"></i>
                                                            </span>
                                                        </div><!-- /.accordion-title -->
                                                        <div class="accordion-content">
                                                            <div class="inner">
                                                                We provide complete job-oriented training through our
                                                                in-house lab facility,
                                                                where students gain hands-on experience with various
                                                                digital marketing concepts,
                                                                tools, and live projects. We also conduct dedicated
                                                                sessions on resume building
                                                                and corporate presentation skills, along with monthly
                                                                mock interviews to prepare
                                                                students for real-world hiring processes. Additionally,
                                                                students receive a
                                                                6-month paid internship opportunity and industry visits
                                                                for practical exposure
                                                                and industry insights.
                                                            </div><!-- /.inner -->
                                                        </div><!-- /.accordion-content -->
                                                    </div>
                                                </div><!-- /.faq-accordion -->
                                            </div><!-- /.faq-one__accordion -->
                                        </div><!-- /.faq-one__content -->
                                    </div>
                                </div><!-- /.row gutter-y-50 -->
                            </div><!-- /.container -->
                            <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-1.png')}}" alt="shape"
                                class="faq-one__shape-one">
                            <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-4.png')}}" alt="shape"
                                class="faq-one__shape-two">
        </section>



        <section class="cta-one">
            <div class="container">
                <div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">
                    <h2 class="cta-one__title">You have done the research. Now do the right thing. </h2>
                    <p class="text-white">One free class. No fee. No pressure. Come see why Kolkata chooses IDCM.</p>
                    <a href="#bannerLeadCaptureForm" class="eduhive-btn">
                        <span>Book My Free Demo Class</span>
                        <span class="eduhive-btn__icon">
                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                        </span>
                    </a>
                </div>
            </div>
            <img src="{{ url('/assets/frontend/images/shapes/cta-shape-1-1.png') }}" alt="shape"
                class="cta-one__shape-two">
            <div class="cta-one__shape-box-one"></div><!-- /.cta-one__shape-box-one -->
            <div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
        </section>



















        <footer class="main-footer section-space-top">
            <div class="main-footer__bottom">
                <div class="container">
                    <div class="main-footer__bottom__inner">
                        <p class="main-footer__copyright">
                            <!-- &copy; Copyright <span class="dynamic-year"></span> by MYDICM -->
                            Institute of Digital & Content Marketing (IDCM)
                        </p>
                    </div><!-- /.main-footer__inner -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__bottom -->
            <img src="{{ url('/assets/frontend/images/shapes/footer-shape-1.png') }}" alt="shape"
                class="main-footer__shape-one">
            <img src="{{ url('/assets/frontend/images/shapes/footer-shape-2.png') }}" alt="shape"
                class="main-footer__shape-two">
            <img src="{{ url('/assets/frontend/images/shapes/footer-shape-3.png') }}" alt="shape"
                class="main-footer__shape-three">
            <img src="{{ url('/assets/frontend/images/shapes/footer-shape-4.png') }}" alt="shape"
                class="main-footer__shape-four">
            <img src="{{ url('/assets/frontend/images/shapes/footer-shape-5.png') }}" alt="shape"
                class="main-footer__shape-five">
        </footer><!-- /.main-footer section-space-top -->

    </div><!-- /.page-wrapper -->
    <div id="lead-generate-popup" class="white-popup mfp-hide">
        @include('common.leadCaptureForm')
    </div>
    </div><!-- /.page-wrapper -->

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1") ? get_theme_setting('enable_otp') : $contentMain->enable_otp }}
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
    <script src="{{ url('/assets/frontend/compare-digital-marketing-institutes/js/ads.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive-landing.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive.js')}}"></script>
</body>

</html>