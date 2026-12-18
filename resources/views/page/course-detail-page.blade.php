@extends('layouts.main')

@section('content')
<!-- BREADCRUMB HEADER -->
<section class="page-header pt-9">
    <div class="container">
        <div class="page-header__content">
            <ul class="eduhive-breadcrumb list-unstyled">
                <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="{{ url('/') }}">Home</a></li>
                <li><span><a href="">Courses</a></span></li>
                <li><span>Advanced Digital Marketing Course with AI</span></li>
            </ul>
        </div>
    </div>
</section>

<!-- STICKY SUBNAV -->
<div class="bg-white border-top border-bottom sub-nav sticky-nav nav-fixed">
    <div class="container">
        <div class="course-details__main-tab-box">
            <ul class="tab-buttons d-flex flex-row flex-nowrap list-unstyled m-0 justify-content-center">
                <li class="tab-btn active-btn"><a href="#overview" class="text-dark text-decoration-none">Overview</a></li>
                <li class="tab-btn"><a href="#future" class="text-dark text-decoration-none">AI &amp; Future</a></li>
                <li class="tab-btn"><a href="#curriculum" class="text-dark text-decoration-none">Curriculum</a></li>
                <li class="tab-btn"><a href="#journey" class="text-dark text-decoration-none">Your Journey</a></li>
                <li class="tab-btn"><a href="#roles" class="text-dark text-decoration-none">Career Roles</a></li>
                <li class="tab-btn"><a href="#support" class="text-dark text-decoration-none">Career Support</a></li>
                <li class="tab-btn"><a href="#faq" class="text-dark text-decoration-none">FAQ</a></li>
            </ul>
        </div>
    </div>
</div>


<!-- HERO SECTION -->
<section class="course-details py-5" id="overview">
    <div class="container">
        <div class="row gutter-y-40">
            <div class="col-xl-7 col-lg-7">
                <div class="course-details__inner">
                    <span class="badge bg-info text-white px-3 py-2 rounded-pill mb-3">Digital Marketing + AI &middot; Kolkata, Palakkad, Rohini</span>
                    <h1 class="course-details__title">Advanced Digital Marketing Course with <span class="text-warning">AI</span></h1>
                    <p class="course-details__description__text">Learn every channel, use AI to execute faster, and prove it on 36+ live campaigns. Finish with a paid internship, a portfolio and dedicated placement support, ready for the job market as it is today.</p>
                    
                    <div class="course-details__info-wrapper d-flex flex-wrap gap-3 my-3">
                        <div class="course-details__review d-flex align-items-center gap-1">
                            <span class="course-details__review__icon text-warning"><i class="icon-star"></i></span>
                            <p class="course-details__review__text m-0"><span>{{ isset($contentMain->rating) ? $contentMain->rating : '4.8' }}</span> <span>({{ isset($contentMain->number_of_rating) ? $contentMain->number_of_rating : '1,368' }} reviews)</span></p>
                        </div>
                        <div class="course-details__class d-flex align-items-center gap-1">
                            <span class="course-details__class__icon"><i class="icon-video"></i></span>
                            <p class="course-details__class__text m-0">{{ isset($contentMain->number_of_enrolled) ? $contentMain->number_of_enrolled : '12,450+' }} Enrolled</p>
                        </div>
                        <div class="course-details__class d-flex align-items-center gap-1">
                            <span class="course-details__class__icon"><i class="icon-clock"></i></span>
                            <p class="course-details__class__text m-0">9 months &middot; 204 hours</p>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 my-3">
                        <span class="badge bg-warning text-white px-3 py-2 rounded-pill">100% Placement Assistance</span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">6-month Paid Internship</span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">36+ Live Projects</span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">70+ Tools</span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">21 Certifications</span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">AI Integrated</span>
                    </div>

                    <div class="p-3 bg-light border-start border-4 border-info rounded my-4">
                        <p class="m-0"><strong>What is the Advanced Digital Marketing Course with AI at IDCM?</strong> A 9-month, AI-integrated digital marketing course: 22 modules, 36+ live projects, a 6-month paid internship, 21 certifications and 100% placement assistance, delivered online and offline in Kolkata, Palakkad and Rohini.</p>
                    </div>
                </div>
            </div>

            <!-- Hero Lead Form -->
            <div class="col-xl-5 col-lg-5">
                <div class="card border-0 shadow-lg p-4 rounded-4" id="apply">
                    <h3 class="h4 fw-bold mb-1">Book Your Free Demo Class</h3>
                    <p class="text-muted small mb-3">Get the syllabus, fee details and batch dates on a quick call.</p>
                    <form id="bannerLeadCaptureForm" class="contact-page__form form-one" action="{{ route('capture-lead') }}" method="post">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Full name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Your name" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Phone (WhatsApp)</label>
                            <input type="tel" name="mobile" class="form-control" placeholder="10-digit mobile" required minlength="10" maxlength="10">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="lead_email" class="form-control" placeholder="you@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Preferred campus</label>
                            <select name="campus" class="form-select">
                                <option value="Kolkata">Kolkata</option>
                                <option value="Palakkad">Palakkad</option>
                                <option value="Rohini">Rohini (Delhi)</option>
                                <option value="Online">Online</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="consent" checked required>
                            <label class="form-check-label text-muted small">
                                I agree to be contacted by IDCM about this course and accept the Privacy Policy.
                            </label>
                        </div>

                        <input type="hidden" name="utm_campaign" value="{{ getUtmCampaign(isset($contentMain->utm_campaign) ? $contentMain->utm_campaign : null) }}">
                        <input type="hidden" name="utm_source" value="{{ getUtmSource(isset($contentMain->utm_source) ? $contentMain->utm_source : null) }}">
                        <input type="hidden" name="lead_type" value="{{ getCommunicationMedium(isset($contentMain->lead_type) ? $contentMain->lead_type : null) }}">
                        <input type="hidden" name="source_url" value="{{ url()->current() }}">

                        <button type="submit" class="eduhive-btn w-100 justify-content-center">
                            <span>Book My Free Demo</span>
                            <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="#curriculum" class="small text-decoration-none text-primary">or download the free syllabus (PDF)</a>
                        <p class="text-muted small mt-2 m-0" style="font-size:11px">No application fee. Enquiry does not commit you to a fee or a specific outcome.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST STRIP -->
