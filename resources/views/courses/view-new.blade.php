@extends('layouts.main')

@section('content')

<!-- BREADCRUMB HEADER -->

<!-- <section class="page-header pt-9">
    <div class="container">
        <div class="page-header__content">
            <ul class="eduhive-breadcrumb list-unstyled">
                <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="{{ url('/') }}">Home</a></li>
                <li><span><a href="">Courses</a></span></li>
                <li><span>Advanced Digital Marketing Course with AI</span></li>
            </ul>
        </div>
    </div>
</section> -->

<!-- STICKY SUBNAV -->

<div class="bg-green sub-nav sticky-nav nav-fixed">
    <div class="container">
        <div class="course-details__main-tab-box">
            <ul class="tab-buttons d-none d-lg-flex flex-row flex-nowrap list-unstyled m-0 justify-content-center">
                <li class="tab-btn">
                    <a href="#overview" class="text-decoration-none">Overview</a>
                </li>
                <li class="tab-btn">
                    <a href="#future" class="text-decoration-none">AI Future</a>
                </li>
                <li class="tab-btn">
                    <a href="#curriculum" class="text-decoration-none">Curriculum</a>
                </li>
                <li class="tab-btn">
                    <a href="#journey" class="text-decoration-none">Your Journey</a>
                </li>
                <li class="tab-btn">
                    <a href="#roles" class="text-decoration-none">Career Roles</a>
                </li>
                <li class="tab-btn">
                    <a href="#support" class="text-decoration-none">Career Support</a>
                </li>
                <li class="tab-btn">
                    <a href="#faq" class="text-decoration-none">FAQ</a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- HERO SECTION -->
