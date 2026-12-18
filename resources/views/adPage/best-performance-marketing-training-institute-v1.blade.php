@extends('layouts.ad-main')
@section('content')

    <div class="home-main-header">

        <div class="topbar">

            <div class="container-fluid">

                <div class="topbar__inner">

                    <ul class="list-unstyled topbar__info">

                        <!-- <li>

                                        <span class="topbar__info__icon topbar__info__icon--email">

                                            <i class="icon-email"></i>

                                        </span>

                                        <a href="mailto:{{ get_theme_setting('email') }}">{{ get_theme_setting('email') }}</a>

                                    </li> -->

                        <li>

                            <span class="topbar__info__icon">

                                <i class="icon-telephone"></i>

                            </span>

                            <a href="tel:{{ get_theme_setting('mobile') }}">+91 {{ get_theme_setting('mobile') }}</a>

                        </li>



                    </ul><!-- /.list-unstyled topbar__info -->

                    <!-- <div class="topbar__social social-links">
                                    <a href="{{ get_theme_setting('facebook') }}">
                                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                        <span class="sr-only">Facebook</span>
                                    </a>
                                    <a href="{{ get_theme_setting('twitter') }}">
                                        <i class="icon-twitter" aria-hidden="true"></i>
                                        <span class="sr-only">Twitter</span>
                                    </a>
                                    <a href="{{ get_theme_setting('linkedin') }}">
                                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                        <span class="sr-only">Linkedin</span>
                                    </a>
                                    <a href="{{ get_theme_setting('youtube') }}">
                                        <i class="fab fa-youtube" aria-hidden="true"></i>
                                        <span class="sr-only">Youtube</span>
                                    </a>
                                </div> -->

                </div><!-- /.topbar__inner -->

            </div><!-- /.container-fluid -->

        </div><!-- /.topbar -->

    </div>

    <section class="main-slider-one" id="home">

        <div class="main-slider-one__carousel eduhive-owl__carousel eduhive-owl__carousel--basic-nav owl-carousel owl-theme"
            data-owl-options='{

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "items": 1,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "margin": 0,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "animateIn": "fadeIn",

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "animateOut": "fadeOut",

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "loop": false,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "smartSpeed": 100000,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "nav": false,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "dots": false,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "autoplay": false,

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"]

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            }'>

            <div class="main-slider-one__item">

                <div class="container">

                    <div class="row gutter-y-60 align-items-center">

                        <div class="main-slider-one__col-content mt-0">

                            <div class="main-slider-one__content">

                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-1.png') }}" alt="shape"
                                    class="main-slider-one__content__shape slider-image">

                                <div class="banner-logo main-header__logo logo-retina">

                                    <a href="javascript:void(0)">

                                        <img src="{{ url('assets/logo/logo.gif') }}" alt="eduhive HTML" width="209">

                                    </a>

                                </div><!-- /.main-header__logo -->

                                <p class="main-slider-one__sub-title">New Batch Starting Soon - Limited Seats</p>

                                <h2 style="font-size: 42px!important;" class="main-slider-one__title">Best Performance
                                    Marketing Course — Google Ads & Meta Ads</h2>

                                <div class="main-slider-one__description">

                                    <p class="main-slider-one__text">Master paid campaigns, conversion tracking & ROAS
                                        optimisation with live ad budgets. Get Google & Meta certified with 100% Job
                                        Guarantee.</p><!-- /.text -->

                                </div><!-- /.description -->

                                <div class="main-slider-one__button mb-3">



                                </div><!-- /.button -->

                                <h6> Our Partner </h6>

                                <div class="partner-certification">

                                    <a href="https://www.google.com/partners/agency?id=4439042709" target="_blank">

                                        <img
                                            src="https://www.gstatic.com/partners/badge/images/2022/PartnerBadgeClickable.svg" />

                                    </a>

                                    <a href="javascript:void(0);">

                                        <img src="{{ url('assets/frontend/images/resources/meta-pertner.jpg') }}">

                                    </a>

                                </div>

                            </div><!-- /.main-slider-one__content -->

                        </div><!-- /.main-slider-one__col-content -->

                        <div class="main-slider-one__col-image mt-0">

                            <div class="main-slider-one__image">

                                <div class=" form-one">

                                    <div class="form-one__group">

                                        <form id="bannerLeadCaptureForm" class="contact-page__form"
                                            action="{{ route('capture-lead')}}" method="post">
                                            @csrf
                                            @include('common.leadCaptureFormField')
                                        </form>
                                    </div>



                                </div><!-- /.main-slider-one__image__left -->

                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-3.png') }}" alt="shape"
                                    class="main-slider-one__image__shape-one slider-image">

                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-4.png') }}" alt="shape"
                                    class="main-slider-one__image__shape-two slider-image">

                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-5.png') }}" alt="shape"
                                    class="main-slider-one__image__shape-three slider-image">

                                <div class="main-slider-one__image__shape-four"></div>
                                <!-- /.main-slider-one__image__shape -->

                            </div><!-- /.main-slider-one__image -->

                        </div><!-- /.main-slider-one__col-image -->

                    </div><!-- /.row gutter-y-60 -->

                </div><!-- /.container -->

                <div class="main-slider-one__shape-one"></div><!-- /.main-slider-one__shape-one -->

                <div class="main-slider-one__shape-two"></div><!-- /.main-slider-one__shape-two -->

                <div class="main-slider-one__shape-three"></div><!-- /.main-slider-one__shape-three -->

                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-2.png') }}" alt="shape"
                    class="main-slider-one__shape-four slider-image">

            </div><!-- /.main-slider-one__item -->



        </div><!-- /.main-slider-one__carousel -->

    </section>

    <section class="faq-one faq-one--home section-space pb-5">

        <div class="container">
            <div class="row row-cols-1 row-cols-md-5 g-4 justify-content-center">
                <div class="col">
                    <div class="funfact-one__item funfact-one__item--secondary wow fadeInUp" data-wow-duration="1500ms"
                        data-wow-delay="00ms">

                        <div class="funfact-one__icon">

                            <span class="funfact-one__icon__inner"><i class="icon-instructors"></i></span>

                        </div><!-- /.funfact-one__icon -->

                        <h3 class="funfact-one__title count-box">

                            <span class="count-text" data-stop="5000" data-speed="1500">k</span>

                            <span>+</span>

                        </h3><!-- /.funfact-one__title -->

                        <p class="funfact-one__text">Trained & Placed</p><!-- /.funfact-one__text -->

                    </div><!-- /.funfact-one__item -->
                </div>
                <div class="col">
                    <div class="funfact-one__item funfact-one__item--primary wow fadeInUp" data-wow-duration="1500ms"
                        data-wow-delay="100ms">

                        <div class="funfact-one__icon">
                            <span class="funfact-one__icon__inner p-3"><img
                                    src="{{ url('assets/frontend/digital-nomad/images/pen-tool.webp') }}" alt=""
                                    class="img-fluid"></span>

                        </div>

                        <h3 class="funfact-one__title count-box">

                            <span class="count-text" data-stop="70" data-speed="1500">0</span>

                            <span>+</span>

                        </h3><!-- /.funfact-one__title -->

                        <p class="funfact-one__text">Tools</p><!-- /.funfact-one__text -->

                    </div>
                </div>
                <div class="col">
                    <div class="funfact-one__item funfact-one__item--secondary wow fadeInUp" data-wow-duration="1500ms"
                        data-wow-delay="00ms">

                        <div class="funfact-one__icon">

                            <span class="funfact-one__icon__inner p-3"><img
                                    src="{{ url('assets/frontend/digital-nomad/images/certificate-icon.webp') }}" alt=""
                                    class="img-fluid"></span>

                        </div><!-- /.funfact-one__icon -->

                        <h3 class="funfact-one__title count-box">

                            <span class="count-text" data-stop="21" data-speed="21"></span>

                            <span>+</span>

                        </h3><!-- /.funfact-one__title -->

                        <p class="funfact-one__text">Certifications</p><!-- /.funfact-one__text -->

                    </div><!-- /.funfact-one__item -->
                </div>
                <div class="col">
                    <div class="funfact-one__item funfact-one__item--primary wow fadeInUp" data-wow-duration="1500ms"
                        data-wow-delay="100ms">

                        <div class="funfact-one__icon">

                            <span class="funfact-one__icon__inner p-3"><img
                                    src="{{ url('assets/frontend/digital-nomad/images/new-job.webp') }}" alt=""
                                    class="img-fluid"></span>

                        </div><!-- /.funfact-one__icon -->

                        <h3 class="funfact-one__title count-box">

                            <span class="count-text" data-stop="100" data-speed="100">0</span>

                            <span>%</span>

                        </h3>

                        <p class="funfact-one__text">Job Guarantee</p>

                    </div>
                </div>
                <div class="col">
                    <div class="funfact-one__item funfact-one__item--secondary wow fadeInUp" data-wow-duration="1500ms"
                        data-wow-delay="00ms">

                        <div class="funfact-one__icon">

                            <span class="funfact-one__icon__inner p-3">
                                <img src="{{ url('assets/frontend/digital-nomad/images/office-building.webp') }}" alt=""
                                    class="img-fluid">
                            </span>

                        </div><!-- /.funfact-one__icon -->

                        <h3 class="funfact-one__title count-box">

                            <span class="count-text" data-stop="30" data-speed="30">30</span>

                            <span>+</span>

                        </h3><!-- /.funfact-one__title -->

                        <p class="funfact-one__text">Placement Offices</p><!-- /.funfact-one__text -->

                    </div><!-- /.funfact-one__item -->
                </div>
            </div>
        </div><!-- /.container -->
        <div class="faq-one__image-inner">
            <img src="{{ url('/assets/frontend/images/faq/faq-2-1.jpg') }}" alt="faq">
        </div><!-- /.faq-one__image-inner -->
        <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-5.png') }}" alt="shape" class="faq-one__shape-three">
    </section>

    @php
        $featuredCourse = getCourseById(1);
    @endphp

    <section class="featured_course my-5" id="featured_course">

        <div class="container">

            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                <h3 class="sec-title__title">Most Demanding <span class="sec-title__title__shape">Course</span></h3>

            </div><!-- /.sec-title -->

            <div class="row gutter-y-50 align-items-center">

                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">

                    <img src="/assets/frontend/images/digital-marketing-img.webp"
                        class="img-fluid featured_course_thumb rounded-5 me-0 me-lg-5 pe-0 pe-lg-2">

                </div><!-- /.col-lg-6 -->

                <div class="col-lg-6">

                    <div class="about-two__content">

                        <div class=" wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                            <h3 class="sec-title__title">{{ $featuredCourse->name }}</h3><!-- /.sec-title__title -->

                        </div><!-- /.sec-title -->

                        <div class="about-two__description wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                            {{ $featuredCourse->excerpt }}

                        </div><!-- /.about-two__description -->

                        <div class="course-details__info-wrapper">

                            <div class="course-details__class">

                                <span class="course-details__class__icon">

                                    <i class="icon-video"></i>

                                </span><!-- /.course-details__class__icon -->

                                <p class="course-details__class__text">{{ $featuredCourse->number_of_enrolled }} Enrolled
                                </p><!-- /.course-details__class__text -->

                            </div><!-- /.course-details__class -->

                            <div class="course-details__review">

                                <span class="course-details__review__icon">

                                    <i class="icon-star"></i>

                                </span><!-- /.course-details__review__icon -->

                                <p class="course-details__review__text"><span>5.0</span> <span>(
                                        {{ $featuredCourse->number_of_rating }} Review)</span></p>
                                <!-- /.course-details__review__text -->

                            </div><!-- /.course-details__review -->

                        </div>

                        <div class="row">

                            <div class="course_highlights">

                                {!! $featuredCourse->highlights !!}

                            </div>

                        </div>



                        <div class="about-two__button wow fadeInUp mt-3" data-wow-duration="1500ms" data-wow-delay="00ms">

                            <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">

                                <span>Enquire Now</span>

                                <span class="eduhive-btn__icon">

                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>

                                </span>

                            </a><!-- /.eduhive-btn -->

                        </div><!-- /.about-two__button -->

                    </div><!-- /.about-two__content -->

                </div>

            </div>

        </div>

    </section>

    <section class="section-master-digital-marketing">
        <div class="container">
            <div class="sec-title text-center mb-5">
                <h3 class="sec-title__title">What You'll <span class="sec-title__title__shape color-primary">Learn</span>
                </h3>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="smdk-card">
                        <!-- Body -->
                        <div class="smdk-body">
                            <h2 class="smdk-title">Everything You Need to Master Performance Marketing</h2>

                            <div class="smdk-grid">

                                <!-- Row 1 -->
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Google Search & Display Ads — Setup & Optimisation</span>
                                </div>
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Meta Ads — Facebook & Instagram Campaign Management</span>
                                </div>

                                <!-- Row 2 -->
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Performance Max & Demand Gen Campaigns</span>
                                </div>
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Conversion Tracking & Google Tag Manager Setup</span>
                                </div>

                                <!-- Row 3 -->
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Landing Page Optimisation & A/B Testing</span>
                                </div>
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Google Analytics 4 — Attribution & Reporting</span>
                                </div>

                                <!-- Row 4 -->
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">ROAS Optimisation & Bidding Strategy</span>
                                </div>
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">E-commerce Ads — Google Shopping & Meta Catalogue</span>
                                </div>

                                <!-- Row 5 -->
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">AI Tools for Ad Copy & Creative Generation</span>
                                </div>
                                <div class="smdk-item">
                                    <span class="smdk-tick">
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="9" cy="9" r="9" fill="#e8efe9" />
                                            <path d="M4.5 9.5L7.5 12.5L13.5 6" stroke="#3a5a40" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="smdk-item-text">Performance Dashboards & Client Reporting</span>
                                </div>

                            </div><!-- /smdk-grid -->
                        </div><!-- /smdk-body -->
                    </div><!-- /smdk-card -->
                </div>
            </div>
        </div>
    </section>

    <section class="section-recognized-credentials2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <h2>Industry Tools You’ll Learn </h2>
                </div>
            </div>

            <div class="row my-5">
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/chat-gpt.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/claude-logo.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/search-engine-marketing.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/meta-business-suite.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/hotjar.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/ga4-logo.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/google-tag-logo.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/mailchimp.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/veed-io.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/canva.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/wix.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-1 col-6 my-1">
                    <img src="/assets/frontend/digital-nomad/images/wordpress.webp" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <section class="section-recognized-credentials">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <h2>Industry-Recognized Certifications </h2>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-1.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-2.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-3.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-4.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-5.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2 my-2 col-6">
                    <img src="/assets/frontend/digital-nomad/images/certified-6.webp" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </section>
    <section class="course-category section-space">

        <div class="container">

            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                <h6 class="sec-title__tagline">WHY IDCM</h6>

                <h3 class="sec-title__title"><span class="sec-title__title__text">Al-enabled training. Real projects.
                    </span> <span class="sec-title__title__shape">100% Job Guarantee</span></h3><!-- /.sec-title__title -->

            </div><!-- /.sec-title -->


            <div class="row">
                <div class="col-lg-3 my-2">
                    <div class="card h-100">
                        <img src="{{ asset('assets/frontend/digital-nomad/images/expert-faculty.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Expert Faculty</h5>
                            <p class="card-text">Get practical training from real digital marketers</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 my-2">
                    <div class="card h-100">
                        <img src="{{ asset('assets/frontend/digital-nomad/images/resume-building-activity.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Resume Building Activity</h5>
                            <p class="card-text">Preparing students for corporate presentation and resume building</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 my-2">
                    <div class="card h-100">
                        <img src="{{ asset('assets/frontend/digital-nomad/images/mock-interviews.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Mock Interviews</h5>
                            <p class="card-text">Mock interview session for placement preparation</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 my-2">
                    <div class="card h-100">
                        <img src="{{ asset('assets/frontend/digital-nomad/images/industry-visits.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Industry Visits</h5>
                            <p class="card-text">To give students practical exposure on workplace</p>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">

                <div class="col-12 text-center">

                    <div class="about-two__button wow fadeInUp mt-3" data-wow-duration="1500ms" data-wow-delay="00ms">

                        <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">

                            <span>Join Now</span>

                            <span class="eduhive-btn__icon">

                                <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>

                            </span>

                        </a><!-- /.eduhive-btn -->

                    </div><!-- /.about-two__button -->

                </div>

            </div>

        </div><!-- /.container -->

        <div class="course-category__shape-one"></div><!-- /.course-category__shape-one -->

        <div class="course-category__shape-two"></div><!-- /.course-category__shape-two -->

    </section>

    <section class="testimonials-three section-space2" id="testimonials">

        <div class="testimonials-three__bg"
            style="background-image: url(/assets/frontend/images/shapes/testimonials-bg-3-1.webp);"></div>

        <div class="container">

            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                <h6 class="sec-title__tagline">our Recruiters</h6><!-- /.sec-title__tagline -->

                <h3 class="sec-title__title">Our <span class="sec-title__title__text color-primary">Top <span
                            class="sec-title__title__shape">Recruiters</span></span></h3><!-- /.sec-title__title -->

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
    <section class="cta-one">

        <div class="container">

            <div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">

                <h2 class="cta-one__title">Start Your Performance Marketing Career With IDCM</h2><!-- /.cta-one__title -->

                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">

                    <span>Get started now</span>

                    <span class="eduhive-btn__icon">

                        <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>

                    </span>

                </a><!-- /.eduhive-btn -->

            </div><!-- /.cta-one__conten -->

        </div><!-- /.container -->

        <!-- <img src="{{ url('/assets/frontend/images/resources/cta-1-1.png') }}" alt="shape" class="cta-one__image-one"> -->

        <img src="{{ url('/assets/frontend/images/resources/cta-1-2.png') }}" alt="shape" class="cta-one__image-two">

        <img src="{{ url('/assets/frontend/images/shapes/cta-shape-1-1.png') }}" alt="shape" class="cta-one__shape-one">

        <img src="{{ url('/assets/frontend/images/shapes/cta-shape-1-1.png') }}" alt="shape" class="cta-one__shape-two">

        <div class="cta-one__shape-box-one"></div><!-- /.cta-one__shape-box-one -->

        <div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
        <!-- /.cta-one__shape-box-two -->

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
    </section>
    <section class="faq-one my-5">
        <div class="container">
            <div class="row gutter-y-50">
                <div class="col-lg-12">
                    <div class="faq-one__content">
                        <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <h6 class="sec-title__tagline">faq’s</h6><!-- /.sec-title__tagline -->
                            <h3 class="sec-title__title">Got questions? <span class="sec-title__title__text color-primary">
                                    We’ve got answers.</h3>
                            <!-- /.sec-title__title -->
                        </div>
                        <div class="faq-one__accordion">
                            <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                <div class="accordion">
                                    <div class="accordion-title">
                                        <h4>What exactly will I learn in Google Ads and Meta Ads?</h4>
                                        <span class="accordion-title__icon">
                                            <i class="icon-double-arrow"></i>
                                        </span>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            You'll learn to build and manage Search, Shopping, Display, and Performance Max
                                            campaigns on Google Ads, and conversion-focused campaigns on Meta Ads Manager.
                                            Training covers campaign architecture, audience targeting, bidding strategies,
                                            A/B testing, conversion tracking setup and ROAS reporting — using real ad
                                            accounts.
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
                                                    Our most in-demand course, the Advanced Diploma in Digital Marketing, is
                                                    a
                                                    9-month program. We also offer a 6-month Diploma program and a 3-month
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
                                                    You will receive 21 industry-recognized certifications from Google,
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
                                                    Yes, placement is guaranteed. We are a unit of ICA Edu Skills, a pioneer
                                                    in
                                                    training and skill development that offers job assurance after course
                                                    completion. We have 30+ placement offices and a network of 70,000+
                                                    employers,
                                                    through which we place our students after successful completion of the
                                                    course.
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
                                                    Any candidate who has completed 10+2 is eligible to apply. No prior
                                                    experience
                                                    or specific academic stream is required.
                                                </div><!-- /.inner -->
                                            </div><!-- /.accordion-content -->
                                        </div>
                                        <div class="accordion">
                                            <div class="accordion-title">
                                                <h4>How do you prepare students for jobs and placements?</h4>
                                                <span class="accordion-title__icon">
                                                    <i class="icon-double-arrow"></i>
                                                </span>
                                            </div><!-- /.accordion-title -->
                                            <div class="accordion-content">
                                                <div class="inner">
                                                    We provide complete job-oriented training through our in-house lab
                                                    facility,
                                                    where students gain hands-on experience with various digital marketing
                                                    concepts,
                                                    tools, and live projects. We also conduct dedicated sessions on resume
                                                    building
                                                    and corporate presentation skills, along with monthly mock interviews to
                                                    prepare
                                                    students for real-world hiring processes. Additionally, students receive
                                                    a
                                                    6-month paid internship opportunity and industry visits for practical
                                                    exposure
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
    </footer>

    </div>

    </div>
@endsection