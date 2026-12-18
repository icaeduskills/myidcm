@extends('layouts.main')
@section('content')


<!-- ========================================= IDCM SEO HERO HTML ========================================= -->

<section class="idcm-seo-hero-wrapper" style="background-image: url('{{ asset('assets/frontend/images/seo-course-in-kolkata-img.webp') }}');">
    <div class="container">

        <ul class="eduhive-breadcrumb list-unstyled">
            <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="/">Home</a></li>
            <li><span>{{ $contentMain->name}}</span></li>
        </ul><!-- /.eduhive-breadcrumb list-unstyled -->

        <div class="idcm-seo-hero-grid">

            <!-- LEFT CONTENT -->
            <div class="idcm-seo-content">

                <div class="idcm-seo-tag">
                    <span class="idcm-seo-tag-icon">
                        <i class="ri-graduation-cap-line"></i>
                    </span>
                    Classroom Mode: Chowringhee, Kolkata
                </div>

                <h1>SEO Course in <span>Kolkata</span></h1>

                <p class="idcm-seo-description">
                    From SEO fundamentals to advanced AI-driven search strategies,
                    develop the skills employers value. Get practical training,
                    work on live projects and build the confidence to pursue
                    exciting opportunities in SEO and digital marketing.
                </p>

                <!-- CONTACT AND LOCATION -->
                <ul class="idcm-seo-location">

                    <li>
                        <div class="idcm-seo-location-content">
                            <span class="idcm-seo-location-title">
                                OUR INSTITUTE ADDRESS
                            </span>
                            <a href="https://maps.app.goo.gl/1X9Exi5HC45x3rBc9"
                               target="_blank" rel="noopener">
                                60B Chowringhee Road, Rabindra Sadan,
                                Near Exide More, Kolkata, West Bengal 700020
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="idcm-seo-location-content">
                            <span class="idcm-seo-location-title">
                                TALK TO OUR COUNSELLOR
                            </span>
                            <a href="tel:+918100704878">
                                +91 8100704878
                            </a>
                        </div>
                    </li>

                </ul>

                <div class="idcm-seo-partners d-lg-none d-block">

                    <p>TRUSTED PARTNERSHIPS</p>

                    <div class="idcm-seo-partners-list">

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/meta-pertner.webp" alt="Meta Business Partner">
                            <span>Meta Business Partner</span>
                        </div>

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/google-partner.webp" alt="Google Partner">
                            <span>Google Partner</span>
                        </div>

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/nsdc-logo.webp" alt="NSDC">
                            <span>NSDC</span>
                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT FORM -->
            <div class="idcm-seo-form-column">

                <div class=" form-one">
                    <div class="form-one__group">
                        <form id="bannerLeadCaptureForm" class="contact-page__form" action="{{ route('capture-lead')}}"
                            method="post">
                            @csrf
                            @include('common.leadCaptureFormField')
                        </form>
                    </div>
                </div>

                <!-- OFFICIAL PARTNERS -->
                <div class="idcm-seo-partners d-lg-block d-none">

                    <p>TRUSTED PARTNERSHIPS</p>

                    <div class="idcm-seo-partners-list">

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/meta-pertner.webp" alt="Meta Business Partner">
                            <span>Meta Business Partner</span>
                        </div>

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/google-partner.webp" alt="Google Partner">
                            <span>Google Partner</span>
                        </div>

                        <div class="idcm-seo-partner">
                            <img src="assets/frontend/images/nsdc-logo.webp" alt="NSDC">
                            <span>NSDC</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>



<section class="section-location-band-wrapper">
    <div class="container">
        <div class="idcm-band">

            <!-- Job Guarantee -->
            <div class="idcm-band__item">
                <div class="idcm-band__ic">
                    <i class="ri-shield-check-line"></i>
                </div>
                <div class="idcm-band__content">
                    <b>100% Job Guarantee</b>
                    <span>Diploma &amp; Advanced Diploma</span>
                </div>
            </div>

            <!-- AI Integrated -->
            <div class="idcm-band__item">
                <div class="idcm-band__ic">
                    <i class="ri-ai-generate"></i>
                </div>
                <div class="idcm-band__content">
                    <b>AI-Integrated</b>
                    <span>Current-tool curriculum</span>
                </div>
            </div>

            <!-- Live Projects -->
            <div class="idcm-band__item">
                <div class="idcm-band__ic">
                    <i class="ri-macbook-line"></i>
                </div>
                <div class="idcm-band__content">
                    <b>Live Projects</b>
                    <span>36+ real campaigns</span>
                </div>
            </div>

            <!-- Paid Internship -->
            <div class="idcm-band__item">
                <div class="idcm-band__ic">
                    <i class="ri-briefcase-4-line"></i>
                </div>
                <div class="idcm-band__content">
                    <b>Paid Internship</b>
                    <span>Diploma &amp; Advanced Diploma</span>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="idcm-success-wrapper bg-g-light" id="student-success">

    <div class="idcm-success-container">

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Section Heading -->
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">

                    <h3 class="sec-title__title"><span>Meet Our </span> <span class="sec-title__title__shape sec-title__title__text">Career Achievers</span></h3><!-- /.sec-title__title -->

                    <h5>Meet IDCM alumni building careers as digital marketing executives, SEO specialists, social media managers, PPC analysts, and content creators across industries.</h5>

                </div>
            </div>
        </div>
        

        <!-- Automatic Student Slider -->
        <div class="idcm-success-slider">

            <ul>
                <!-- Original Student Cards -->
                @foreach(getPlacements() as $placement)
                <li>

                    <!-- STUDENT CARD -->
                    <div class="idcm-success-card">

                        <!-- STUDENT IMAGE -->
                        <div class="idcm-success-card-image">

                            <img
                                src="{{ getSizedImage($placement->featured_image) }}"
                                alt="{{ $placement->name }}"
                                data-no-retina=""
                            >
                        </div>


                        <!-- STUDENT CONTENT -->
                        <div class="idcm-success-card-content">

                            <h3>{{ $placement->name }}</h3>

                            <!-- DESIGNATION -->
                            <div class="idcm-success-info-item">

                                <div class="idcm-success-info-icon">
                                    <i class="ri-briefcase-4-line"></i>
                                </div>

                                <div class="idcm-success-info-text">

                                    <span>DESIGNATION</span>

                                    <p>{{ $placement->dasignation }}</p>

                                </div>

                            </div>


                            <!-- PLACED AT -->
                            <div class="idcm-success-info-item">

                                <div class="idcm-success-info-icon">
                                    <i class="ri-building-line"></i>
                                </div>

                                <div class="idcm-success-info-text">

                                    <span>PLACED AT</span>

                                    <p>{{ $placement->placed_at }}</p>

                                </div>

                            </div>

                        </div>

                    </div>

                </li>

                @endforeach
            </ul>

        </div>

        <!-- CTA Buttons -->
        <div class="idcm-success-buttons">


            


            <a href="https://www.myidcm.com/placement-details" class="eduhive-btn">

                <span>View More Placements</span>

                <span class="eduhive-btn__icon">

                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>

                </span>

            </a>

        </div>

    </div>