<section class="course-details" id="overview">
    <div class="container">
        <div class="row gutter-y-40">
            <div class="col-xl-7 col-lg-7">
                <div class="course-details__inner">
                    <div class="page-header__content">
                        <ul class="eduhive-breadcrumb list-unstyled mb-3">
                            <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="{{ url('/') }}">Home</a></li>
                            <li><span><a href="">Courses</a></span></li>
                            <li><span>{{ $contentMain->navigation_bar }}</span></li>
                        </ul>
                    </div>
                    <span class="badge bg-info text-white px-3 py-2 rounded-pill mb-3">Digital Marketing + AI &middot; Kolkata, Palakkad, Delhi</span>
                    <h1>{{ $contentMain->page_title }}</h1>
                    <p class="course-details__description__text text-black">{{ $contentMain->excerpt }}</p>
                    <div class="course-details__info-wrapper d-flex flex-wrap gap-3 my-3">
                        <!--<div class="course-details__review d-flex align-items-center gap-1">-->
                        <!--    <span class="course-details__review__icon text-warning"><i class="icon-star"></i></span>-->
                        <!--    <p class="course-details__review__text m-0"><span>{{ isset($contentMain->rating) ? $contentMain->rating : '4.8' }}</span> <span>({{ isset($contentMain->number_of_rating) ? $contentMain->number_of_rating : '1,368' }} reviews)</span></p>-->
                        <!--</div>-->
                        <div class="course-details__class d-flex align-items-center gap-1">
                            <span class="course-details__class__icon"><i class="icon-video"></i></span>
                            <p class="course-details__class__text m-0">{{ isset($contentMain->number_of_enrolled) ? $contentMain->number_of_enrolled : '12,450+' }} Enrolled</p>
                        </div>
                        <div class="course-details__class d-flex align-items-center gap-1">
                            <span class="course-details__class__icon"><i class="icon-clock"></i></span>
                            <p class="course-details__class__text m-0">{{ $contentMain->duration }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hero Lead Form -->
            <div class="col-xl-5 col-lg-5">
                <div class="">
                    <div id="apply" class="form-one">
                        <div class="form-one__group form-border-gray">
                            <form id="bannerLeadCaptureForm" class="contact-page__form"
                                action="{{ route('capture-lead')}}" method="post">
                                @csrf
                                @include('common.leadCaptureFormField')
                            </form>
                        </div>
                    </div>
                    <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-3.png') }}" alt="shape"
                        class="main-slider-one__image__shape-one slider-image">
                    <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-4.png') }}" alt="shape"
                        class="main-slider-one__image__shape-two slider-image">
                    <img src="{{ url('assets/frontend/images/shapes/main-slider-shape-1-5.png') }}" alt="shape"
                        class="main-slider-one__image__shape-three slider-image">
                    <div class="main-slider-one__image__shape-four"></div>
                </div>
            </div>
            <div class="col-lg-12">
                <hr>
                <div class="d-flex flex-wrap gap-2 mt-4 mb-1">
                    {!! $contentMain->highlights !!}
                </div>
                <div class="p-3 bg-white border-start border-4 border-info rounded mt-2 text-black">
                    {!! $contentMain->snippet !!}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST STRIP -->
<!-- <div class="py-3 course-trust border-bottom">
    <div class="container d-flex flex-wrap justify-content-center gap-2">
       {!! $contentMain->band_usp !!}
    </div>
</div> -->



<div class="border-bottom course-trust py-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <img src="/assets/frontend/images/nsdc-logo.webp" alt="nsdc-logo" class="img-fluid bg-white border-1 rounded-3 my-2">
                    </div>
                    <div class="col-lg-3 col-6">
                        <img src="/assets/frontend/images/google-partner.webp" alt="nsdc-logo" class="img-fluid bg-white border-1 rounded-3 my-2">
                    </div>
                    <div class="col-lg-3 col-6">
                        <img src="/assets/frontend/images/meta-pertner.webp" alt="nsdc-logo" class="img-fluid bg-white border-1 rounded-3 my-2">
                    </div>
                    <div class="col-lg-3 col-6">
                        <img src="/assets/frontend/images/27-years-group-legacy.webp" alt="nsdc-logo" class="img-fluid bg-white border-1 rounded-3 my-2">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- HIGHLIGHTS -->
<section class="py-5 section-course-highlights-wrapper">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="section-pre-heading">Course highlights</span>
            <h2 class="sec-title__title my-3">What You Will Learn</h2>
            <p class="text-muted mx-auto" style="max-width:760px">{{ $contentMain->highlight_description }}</p>
        </div>

        <!-- <div class="row gutter-y-30">
            <div class="col-lg-3 col-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fa fa-calendar"></i>                       
                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->course_time }}</h4>

                    <p class="small text-muted m-0">Structured path, online or offline, weekday and weekend batches.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-file"></i>

                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->live_projects }}</h4>

                    <p class="small text-muted m-0">Real campaigns, real budgets, measurable results.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-briefcase"></i>

                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->paid_internship }}</h4>

                    <p class="small text-muted m-0">Earn while you gain real client experience.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-microchip"></i>

                    </div>

                    <h4 class="h6 fw-bold">AI Integrated</h4>

                    <p class="small text-muted m-0">Prompting and AI execution built into every module.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-tools"></i>

                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->tools }}</h4>

                    <p class="small text-muted m-0">Hands-on across SEO, ads, content, AI and analytics.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-certificate"></i>

                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->certifications }}</h4>

                    <p class="small text-muted m-0">Google, Meta, HubSpot and more, plus IDCM certificate.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-handshake"></i>

                    </div>

                    <h4 class="h6 fw-bold">{{ $contentMain->placement }}</h4>

                    <p class="small text-muted m-0">Portfolio, mock interviews and hiring-partner intros.</p>

                </div>

            </div>

            <div class="col-lg-3 col-6">

                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-briefcase"></i>

                    </div>

                    <h4 class="h6 fw-bold">Job, Freelance or Business</h4>

                    <p class="small text-muted m-0">Skills that pay off three different ways.</p>

                </div>

            </div>

        </div> -->


        <div class="course-highlights-bar">         
 {!! $contentMain->highlight_bar !!}
            </div>


        <!-- Facts Table -->

        <div class="table-responsive mt-5">

            <h2 class="fw-bold p-3 bg-light text-dark fs-6">{{ $contentMain->quick_facts }}</h2>
            <table class="table table-bordered bg-white rounded shadow-sm">

                <tbody>

                    <tr><th scope="row" class="bg-light" style="width:34%">Duration</th><td>{{ $contentMain->duration_class_mode }}</td></tr>

                    <tr><th scope="row" class="bg-light">Modules</th><td>{{ $contentMain->modules }}</td></tr>

                    <tr><th scope="row" class="bg-light">Practical work</th><td>{{ $contentMain->practical_work }}</td></tr>

                    <tr><th scope="row" class="bg-light">Tools covered</th><td>{{ $contentMain->tools_covered }}</td></tr>

                    <tr><th scope="row" class="bg-light">Certifications</th><td>{{ $contentMain->course_certifications }}</td></tr>

                    <tr><th scope="row" class="bg-light">Eligibility</th><td>10+2 or above, no prior experience required</td></tr>

                    <tr><th scope="row" class="bg-light">Career support</th><td>{{ $contentMain->career }}</td></tr>

                    <tr><th scope="row" class="bg-light">Campuses</th><td>Kolkata, Palakkad, Delhi</td></tr>

                </tbody>

            </table>

        </div>



        <div class="text-center mt-4">

            <a href="#apply" class="eduhive-btn">

                <span>{{ $contentMain->start_your_career_cta }}</span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>


