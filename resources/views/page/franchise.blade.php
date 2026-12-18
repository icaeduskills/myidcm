@extends('layouts.main')

    @section('content')

    <section class="franchise-banner">
        <div class="container">
            <div class="page-header__content">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <ul class="eduhive-breadcrumb list-unstyled">
                            <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="/">Home</a></li>
                            <li><span>Franchise Opportunity</span></li>
                        </ul>
                        <h1 class="page-header__title mb-2">Franchise Opportunity</h1>
                        <p>Join IDCM as a Franchise and grow with India’s leading Digital Marketing Training Institute. Be a part of our noble mission to create ‘Skilled Manpower’ by empowering job-focused youth across India and making them employable through affordable education.</p>
                        <div class="row">
                            <div class="col-lg-4 col-md-4">
                                <div class="my-2">
                                    <div class="opportunity-option">
                                        <img src="{{ url('assets/frontend/images/student.svg') }}" alt="" class="img-fluid">
                                        <h4>8K+ <br><span>Satisfied Students</span></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4">
                                <div class="my-2">
                                    <div class="opportunity-option">
                                        <img src="{{ url('assets/frontend/images/office.svg') }}" alt="" class="img-fluid">
                                        <h4>30+ <br><span>Placement Offices</span></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4">
                                <div class="my-2">
                                    <div class="opportunity-option">
                                        <img src="{{ url('assets/frontend/images/employers.svg') }}" alt="" class="img-fluid">
                                        <h4>70K+ <br><span>Registered Employers</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="franchise-right-imgbar">
                            <img src="{{ url('assets/frontend/images/franchise-right-img.webp') }}" alt="" class="img-fluid franchise-right-img">
                            <img src="{{ url('assets/frontend/images/banner-right-img-obj.svg') }}" alt="" class="banner-right-img-obj1">
                            <img src="{{ url('assets/frontend/images/banner-right-img-obj.svg') }}" alt="" class="banner-right-img-obj2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ url('assets/frontend/images/banner-top-obj.svg') }}" alt="" class="banner-top-obj">
        <img src="{{ url('assets/frontend/images/banner-obj.webp') }}" alt="" class="banner-obj">
    </section>

    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="sec-title__tagline">Why choose us</h2>
                    <h3 class="sec-title__title">Why <span class="sec-title__title__text">IDCM Partner</span></h3>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-4 col-md-6 my-4">
                    <div class="info-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/satisfaction.webp') }}" alt="Icon">
                        </div>
                        <h3>Strong Legacy & Proven Expertise</h3>
                        <p>
                            With over 26 years of experience in skill development and digital education, IDCM stands as a trusted brand shaping the careers of thousands of students across India. Partnering with us means joining a legacy of excellence and impact.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 my-4">
                    <div class="info-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/artificial-intelligence.webp') }}" alt="Icon">
                        </div>
                        <h3>Industry-Aligned, AI Powered Curriculum</h3>
                        <p>Our cutting-edge, AI-driven digital marketing programs are designed to meet real industry needs. We equip learners with the latest tools, trends, and hands-on experience, ensuring strong student demand and long-term relevance.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 my-4">
                    <div class="info-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/collaboration.webp') }}" alt="Icon">
                        </div>
                        <h3>End-to-End Franchise Support</h3>
                        <p>From infrastructure planning and staff training to marketing, admissions, and operational guidance — IDCM provides 360° support to help you build and grow your center with confidence.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 my-4">
                    <div class="info-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/diagram.webp') }}" alt="Icon">
                        </div>
                        <h3>High-Growth, Purpose-Driven Opportunity</h3>
                        <p>Digital marketing is one of the fastest-growing sectors today. As an IDCM franchise partner, you not only tap into a profitable business model but also contribute to empowering India’s youth with employable skills.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 my-4">
                    <div class="info-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/investment.webp') }}" alt="Icon">
                        </div>
                        <h3>Low Investment, High ROI</h3>
                        <p>With an affordable investment model and strong brand value, IDCM franchises enjoy high returns and long-term sustainability in a rapidly growing digital education sector.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="franchise-about">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-4">
                    <div class="my-4">
                        <img src="{{ url('assets/frontend/images/franchise-about-img.webp') }}" alt="Icon" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="my-4">
                        <h2 class="sec-title__title">About  <span class="sec-title__title__text">IDCM</span></h2>
                        <p>In today’s AI-driven world, digital marketing has evolved beyond traditional methods — it’s now powered by intelligence, automation, and data. Every business, whether large or small, needs skilled professionals who can harness AI to drive growth. At IDCM, we go beyond theory to deliver real-world, hands-on training using cutting-edge AI tools and live projects. Our mission is not just to teach digital marketing, but to empower you with the skills, confidence, and mindset to lead and excel in the ever-evolving digital landscape.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="model-bar">
        <img src="{{ url('assets/frontend/images/model-top-left.svg') }}" alt="Icon" class="model-top-right">
        <img src="{{ url('assets/frontend/images/model-top-right.svg') }}" alt="Icon" class="model-bottom-right">
        <img src="{{ url('assets/frontend/images/model-top-right.svg') }}" alt="Icon" class="model-top-left">
        <div class="model-bottom-right"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="sec-title__title text-white">IDCM Franchise Model</h2>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="model-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/franchise.webp') }}" alt="Icon">
                        </div>
                        <h3>Franchise Investment: ₹20–25 Lakhs</h3>
                        <p>Partner with IDCM, one of the best digital marketing institutes, to build a strong and sustainable business backed by 26 years of proven industry expertise. Empower students and professionals with real-world skills while growing a profitable venture.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="model-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/trustworthiness.webp') }}" alt="Icon">
                        </div>
                        <h3>Be Your Own Boss with a Trusted Brand</h3>
                        <p>Run your own business with the backing of a nationally recognized institute. Our AI-powered, activity-based curriculum ensures engaging learning experiences and strong market demand.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="model-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/compliance.webp') }}" alt="Icon">
                        </div>
                        <h3>Space Requirement: 1000–2500 Sq. Ft.</h3>
                        <p>Start your franchise with minimal space and maximum support. Backed by the support and legacy of ICA Edu Skills—our parent company, IDCM provides everything you need to set up and grow smoothly.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="model-card">
                        <div class="icon-box">
                            <img src="{{ url('assets/frontend/images/verify.webp') }}" alt="Icon">
                        </div>
                        <h3>A Legacy of Trust and Nationwide Presence</h3>
                        <p>With 26 years of experience and a wide national footprint, IDCM offers a powerful blend of trust, innovation, and opportunity in the fast-growing digital marketing space.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="sec-title__title mb-5">Benefits <span class="sec-title__title__text">of IDCM Franchise</span></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">AI-powered, industry-relevant digital marketing curriculum.</span>
                    </div>
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">Comprehensive faculty training and ongoing operational support.</span>
                    </div>
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">Live Projects, Internship and Placement Assurance programs.</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">Access to proven business models and marketing strategies.</span>
                    </div>
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">Dedicated franchise support team for smooth operations</span>
                    </div>
                    <div class="benefits-box mb-3">
                        <span class="icon-circle">
                            <i class="icon-double-arrow"></i>
                        </span>
                        <span class="benefits-text">Continuous innovation and course updates to stay future-ready.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>




        

@endsection