</section>




<section class="idcm-seo-content-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sec-title text-center mx-auto">
                    <p class="sec-title__tagline">
                        Why learn SEO
                    </p>

                    <h2 class="sec-title__title">
                        What Is SEO and Why It Matters in the AI Era
                    </h2>

                    <p class="idcm-lead">
                        Search is still how most people find a business, a product or an answer.
                        What has changed is where the answer appears: on Google, in AI Overviews,
                        and inside AI assistants. SEO is the skill behind all three.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="idcm-define">
                    <h3>What Is SEO?</h3>

                    <p>Search Engine Optimisation (SEO) is the practice of improving a website so it appears higher in Google and in AI-generated answers for the searches its customers make. Better visibility brings free, steady traffic without paying for every click.</p>

                    <div class="idcm-define__eg d-flex align-items-start">
                        <div>
                            <b>Real-life Example</b>
                            <p>
                                When someone in Kolkata searches "bakery near me", SEO
                                helps decide which bakeries appear first on Google, in
                                Maps and in AI answers.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="seo-type-bar">
                    <h3>Types of SEO</h3>
                    <ul>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                        <li>
                            <h4>On-Page SEO</h4>
                            <p>Optimising titles, headings, content and images on each page for the right keywords.</p>
                        </li>
                    </ul>

                </div>
                

            </div>


        </div>
    </div>

</section>


<!-- IDCM Learning Steps Section -->
<!-- <section class="idcm-steps-wrapper">
    <div class="container">

        <div class="idcm-steps-heading">
            <span>OUR LEARNING APPROACH</span>

            <h2>Learn, Practise, Improve & Build Your Portfolio</h2>

            <p>
                Turn digital marketing knowledge into practical skills
                through our step-by-step learning approach.
            </p>
        </div>

        
        <div class="idcm-steps-wrapper-list"> 
            <ul class="idcm-steps-list">

                
                <li>
                    <div class="idcm-step-number">
                        <span>01</span>
                    </div>
                    <div class="idcm-step-card">
                        
                        <h3>Learn the Concept</h3>
                        
                    </div>
                </li>

                
                <li>
                    <div class="idcm-step-number">
                        <span>02</span>
                    </div>
                    <div class="idcm-step-card">
                        
                        <h3>Apply It on a Live Site</h3>
                        
                    </div>
                </li>

                
                <li>
                    <div class="idcm-step-number">
                        <span>03</span>
                    </div>
                    <div class="idcm-step-card">
                        
                        <h3>Get Trainer Feedback</h3>
                        
                    </div>
                </li>

                
                <li>
                    <div class="idcm-step-number">
                        <span>04</span>
                    </div>
                    <div class="idcm-step-card">
                        
                        <h3>Add It to Your Portfolio</h3>
                        
                    </div>
                </li>

            </ul>
        </div>



        <div class="idcm-steps-wrapper-two-list">
            <ul>
                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-1</small>
                    <h3>Keyword Research</h3>
                    <p>Find the searches worth targeting and map them to the right pages.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-1</small>
                    <h3>On-Page and Content Optimisation</h3>
                    <p>Optimise pages with Yoast and WordPress SEO plugins, and create content that ranks.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-1</small>
                    <h3>SEO Audits and Search Console</h3>
                    <p>Run SEO audits, fix issues with Google Search Console, optimise images and understand AMP pages.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-1</small>
                    <h3>Link Building and Outreach</h3>
                    <p>Plan link building, use position tracking, find guest blogging openings and run outreach.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-II</small>
                    <h3>Backlink Audits and GSC Keywords</h3>
                    <p>Audit and analyse backlinks, and use Search Console keyword data to push rankings.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-II</small>
                    <h3>Local SEO</h3>
                    <p>Optimise Google Business Profiles and build local citations so businesses rank in Maps.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-II</small>
                    <h3>Online Reputation Management</h3>
                    <p>Monitor reviews, respond to negative ones and create positive content that protects a brand.</p>
                </li>

                <li>
                    <b aria-hidden="true"></b>
                    <small>SEO-II</small>
                    <h3>Advanced Technical SEO</h3>
                    <p>Improve site architecture, set up redirects, use advanced Search Console and the disavow tool.</p>
                </li>
            </ul>
        </div>

    </div>