<section class="wc-slider-section">
    <div class="container">
        <div class="text-center">
            <h2>Who Can Join This Course?</h2>
        </div>
        <div class="wc-slider mt-5">
       
     {!! $contentMain->target_audience!!}
        </div>
    </div>
</section>



<!-- FUTURE / WHY THIS COURSE -->

<section class="py-5 bg-green text-white" id="future">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">Why this course, why now</span>

            <h2 class="sec-title__title text-white my-3">{{ $contentMain->heading_tag }}</h2>

            <p class="text-white mx-auto" style="max-width:760px">{{ $contentMain->heading_description }}</p>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">
                    <span class="badge bg-warning text-dark align-self-start mb-2">AI</span>
                    <h4 class="h6 fw-bold text-white mb-2">AI in execution</h4>
                    <p class="small text-white-50 m-0">AI does not replace marketers. It lets skilled ones plan, create and analyse faster. You learn to use it as a tool.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">
                    <span class="badge bg-warning text-dark align-self-start mb-2">SEARCH</span>
                    <h4 class="h6 fw-bold text-white mb-2">Changing search behaviour</h4>
                    <p class="small text-white-50 m-0">People ask questions and get direct answers. Content must be written to be understood and cited.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">
                    <span class="badge bg-warning text-dark align-self-start mb-2">AI OVERVIEWS</span>
                    <h4 class="h6 fw-bold text-white mb-2">Google AI Overviews</h4>
                    <p class="small text-white-50 m-0">Google now answers at the top of the page. You learn how a brand still gets seen.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">

                    <span class="badge bg-warning text-dark align-self-start mb-2">AEO</span>

                    <h4 class="h6 fw-bold text-white mb-2">Answer Engine Optimisation</h4>

                    <p class="small text-white-50 m-0">Getting your brand surfaced and cited by answer engines like ChatGPT and Perplexity.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">

                    <span class="badge bg-warning text-dark align-self-start mb-2">GEO</span>

                    <h4 class="h6 fw-bold text-white mb-2">Generative Engine Optimisation</h4>

                    <p class="small text-white-50 m-0">Positioning a brand to appear inside generative AI results.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">

                    <span class="badge bg-warning text-dark align-self-start mb-2">AUTOMATION</span>

                    <h4 class="h6 fw-bold text-white mb-2">Marketing automation</h4>

                    <p class="small text-white-50 m-0">Automating repetitive work so you deliver more and focus on strategy.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">

                    <span class="badge bg-warning text-dark align-self-start mb-2">PERFORMANCE</span>

                    <h4 class="h6 fw-bold text-white mb-2">Performance marketing</h4>

                    <p class="small text-white-50 m-0">Paid campaigns judged on real ROI, the skill agencies hire fastest.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 bg-secondary bg-opacity-25 border border-secondary text-white">

                    <span class="badge bg-warning text-dark align-self-start mb-2">DATA</span>

                    <h4 class="h6 fw-bold text-white mb-2">Data-driven marketing</h4>

                    <p class="small text-white-50 m-0">Decisions from analytics, not guesswork, using GA4 and reporting.</p>

                </div>

            </div>

        </div> -->

        <div class="row">
            <div class="col-lg-12">

                <section class="keep-up-wrapper"> 
                    <div class="keep-up-wrapper-inner"> 
{!! $contentMain->why_this_course !!}
                    </div> 
                </section>



            </div>
        </div>



        <div class="text-center mt-4">

            <a href="#curriculum" class="eduhive-btn eduhive-btn--normal">

                <span>See How We Teach AI</span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>



    



<!-- POSITIONING PILLARS -->

