@extends('layouts.main')
@section('content')
<section class="page-header">
    <div class="container">
        <div class="page-header__content">
            <div class="row">
                <div class="col-md-8">
                    <ul class="eduhive-breadcrumb list-unstyled">
                        <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="/">Home</a></li>
                        <li><span>{{ $contentMain->name }}</span></li>
                    </ul><!-- /.eduhive-breadcrumb list-unstyled -->
                    <h1 class="page-header__title mb-3">{{ $contentMain->name }}</h1>
                    <h6>{!! $contentMain->description !!}</h2>
                </div>
            </div>
        </div><!-- /.page-header__content -->
    </div><!-- /.container -->
    <img src="assets/frontend/images/shapes/page-header-shape-1.png" alt="shape" class="page-header__shape-one">
    <img src="assets/frontend/images/shapes/page-header-shape-2.png" alt="shape" class="page-header__shape-two">
    <div class="page-header__shape-three"></div><!-- /.page-header__shape-three -->
    <div class="page-header__shape-four"></div><!-- /.page-header__shape-four -->
</section><!-- /.page-header -->


<section class="all-placed-student my-5">
    <div class="container">
        <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
            <h3 class="sec-title__title"><span>Students'</span> <span class="sec-title__title__shape sec-title__title__text"> Success Stories</span></h3><!-- /.sec-title__title -->
            <h5> Explore how IDCM students stepped into rewarding careers across digital marketing roles. </h5>
        </div><!-- /.sec-title -->
        <div class="success-bar">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-4">
                    <img src="{{ url('assets/frontend/images/placements/sukhamoy-chowdhury.webp') }}" alt="" class="img-fluid rounded-4">
                </div>
                <div class="col-md-7">
                    <h3 class="mb-4 fs-2 fw-bold">From ₹16,000 to ₹20,000 – A Journey of Growth and Success!</span></h3>
                    <hr>
                    <p class="fs-5">Sukhamoy Chowdhury’s career journey reflects his dedication and growth. Starting with a salary of ₹16,000 in February 2025, he advanced to ₹20,000 per month by August 2025 as a Digital Marketing Specialist at Dr. Nagwani Medfoods Pvt. Ltd. Trained and guided by IDCM, he continues to build a strong future in digital marketing.</p>
                </div>
            </div>
        </div>
        <div class="success-bar mt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-7">
                    <h3 class="mb-4 fs-1 fw-bold">A Leap Forward – Muskan’s Salary Growth from ₹12K to ₹20K</span></h3>
                    <hr>
                    <p class="fs-5">Muskan Kothari’s growth story is an example of determination and skill. Starting with a salary of ₹12,000 in February, she advanced to ₹20,000 by August after being placed as a PPC Expert at Thatware LLP. Her journey proves how the right training and guidance can accelerate career success in digital marketing.</p>
                </div>
                <div class="col-md-4">
                    <img src="{{ url('assets/frontend/images/placements/muskan-kothari.webp') }}" alt="" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
        <div class="success-bar mt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-4">
                    <img src="{{ url('assets/frontend/images/placements/shakib-ali.webp') }}" alt="" class="img-fluid rounded-4">
                </div>
                <div class="col-md-7">
                    <h3 class="mb-4 fs-1 fw-bold">Shakib Alii: Rising as a SEO Analyst at Digital Avengers</span></h3>
                    <hr>
                    <p class="fs-5">Shakib Ali’s journey shows how determination and the right training can accelerate career growth. Starting at ₹10,000 in July 2024, he advanced to ₹20,000 by April 2025 after being placed as a Search Engine Optimization Analyst at Digital Avengers</p>
                </div>
            </div>
        </div>
        <div class="success-bar mt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-7">
                    <h3 class="mb-4 fs-1 fw-bold">Bishal’s Success Story: Fast Growth in Just 6 Months</span></h3>
                    <hr>
                    <p class="fs-5">Bishal Bera’s commitment, combined with IDCM’s hands-on training, helped him accelerate his career — increasing his salary from ₹12,000 to ₹15,000 within just six months after securing a role as an SEO Executive at ICA Edu Skill through Thatware LLP</p>
                </div>
                <div class="col-md-4">
                    <img src="{{ url('assets/frontend/images/placements/bishal-bera.webp') }}" alt="" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials-one section-space" id="testimonials">

    <div class="container">

        <div class="row gutter-y-50">

            <div class="col-xl-4">

                <div class="testimonials-one__content">

                    <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                        <h6 class="sec-title__tagline">Students' Experiences</h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title">Pick <span class="sec-title__title__shape"><span class="sec-title__title__text">On IDCM</span></span></h3><!-- /.sec-title__title -->

                    </div><!-- /.sec-title -->

                    <div class="testimonials-one__description wow fadeInUp" data-wow-duration="1500ms">

                        <p class="testimonials-one__text">Our students don't just learn, they celebrate about their experience!</p><!-- /.testimonials-one__text -->

                    </div><!-- /.testimonial-one__description -->

                    <div class="testimonials-one__custome-navs"></div><!-- /.testimonials-one__custome-navs -->

                </div><!-- /.testimonials-one__content -->

            </div><!-- /.col-xl-4 -->

            <div class="col-xl-8">

                <div class="eduhive-stretch-element-inside-column">

                    <div class="testimonials-one__carousel eduhive-owl__carousel eduhive-owl__carousel--with-shadow owl-theme owl-carousel" data-owl-options='{

                "items": 1,

                "margin": 30,

                "smartSpeed": 700,

                "loop": true,

                "autoplay": 600,

                "nav": true,

                "navContainer": ".testimonials-one__custome-navs",

                "dots": false,

                "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],

                "responsive":{

                    "0":{

                        "items": 1,

                        "margin": 10

                    },

                    "576":{

                        "items": 1.5

                    },

                    "768":{

                        "items": 1.8

                    },

                    "992":{

                        "items": 2.6

                    },

                    "1200":{

                        "items": 2.3

                    },

                    "1360":{

                        "items": 2.3

                    },

                    "1536":{

                        "items": 2.5

                    },

                    "1600":{

                        "items": 2.7

                    },

                    "1800":{

                        "items": 2.94

                    }

                }

                }'>

                        @foreach(getTestimonials() as $testimonial)

                            <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                                <div class="testimonial-card">

                                    <div class="testimonial-card__top">

                                        <div class="testimonial-card__image">

                                            <img src="{{ (isset($testimonial->featured_image))?getSizedImage($testimonial->featured_image):'https://dummyimage.com/150x150' }}" alt="{{ $testimonial->name }}">

                                            <span class="testimonial-card__icon"><i class="icon-quote-2"></i></span><!-- /.testimonial-card__icon -->

                                        </div><!-- /.testimonial-card__image -->

                                        <div class="testimonial-card__identity">

                                            <h5 class="testimonial-card__name">{{ $testimonial->name }}</h5>

                                            <p class="testimonial-card__designation">{{ $testimonial->dasignation }}</p>

                                        </div><!-- /.testimonial-card__identity -->

                                    </div><!-- /.testimonial-card__top -->

                                    <div class="testimonial-card__content">

                                        <div class="testimonial-card__quote">

                                            {!! $testimonial->comment !!}

                                        </div><!-- /.testimonial-card__quote -->

                                        <div class="eduhive-ratings">

                                            <span class="eduhive-ratings__icon">

                                                <i class="fa fa-star"></i>

                                            </span><!-- /.eduhive-ratings__icon -->

                                            <span class="eduhive-ratings__icon">

                                                <i class="fa fa-star"></i>

                                            </span><!-- /.eduhive-ratings__icon -->

                                            <span class="eduhive-ratings__icon">

                                                <i class="fa fa-star"></i>

                                            </span><!-- /.eduhive-ratings__icon -->

                                            <span class="eduhive-ratings__icon">

                                                <i class="fa fa-star"></i>

                                            </span><!-- /.eduhive-ratings__icon -->

                                            <span class="eduhive-ratings__icon">

                                                <i class="fa fa-star"></i>

                                            </span><!-- /.eduhive-ratings__icon -->

                                        </div><!-- /.product-ratings -->

                                    </div><!-- /.testimonial-card__content -->

                                </div><!-- /.testimonial-card -->

                            </div><!-- /.owl-slide-item-->

                        @endforeach

                    </div><!-- /.testimonials-one__carousel -->

                </div><!-- /.eduhive-stretch-element-inside-column -->

            </div><!-- /.col-xl-8 -->

        </div><!-- /.row gutter-y-50 -->

    </div><!-- /.container -->

    <img src="/assets/frontend/images/shapes/testimonials-shape-1-1.png" alt="shape" class="testimonials-one__shape">

    <div class="testimonials-one__shape-box"></div><!-- /.testimonials-one__shape-box -->