</section> -->




<section class="idcm-course-section">
    <div class="container">

        <div class="course-section-heading">
            <span>OUR SEO COURSES</span>
            <h2>Choose the Right SEO Course for Your Career</h2>
            <p>Learn SEO step by step with practical training, industry-focused curriculum and live projects.</p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Certificate Course -->
            <div class="col-lg-4 col-md-6">
                <div class="course-card">

                    <div class="course-card-header">
                        <div class="course-icon course-icon-certificate">
                            <i class="ri-award-line"></i>
                        </div>
                        <span class="course-label">Foundation Level</span>
                        <h3>Certificate in SEO</h3>
                        <p>Build a strong foundation in Search Engine Optimisation.</p>
                    </div>

                    <div class="course-info">
                        <div>
                            <i class="ri-calendar-line"></i>
                            <span>3 Months</span>
                        </div>
                        <div>
                            <i class="ri-book-open-line"></i>
                            <span>18 SEO Hours</span>
                        </div>
                    </div>

                    <div class="course-progress">
                        <div class="progress-heading">
                            <span>SEO Learning Coverage</span>
                            <strong>Basic</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar certificate-progress" style="width: 35%;"></div>
                        </div>
                    </div>

                    <div class="course-features">
                        <h4>What You'll Learn</h4>
                        <ul>
                            <li>SEO Fundamentals</li>
                            <li>Keyword Research</li>
                            <li>On-Page SEO</li>
                            <li>Basic Technical SEO</li>
                            <li>SEO Tools Introduction</li>
                            <li>Off-Page SEO Strategies</li>
                        </ul>
                    </div>

                    <div class="course-card-footer">
                        <a href="javascript:void(0);" class="course-btn"
                           data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            Enquire Now <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Diploma Course -->
            <div class="col-lg-4 col-md-6">
                <div class="course-card">

                    <div class="featured-badge">Paid internship + 100% job guarantee</div>

                    <div class="course-card-header">
                        <div class="course-icon course-icon-diploma">
                            <i class="ri-graduation-cap-line"></i>
                        </div>
                        <span class="course-label">Intermediate Level</span>
                        <h3>Diploma in SEO</h3>
                        <p>Develop practical SEO skills to manage and optimise websites.</p>
                    </div>

                    <div class="course-info">
                        <div>
                            <i class="ri-calendar-line"></i>
                            <span>6 Months</span>
                        </div>
                        <div>
                            <i class="ri-book-open-line"></i>
                            <span>38 SEO Hours</span>
                        </div>
                    </div>

                    <div class="course-progress">
                        <div class="progress-heading">
                            <span>SEO Learning Coverage</span>
                            <strong>Intermediate</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar diploma-progress" style="width: 65%;"></div>
                        </div>
                    </div>

                    <div class="course-features">
                        <h4>What You'll Learn</h4>
                        <ul>
                            <li>Advanced Keyword Research</li>
                            <li>On-Page SEO Optimisation</li>
                            <li>Technical SEO</li>
                            <li>Off-Page SEO & Link Building</li>
                            <li>Google Search Console</li>
                            <li>SEO Performance Analysis</li>
                        </ul>
                    </div>

                    <div class="course-card-footer">
                        <a href="javascript:void(0);" class="course-btn"
                           data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            Enquire Now <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Advanced Diploma Course -->
            <div class="col-lg-4 col-md-6">
                <div class="course-card">

                    <div class="featured-badge">Paid internship + 100% job guarantee</div>

                    <div class="course-card-header">
                        <div class="course-icon course-icon-advanced">
                            <i class="ri-rocket-line"></i>
                        </div>
                        <span class="course-label">Advanced Level</span>
                        <h3>Advanced Diploma in SEO</h3>
                        <p>Master advanced SEO strategies and prepare for real-world projects.</p>
                    </div>

                    <div class="course-info">
                        <div>
                            <i class="ri-calendar-line"></i>
                            <span>9 Months</span>
                        </div>
                        <div>
                            <i class="ri-book-open-line"></i>
                            <span>38 SEO Hours</span>
                        </div>
                    </div>

                    <div class="course-progress">
                        <div class="progress-heading">
                            <span>SEO Learning Coverage</span>
                            <strong>Advanced</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar advanced-progress" style="width: 100%;"></div>
                        </div>
                    </div>

                    <div class="course-features">
                        <h4>What You'll Learn</h4>
                        <ul>
                            <li>Advanced Technical SEO</li>
                            <li>Enterprise-Level SEO Strategy</li>
                            <li>Local SEO & International SEO</li>
                            <li>Content & Semantic SEO</li>
                            <li>SEO Auditing & Reporting</li>
                            <li>AI Search & GEO Fundamentals</li>
                        </ul>
                    </div>

                    <div class="course-card-footer">
                        <a href="javascript:void(0);" class="course-btn"
                           data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            Enquire Now <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>