<section class="py-5 section-course-different-wrapper">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">What makes this course different</span>

            <h2 class="sec-title__title">{{ $contentMain->what_makes_course_diffrent_title }}</h2>

            <p class="text-muted mx-auto" style="max-width:760px">Four essential elements combined in one program, while most courses offer only one or two.</p>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3 text-center">

                    <div class="fs-4 fw-bold text-warning mb-2">01</div>

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-book"></i>

                    </div>

                    <h4 class="h6 fw-bold">Digital Marketing</h4>

                    <p class="small text-muted m-0">Full-stack: SEO, paid media, content, social, email, analytics, e-commerce.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3 text-center">

                    <div class="fs-4 fw-bold text-warning mb-2">02</div>

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-brain"></i>

                    </div>

                    <h4 class="h6 fw-bold">AI</h4>

                    <p class="small text-muted m-0">AI tools, prompting and automation woven through the modules to execute faster.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3 text-center">

                    <div class="fs-4 fw-bold text-warning mb-2">03</div>

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-tools"></i>

                    </div>

                    <h4 class="h6 fw-bold">Practical Execution</h4>

                    <p class="small text-muted m-0">36+ live projects and a paid internship, learning by doing real work.</p>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3 text-center">

                    <div class="fs-4 fw-bold text-warning mb-2">04</div>

                    <div class="fs-2 mb-2 icon-bar">

                        <i class="fas fa-briefcase"></i>

                    </div>

                    <h4 class="h6 fw-bold">Career Skills</h4>

                    <p class="small text-muted m-0">Portfolio, mock interviews and placement assistance to turn skills into a job.</p>

                </div>

            </div>

        </div> -->


        <div class="course-different-bar">
          {!! $contentMain->what_makes_this_course_different!!}
        </div>



        <div class="text-center mt-4">

            <a href="#curriculum" class="eduhive-btn">

                <span>Explore the Curriculum</span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>



<!-- AI IN ACTION -->

<section class="section-action-wrapper">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">AI in action</span>

            <h2 class="sec-title__title">How You’ll Actually Use AI on the Job</h2>

            <p class="text-muted mx-auto" style="max-width:760px">{{ $contentMain->ai_in_action_description }}</p>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-md-6">

                <div class="card h-100 p-4 border-0 shadow-sm d-flex flex-row gap-3 align-items-start">

                    <div class="fs-3 icon-bar">

                        <i class="fas fa-search"></i>

                    </div>

                    <div><b class="d-block text-dark mb-1">Research and strategy</b><p class="small text-muted m-0">Use AI to speed up keyword research, competitor analysis and audience insights, then apply your own judgement.</p></div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card h-100 p-4 border-0 shadow-sm d-flex flex-row gap-3 align-items-start">

                    <div class="fs-3 icon-bar">

                        <i class="fas fa-pencil-alt"></i>

                    </div>

                    <div><b class="d-block text-dark mb-1">Content and creatives</b><p class="small text-muted m-0">Draft blogs, ad copy and social posts with AI, then edit for brand voice and accuracy.</p></div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card h-100 p-4 border-0 shadow-sm d-flex flex-row gap-3 align-items-start">

                    <div class="fs-3 icon-bar">

                        <i class="fas fa-bullhorn"></i>

                    </div>

                    <div><b class="d-block text-dark mb-1">Campaigns and ads</b><p class="small text-muted m-0">Generate ad variations and audiences faster, and test them against real performance data.</p></div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card h-100 p-4 border-0 shadow-sm d-flex flex-row gap-3 align-items-start">

                    <div class="fs-3 icon-bar">

                        <i class="fas fa-chart-line"></i>

                    </div>

                    <div><b class="d-block text-dark mb-1">Reporting and analysis</b><p class="small text-muted m-0">Turn raw analytics into clear reports and next steps with AI-assisted analysis.</p></div>

                </div>

            </div>

        </div> -->


        <div class="ai-action-bar">
            <div class="container">
                {!! $contentMain->hands_on_skill!!}
            </div>
        </div>




        <div class="text-center mt-4">

            <a href="#apply" class="eduhive-btn">

                <span>Book a Free Demo Class</span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>



<!-- CURRICULUM -->

<section class="py-5 bg-white" id="curriculum">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">Curriculum</span>

            <h2 class="sec-title__title">{{ $contentMain->curriculum_title }}</h2>

            <p class="text-muted mx-auto" style="max-width:760px">{{ $contentMain->curriculum_description }}</p>

        </div>



        <div class="course-details__accordion mx-auto" style="max-width:860px">

            <div class="eduhive-accordion" data-grp-name="eduhive-accordion">

                @foreach(getSubjectsByCourseId($contentMain->subjects) as $key => $subject)

                    <div class="accordion {{ ($key == 0) ? 'active' : '' }}">

                        <div class="accordion-title">

                            <div class="heading">

                                <h4>{{ $subject->name }} </h4>

                                <span class="accordion-time__duration"> {{ $subject->duration }}

                                </span>

                            </div>

                            <span class="accordion-title__icon"></span>

                        </div><!-- /.accordion-title -->

                        <div class="accordion-content">

                            <div class="inner">

                                <div class="course-details__accordion__inner">

                                    @foreach(getSubjectsBySubjectId($subject->id) as $topic)

                                        <a href="javascript:void(0);"

                                            class="course-details__accordion__class">

                                            <span class="course-details__accordion__class__title">

                                                <span class="course-details__accordion__class__icon">

                                                    <i class="icon-files"></i>

                                                </span>

                                                {{ $topic->name }}

                                            </span>

                                        </a>

                                    @endforeach

                                </div>

                            </div><!-- /.inner -->

                        </div>

                    </div>

                @endforeach

            </div>

        </div>



        <div class="text-center mt-4">

            <a href="#apply" class="eduhive-btn">

                <span>Download Syllabus </span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>