<div class="py-3 course-trust border-bottom">
    <div class="container d-flex flex-wrap justify-content-center gap-2">
        <span class="badge bg-white text-dark border px-3 py-2 fs-6">Part of ICA Edu Skills</span>
        <span class="badge bg-white text-dark border px-3 py-2 fs-6">NSDC Partner</span>
        <span class="badge bg-white text-dark border px-3 py-2 fs-6">Google Partner</span>
        <span class="badge bg-white text-dark border px-3 py-2 fs-6">Meta Business Partner</span>
        <span class="badge bg-white text-dark border px-3 py-2 fs-6">27+ years group legacy</span>
    </div>
</div>

<!-- HIGHLIGHTS -->
<section class="py-5 section-course-highlights-wrapper">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">Course highlights</span>
            <h2 class="sec-title__title">Everything This Course Gives You</h2>
            <p class="text-muted mx-auto" style="max-width:760px">Advanced digital marketing training that combines full-stack skills, AI-powered execution and real career support in one program.</p>
        </div>

        <div class="row gutter-y-30">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <h4 class="h6 fw-bold">9 Months, 204 Hrs</h4>
                    <p class="small text-muted m-0">Structured path, online or offline, weekday and weekend batches.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-file"></i>
                    </div>
                    <h4 class="h6 fw-bold">36+ Live Projects</h4>
                    <p class="small text-muted m-0">Real campaigns, real budgets, measurable results.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4 class="h6 fw-bold">6-Month Paid Internship</h4>
                    <p class="small text-muted m-0">Earn while you gain real client experience.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h4 class="h6 fw-bold">AI Integrated</h4>
                    <p class="small text-muted m-0">Prompting and AI execution built into every module.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4 class="h6 fw-bold">70+ Tools</h4>
                    <p class="small text-muted m-0">Hands-on across SEO, ads, content, AI and analytics.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4 class="h6 fw-bold">21 Certifications</h4>
                    <p class="small text-muted m-0">Google, Meta, HubSpot and more, plus IDCM certificate.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4 class="h6 fw-bold">100% Placement Assistance</h4>
                    <p class="small text-muted m-0">Portfolio, mock interviews and hiring-partner intros.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 p-4 border rounded-3 shadow-sm text-center">
                    <div class="fs-2 mb-2 icon-bar">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4 class="h6 fw-bold">Job, Freelance or Business</h4>
                    <p class="small text-muted m-0">Skills that pay off three different ways.</p>
                </div>
            </div>
        </div>

        <!-- Facts Table -->
        <div class="table-responsive mt-5">
            <table class="table table-bordered bg-white rounded shadow-sm">
                <caption class="fw-bold p-3 bg-light text-dark">Advanced Digital Marketing Course with AI: quick facts</caption>
                <tbody>
                    <tr><th scope="row" class="bg-light" style="width:34%">Duration</th><td>9 months (204 hours), online and offline</td></tr>
                    <tr><th scope="row" class="bg-light">Modules</th><td>22 modules and sub-modules</td></tr>
                    <tr><th scope="row" class="bg-light">Practical work</th><td>36+ live projects and a 6-month paid internship</td></tr>
                    <tr><th scope="row" class="bg-light">Tools covered</th><td>70+ across SEO, ads, content, AI and analytics</td></tr>
                    <tr><th scope="row" class="bg-light">Certifications</th><td>Up to 21, including Google, Meta and HubSpot</td></tr>
                    <tr><th scope="row" class="bg-light">Eligibility</th><td>10+2 or above, no prior experience required</td></tr>
                    <tr><th scope="row" class="bg-light">Career support</th><td>100% placement assistance, mock interviews, portfolio</td></tr>
                    <tr><th scope="row" class="bg-light">Campuses</th><td>Kolkata, Palakkad, Rohini (Delhi)</td></tr>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="#apply" class="eduhive-btn">
                <span>Check Fee Structure</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- FUTURE / WHY THIS COURSE -->