<section class="idcm-ai-tools-wrapper">
    <div class="idcm-ai-tools-container">

        <!-- SECTION HEADING -->
        <span class="idcm-ai-label">AI TOOLS</span>

        <h2 class="idcm-ai-heading">
            Learn AI Tools for SEO Hands-On at IDCM
        </h2>

        <p class="idcm-ai-subheading">
            The AI and SEO tools you practise on in class.
        </p>

        <!-- TOOLS LIST -->
        <ul>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/chatgpt-logo.png" alt="ChatGPT Logo">
                </div>
                ChatGPT
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/google-gemini-logo.png" alt="Google Gemini Logo">
                </div>
                Google Gemini
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/claude-logo.png" alt="Claude Logo">
                </div>
                Claude
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/perplexity-logo.png" alt="Perplexity Logo">
                </div>
                Perplexity
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/screaming-frog-logo.png" alt="Screaming Frog Logo">
                </div>
                Screaming Frog
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/semrush-logo.png" alt="Semrush Logo">
                </div>
                Semrush
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/ahrefs-logo.png" alt="Ahrefs Logo">
                </div>
                Ahrefs
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/surfer-seo-logo.png" alt="Surfer SEO Logo">
                </div>
                Surfer SEO
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/alli-ai-logo.png" alt="Alli AI Logo">
                </div>
                Alli AI
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/se-ranking-logo.png" alt="SE Ranking Logo">
                </div>
                SE Ranking
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/google-analytics-logo.webp" alt="Google Analytics Logo">
                </div>
                Google Analytics
            </li>

            <li>
                <div class="idcm-ai-icon">
                    <img src="assets/frontend/images/google-search-console-logo.png" alt="Google Search Console Logo">
                </div>
                Google Search Console
            </li>

        </ul>

        <!-- CTA -->
        <div class="idcm-ai-cta">
            <p>See these tools in a live class before you join.</p>

            <a href="/contact-us">
                Book for a Demo Class
            </a>
        </div>

    </div>
</section>