<section class="new-tools-bar">

    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="section-pre-heading-dark">Hands-on tools</span>
            <h2 class="sec-title__title">{{ $contentMain->tools_section }}</h2>
            <p class="text-muted mx-auto" style="max-width:760px"> {{ $contentMain->tool_section_description }}</p>
        </div>
    </div>

{!! $contentMain->tools_categories!!}
</section>




<!-- HANDS-ON TOOLS -->

<!--<section class="py-5 bg-light">-->

<!--    <div class="container">-->

<!--        <div class="sec-title sec-title--center text-center mb-5">-->

<!--            <span class="sec-title__tagline">Hands-on tools</span>-->

<!--            <h2 class="sec-title__title">70+ Tools You Will Actually Use</h2>-->

<!--            <p class="text-muted mx-auto" style="max-width:760px">Real tool training across SEO, ads, content, AI, analytics and automation.</p>-->

<!--        </div>-->

<!--        <div class="row">-->
<!--            <div class="col-lg-12">-->
<!--                @foreach($tools as $value)-->
<!--                    <div class="tools-grid">  -->
<!--                        <div class="tool-card"> -->
<!--                            <img src="{{ url('/public/tools/' . $value) }}" alt="{{ $value }}"> -->
<!--                        </div> -->
<!--                    </div> -->
<!--                @endforeach-->
<!--            </div>-->
<!--        </div>-->

<!--        <div class="row row-cols-2 row-cols-md-6 row-cols-lg-8 g-2 mt-4 text-center">-->

<!--            @foreach($tools as $value)-->

<!--            <div class="col">-->

<!--                <div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">-->

<!--                    <img src="{{ url('/public/tools/' . $value) }}" alt="{{ $value }}" >-->

<!--                </div>-->

<!--            </div> -->

<!--                <div class="tools-grid">  -->
<!--                    <div class="tool-card"> -->
<!--                        <img src="{{ url('/public/tools/' . $value) }}" alt="{{ $value }}"> -->
<!--                    </div> -->
<!--                </div> -->

<!--            @endforeach -->

<!--        </div>-->



<!--        <div class="text-center mt-4">-->

<!--            <a href="#apply" class="eduhive-btn">-->

<!--                <span>Talk to a career Counsellor</span>-->

<!--                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>-->

<!--            </a>-->

<!--        </div>-->

<!--    </div>-->

<!--</section>-->



<!-- YOUR JOURNEY -->

<section class="section-course-journey-wrapper">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">Your Career Journey</span>

            <h2 class="sec-title__title">From Learning To Success, Step By Step</h2>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">1</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-book"></i>

                    </div>

                    <b class="d-block text-dark small">Skill Training</b>

                    <p class="small text-muted m-0">Every channel, AI-integrated.</p>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">2</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-folder-open"></i>

                    </div>

                    <b class="d-block text-dark small">Live Projects</b>

                    <p class="small text-muted m-0">36+ real campaigns.</p>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">3</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-file-alt"></i>

                    </div>

                    <b class="d-block text-dark small">Portfolio</b>

                    <p class="small text-muted m-0">Proof of work to show.</p>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">4</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-user-tie"></i>

                    </div>

                    <b class="d-block text-dark small">Mock Interviews</b>

                    <p class="small text-muted m-0">Practise with feedback.</p>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">5</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-briefcase"></i>

                    </div>

                    <b class="d-block text-dark small">Career Prep</b>

                    <p class="small text-muted m-0">Resume, LinkedIn, grooming.</p>

                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-6">

                <div class="card h-100 p-3 border rounded-3 text-center position-relative">

                    <span class="course-journey-stapes">6</span>

                    <div class="course-journey-stapes-icon">

                        <i class="fas fa-handshake"></i>

                    </div>

                    <b class="d-block text-dark small">Placement Support</b>

                    <p class="small text-muted m-0">Hiring-partner intros.</p>

                </div>

            </div>

        </div> -->


        <div class="course-journey-bar">
            <div class="container">
{!! $contentMain->your_complete_journey!!}
            </div>
        </div>



        <div class="text-center mt-5">

            <a href="#apply" class="eduhive-btn">

                <span>Book Your Seat</span>

                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>

            </a>

        </div>

    </div>