<section class="py-5 bg-dark text-white" id="future">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline text-warning">Why this course, why now</span>
            <h2 class="sec-title__title text-white">Digital Marketing Is Evolving. Can You Keep Up?</h2>
            <p class="text-white-50 mx-auto" style="max-width:760px">Search, content and advertising are being reshaped by AI. Marketers who only know the old playbook get passed over. This course trains you for how the work is done now.</p>
        </div>

        <div class="row gutter-y-30">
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
            <span class="sec-title__tagline">What makes this course different</span>
            <h2 class="sec-title__title">Digital Marketing + AI + Practical Execution + Career Skills</h2>
            <p class="text-muted mx-auto" style="max-width:760px">Four things combined in one program. Most courses give you one or two.</p>
        </div>

        <div class="row gutter-y-30">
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
            <span class="sec-title__tagline">AI in action</span>
            <h2 class="sec-title__title">How You Will Actually Use AI On The Job</h2>
            <p class="text-muted mx-auto" style="max-width:760px">AI is taught as a hands-on skill at each stage of a campaign, not as theory.</p>
        </div>

        <div class="row gutter-y-30">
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
            <span class="sec-title__tagline">Curriculum</span>
            <h2 class="sec-title__title">22 Modules, 204 Hours, Mapped To Real Jobs</h2>
            <p class="text-muted mx-auto" style="max-width:760px">This advanced digital marketing course syllabus runs from fundamentals to advanced execution across 22 modules. AI-integrated modules are tagged.</p>
        </div>

        <div class="course-details__accordion mx-auto" style="max-width:860px">
            <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                <div class="accordion active">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">1. Introduction to Digital Marketing</h4>
                            <span class="badge bg-light text-primary border rounded-pill">2 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Marketing basics</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">4 Ps</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Digital vs traditional</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Channels</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Buyer funnel</span>
                        </div>
                    </div>
                </div>
                
                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">2. Elements of Brand Positioning</h4>
                            <span class="badge bg-light text-primary border rounded-pill">2 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Brand identity</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Competitor analysis</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Buyer personas</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">SWOT</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">3. Canva Fundamentals + Branding</h4>
                            <span class="badge bg-light text-primary border rounded-pill">4 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Canva</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Logo creation</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Remove.bg, Pexels, Freepik</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">4. Web Development Fundamentals</h4>
                            <span class="badge bg-light text-primary border rounded-pill">10 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Domain vs hosting</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">WordPress</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Elementor</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Themes &amp; plugins</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">5. Web Content Creation</h4>
                            <span class="badge bg-light text-primary border rounded-pill">2 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Content types</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Writing for the web</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Content tools</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">6. Search Engine Optimisation 1</h4>
                            <span class="badge bg-light text-primary border rounded-pill">18 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Keyword research</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">On-page SEO</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Yoast</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Audits</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Search Console</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">7. Content Marketing <span class="badge bg-info text-white ms-2">AI</span></h4>
                            <span class="badge bg-light text-primary border rounded-pill">6 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Content strategy</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Content audit</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Evergreen content</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Repurposing</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">8. Social Media Optimisation 1</h4>
                            <span class="badge bg-light text-primary border rounded-pill">12 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Facebook, Instagram, LinkedIn</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Content calendar</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Buffer</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">9. Pay Per Click 1</h4>
                            <span class="badge bg-light text-primary border rounded-pill">14 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Search &amp; display ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Conversion tracking</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Optimisation</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">10. Email Marketing</h4>
                            <span class="badge bg-light text-primary border rounded-pill">10 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Campaign types</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Mailchimp</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Drip &amp; automation</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Metrics</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">11. Search Engine Optimisation 2 (incl. Local SEO)</h4>
                            <span class="badge bg-light text-primary border rounded-pill">20 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Link building</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Local SEO &amp; GMB</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">ORM</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Technical SEO</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">12. Pay Per Click 2</h4>
                            <span class="badge bg-light text-primary border rounded-pill">16 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Video ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Local ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Discovery ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Performance Max</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">13. Social Media Marketing 2</h4>
                            <span class="badge bg-light text-primary border rounded-pill">18 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Facebook &amp; Instagram ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">LinkedIn ads</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">YouTube</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Retargeting</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">14. Web Analytics</h4>
                            <span class="badge bg-light text-primary border rounded-pill">10 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">GA4</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Traffic sources</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">User behaviour</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Tracking</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">15. AI 101 <span class="badge bg-info text-white ms-2">AI</span></h4>
                            <span class="badge bg-light text-primary border rounded-pill">4 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">AI in marketing</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Impact &amp; limits</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">AI video</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">16. AI Fundamentals in Digital Marketing <span class="badge bg-info text-white ms-2">AI</span></h4>
                            <span class="badge bg-light text-primary border rounded-pill">8 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Content with AI</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Prompt engineering</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">AI images</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">AI for SEO</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Chatbots &amp; CRM</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">17. AI Search: AEO, GEO &amp; Google AI Overviews <span class="badge bg-info text-white ms-2">AI</span></h4>
                            <span class="badge bg-light text-primary border rounded-pill">8 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Answer Engine Optimisation</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Generative Engine Optimisation</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Optimising for AI Overviews</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Schema &amp; entities</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">18. Conversion Rate Optimisation</h4>
                            <span class="badge bg-light text-primary border rounded-pill">8 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Funnel optimisation</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">UX</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">A/B testing</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Personalisation</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">19. Programmatic Advertising</h4>
                            <span class="badge bg-light text-primary border rounded-pill">14 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">DSP &amp; SSP</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">DV360</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">RTB</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Google Marketing Platform</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">20. E-commerce Marketing</h4>
                            <span class="badge bg-light text-primary border rounded-pill">16 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">WooCommerce</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Merchant Center</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Shopping campaigns</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">21. Affiliate Marketing &amp; App Store Optimisation</h4>
                            <span class="badge bg-light text-primary border rounded-pill">8 hrs</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Affiliate networks</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Traffic &amp; sales</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">ASO</span>
                        </div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <div class="heading d-flex justify-content-between align-items-center w-100 me-3">
                            <h4 class="m-0">22. Freelance Mastery &amp; Career Prep</h4>
                            <span class="badge bg-light text-primary border rounded-pill">2 hrs+</span>
                        </div>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">
                            <span class="badge bg-light text-dark border me-1 mb-1">Freelancing</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Fiverr &amp; Upwork</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Portfolio</span>
                            <span class="badge bg-light text-dark border me-1 mb-1">Proposals</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="#apply" class="eduhive-btn">
                <span>Download the Free Syllabus (PDF)</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- HANDS-ON TOOLS -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">Hands-on tools</span>
            <h2 class="sec-title__title">70+ Tools You Will Actually Use</h2>
            <p class="text-muted mx-auto" style="max-width:760px">Real tool training across SEO, ads, content, AI, analytics and automation.</p>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-8 g-2 mt-4 text-center">
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">SEMrush</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Ahrefs</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Search Console</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">GA4</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Google Ads</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Meta Ads</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">ChatGPT</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Gemini</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Midjourney</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">DALL-E</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Jasper</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">copy.ai</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Canva</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Yoast</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">WordPress</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Elementor</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Mailchimp</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">HubSpot</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">DV360</div></div>
            <div class="col"><div class="p-3 bg-white border rounded shadow-sm small fw-bold text-dark">Merchant Center</div></div>


            



        </div>

        <div class="text-center mt-4">
            <a href="#apply" class="eduhive-btn">
                <span>Talk to a Counsellor</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- YOUR JOURNEY -->