<section class="idcm-career-wrapper">
    <div class="container">

        <!-- Section Heading -->
        <div class="career-heading">
            <span class="career-eyebrow">SEO Career Growth</span>
            <h2>Your SEO Career Roadmap and Salary in Kolkata</h2>
            <p>
                Where your SEO skills take you after the course, from your first job to SEO Manager.
                Select a role to see its skills, projects and targets, and how expected pay in Kolkata
                grows with experience.
            </p>
        </div>

        <!-- Career Tabs -->
        <div class="career-main-card">

            <div class="career-tabs-wrap">
                <ul class="nav nav-tabs career-tabs" id="careerTabs" role="tablist">

                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="role-one-tab" data-bs-toggle="tab"
                            data-bs-target="#role-one" type="button" role="tab">
                            <span class="career-step">01</span>
                            <span class="career-tab-text">
                                <strong>SEO Fresher</strong>
                                <small>0–1 Year</small>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="role-two-tab" data-bs-toggle="tab"
                            data-bs-target="#role-two" type="button" role="tab">
                            <span class="career-step">02</span>
                            <span class="career-tab-text">
                                <strong>SEO Executive</strong>
                                <small>1–3 Years</small>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="role-three-tab" data-bs-toggle="tab"
                            data-bs-target="#role-three" type="button" role="tab">
                            <span class="career-step">03</span>
                            <span class="career-tab-text">
                                <strong>Senior SEO Executive</strong>
                                <small>2–5 Years</small>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="role-four-tab" data-bs-toggle="tab"
                            data-bs-target="#role-four" type="button" role="tab">
                            <span class="career-step">04</span>
                            <span class="career-tab-text">
                                <strong>SEO Analyst</strong>
                                <small>3–6 Years</small>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="role-five-tab" data-bs-toggle="tab"
                            data-bs-target="#role-five" type="button" role="tab">
                            <span class="career-step">05</span>
                            <span class="career-tab-text">
                                <strong>SEO Team Lead</strong>
                                <small>5–9 Years</small>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="role-six-tab" data-bs-toggle="tab"
                            data-bs-target="#role-six" type="button" role="tab">
                            <span class="career-step">06</span>
                            <span class="career-tab-text">
                                <strong>SEO Manager</strong>
                                <small>7+ Years</small>
                            </span>
                        </button>
                    </li>

                </ul>
            </div>

            <!-- Tab Content -->
            <div class="tab-content career-tab-content">

                <!-- Step 1 -->
                <div class="tab-pane fade show active" id="role-one" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 01 · START YOUR JOURNEY</span>
                            <h3>SEO Fresher / SEO Trainee</h3>
                            <p>Learn the fundamentals of search engine optimisation and build your practical SEO foundation.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹12,000 – ₹18,000</strong>
                            <span>₹1.4 L – ₹2.2 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>SEO fundamentals and search engine basics</li>
                                    <li>Keyword research and search intent</li>
                                    <li>On-page SEO and meta tags</li>
                                    <li>Basic technical SEO concepts</li>
                                    <li>Google Search Console and Analytics basics</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Perform keyword research for a website</li>
                                    <li>Optimise page titles and meta descriptions</li>
                                    <li>Create an SEO-friendly blog outline</li>
                                    <li>Submit a basic website audit report</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Support daily SEO activities</li>
                                    <li>Research keywords and competitors</li>
                                    <li>Assist with on-page optimisation</li>
                                    <li>Follow SEO checklists and instructions</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Complete assigned SEO tasks accurately</li>
                                    <li>Understand keyword and page optimisation</li>
                                    <li>Prepare clear SEO reports</li>
                                    <li>Build consistency in daily SEO work</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>How to move up?</strong>
                        <p>Build a strong foundation in keyword research, on-page SEO and technical basics. Practise on live websites and learn to measure your work.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="tab-pane fade" id="role-two" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 02 · BUILD YOUR EXPERIENCE</span>
                            <h3>SEO Executive</h3>
                            <p>Take ownership of regular SEO tasks and work towards improving website visibility and organic performance.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹16,000 – ₹24,000</strong>
                            <span>₹1.9 L – ₹2.9 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>Advanced keyword research</li>
                                    <li>On-page and off-page SEO</li>
                                    <li>Competitor analysis</li>
                                    <li>Link building and content optimisation</li>
                                    <li>Google Analytics and Search Console</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Optimise multiple website pages</li>
                                    <li>Execute a keyword mapping exercise</li>
                                    <li>Build a relevant backlink plan</li>
                                    <li>Prepare monthly SEO performance reports</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Manage daily SEO activities</li>
                                    <li>Track keyword rankings and traffic</li>
                                    <li>Coordinate with content and development teams</li>
                                    <li>Identify basic website SEO issues</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Improve organic visibility of assigned pages</li>
                                    <li>Complete monthly SEO deliverables</li>
                                    <li>Maintain accurate reporting</li>
                                    <li>Identify and resolve routine SEO issues</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>How to move up?</strong>
                        <p>Take responsibility for complete SEO campaigns. Learn to analyse performance, prioritise tasks and recommend improvements based on data.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="tab-pane fade" id="role-three" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 03 · TAKE OWNERSHIP</span>
                            <h3>Senior SEO Executive</h3>
                            <p>Handle complex SEO activities independently and take ownership of campaign performance.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹22,000 – ₹35,000</strong>
                            <span>₹2.6 L – ₹4.2 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>Advanced technical SEO</li>
                                    <li>Content strategy and topical authority</li>
                                    <li>Website audits and competitor analysis</li>
                                    <li>Conversion-focused SEO</li>
                                    <li>Advanced reporting and analytics</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Conduct a complete website SEO audit</li>
                                    <li>Develop a content optimisation strategy</li>
                                    <li>Plan internal linking improvements</li>
                                    <li>Recover underperforming website pages</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Manage SEO campaigns independently</li>
                                    <li>Identify technical and content gaps</li>
                                    <li>Coordinate SEO implementation</li>
                                    <li>Monitor campaign performance</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Improve organic traffic and keyword visibility</li>
                                    <li>Resolve high-priority SEO issues</li>
                                    <li>Improve content and landing page performance</li>
                                    <li>Deliver measurable campaign improvements</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>How to move up?</strong>
                        <p>Develop analytical thinking and strategic planning skills. Start guiding junior executives and connect SEO activities with business outcomes.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="tab-pane fade" id="role-four" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 04 · BECOME DATA-DRIVEN</span>
                            <h3>SEO Analyst</h3>
                            <p>Use data, research and performance insights to identify opportunities and improve organic growth.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹28,000 – ₹45,000</strong>
                            <span>₹3.4 L – ₹5.4 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>SEO data analysis and reporting</li>
                                    <li>Google Analytics 4 and Search Console</li>
                                    <li>Technical SEO auditing</li>
                                    <li>Competitor and market research</li>
                                    <li>Looker Studio and data visualisation</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Analyse organic traffic trends</li>
                                    <li>Identify keyword growth opportunities</li>
                                    <li>Build an SEO performance dashboard</li>
                                    <li>Prepare a data-backed SEO strategy</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Analyse website and campaign data</li>
                                    <li>Identify performance gaps</li>
                                    <li>Prepare actionable SEO insights</li>
                                    <li>Support strategic decision-making</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Identify opportunities for organic growth</li>
                                    <li>Improve reporting accuracy</li>
                                    <li>Provide actionable recommendations</li>
                                    <li>Measure SEO performance against business goals</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>How to move up?</strong>
                        <p>Turn data into decisions. Develop leadership skills, manage campaign priorities and communicate SEO strategy clearly to stakeholders.</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="tab-pane fade" id="role-five" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 05 · LEAD THE TEAM</span>
                            <h3>SEO Team Lead</h3>
                            <p>Lead SEO professionals, manage multiple accounts and ensure consistent campaign performance.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹40,000 – ₹65,000</strong>
                            <span>₹4.8 L – ₹7.8 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>Managing team members</li>
                                    <li>Delegating tasks</li>
                                    <li>Client meetings</li>
                                    <li>Creating SEO strategies</li>
                                    <li>Monitoring campaign performance across accounts</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Lead a team across several client accounts</li>
                                    <li>Build SOPs and a training plan for your team</li>
                                    <li>Run quarterly business reviews with clients</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Team management and delegation</li>
                                    <li>Account health and client retention</li>
                                    <li>Campaign planning and execution</li>
                                    <li>Reviewing team performance and output</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Retain and grow your client accounts</li>
                                    <li>Raise team output without lowering quality</li>
                                    <li>Meet campaign goals across accounts</li>
                                    <li>Maintain client satisfaction</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>How to move up?</strong>
                        <p>Think in business terms: budgets, resources, long-term growth and revenue. Owning outcomes for a whole function is the step to SEO Manager.</p>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="tab-pane fade" id="role-six" role="tabpanel">

                    <div class="career-role-header">
                        <div>
                            <span class="career-role-label">STEP 06 · OWN THE SEO FUNCTION</span>
                            <h3>SEO Manager</h3>
                            <p>Own the overall SEO strategy, lead teams and align organic growth with business objectives.</p>
                        </div>

                        <div class="career-salary">
                            <small>Expected monthly pay</small>
                            <strong>₹55,000 – ₹1,00,000</strong>
                            <span>₹6.6 L – ₹12 L / year</span>
                        </div>
                    </div>

                    <div class="row g-4 career-detail-grid">
                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Skills to Develop</h4>
                                <ul>
                                    <li>SEO strategy and business planning</li>
                                    <li>Budget and resource management</li>
                                    <li>Team leadership and recruitment</li>
                                    <li>Stakeholder and client management</li>
                                    <li>ROI measurement and forecasting</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Practical Projects</h4>
                                <ul>
                                    <li>Build an annual SEO growth roadmap</li>
                                    <li>Manage SEO budgets and resources</li>
                                    <li>Lead cross-functional growth initiatives</li>
                                    <li>Present performance and ROI to leadership</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Key Responsibilities</h4>
                                <ul>
                                    <li>Own the overall SEO strategy</li>
                                    <li>Manage team and campaign performance</li>
                                    <li>Coordinate with business stakeholders</li>
                                    <li>Drive organic growth and revenue opportunities</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="career-detail-box">
                                <h4>Performance Targets</h4>
                                <ul>
                                    <li>Achieve business-aligned organic growth</li>
                                    <li>Improve SEO return on investment</li>
                                    <li>Build a high-performing SEO team</li>
                                    <li>Deliver long-term search visibility</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="career-next-step">
                        <strong>What comes next?</strong>
                        <p>Continue developing leadership and business strategy skills. Senior opportunities may include Head of SEO, Head of Organic Growth or Digital Marketing Director.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Salary Comparison Table -->
        <!-- <div class="career-salary-section">

            <div class="career-section-heading">
                <span class="career-eyebrow">Career Progression</span>
                <h3>How Your Earning Potential Grows</h3>
                <p>Indicative salary estimates for SEO roles in Kolkata.</p>
            </div>

            <div class="career-salary-table-wrap">
                <div class="table-responsive">
                    <table class="table career-salary-table align-middle">
                        <thead>
                            <tr>
                                <th>Career Role</th>
                                <th>Experience</th>
                                <th>Monthly Pay</th>
                                <th>Yearly Pay</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>SEO Fresher / SEO Trainee</td>
                                <td>0–1 Year</td>
                                <td>₹12,000 – ₹18,000</td>
                                <td>₹1.4 L – ₹2.2 L</td>
                            </tr>

                            <tr>
                                <td>SEO Executive</td>
                                <td>1–3 Years</td>
                                <td>₹16,000 – ₹24,000</td>
                                <td>₹1.9 L – ₹2.9 L</td>
                            </tr>

                            <tr>
                                <td>Senior SEO Executive</td>
                                <td>2–5 Years</td>
                                <td>₹22,000 – ₹35,000</td>
                                <td>₹2.6 L – ₹4.2 L</td>
                            </tr>

                            <tr>
                                <td>SEO Analyst</td>
                                <td>3–6 Years</td>
                                <td>₹28,000 – ₹45,000</td>
                                <td>₹3.4 L – ₹5.4 L</td>
                            </tr>

                            <tr>
                                <td>SEO Team Lead</td>
                                <td>5–9 Years</td>
                                <td>₹40,000 – ₹65,000</td>
                                <td>₹4.8 L – ₹7.8 L</td>
                            </tr>

                            <tr>
                                <td>SEO Manager</td>
                                <td>7+ Years</td>
                                <td>₹55,000 – ₹1,00,000</td>
                                <td>₹6.6 L – ₹12 L</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="career-source-note">
                Market pay from job portals, not IDCM placement outcomes. Sources:
                <a href="https://in.indeed.com/explorer/marketing-jobs-kolkata,-wb" target="_blank" rel="noopener">Indeed</a>,
                <a href="https://ambitionbox.com/jobs/seo-executive-jobs-in-kolkata-prfloc" target="_blank" rel="noopener">AmbitionBox SEO Executive listings</a>,
                <a href="https://ambitionbox.com/jobs/seo-manager-jobs-in-kolkata-prfloc" target="_blank" rel="noopener">SEO Manager listings</a>,
                and <a href="https://hyring.com/jobseeker-toolkit/salary/seo-executive-salary-in-kolkata" target="_blank" rel="noopener">Hyring</a>,
                checked November 2026. Fewer Kolkata salaries are published for senior roles, so the top steps are estimates.
            </p>
        </div> -->

        <!-- Career Growth Factors -->
        <div class="career-growth-section">

            <div class="career-section-heading">
                <span class="career-eyebrow">Grow Faster</span>
                <h3>Four Things That Speed Up Your SEO Career</h3>
                <p>Build these skills alongside your technical SEO knowledge to progress faster.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-xl-3">
                    <div class="career-growth-card">
                        <div class="growth-number">01</div>
                        <h4>Handle Multiple Projects</h4>
                        <p>Working on several sites at once exposes you to more industries and tools, so you learn in one year what takes two.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="career-growth-card">
                        <div class="growth-number">02</div>
                        <h4>Manage Clients</h4>
                        <p>Explaining results and handling expectations is what separates an executive from a lead. Join client calls early.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="career-growth-card">
                        <div class="growth-number">03</div>
                        <h4>Think in Strategy</h4>
                        <p>Move from "which keyword" to "which pages grow revenue". Strategy owners get promoted to analyst and lead roles.</p>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="career-growth-card">
                        <div class="growth-number">04</div>
                        <h4>Build Industry Depth</h4>
                        <p>Specialising in one sector, such as education, ecommerce or healthcare, makes you the go-to person for that work.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- CTA -->
        <div class="career-cta">
            <div>
                <span>Plan Your Next Step</span>
                <h3>Still confused about your future career?</h3>
                <p>Talk to our career advisor and understand your next step in SEO.</p>
            </div>

            <a href="#contact" class="career-cta-btn"
                data-enquire="counsellor" data-ga="career_advisor">
                Contact Our Career Advisor
                <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>