</section>



<!-- CAREER ROLES -->

<section class="section-career-outcomes-wrapper" id="roles">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">Career outcomes</span>

            <h2 class="sec-title__title">Roles You Can Train For After This Course</h2>

            <p class="text-muted mx-auto" style="max-width:760px">Skills that open doors as an employee, a freelancer, or a business owner.</p>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-chart-line"></i>

                    </div>

                    <b class="d-block text-dark mb-1">Performance Marketing Analyst</b>

                    <p class="small text-muted mb-2">Run and optimise paid campaigns for ROI.</p>

                    <span class="badge bg-light text-primary border">Google &amp; Meta Ads</span>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-search"></i>

                    </div>

                        <b class="d-block text-dark mb-1">SEO / AEO Analyst</b>

                        <p class="small text-muted mb-2">Rank in search and AI answer engines.</p>

                        <span class="badge bg-light text-primary border">SEO &middot; AEO &middot; GA4</span>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6">

                    <div class="card h-100 p-4 border rounded-3">

                        <div class="outcomes-icon mb-2">

                        <i class="fas fa-share-alt"></i>

                        </div>

                        <b class="d-block text-dark mb-1">Social Media Specialist</b>

                        <p class="small text-muted mb-2">Grow and manage brand social channels.</p>

                        <span class="badge bg-light text-primary border">Meta &middot; LinkedIn</span>

                    </div>

                </div>

            <div class="col-lg-3 col-md-6">

                    <div class="card h-100 p-4 border rounded-3">

                        <div class="outcomes-icon mb-2">

                            <i class="fas fa-pen-nib"></i>

                        </div>

                    <b class="d-block text-dark mb-1">Content Marketing Executive</b>

                    <p class="small text-muted mb-2">Create content that ranks and converts.</p>

                    <span class="badge bg-light text-primary border">Content &middot; Canva &middot; AI</span>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-chart-line"></i>

                    </div>

                    <b class="d-block text-dark mb-1">Digital Marketing Analyst</b>

                    <p class="small text-muted mb-2">Turn campaign data into decisions.</p>

                    <span class="badge bg-light text-primary border">Analytics &middot; Reporting</span>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-shopping-cart"></i>

                    </div>

                    <b class="d-block text-dark mb-1">E-commerce Specialist</b>

                    <p class="small text-muted mb-2">Drive product sales and marketplace growth.</p>

                    <span class="badge bg-light text-primary border">Shopping &middot; Product SEO</span>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-robot"></i>

                    </div>

                    <b class="d-block text-dark mb-1">AI Marketing Executive</b>

                    <p class="small text-muted mb-2">Use AI tools to execute campaigns faster.</p>

                    <span class="badge bg-light text-primary border">AI Tools &middot; Automation</span>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="card h-100 p-4 border rounded-3">

                    <div class="outcomes-icon mb-2">

                        <i class="fas fa-user-tie"></i>

                    </div>

                    <b class="d-block text-dark mb-1">Freelancer / Business Owner</b>

                    <p class="small text-muted mb-2">Use the skills to earn or grow independently.</p>

                    <span class="badge bg-light text-primary border">All-round + Clients</span>

                </div>

            </div>

        </div> -->
        <div class="course-career-outcomes-bar">
           {!! $contentMain->career_outcomes!!}
        </div>
        <div class="text-center mt-5">
            <a href="#apply" class="eduhive-btn">
                <span>Get Career Guidance</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>

</section>



<!-- REPUTATION -->

@if(count(getPlacements($contentMain->id,6))>0)
<section class="all-placed-student section-space">
    <div class="container">
        <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
            <h3 class="sec-title__title">Students' <span class="sec-title__title__text"><span
                        class="sec-title__title__shape">Placement Stories</span></span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->
        <div class="row">
            @foreach(getPlacements($contentMain->id, 6) as $placement)
                <div class="col-md-4">
                    <div class="placed-student-container my-2">
                        <div class="placed-student-content text-white margin-20px-right">
                            <h6 class="margin-10px-bottom"> <strong>{{$placement->name }}</strong> </h6>
                            <p> Designation: <strong>{{ $placement->dasignation}}</strong></p>
                            <p> Placed At: <strong>{{ $placement->placed_at}}</strong></p>
                        </div>
                        <div class="student-image">
                            <img src="{{ getSizedImage($placement->featured_image) }}" alt="{{$placement->name }}"
                                data-no-retina="">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row mt-3">
            <div class="col-12 text-center">
                <a href="{{ route('page-view', 'all-placement-students') }}" class="eduhive-btn">
                    <span>View More Placements</span>
                    <span class="eduhive-btn__icon">
                        <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif
<section class="section-reputation-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <span class="section-pre-heading-dark">Our reputation</span>

                <h2 class="h2 fw-bold text-white mb-3 mt-4">We Build Skills. Our Students Build Our Reputation.</h2>

                <p class="mx-auto text-white mb-4">We would rather be known for what our students can do than for what we can advertise. Every campaign they run, every interview they clear and every job they land is the real measure of this course. That is where our time goes: into your skills, your confidence and your career.</p>

                <div class="cta-one py-0">

                    <a href="{{ url('/placements') }}" class="eduhive-btn eduhive-btn--normal">

                        <span>See Where Our Students Work</span>

                        <span class="eduhive-btn__icon">

                            <span class="eduhive-btn__icon__inner">

                                <i class="icon-right-arrow"></i>

                            </span>

                        </span>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- CAREER SUPPORT -->

<section class="course-career-support-wrapper" id="support">

    <div class="container">

        <div class="sec-title sec-title--center text-center mb-5">

            <span class="section-pre-heading-dark">{{ $contentMain->career_support_title }}</span>

            <h2 class="sec-title__title">The Career Support You Get</h2>

            <p class="text-muted mx-auto" style="max-width:760px">{{ $contentMain->career_support_description }}</p>

        </div>



        <!-- <div class="row gutter-y-30">

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Resume &amp; LinkedIn</b><ul class="small text-muted ps-3 m-0"><li>ATS-friendly resume for marketing roles</li><li>LinkedIn profile with project showcase</li></ul></div></div>

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Interview Mastery</b><ul class="small text-muted ps-3 m-0"><li>HR and technical mock interviews</li><li>Personalised feedback for confidence</li></ul></div></div>

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Expert Mentorship</b><ul class="small text-muted ps-3 m-0"><li>1-on-1 guidance from practitioners</li><li>Doubt-clearing through the course</li></ul></div></div>

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Portfolio Building</b><ul class="small text-muted ps-3 m-0"><li>Live-project case studies</li><li>Shareable portfolio for recruiters</li></ul></div></div>

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Hiring Network</b><ul class="small text-muted ps-3 m-0"><li>Introductions to hiring partners</li><li>Interview referrals for eligible students</li></ul></div></div>

            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Personality Development</b><ul class="small text-muted ps-3 m-0"><li>Communication and grooming sessions</li><li>Aptitude and soft-skills practice</li></ul></div></div>

        </div> -->


        <div class="course-career-support">
         {!! $contentMain->career_support!!}
        </div>




        <div class="text-center mt-4">

            <a href="#apply" class="eduhive-btn">
                <span>{{ $contentMain->get_details_cta }}</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<section class="idcm-certificate-unique" id="about">
    {!! $contentMain->certification_section!!}
</section>



<section class="section-space bg-light">
    <div class="container">
        <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
            <h5> Institute Details </h5>
            <h3 class="sec-title__title"><span>Where You'll Learn</span></h3><!-- /.sec-title__title -->
        </div><!-- /.sec-title -->

        <div class="row justified-content-center">
            @foreach(getInstitutes() as $value)
            <div class="col-md-4">
                <div class="institute-container my-2">
                    <div class="institute-image {{ $value->featured_image }}">
                        <img src="{{ url('/assets/frontend/images/institutes/'.$value->slug.'.jpg') }}" class="width-100">
                    </div>
                    <div class="institute-content p-3">
                        <h4> {{ $value->name }} </h4>
                        <div class="content">
                            <i class="fas fa-map-marker mr-3" ></i><span class="mx-2"> {{ $value->address }} </span>
                        </div>
                        <div class="content">
                            <i class="fas icon-telephone mr-3" ></i><span class="mx-2"> {{ $value->mobile }} </span>
                        </div>

                        <div class="about-two__button wow fadeInUp mt-3" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                                <span>Book Visit</span>
                                <span class="eduhive-btn__icon">
                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                </span>
                            </a><!-- /.eduhive-btn -->

                            <a href="{{ route('view-institute',$value->slug) }}" class="eduhive-btn">
                                <span>Know More</span>
                                <span class="eduhive-btn__icon">
                                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                                </span>
                            </a><!-- /.eduhive-btn -->
                        </div><!-- /.about-two__button -->
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('common.faqs')

