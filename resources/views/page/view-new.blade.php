@extends('layouts.main')

    @section('content')

  <section class="section-institute-banner-wrapper">
    <div class="section-institute-banner-wrapper__background-shape"></div>
      <div class="container">
          <div class="row align-items-center g-5">

              <!-- Banner Content -->
              <div class="col-12 col-lg-7">
                  <div class="section-institute-banner-wrapper__content">

                      <div class="section-institute-banner-wrapper__location-pill">
                          <i class="fas fa-map-marker-alt"></i>
                          <span>IDCM <span class="section-institute-banner-wrapper__separator">•</span> Chowringhee, Kolkata</span>
                      </div>

                      <h1 class="section-institute-banner-wrapper__title">
                          Digital Marketing Institute
                          <span>in Kolkata</span>
                      </h1>

                      <p class="section-institute-banner-wrapper__description">
                          Learn SEO, social media, Google Ads, Meta Ads, analytics
                          and AI-powered content marketing in live classroom batches
                          at IDCM’s Chowringhee centre, near Exide More and Rabindra
                          Sadan. Programmes run 3 to 9 months, with 6 to 21+
                          certifications depending on the programme, plus a paid
                          internship and a 100% Job Guarantee on the Diploma and
                          Advanced Diploma.
                      </p>

                      <!-- Address -->
                      <div class="section-institute-banner-wrapper__address">
                          <div class="section-institute-banner-wrapper__address-icon">
                              <i class="fas fa-map-marked-alt"></i>
                          </div>

                          <div>
                              <strong>Our Institute Address</strong>
                              <p>60B Chowringhee Road, Rabindra Sadan, near Exide More, Kolkata, West Bengal 700020</p>
                          </div>
                      </div>
                      <div class="section-institute-banner-wrapper__address">
                          <div class="section-institute-banner-wrapper__address-icon">
                              <i class="fas fa-phone-alt"></i>
                          </div>

                          <div>
                              <strong>Contact Us</strong>
                                <a href="tel:8100704878">+91 8100704878</a>
                          </div>
                      </div>
                      <div class="section-institute-banner-wrapper__highlights">
                          <ul>
                              <li>
                                  <span>Classroom on Chowringhee, Kolkata</span>
                              </li>
                              <li>
                                  <a href="https://maps.app.goo.gl/RduJEVZqfVXfnTVg6">
                                  <span>Google 4.7</span>
                                  </a>
                              </li>
                              <li>
                                  <a href="https://www.myidcm.com/reviews">
                                  <span>308 Reviews</span>
                                  </a>
                              </li>
                          </ul>
                      </div>
                  </div>

                  <!-- Partner Badges -->
                <div class="section-institute-banner-wrapper__partners d-lg-none d-block">
                    <span class="section-institute-banner-wrapper__partners-label mb-4">
                        Official Partners
                    </span>

                    <div class="section-institute-banner-wrapper__partner-list">
                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/meta-pertner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/google-partner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/nsdc-logo.webp" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>


              </div>
              <!-- Enquiry Form -->
              <div class="col-lg-5">
                <div class=" form-one">
                  <div class="form-one__group">
                    <form id="bannerLeadCaptureForm" class="contact-page__form" action="{{ route('capture-lead')}}"
                      method="post">
                      @csrf
                      @include('common.leadCaptureFormField')
                    </form>
                  </div>
                </div>

                <!-- Partner Badges -->
                <div class="section-institute-banner-wrapper__partners d-none d-lg-block">
                    <span class="section-institute-banner-wrapper__partners-label">
                        Official Partners
                    </span>

                    <div class="section-institute-banner-wrapper__partner-list">
                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/meta-pertner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/google-partner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/nsdc-logo.webp" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
              </div>
          </div>
      </div>
  </section>



  <section class="section-institute-features-wrapper">
    <div class="container">
        <div class="row g-3">
            <!-- Job Guarantee -->
            <div class="col-6 col-lg-3">
                <div class="institute-feature-card">
                    <span class="institute-feature-icon institute-feature-icon--job" aria-hidden="true"></span>
                    <div class="institute-feature-content">
                        <h3 class="institute-feature-title">Job Guarantee</h3>
                        <p class="institute-feature-description">
                            Diploma &amp; Advanced Diploma
                        </p>
                    </div>
                </div>
            </div>

            <!-- AI-Integrated -->
            <div class="col-6 col-lg-3">
                <div class="institute-feature-card">
                    <span class="institute-feature-icon institute-feature-icon--ai" aria-hidden="true"></span>
                    <div class="institute-feature-content">
                        <h3 class="institute-feature-title">AI-Integrated</h3>
                        <p class="institute-feature-description">
                            Current-tool curriculum
                        </p>
                    </div>
                </div>
            </div>

            <!-- Live Projects -->
            <div class="col-6 col-lg-3">
                <div class="institute-feature-card">
                    <span class="institute-feature-icon institute-feature-icon--projects" aria-hidden="true"></span>
                    <div class="institute-feature-content">
                        <h3 class="institute-feature-title">Live Projects</h3>
                        <p class="institute-feature-description">
                            36+ real campaigns
                        </p>
                    </div>
                </div>
            </div>

            <!-- Paid Internship -->
            <div class="col-6 col-lg-3">
                <div class="institute-feature-card">
                    <span class="institute-feature-icon institute-feature-icon--internship" aria-hidden="true"></span>
                    <div class="institute-feature-content">
                        <h3 class="institute-feature-title">Paid Internship</h3>
                        <p class="institute-feature-description">
                            Diploma &amp; Advanced Diploma
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
  </section>