<section class="section-course-journey-wrapper">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">Your complete journey</span>
            <h2 class="sec-title__title">From Learning To Placement, Step By Step</h2>
        </div>

        <div class="row gutter-y-30">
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
        </div>

        <div class="text-center mt-5">
            <a href="#apply" class="eduhive-btn">
                <span>Book a Free Demo Class</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- CAREER ROLES -->
<section class="section-career-outcomes-wrapper" id="roles">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">Career outcomes</span>
            <h2 class="sec-title__title">Roles You Can Train For After This Course</h2>
            <p class="text-muted mx-auto" style="max-width:760px">Skills that open doors as an employee, a freelancer, or a business owner.</p>
        </div>

        <div class="row gutter-y-30">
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
<section class="section-reputation-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <span class="sec-title__tagline">Our reputation</span>
                <h2 class="h2 fw-bold text-white mb-3">We Build Skills. Our Students Build Our Reputation.</h2>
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
<section class="py-5" id="support">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">100% placement assistance</span>
            <h2 class="sec-title__title">The Career Support You Get</h2>
            <p class="text-muted mx-auto" style="max-width:760px">Structured support, not a job promise. We prepare you and open doors, and support you until you are placed.</p>
        </div>

        <div class="row gutter-y-30">
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Resume &amp; LinkedIn</b><ul class="small text-muted ps-3 m-0"><li>ATS-friendly resume for marketing roles</li><li>LinkedIn profile with project showcase</li></ul></div></div>
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Interview Mastery</b><ul class="small text-muted ps-3 m-0"><li>HR and technical mock interviews</li><li>Personalised feedback for confidence</li></ul></div></div>
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Expert Mentorship</b><ul class="small text-muted ps-3 m-0"><li>1-on-1 guidance from practitioners</li><li>Doubt-clearing through the course</li></ul></div></div>
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Portfolio Building</b><ul class="small text-muted ps-3 m-0"><li>Live-project case studies</li><li>Shareable portfolio for recruiters</li></ul></div></div>
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Hiring Network</b><ul class="small text-muted ps-3 m-0"><li>Introductions to hiring partners</li><li>Interview referrals for eligible students</li></ul></div></div>
            <div class="col-lg-4 col-md-6"><div class="card h-100 p-4 border rounded-3"><b class="d-block text-dark mb-2 fs-6">Personality Development</b><ul class="small text-muted ps-3 m-0"><li>Communication and grooming sessions</li><li>Aptitude and soft-skills practice</li></ul></div></div>
        </div>

        <div class="text-center mt-4">
            <a href="#apply" class="eduhive-btn">
                <span>Get Placement Details</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-light" id="faq">
    <div class="container">
        <div class="sec-title sec-title--center text-center mb-5">
            <span class="sec-title__tagline">Answers</span>
            <h2 class="sec-title__title">Advanced Digital Marketing Course FAQ</h2>
        </div>

        <div class="course-details__accordion mx-auto" style="max-width:840px">
            <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                <div class="accordion active">
                    <div class="accordion-title">
                        <h4>How long is the Advanced Digital Marketing Course with AI?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">The course runs 9 months and 204 hours across 22 modules, with online and offline batches and both weekday and weekend options.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>What are the advanced digital marketing course fees?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">The advanced digital marketing course fees vary by campus and batch and are shared on enquiry, with flexible EMI options through our finance partners. Use "Check Fee Structure" or talk to a counsellor for the current fee.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Is this an AI digital marketing course?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">Yes. AI tools, prompt engineering and AI-assisted execution are integrated across the modules, alongside core digital marketing. AI is taught as a way to work faster and smarter, not as a replacement for marketing skill.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Do you teach AEO, GEO and Google AI Overviews?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">The course covers how AI is changing search and how to optimise content for AI answers and AI Overviews.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Is the internship paid?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">Yes. The course includes a 6-month paid internship where you work on real client deliverables under mentor supervision.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Does IDCM provide placement support?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">Yes, 100% placement assistance: resume and LinkedIn help, mock interviews, portfolio building and introductions to hiring partners. This is dedicated support, not a guaranteed job.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>What is the eligibility?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">Anyone who has passed 10+2 or above can join. No prior marketing experience is needed, and there is no application fee.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Is this an advanced certificate or an advanced diploma in digital marketing?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">This is an Advanced Diploma in Digital Marketing, a more in-depth credential than a short advanced certificate in digital marketing. It carries more modules, 36+ live projects, a 6-month paid internship and up to 21 certifications.</div>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-title">
                        <h4>Where are the campuses and is online available?</h4>
                        <span class="accordion-title__icon"></span>
                    </div>
                    <div class="accordion-content">
                        <div class="inner p-3">Campuses are in Kolkata, Palakkad and Rohini (Delhi), with live online batches for pan-India students.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="https://wa.me/918100704878?text=Hi%20IDCM%2C%20I%20want%20details%20about%20the%20Advanced%20Digital%20Marketing%20Course%20with%20AI" target="_blank" class="eduhive-btn">
                <span>Chat on WhatsApp</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="fab fa-whatsapp"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="cta-one py-5 text-center text-white bg-dark">
    <div class="container">
        <h2 class="h2 fw-bold text-white mb-2">Ready To Become A Job-Ready Digital Marketer?</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width:620px">Book a free demo class, meet the trainers, and see the live-project and AI-first approach for yourself. No obligation.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="#apply" class="eduhive-btn">
                <span>Book a Free Demo Class</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span></span>
            </a>
            <a href="tel:+918100704878" class="eduhive-btn eduhive-btn--normal">
                <span>Call 8100704878</span>
                <span class="eduhive-btn__icon"><span class="eduhive-btn__icon__inner"><i class="icon-telephone"></i></span></span>
            </a>
        </div>
    </div>
</section>

<!-- STICKY MOBILE CTA BAR -->
<div class="fixed-bottom bg-white border-top p-2 d-flex gap-2 d-md-none shadow-lg" style="z-index: 950;">
    <a href="#apply" class="btn btn-warning w-50 fw-bold text-white">Book Free Demo</a>
    <a href="https://wa.me/918100704878?text=Hi%20IDCM%2C%20I%20want%20course%20details" target="_blank" class="btn btn-success w-50 fw-bold">WhatsApp</a>
</div>
@endsection