<section class="cta-one py-5 text-center text-white bg-green">
    <div class="container">
        <h2 class="h2 fw-bold text-white mb-2">Ready To Become A Job-Ready Digital Marketer?</h2>
        <p class="text-white mx-auto mb-4" style="max-width:620px">Book a free demo class, meet the trainers, and see the live-project and AI-first approach for yourself. No obligation.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="tel:+918100704878" class="eduhive-btn eduhive-btn--normal">
                <span>Call 8100704878</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-telephone"></i></span></span>
            </a>
        </div>
    </div>
</section>

<section class="testimonials-one section-space" id="testimonials">
    <div class="container">
        <div class="row gutter-y-50">
            <div class="col-xl-4">
                <div class="testimonials-one__content">
                    <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <h6 class="sec-title__tagline">Students'Experience </h6><!-- /.sec-title__tagline -->
                        <h3 class="sec-title__title">Real Students.<span class="sec-title__title__text"><span
                                    class="sec-title__title__shape">Real Reviews.</span></span></h3>
                        <!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <div class="testimonials-one__description wow fadeInUp" data-wow-duration="1500ms">
                        <p class="testimonials-one__text">Discover What Our Learners Say About Learning at IDCM!</p><!-- /.testimonials-one__text -->
                    </div><!-- /.testimonial-one__description -->
                    <div class="testimonials-one__custome-navs"></div><!-- /.testimonials-one__custome-navs -->
                </div><!-- /.testimonials-one__content -->
            </div><!-- /.col-xl-4 -->
            <div class="col-xl-8">
                <div class="eduhive-stretch-element-inside-column">
                    <div class="testimonials-one__carousel eduhive-owl__carousel eduhive-owl__carousel--with-shadow owl-theme owl-carousel"
                        data-owl-options='{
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
                        @foreach(getReviews() as $review)
                            <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="google-review-card">
                                <!-- Card Header -->
                                <div class="gr-header">
                                    <div class="gr-user-details">
                                        <!-- Avatar abbreviation by name initials -->
                                        @if(!empty($review->featured_image))
                                            <img src="{{ getSizedImage($review->featured_image,'thumb') }}" alt="{{ $review->name }}" class="rounded-circle gr-avatar">
                                        @else
                                            <div class="gr-avatar" style="background-color: {{ getAvatarBgColor($review->name) }}">{{ getInitials($review->name) }}</div>
                                        @endif
                                        <div class="gr-user-info">
                                            <h6 class="gr-name">{{ $review->name }}</h6>
                                        </div>
                                    </div>
                                    <!-- Google G Logo Badge -->
                                    <div class="gr-google-icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                            <path d="M5.84 14.1c-.22-.66-.35-1.36-.35-2.1s.13-1.44.35-2.1V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Star Rating & Date -->
                                <div class="gr-rating-row">
                                    <div class="gr-stars">
                                        @for($i = 1; $i <= ($review->rating ?? 5); $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </div>
                                    <span class="gr-date">{{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}</span>
                                </div>
                                <!-- Review Paragraph -->
                                <div class="gr-body">
                                    {!! substr($review->review, 0, 300) !!}... <a href="{{ $review->link }}" target="_blank">Read More</a>
                                </div>
                                <!-- Small Images Thumbnail Grid -->
                                @php
                                    $gallery = is_array($review->gallery) ? $review->gallery : (json_decode($review->gallery, true) ?? []);
                                @endphp
                                @if(!empty($gallery))
                                <div class="gr-thumb-grid">
                                    <div class="row g-2">
                                        @foreach($gallery as $img)
                                        <div class="col-3 p-1">
                                            <div class="gr-thumb-item" onclick="openGrLightbox(this)">
                                            <img src="{{ url($img) }}" alt="{{ $review->name }} review photo" class="img-fluid">
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                </div>
                            </div><!-- /.owl-slide-item-->
                        @endforeach
                    </div><!-- /.testimonials-one__carousel -->
                </div><!-- /.eduhive-stretch-element-inside-column -->
            </div><!-- /.col-xl-8 -->
        </div><!-- /.row gutter-y-50 -->
    </div>
    <img src="/assets/frontend/images/shapes/testimonials-shape-1-1.png" alt="shape" class="testimonials-one__shape">
    <div class="testimonials-one__shape-box"></div><!-- /.testimonials-one__shape-box -->
</section>

<!-- STICKY MOBILE CTA BAR -->

<!-- <div class="fixed-bottom bg-white border-top p-2 d-flex gap-2 d-md-none shadow-lg" style="z-index: 950;">
    <a href="#apply" class="btn btn-warning w-100 fw-bold text-white">Book Free Demo</a>
    <a href="https://wa.me/918100704878?text=Hi%20IDCM%2C%20I%20want%20course%20details" target="_blank" class="btn btn-success w-50 fw-bold">WhatsApp</a>
</div> -->

@endsection