<section class="idcm-alumni-wrapper">

    <div class="idcm-alumni-container">

        <!-- Section Heading -->
        <div class="idcm-alumni-heading">
            <h2>Our Alumni Work Here</h2>
            <p>
                IDCM learners have been placed at these companies, from digital agencies and tech firms to
                <br class="desktop-break">
                travel, real estate, retail and wellness brands.
            </p>
        </div>

        <!-- CSS Pause Control -->
        <input type="checkbox" id="idcm-logo-pause">

        <div class="idcm-logo-slider">

            <!-- ROW 1 -->
            <div class="idcm-logo-row">
                <div class="idcm-logo-track">

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CM" alt="Communique Media">
                        <strong>Communique Media</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CC" alt="Crafted Campus">
                        <strong>Crafted Campus</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CB" alt="Classy Bubble Entertainment">
                        <strong>Classy Bubble Entertainment</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=FT" alt="FloatingChip Technologies">
                        <strong>FloatingChip Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=DI" alt="Dignexus">
                        <strong>Dignexus</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AI" alt="AG Inc">
                        <strong>AG Inc</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=JH" alt="Just Holidays">
                        <strong>Just Holidays</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=NR" alt="Newkey Realtors">
                        <strong>Newkey Realtors</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=FA" alt="Franstorm AI">
                        <strong>Franstorm AI</strong>
                    </div>

                    <!-- Duplicate for seamless loop -->

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CM" alt="">
                        <strong>Communique Media</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CC" alt="">
                        <strong>Crafted Campus</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CB" alt="">
                        <strong>Classy Bubble Entertainment</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=FT" alt="">
                        <strong>FloatingChip Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=DI" alt="">
                        <strong>Dignexus</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AI" alt="">
                        <strong>AG Inc</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=JH" alt="">
                        <strong>Just Holidays</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=NR" alt="">
                        <strong>Newkey Realtors</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=FA" alt="">
                        <strong>Franstorm AI</strong>
                    </div>

                </div>
            </div>


            <!-- ROW 2 -->
            <div class="idcm-logo-row">
                <div class="idcm-logo-track">

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=NE" alt="Nicco Engineering Services">
                        <strong>Nicco Engineering Services</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MA" alt="MSR Assessment">
                        <strong>MSR Assessment</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=KJ" alt="KJK Jewellery">
                        <strong>KJK Jewellery</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=LG" alt="LMC Global">
                        <strong>LMC Global</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CC" alt="Creative Crawlers">
                        <strong>Creative Crawlers</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AG" alt="Abybaby Group">
                        <strong>Abybaby Group</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CA" alt="CRZ Academic Review">
                        <strong>CRZ Academic Review</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=TH" alt="Thatware">
                        <strong>Thatware</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=TK" alt="The Travel">
                        <strong>The Travel</strong>
                    </div>

                    <!-- Duplicate -->

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=NE" alt="">
                        <strong>Nicco Engineering Services</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MA" alt="">
                        <strong>MSR Assessment</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=KJ" alt="">
                        <strong>KJK Jewellery</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=LG" alt="">
                        <strong>LMC Global</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CC" alt="">
                        <strong>Creative Crawlers</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AG" alt="">
                        <strong>Abybaby Group</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CA" alt="">
                        <strong>CRZ Academic Review</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=TH" alt="">
                        <strong>Thatware</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=TK" alt="">
                        <strong>The Travel</strong>
                    </div>

                </div>
            </div>


            <!-- ROW 3 -->
            <div class="idcm-logo-row">
                <div class="idcm-logo-track">

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MH" alt="Mahe Technologies">
                        <strong>Mahe Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=HP" alt="Hidden Planet">
                        <strong>Hidden Planet</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=JT" alt="JR Technologies">
                        <strong>JR Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=PS" alt="Pran Shakti Wellness">
                        <strong>Pran Shakti Wellness</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=LA" alt="Letpot AI">
                        <strong>Letpot AI</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CD" alt="Code of Dolphins">
                        <strong>Code of Dolphins</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CI" alt="Comval IT Solutions">
                        <strong>Comval IT Solutions</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MQ" alt="Market Quotient">
                        <strong>Market Quotient</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AS" alt="Abhrani Solutions">
                        <strong>Abhrani Solutions</strong>
                    </div>

                    <!-- Duplicate -->

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MH" alt="">
                        <strong>Mahe Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=HP" alt="">
                        <strong>Hidden Planet</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=JT" alt="">
                        <strong>JR Technologies</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=PS" alt="">
                        <strong>Pran Shakti Wellness</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=LA" alt="">
                        <strong>Letpot AI</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CD" alt="">
                        <strong>Code of Dolphins</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=CI" alt="">
                        <strong>Comval IT Solutions</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=MQ" alt="">
                        <strong>Market Quotient</strong>
                    </div>

                    <div class="idcm-logo-card">
                        <img src="https://placehold.co/150x60?text=AS" alt="">
                        <strong>Abhrani Solutions</strong>
                    </div>

                </div>
            </div>

        </div>

        <!-- Pause / Play Button -->
        <div class="idcm-logo-controls">
            <label for="idcm-logo-pause">
                <span class="pause-text">Pause logos</span>
                <span class="play-text">Play logos</span>
            </label>
        </div>

    </div>

