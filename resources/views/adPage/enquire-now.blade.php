@extends('layouts.ad-main')
    @section('content')  
    <!-- Start of Header section
        ============================================= -->
    <div class="home-main-header">
        <div class="topbar">
            <div class="container-fluid">
                <div class="topbar__inner">

                </div><!-- /.topbar__inner -->
            </div><!-- /.container-fluid -->
        </div><!-- /.topbar -->
    </div>
    <!-- Start of Header section
        ============================================= -->
    <section class="main-slider-one" id="home">
        <div class="main-slider-one__carousel eduhive-owl__carousel eduhive-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-1.png') }}" alt="shape" class="main-slider-one__content__shape slider-image">
                                <div class="banner-logo main-header__logo logo-retina">
                                    <a href="javascript:void(0)">
                                        <img src="{{ url('assets/logo/logo.gif') }}" alt="eduhive HTML" width="209">
                                    </a>
                                </div><!-- /.main-header__logo -->
                                <h2 style="font-size: 38px!important;" class="main-slider-one__title">Learn AI Powered Digital Marketing</h2><!-- /.title -->
                                <div class="main-slider-one__description">
                                    <p class="main-slider-one__text">SEO + GEO | SMO | Google Ads | Meta Ads | Programmatic Advertising | App Store Optimization | Branding | Content Marketing | Email Marketing | E-Commerce Marketing | Conversion Rate Optimization</p><!-- /.text -->
                                </div><!-- /.description -->
                            </div><!-- /.main-slider-one__content -->
                        </div><!-- /.main-slider-one__col-content -->
                        <div class="main-slider-one__col-image mt-70">
                            <div class="main-slider-one__image">
                                <div class=" form-one">
                                    <div class="form-one__group">
                                        <form id="bannerLeadCaptureForm" class="contact-page__form" action="{{ route('capture-lead')}}" method="post" >
                                            @csrf
                                            @include('common.leadCaptureFormField')
                                        </form>
                                        
                                        <h2 style="font-size: 26px!important; margin-top: 25px!important;" class="text-center" class="main-slider-one__title"><strong>Call Now:</strong> <a href="tel:{{ get_theme_setting('mobile') }}">+91 {{ get_theme_setting('mobile') }}</a></h2>
                                    </div>
                                    
                                </div><!-- /.main-slider-one__image__left -->
                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-3.png') }}" alt="shape" class="main-slider-one__image__shape-one slider-image">
                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-4.png') }}" alt="shape" class="main-slider-one__image__shape-two slider-image">
                                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-5.png') }}" alt="shape" class="main-slider-one__image__shape-three slider-image">
                                <div class="main-slider-one__image__shape-four"></div><!-- /.main-slider-one__image__shape -->
                            </div><!-- /.main-slider-one__image -->
                        </div><!-- /.main-slider-one__col-image -->
                    </div><!-- /.row gutter-y-60 -->
                </div><!-- /.container -->
                <div class="main-slider-one__shape-one"></div><!-- /.main-slider-one__shape-one -->
                <div class="main-slider-one__shape-two"></div><!-- /.main-slider-one__shape-two -->
                <div class="main-slider-one__shape-three"></div><!-- /.main-slider-one__shape-three -->
                <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-2.png') }}" alt="shape" class="main-slider-one__shape-four slider-image">
            </div><!-- /.main-slider-one__item -->
        
        </div><!-- /.main-slider-one__carousel -->
    </section><!-- /.main-slider-one -->

@php
    $featuredCourse = getCourseById(1);
@endphp

@endsection