<section class="section-institute-about-wrapper">
<div class="container">
    <div class="institute-about-grid">

      <!-- Left: Image and Welcome Message -->
      <div class="institute-about-media">

        <div class="institute-about-image" style="background-image: url('/assets/frontend/images/palak-jain-team-leader.webp');" role="img" aria-label="Placeholder photo for Palak Jain, Team Leader">
          <span class="institute-about-image-label">
            Palak Jain, Team Leader
          </span>
        </div>

        <div class="institute-about-quote">
          <div class="institute-about-quote-header">
            <span class="institute-about-avatar">PJ</span>
            <div>
              <strong class="institute-about-person">Palak Jain</strong>
              <span class="institute-about-role">
                Team Leader of IDCM Kolkata
              </span>
            </div>
          </div>

          <p class="institute-about-quote-text">
            "Add Palak Jain's welcome message to students here, in her own words."
          </p>
        </div>

      </div>

      <!-- Right: Centre Information -->
      <div class="institute-about-content">

        <span class="institute-about-eyebrow">About this centre</span>

        <h2 class="institute-about-heading">
          Inside IDCM
          <span>Chowringhee, Kolkata</span>
        </h2>

        <p class="institute-about-description">
          IDCM, the Institute of Digital and Content Marketing, is the
          digital marketing training arm of the ICA Edu Skills group.
          At our Chowringhee centre, we teach digital marketing the
          practical way, built around what hiring teams in Kolkata
          actually ask for.
        </p>

        <!-- Features with Font Awesome 5 Free icons -->
        <div class="institute-about-facts">

          <div class="institute-about-fact">
            <i class="fas fa-briefcase" aria-hidden="true"></i>
            <span>MMI Sessions</span>
          </div>

          <div class="institute-about-fact">
            <i class="fas fa-user-tie" aria-hidden="true"></i>
            <span>Interview Preparation</span>
          </div>

          <div class="institute-about-fact">
            <i class="fas fa-globe-asia" aria-hidden="true"></i>
            <span>English, Hindi &amp; Bengali</span>
          </div>

          <div class="institute-about-fact">
            <i class="fas fa-chart-line" aria-hidden="true"></i>
            <span>Industry-Demand Curriculum</span>
          </div>

        </div>

        <a class="institute-about-more"
           href="https://www.myidcm.com/courses/">
          Explore all courses
          <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>

      </div>
    </div>
  </div>
</section>


  <section class="section-institute-contact-wrapper">
    <div class="container">

        <!-- Section Heading -->
        <div class="sec-title sec-title--center text-center">
            <p class="sec-title__tagline">Contact</p>
            <h2 class="sec-title__title">Contact IDCM Kolkata</h2>
        </div>

        <div class="contact__grid">

            <!-- Contact Details -->
            <div class="contact__card">

                <div class="contact__row">
                    <span class="ic" aria-hidden="true"></span>
                    <div>
                        <h4>Phone</h4>
                        <p>
                            <a href="tel:+918100704878">+91 81007 04878</a>
                        </p>
                    </div>
                </div>

                <div class="contact__row">
                    <span class="ic" aria-hidden="true"></span>
                    <div>
                        <h4>Email</h4>
                        <p>
                            <a href="mailto:info@myidcm.com">info@myidcm.com</a>
                        </p>
                    </div>
                </div>

                <div class="contact-pills">
                    <ul>
                        <li>60B Chowringhee Road, Kolkata 700020</li>
                        <li>Near Exide More</li>
                        <li>Short walk from Rabindra Sadan Metro</li>
                    </ul>
                </div>

            </div>