</section>



<section id="idcm-centre-section-wrapper">
    <div class="container">

        <!-- Section Heading -->
        <div class="idcm-centre-heading">
            <span>OUR CLASSROOM</span>
            <h2>Where You Will Learn</h2>
            <p>
                See it before you join. Every class runs in person at our
                Chowringhee centre, a short walk from Rabindra Sadan metro.
            </p>
        </div>

        <!-- Centre Card -->
        <div class="idcm-centre-card">

            <!-- Centre Image -->
            <div class="idcm-centre-image">

                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3685.019221671968!2d88.34732699999999!3d22.5409527!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02776edd2e2d67%3A0x6640e50fa7495643!2sIDCM%20%7C%20Digital%20Marketing%20Institute%20in%20Kolkata!5e0!3m2!1sen!2sin!4v1796633495046!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

                <div class="idcm-centre-image-label">
                    <span class="idcm-centre-image-icon"></span>
                    <div>
                        <strong>Visit Our Campus</strong>
                        <small>Chowringhee, Kolkata</small>
                    </div>
                </div>

            </div>

            <!-- Centre Information -->
            <div class="idcm-centre-content">

                <div class="idcm-centre-top">
                    <span class="idcm-centre-tag">OUR KOLKATA CENTRE</span>
                    <span class="idcm-centre-status">
                        <i></i> Classroom Learning
                    </span>
                </div>

                <h3>IDCM – Chowringhee, Exide</h3>

                <p class="idcm-centre-description">
                    Learn digital marketing through practical classroom
                    training at our conveniently located Chowringhee centre.
                    Visit us and experience the learning environment before
                    you join.
                </p>

                <!-- Centre Details -->
                <div class="idcm-centre-details">

                    <!-- Address -->
                    <div class="idcm-centre-detail">
                        <div class="idcm-centre-detail-icon idcm-icon-location"></div>

                        <div class="idcm-centre-detail-info">
                            <strong>Centre Address</strong>
                            <a href="https://maps.app.goo.gl/1X9Exi5HC45x3rBc9"
                               target="_blank"
                               rel="noopener"
                               data-ga="centre_gmb_map">
                                60B Chowringhee Road, Rabindra Sadan,
                                Near Exide More, Kolkata, West Bengal 700020
                            </a>
                        </div>
                    </div>

                    <!-- Metro -->
                    <div class="idcm-centre-detail">
                        <div class="idcm-centre-detail-icon idcm-icon-metro"></div>

                        <div class="idcm-centre-detail-info">
                            <strong>Nearest Metro Station</strong>
                            <p>
                                Rabindra Sadan Metro Station
                                <span>A short walk from the centre</span>
                            </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="idcm-centre-detail">
                        <div class="idcm-centre-detail-icon idcm-icon-phone"></div>

                        <div class="idcm-centre-detail-info">
                            <strong>Contact Number</strong>
                            <a href="tel:+918100704878"
                               data-ga="centre_tel">
                                +91 8100704878
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="idcm-centre-buttons">

                    <button type="button"
                            class="idcm-centre-btn idcm-centre-btn-primary"
                            data-enquire="visit"
                            data-ga="centre_book_visit">
                        Book a Visit
                        <i class="idcm-btn-arrow"></i>
                    </button>

                    <a href="https://maps.app.goo.gl/1X9Exi5HC45x3rBc9"
                       target="_blank"
                       rel="noopener"
                       class="idcm-centre-btn idcm-centre-btn-outline"
                       data-ga="centre_know_more">
                        Get Directions
                        <i class="idcm-btn-arrow"></i>
                    </a>

                </div>

                <div class="idcm-centre-bottom-note">
                    <i></i>
                    <p>Visit our centre and explore your learning environment.</p>
                </div>

            </div>

        </div>

    </div>