</section><!-- /.testimonials-one section-space -->

@if($contentMain->faqs != null)
<section class="faq-one my-5">

    <div class="container">

        <div class="row gutter-y-50">

            <div class="col-lg-12">

                <div class="faq-one__content">

                    <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                        <h6 class="sec-title__tagline">faq’s</h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title">We Are Always Ensure <span class="sec-title__title__text">Best <br> Course</span> For <span class="sec-title__title__shape">Your Learning</span></h3><!-- /.sec-title__title -->

                    </div><!-- /.sec-title -->

                    <div class="faq-one__accordion">

                        <div class="eduhive-accordion" data-grp-name="eduhive-accordion">

                            @foreach(getFaqsById($contentMain->faqs) as $faq)

                            <div class="accordion wow fadeInUp" data-wow-duration="1500ms">

                                <div class="accordion-title">

                                    <h4>{{ $faq->question }}</h4>

                                    <span class="accordion-title__icon">

                                        <i class="icon-double-arrow"></i>

                                    </span>

                                </div><!-- /.accordion-title -->

                                <div class="accordion-content">

                                    <div class="inner">

                                        {!! $faq->answer !!}

                                    </div><!-- /.inner -->

                                </div><!-- /.accordion-content -->

                            </div>

                            @endforeach

                        </div><!-- /.faq-accordion -->

                    </div><!-- /.faq-one__accordion -->

                </div><!-- /.faq-one__content -->

            </div>

        </div><!-- /.row gutter-y-50 -->

    </div><!-- /.container -->

    <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-1.png')}}" alt="shape" class="faq-one__shape-one">

    <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-4.png')}}" alt="shape" class="faq-one__shape-two">

</section><!-- /.faq-one section-space -->
@endif



@endsection