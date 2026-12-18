@extends('layouts.main')
@section('content')
    <section class="main-slider-one" id="home">
        <div class="active">
            <div class="main-slider-one__item">
                <div class="container">
                    <div class="row gutter-y-60 align-items-center">
                        <div class="main-slider-one__col-content">
                            <div class="main-slider-one__content">
                                <p class="main-slider-one__sub-title">No more anxiety for getting a Job.</p>
                                <!-- /.sub-title -->
                                <h1 style="font-size: 42px!important;" class="main-slider-one__title">Digital Marketing
                                    Institute : Designed <br />For<span class="main-slider-one__title__text"> Job-Ready
                                        Skills</span>
                                </h1><!-- /.title -->
                                <div class="main-slider-one__description">
                                    <p class="main-slider-one__text">Your career at India's leading Digital Marketing
                                        Institute starts here with 100% Job guarantee, Paid Internships, and 36+ Live
                                        Projects.
                                    </p><!-- /.text -->
                                </div><!-- /.description -->
                                <h6> Our Partners </h6>
                                <div class="partner-certification">
                                    <a href="https://www.google.com/partners/agency?id=4439042709" target="_blank">
                                        <img src="https://www.gstatic.com/partners/badge/images/2022/PartnerBadgeClickable.svg"
                                            alt="Google Partner" class="border-1" />
                                    </a>
                                    <a href="javascript:void(0)" target="_blank" class="d-none d-lg-block">
                                        <img src="{{ url('assets/frontend/images/resources/meta-pertner.jpg') }}"
                                            alt="Meta Partner" />
                                    </a>
                                    <a href="javascript:void(0)" target="_blank" class="d-block d-lg-none">
                                        <img src="{{ url('assets/frontend/images/resources/meta-pertner-sm.jpg') }}"
                                            alt="Meta Partner" class="border border-secondary" />
                                    </a>
                                </div>
                                <div class="main-slider-one__button">
                                    <a href="#lead-generate-popup"
                                        class="main-slider-one__btn-1 eduhive-btn open-popup-link">
                                        <span>Book A Demo Class</span>
                                        <span class="eduhive-btn__icon">
                                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                        </span>
                                    </a><!-- /.eduhive-btn -->
                                    <a href="{{ url('/courses') }}"
                                        class="main-slider-one__btn-2 eduhive-btn eduhive-btn--border">
                                        <span>Explore courses</span>
                                        <span class="eduhive-btn__icon">
                                            <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                        </span>
                                    </a><!-- /.eduhive-btn -->
                                </div><!-- /.button -->
                            </div><!-- /.main-slider-one__content -->
                        </div><!-- /.main-slider-one__col-content -->
                        <div class="main-slider-one__col-image">
                            <div class="main-slider-one__image">
                                <div class="main-slider-one__image__left">
                                    <div class="main-slider-one__image__one">
                                        <div class="main-slider-one__image__one__inner">
                                            <img src="assets/frontend/images/main-slider/main-slider-1-1.webp"
                                                alt="slider image" class="slider-image">
                                        </div><!-- /.main-slider-one__image__one__inner -->
                                        <div class="total-student">
                                            <div class="total-student__inner">
                                                <div class="total-student__image">
                                                    <img src="assets/frontend/images/main-slider/main-slider-student-1-1.png"
                                                        alt="student" class="slider-image">
                                                    <img src="assets/frontend/images/main-slider/main-slider-student-1-2.png"
                                                        alt="student" class="slider-image">
                                                </div><!-- /.total-student__image -->
                                                <h4 class="total-student__text count-box">
                                                    <span class="count-text" data-stop="8"
                                                        data-speed="1500">0</span><span>K+ <br> Students</span>
                                                </h4><!-- /.total-student__text -->
                                            </div><!-- /.total-student__inner -->
                                        </div><!-- /.total-student -->
                                    </div><!-- /.main-slider-one__image__one -->
                                </div><!-- /.main-slider-one__image__left -->
                                <div class="main-slider-one__image__right">
                                    <div class="main-slider-one__image__two">
                                        <img src="assets/frontend/images/main-slider/main-slider-1-2.webp"
                                            alt="slider image" class="slider-image">
                                    </div><!-- /.main-slider-one__image__two -->
                                    <div class="main-slider-one__image__three">
                                        <img src="assets/frontend/images/main-slider/main-slider-1-3.webp" alt="slider image" class="slider-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="main-slider-one__shape-three"></div><!-- /.main-slider-one__shape-three -->
            </div><!-- /.main-slider-one__item -->
        </div><!-- /.main-slider-one__carousel -->
    </section><!-- /.main-slider-one -->
    @include('common.featuredCourse')

    @include('common.courses')

    <!-- <section class="about-one section-space" id="about">
        <div class="about-one__bg" style="background-image: url(assets/frontend/images/shapes/about-bg-1-1.webp);"></div>
        <div class="container">
            <div class="row gutter-y-50 align-items-center">
                <h3> About Us</h3>
            </div>
        </div>
    </section> -->

    <section class="about-one section-space" id="about">
        <div class="about-one__bg" style="background-image: url(assets/frontend/images/shapes/about-bg-1-1.webp);"></div>
        <div class="container">
            <div class="row gutter-y-50 align-items-center">
                <h3> About Us</h3>
            </div><!-- /.row gutter-y-50 -->
            <div class="row gutter-y-50 align-items-center">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                    <div class="about-one__image">
                        <div class="about-one__image__one">
                            <img src="{{ url('assets/frontend/images/about/about-1-1.webp')}}" alt="about">
                            <div class="about-one__video">
                                <a href="" class="about-one__video__btn video-btn video-popup">
                                    <i class="icon-play"></i>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </a><!-- /.about-one__video-btn -->
                                <p class="about-one__video__text">play now</p><!-- /.about-one__video__text -->
                            </div><!-- /.about-one__video -->
                        </div><!-- /.about-one__image__one -->
                        <div class="about-one__image__two">
                            <img src="{{ url('assets/frontend/images/about/about-1-2.webp')}}" alt="about">
                        </div><!-- /.about-one__image__two -->
                        <!-- <div class="about-one__image__circle">
                            <div class="about-one__image__circle__inner"></div>
                        </div> -->
                    </div><!-- /.about-one__image -->
                </div>
                <div class="col-lg-6">
                    <div class="about-one__content">
                        <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <h6 class="sec-title__tagline">DIGITAL MARKETER’S ADVANTAGE?</h6><!-- /.sec-title__tagline -->
                            <h3 class="sec-title__title">Why This
                                <span class="sec-title__title__text">
                                    Digital Marketing Institute
                                </span>
                                Helps
                                <span class="sec-title__title__shape">
                                    You Get Hired Faster
                                </span>
                            </h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <div class="about-one__description wow fadeInUp" data-wow-duration="1500ms">
                            <div class="about-one__text">
                                <h5 class="about-one__text__title">Work On Real Client Projects</h5>
                                <p class="about-one__text__description">You don’t practice on dummy assignments. You work on
                                    36+ live campaigns for real
                                    businesses. Real budgets. Real performance metrics. By the third month, you’ll be
                                    managing Google Ads and social media accounts professionally.</p>
                            </div>
                        </div><!-- /.about-one__description -->
                        <div class=" wow fadeInUp" data-wow-duration="1500ms">
                            <ul class="about-one__info list-unstyled">
                                <li>
                                    <span class="about-one__info__icon"><i class="icon-right-up"></i></span>
                                    Work On Real Client Projects
                                </li>
                                <li>
                                    <span class="about-one__info__icon"><i class="icon-right-up"></i></span>
                                    Earn During Your Internship
                                </li>
                                <li>
                                    <span class="about-one__info__icon"><i class="icon-right-up"></i></span>
                                    Learn From Industry Professionals
                                </li>
                                <li>
                                    <span class="about-one__info__icon"><i class="icon-right-up"></i></span>
                                    70+ Digital Automation Tools
                                </li>
                                <li>
                                    <span class="about-one__info__icon"><i class="icon-right-up"></i></span>
                                    100% Job Guarantee + Placement Support
                                </li>
                            </ul>
                            </ul><!-- /.about-one__info list-unstyled -->
                            <div class=" mt-3">
                                <a href="#lead-generate-popup"
                                    class="about-one__btn eduhive-btn eduhive-btn--border open-popup-link">
                                    <span>Talk to Our Experts</span>
                                    <span class="eduhive-btn__icon">
                                        <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                    </span>
                                </a><!-- /.eduhive-btn -->
                            </div><!-- /.about-one__button -->
                        </div><!-- /.about-one__inner -->
                    </div><!-- /.about-one__content -->
                </div>
            </div><!-- /.row gutter-y-50 -->
        </div>
    </section><!-- /.about-one section-space -->

    <section class="faq-one section-space">
        <div class="container">
            <div class="row gutter-y-50">
                <div class="col-lg-6">
                    <div class="faq-one__content">
                        <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <h3 class="sec-title__title">Why choose <span class="sec-title__title__text"><span
                                        class="sec-title__title__shape">IDCM</span></span></h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <div class="faq-one__accordion">
                            <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                <div class="accordion active wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>Discovering Talents</h4>
                                        <span class="accordion-title__icon">
                                            <i class="icon-double-arrow"></i>
                                        </span>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>The Digital Industry demands creative minds. We help bring out the hidden
                                                creator within you.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>Industry Projects</h4>
                                        <span class="accordion-title__icon">
                                            <i class="icon-double-arrow"></i>
                                        </span>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>Industries look for real-world work experience. We put you on industry
                                                projects that set you apart.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>Earn While You Learn</h4>
                                        <span class="accordion-title__icon">
                                            <i class="icon-double-arrow"></i>
                                        </span>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>Enjoy hands-on experience and start earning as you master new skills with our
                                                paid internship.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                            </div><!-- /.faq-accordion -->
                        </div><!-- /.faq-one__accordion -->
                    </div><!-- /.faq-one__content -->
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                    <div class="faq-one__image">
                        <div class="faq-one__image__one">
                            <div class="faq-one__image__one__inner">
                                <img src="assets/frontend/images/faq/faq-1-1.webp" alt="faq 1">
                            </div><!-- /.faq-one__image__one__inner -->
                            <div class="faq-one__image__shape-box" style="background-image: url('assets/frontend/images/why-choose-obj.webp');"></div><!-- /.faq-one__image__shape-box -->
                        </div><!-- /.faq-one__image__one -->
                        <div class="faq-one__image__two">
                            <img src="assets/frontend/images/faq/faq-1-2.webp" alt="faq 2">
                        </div><!-- /.faq-one__image__two -->
                    </div><!-- /.faq-one__image -->
                </div>
            </div><!-- /.row gutter-y-50 -->
        </div>
    </section><!-- /.faq-one section-space -->

    <section class="cta-one">
        <div class="container">
            <div class="cta-one__content wow fadeInUp" data-wow-duration="1500ms">
                <h2 class="cta-one__title">Start Your Career In Digital Marketing Today Work with top companies
                    <br />
                    or build your own digital business.
                </h2>
                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                    <span>Get Started Now</span>
                    <span class="eduhive-btn__icon">
                        <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                    </span>
                </a><!-- /.eduhive-btn -->
            </div><!-- /.cta-one__conten -->
        </div>
        
        <div class="cta-one__shape-box-two wow fadeInRight" data-wow-duration="1500ms"></div>
        <!-- /.cta-one__shape-box-two -->
    </section><!-- /.cta-one -->

    <section class="testimonials-three section-space2" id="testimonials">
        <div class="testimonials-three__bg"
            style="background-image: url(assets/frontend/images/shapes/testimonials-bg-3-1.webp);">
        </div><!-- /.testimonials-three__bg -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <h3 class="sec-title__title">Our <span class="sec-title__title__text">Top <span
                                    class="sec-title__title__shape">Recruiters</span></span></h3><!-- /.sec-title__title -->
                        <p>We connect you with top companies, and our dedicated placement assistance helps you land your
                            dream job in the digital marketing industry. Our strong ties with leading recruiters ensure IDCM
                            Alumni are highly sought after for cutting-edge job roles.</p>
                    </div><!-- /.sec-title -->
                </div>
                <div class="col-md-8">
                    <ul class="recruiters ps-0 ps-lg-5">
                        @foreach(getRecruiters() as $key => $recruiter)
                            <div class="placement-redious-grid">
                                <span class="placement-grid-img">
                                    <img src="{{ getSizedImage($recruiter->featured_image) }}" alt="{{ $recruiter->name }}"
                                        class="width-100">
                                </span>
                            </div>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section><!-- /.testimonials-three section-space2 -->

    <section class="instructors-one section-space2" id="instructors">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                <h6 class="sec-title__tagline">Success Stories</h6><!-- /.sec-title__tagline -->
                <h3 class="sec-title__title">Our <span class="sec-title__title__text"><span
                            class="sec-title__title__shape">students</span></span> say it best!</h3>
                <!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <div class="row">
                <div class="col-md-3">
                    <div class="alumni-intro-card">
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
                    </div>
                </div><!-- /.item -->
                <div class="col-md-3">
                    <div class="alumni-intro-card">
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
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="alumni-intro-card">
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
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="alumni-intro-card">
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
                    </div>
                </div>
            </div><!-- /.instructors-one__carousel -->
        </div>
    </section><!-- /.instructors-one section-space2 -->


@endsection