</section>






<!-- IDCM Journey CTA Section -->
<section class="idcm-journey-cta" id="start">
    <div class="idcm-journey-cta__inner">

        <!-- Decorative Shapes -->
        <span class="idcm-journey-cta__diamond idcm-journey-cta__diamond--one"></span>
        <span class="idcm-journey-cta__diamond idcm-journey-cta__diamond--two"></span>
        <span class="idcm-journey-cta__diamond idcm-journey-cta__diamond--three"></span>
        <span class="idcm-journey-cta__diamond idcm-journey-cta__diamond--four"></span>

        <!-- Floating Icons -->
        

        <!-- CTA Content -->
        <div class="idcm-journey-cta__content">
            <h2>Ready to Start Your SEO Journey?</h2>

            <p>
                Take the first step towards your digital marketing career.
                Join IDCM Chowringhee and start building practical SEO skills.
            </p>

            <div class="idcm-journey-cta__buttons">
                <button type="button"
                    class="idcm-journey-cta__btn idcm-journey-cta__btn--primary"
                    data-enquire="demo" data-ga="final_demo">
                    Book a Demo Class
                    <i class="ri-arrow-right-line"></i>
                </button>

                <a href="tel:+918100704878"
                    class="idcm-journey-cta__btn idcm-journey-cta__btn--secondary"
                    data-ga="final_call">
                    Call +91 8100704878
                    <i class="ri-phone-line"></i>
                </a>
            </div>
        </div>

    </div>
</section>









@endsection
@section('script')
@endsection