<!--        <div class="contact__map">
                <div class="contact__map-content">

                    <div class="contact__map-label">
                        IDCM Kolkata Centre
                    </div>

                    <h3>IDCM, Chowringhee, Kolkata</h3>

                    <p>Open Monday to Saturday,<br>
                        10:00 AM to 7:00 PM</p>

                    <a class="eduhive-btn eduhive-btn--border" href="https://maps.app.goo.gl/1mKqDAG4hawvvZ6G8" target="_blank" rel="noopener noreferrer">
                        Open in Google Maps
                    </a>

                </div>
            </div> -->


            <div class="contact__map">

                <iframe
                    src="https://maps.google.com/maps?q=60B%20Chowringhee%20Road%2C%20Kolkata%20700020&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    title="Google Map - IDCM Kolkata Centre"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>

                <div class="contact__map-content">

                    <div class="contact__map-label">
                        IDCM Kolkata Centre
                    </div>

                    <h3>IDCM, Chowringhee, Kolkata</h3>

                    <p>
                        Open Monday to Saturday,<br>
                        10:00 AM to 7:00 PM
                    </p>

                    <a
                        class="eduhive-btn eduhive-btn--border"
                        href="https://maps.app.goo.gl/1mKqDAG4hawvvZ6G8"
                        target="_blank"
                        rel="noopener noreferrer">
                        Open in Google Maps
                    </a>

                </div>
            </div>

        </div>
    </div>
  </section>



  <section class="idcm-course-table-wrapper" id="courses">
    <div class="container">
      <header>
        <p>EXPLORE OUR COURSES</p>
        <h2>Digital Marketing Courses at <strong>IDCM Kolkata</strong></h2>
        <p>Five programmes, from a short practical course to a full career specialisation. Every course is hands-on.</p>
      </header>

      <div class="course-table-scroll">
        <table>
          <thead>
            <tr>
              <th>Course Name</th>
              <th>Duration</th>
              <th>Modules</th>
              <th>Course Highlights</th>
              <th>Options</th>
            </tr>
          </thead>

          <tbody>
            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/advanced-digital-marketing-course">
                      Advanced Diploma in Digital Marketing
                    </a>
                  </h3>
                  <p>Career-focused digital marketing programme</p>
                </div>
              </td>
              <td><strong>9 Months</strong></td>
              <td><strong>22 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Job Guarantee</li>
                  <li>6-Month Paid Internship</li>
                  <li>36+ Live Projects</li>
                  <li>70+ Tools</li>
                  <li>21 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead">Brochure</a>
                  <a href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                      Diploma in Digital Marketing
                    </a>
                  </h3>
                  <p>Practical training for career development</p>
                </div>
              </td>
              <td><strong>6 Months</strong></td>
              <td><strong>15 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Job Guarantee</li>
                  <li>Paid Internship</li>
                  <li>18+ Live Projects</li>
                  <li>40+ Automation Tools</li>
                  <li>12 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead">Brochure</a>
                  <a href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/digital-marketing-certification-course">
                      Certificate in Digital Marketing
                    </a>
                  </h3>
                  <p>Build essential digital marketing skills</p>
                </div>
              </td>
              <td><strong>3 Months</strong></td>
              <td><strong>12 Modules</strong></td>
              <td>
                <ul>
                  <li>Placement Assistance</li>
                  <li>Hands-On Training</li>
                  <li>15+ Live Projects</li>
                  <li>20 Tools</li>
                  <li>6 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead">Brochure</a>
                  <a href="https://www.myidcm.com/courses/digital-marketing-certification-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/google-ads-certification-course">
                      Google Ads Certification
                    </a>
                  </h3>
                  <p>Learn search advertising and live campaigns</p>
                </div>
              </td>
              <td><strong>14 Hours</strong></td>
              <td><strong>7 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Practical Training</li>
                  <li>Live Campaign Practice</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead">Brochure</a>
                  <a href="https://www.myidcm.com/courses/google-ads-certification-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/facebook-ads-course">
                      Facebook Ads Course
                    </a>
                  </h3>
                  <p>Learn paid social advertising and campaigns</p>
                </div>
              </td>
              <td><strong>8 Hours</strong></td>
              <td><strong>4 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Practical Training</li>
                  <li>Live Campaign Practice</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead">Brochure</a>
                  <a href="https://www.myidcm.com/courses/facebook-ads-course">Know More ↗</a>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>






  <section class="section-institute-training-wrapper" id="who">
    <div class="container">

        <div class="institute-training-heading text-center">
            <p class="institute-training-tag">IS IT FOR YOU?</p>

            <h2>
                Who Can Upskill with
                <strong>AI-Powered Digital Marketing Training?</strong>
            </h2>

            <p>Almost anyone can start a digital marketing career. See where you fit.</p>
        </div>

        <ul>
            <li>
                <b>01</b>
                <h3>After Class 12</h3>
                <p>Start a job-ready career early.</p>
            </li>

            <li>
                <b>02</b>
                <h3>College Students</h3>
                <p>A real skill alongside your degree.</p>
            </li>

            <li>
                <b>03</b>
                <h3>Freshers</h3>
                <p>Your first job, portfolio ready.</p>
            </li>

            <li>
                <b>04</b>
                <h3>Career Switchers</h3>
                <p>Move in from any field.</p>
            </li>

            <li>
                <b>05</b>
                <h3>Working Professionals</h3>
                <p>Upskill without quitting your job.</p>
            </li>

            <li>
                <b>06</b>
                <h3>Owners &amp; Freelancers</h3>
                <p>Run and own your campaigns.</p>
            </li>
        </ul>

    </div>
  </section>


<section class="section-space career">
    <div class="container">

        <div class="career-layout">

            <!-- Left Introduction Panel -->
            <div class="career-intro">
                <p class="career-label">CAREER OPPORTUNITIES</p>

                <h2>
                    Your Career
                    <strong>After IDCM</strong>
                </h2>

                <p class="career-intro-text">
                    Turn your digital marketing skills into real career
                    opportunities. Explore the roles you can pursue after
                    learning digital marketing at IDCM.
                </p>

                <div class="career-stat">
                    <strong>8+</strong>
                    <p>Career Paths to Explore</p>
                </div>

                <a href="#career-enquiry" class="career-cta">
                    Start Your Journey
                    <strong aria-hidden="true">↗</strong>
                </a>

                <div class="career-decoration career-decoration-one"></div>
                <div class="career-decoration career-decoration-two"></div>
            </div>

            <!-- Right Career Options -->
            <div class="career-options">

                <div class="career-options-heading">
                    <div>
                        <p class="career-eyebrow">FIND YOUR DIRECTION</p>
                        <h3>Where can your skills take you?</h3>
                    </div>

                    <strong class="career-heading-icon" aria-hidden="true">✳</strong>
                </div>

                <ul>
                    <li>
                        <strong>01</strong>
                        <strong>SEO Executive</strong>
                        <p>Rank websites and grow organic traffic.</p>
                    </li>

                    <li>
                        <strong>02</strong>
                        <strong>Performance Marketer</strong>
                        <p>Run paid campaigns and optimize conversions.</p>
                    </li>

                    <li>
                        <strong>03</strong>
                        <strong>Social Media Executive</strong>
                        <p>Build brands and engage online communities.</p>
                    </li>

                    <li>
                        <strong>04</strong>
                        <strong>Content &amp; Copywriter</strong>
                        <p>Create content that attracts and converts.</p>
                    </li>

                    <li>
                        <strong>05</strong>
                        <strong>Digital Marketing Executive</strong>
                        <p>Coordinate digital campaigns across channels.</p>
                    </li>

                    <li>
                        <strong>06</strong>
                        <strong>Email &amp; CRM Marketer</strong>
                        <p>Nurture leads and strengthen customer retention.</p>
                    </li>

                    <li>
                        <strong>07</strong>
                        <strong>E-commerce Marketer</strong>
                        <p>Promote online stores and grow sales.</p>
                    </li>

                    <li>
                        <strong>08</strong>
                        <strong>Freelancer / Agency</strong>
                        <p>Work with clients or build your own agency.</p>
                    </li>
                </ul>

            </div>
        </div>
    </div>
</section>


<section class="section-institute-reach-us-wrapper">
  <div class="container">
    <div class="idcm-simple-cta">
      <h2>Ready for the Next Era of Digital Marketing?</h2>

      <p>
        Discover how AI tools, campaign strategy, SEO and performance marketing
        come together in practical training at IDCM Kolkata.
      </p>

      <a href="#lead" class="idcm-simple-cta__button">
        Take a Free Demo Class <span aria-hidden="true">→</span>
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




@endsection