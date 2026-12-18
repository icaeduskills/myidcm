<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($contentMain->title)?$contentMain->title:'You Don\'t Need 100K Followers to Become a UGC Creator | Free Live Webinar' }}</title>
    <meta name="description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Learn How to Create Content for Brands, Build a UGC Portfolio & Pitching Brands — Even With a Small or New Social Media Account.' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{url()->current()}}"/>
    <meta name="author" content="MyIdcm">
    <meta property="og:locale" content="en_IN" />
	<meta name="p:domain_verify" content="2757c24fbba370f3d146a24c9c17d66a"/>
	<meta name="google-site-verification" content="37KdQ39QcywGtqdFHMds0Q9LCbypRJICjnGKONQbLqU" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="IDCM: Institute of Digital & Content Marketing">
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="Institute of Digital & Content Marketing" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title)?$contentMain->title:'You Don\'t Need 100K Followers to Become a UGC Creator | Free Live Webinar' }}" />
    <meta property="og:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Learn How to Create Content for Brands, Build a UGC Portfolio & Pitching Brands — Even With a Small or New Social Media Account.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@IDCM_dmtraining" />
    <meta name="twitter:title" content="{{ isset($contentMain->title)?$contentMain->title:'You Don\'t Need 100K Followers to Become a UGC Creator | Free Live Webinar' }}" />
    <meta name="twitter:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Learn How to Create Content for Brands, Build a UGC Portfolio & Pitching Brands — Even With a Small or New Social Media Account.' }}" />
    <meta name="twitter:creator" content="@IDCM_dmtraining" />
    <meta name="twitter:image" content="" />
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">
    <!-- Fonts and Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/css/magnific-popup.css">
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/tiny-slider/tiny-slider.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/eduhive-icons/style.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/css/ad-eduhive.css">
    <link rel="stylesheet" href="{{ url('assets/frontend/digital-marketing-institute-v4/css/ad-style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/frontend/css/eduhive.css') }}">
    @yield('style')    
    <style>
        /* Modern Webinar Countdown Banner Styling */
        .webinar-top-bar {
            background: linear-gradient(90deg, #090d16 0%, #171f33 50%, #090d16 100%);
            border-bottom: 1px solid rgba(255, 193, 7, 0.3);
            position: sticky;
            top: 0;
            z-index: 1040;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .live-badge-dot {
            width: 10px;
            height: 10px;
            background-color: #ef4444;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 10px #ef4444;
            animation: live-pulse-ring 1.5s infinite ease-in-out;
        }

        @keyframes live-pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .top-timer-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 6px;
            padding: 2px 8px;
            min-width: 36px;
            font-size: 0.95rem;
            color: #ffc107;
            display: inline-block;
            text-align: center;
        }

        .hero-countdown-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.85) 0%, rgba(15, 23, 42, 0.95) 100%);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 193, 7, 0.35);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45), 0 0 30px rgba(255, 193, 7, 0.1);
            overflow: hidden;
            position: relative;
        }

        .hero-countdown-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 50% 0%, rgba(255, 193, 7, 0.12), transparent 70%);
            pointer-events: none;
        }

        .countdown-tile {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.09) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 12px 6px;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .countdown-tile:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 193, 7, 0.6);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.15);
        }

        .countdown-val {
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1;
            color: #ffc107;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            text-shadow: 0 0 15px rgba(255, 193, 7, 0.4);
            display: block;
        }

        @media (min-width: 768px) {
            .countdown-val {
                font-size: 2.4rem;
            }
        }

        .countdown-lbl {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-top: 6px;
            text-transform: uppercase;
        }

        .countdown-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: #e2e8f0;
        }

        .cta-timer-badge {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        .td_fs_14 {
    font-size: 14px;
    line-height: 1.3em;
    color: #333;
}
    </style>
    <script>
        let popUp = 1
	</script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TR496XN');</script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://web.archive.org/web/20250514003503if_/https://www.googletagmanager.com/ns.html?id=GTM-TR496XN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->  
     
    <div class="page-wrapper">
        <!-- Sticky Top Webinar Countdown Banner -->
        <div class="webinar-top-bar text-white py-2">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap gap-2 px-3 px-md-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="live-badge-dot"></span>
                    <span class="fw-bold small text-uppercase text-warning">FREE LIVE WEBINAR</span>
                    <span class="d-none d-md-inline text-light small">| 📅 Oct 03, 2026 @ 12:00 PM IST</span>
                </div>
                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <span class="text-light small d-none d-lg-inline fw-semibold">STARTS IN:</span>
                    <div class="d-flex align-items-center gap-1 font-monospace fw-bold">
                        <span class="top-timer-box" id="top-days">00</span><small class="text-muted">d</small>
                        <span class="top-timer-box" id="top-hours">00</span><small class="text-muted">h</small>
                        <span class="top-timer-box" id="top-mins">00</span><small class="text-muted">m</small>
                        <span class="top-timer-box" id="top-secs">00</span><small class="text-muted">s</small>
                    </div>
                    <a href="#lead-generate-popup" class="btn btn-warning btn-sm fw-bold rounded-pill px-3 open-popup-link ms-2 shadow-sm text-dark">
                        Claim Free Seat <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="home-main-header">
            <div class="topbar">
                <div class="container-fluid">
                    <div class="topbar__inner">
                        <ul class="list-unstyled topbar__info">
                            <li>
                                <span class="topbar__info__icon topbar__info__icon--email">
                                    <i class="icon-email"></i>
                                </span>
                                <a href="mailto:info@myidcm.com">info@myidcm.com</a>
                            </li>
                            <li>
                                <span class="topbar__info__icon">
                                    <i class="icon-telephone"></i>
                                </span>
                                <a href="tel:8100704878">+91 8100704878</a>
                            </li>
                            
                        </ul><!-- /.list-unstyled topbar__info -->
                        <div class="topbar__social social-links">
                            <a href="https://www.facebook.com/Instituteofdigitalandcontentmarketing/">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://twitter.com/IDCM_dmtraining">
                                <i class="icon-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            <a href="https://www.linkedin.com/company/idcm-institute-of-digital-content-marketing/">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                <span class="sr-only">Linkedin</span>
                            </a>
                            <a href="https://www.youtube.com/channel/UCCrUO2AR1hNsT8uimO3q6Rg/videos?view=0&amp;sort=p&amp;flow=grid">
                                <i class="fab fa-youtube" aria-hidden="true"></i>
                                <span class="sr-only">Youtube</span>
                            </a>
                        </div><!-- /.topbar__social social-links -->
                    </div><!-- /.topbar__inner -->
                </div><!-- /.container-fluid -->
            </div><!-- /.topbar -->
            <header class="main-header main-header--two sticky-header sticky-header--normal bg-white">
                <div class="container-fluid">
                    <div class="main-header__inner">
                        <div class="main-header__left">
                            <div class="main-header__logo logo-retina">
                                <a href="https://www.myidcm.com">
                                    <img src="https://www.myidcm.com/assets/logo/logo.gif" alt="eduhive HTML" width="209">
                                </a>
                            </div><!-- /.main-header__logo -->
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </header>
        </div>
        <main>
            <!-- Hero Section -->
            <section class="section-space bg-dark text-center text-white my-5">
                <div class="container col-lg-10 mx-auto  my-5">
                    <div class="row">
                        <div class="col-md-7 text-left">
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-4">FREE LIVE WEBINAR</span>
                            <h1 class="text-white fw-bold mb-4 display-4">You Don't Need 100K Followers to Become a UGC Creator</h1>
                            <p class="lead text-light mb-4 col-lg-8">Learn How to Create Content for Brands, Build a UGC Portfolio &amp; Pitching Brands — Even With a Small or New Social Media Account</p>
                            
                            <!-- Hero Webinar Countdown Banner Card -->
                            <div class="hero-countdown-card p-3 p-md-4 rounded-4 mb-4 text-start col-lg-10">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="live-badge-dot"></span>
                                        <span class="text-warning fw-bold text-uppercase tracking-wider small">LIVE WEBINAR COUNTDOWN</span>
                                    </div>
                                    <span id="webinar-status-badge" class="badge bg-danger text-white px-3 py-1 rounded-pill small fw-semibold">
                                        <i class="fas fa-fire me-1"></i> 87% SEATS BOOKED
                                    </span>
                                </div>

                                <div class="countdown-grid row row-cols-4 g-2 g-md-3 my-2 text-center">
                                    <div class="col">
                                        <div class="countdown-tile">
                                            <span class="countdown-val" id="hero-days">00</span>
                                            <div class="countdown-lbl">DAYS</div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="countdown-tile">
                                            <span class="countdown-val" id="hero-hours">00</span>
                                            <div class="countdown-lbl">HOURS</div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="countdown-tile">
                                            <span class="countdown-val" id="hero-mins">00</span>
                                            <div class="countdown-lbl">MINUTES</div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="countdown-tile">
                                            <span class="countdown-val" id="hero-secs">00</span>
                                            <div class="countdown-lbl">SECONDS</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between flex-wrap text-light small mt-3 pt-2 border-top border-secondary border-opacity-50 gap-2">
                                    <span class="countdown-meta-item">
                                        <i class="far fa-calendar-alt text-warning"></i>
                                        <span><strong>Date:</strong> 03rd Oct 2026</span>
                                    </span>
                                    <span class="countdown-meta-item">
                                        <i class="far fa-clock text-warning"></i>
                                        <span><strong>Time:</strong> 12:00 PM IST</span>
                                    </span>
                                    <span class="countdown-meta-item">
                                        <i class="fas fa-video text-warning"></i>
                                        <span><strong>Format:</strong> Live Online</span>
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                                    <span>RESERVE MY SEAT</span>
                                    <span class="eduhive-btn__icon">
                                        <span class="eduhive-btn__icon__inner">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="">

                                <div class="">

                                    <div class=" form-one">

                                        <div class="form-one__group">

                                            <form id="bannerLeadCaptureForm" class="contact-page__form"
                                                action="{{ route('capture-lead')}}" method="post">
                                                @csrf
                                                <div class="form-one__group">
                                                    <div class="lead_steps step_1 active">
                                                        <h3 class="td_mb_20 td_fs_24 td_semibold mb-3">Ready to Become a UGC Creator?</h3>
                                                        <div class="row td_mb_10 td_row_gap_16">
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" name="full_name" class="td_form_field_2 td_mb_16" placeholder="Enter Full name" required>
                                                                <label id="full_name-error" class="error" for="full_name"></label>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="email" name="lead_email" class="td_form_field_2 td_mb_16" placeholder="Enter Email Address" required>
                                                                <label id="lead_email-error" class="error" for="lead_email"></label>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="tel" id="mobile" name="mobile" class="td_form_field_2 td_mb_16" placeholder="Enter Mobile Number" required min="6000000000" max="9999999999">
                                                                <label id="mobile-error" class="error" for="mobile"></label>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="number" name="pincode" min="000000" max="999999" class="td_form_field_2 td_mb_16" placeholder="Enter Pincode" required>
                                                                <label id="pincode-error" class="error" for="pincode" ></label>
                                                            </div>
                                                        </div>
                                                        <p class="td_fs_14 td_mb_20 mt-3">By entering the OTP and clicking continue I confirm that I have read, understood and agree with the <a href="{{ url('/term-condition') }}" >Terms and Conditions</a> and <a href="{{ url('/privacy-policy') }}" >Privacy Policy</a>.</p>
                                                        <div class="row align-items-center td_row_reverse_lg td_gap_y_20">
                                                            <div class="col-lg-6 text-center-lg">
                                                            
                                                            </div>
                                                            <div class="col-lg-6 d-flex" style="align-items: center;">
                                                                <div class="form-one__control form-one__control--full mx-2">
                                                                    <button type="submit" class="eduhive-btn">
                                                                        <span>Submit</span>
                                                                        <span class="eduhive-btn__icon"><i class="icon-right-up"></i></span>
                                                                    </button>
                                                                </div>
                                                                <span > <img src="https://www.icacourse.in/wp-content/themes/scriptcrown/images/loader.gif" alt="working" style="width: 42px;display:none" class="checkout_loader"></span>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="lead_steps step_2">
                                                        <h3 class="td_mb_20 td_fs_24 td_semibold">We’ve sent you an OTP</h3>
                                                        <p class="td_fs_14 m-0">On your phone number <a href="javascript:void(0)" class="backstep">+91 <span class="submitted_lead_mobile_no">62905-65997</span> <i class="fa fa-edit" ></i> </a></p>
                                                        <div id="otp_target"></div>
                                                        <span id="otp_target-error" class="otp_error" style="display:none">Please Enter valid OTP</span>
                                                        <div class="otp-content">
                                                            <p class="message"> Did not receive OTP?
                                                                <span class="countdown_label"> Resend in <span class="countdown" >59</span> Sec </span>
                                                                <a class="resendOtp display-none" href="javascript:void(0)"> Resend OTP </a>
                                                            </p>
                                                        </div>
                                                        <p class="td_fs_14 td_mb_20 mt-3">By entering the OTP and clicking continue I confirm that I have read, understood and agree with the <a href="{{ url('/term-condition') }}" >Terms and Conditions</a> and <a href="{{ url('/privacy-policy') }}" >Privacy Policy</a>.</p>
                                                        <div class="row align-items-center td_row_reverse_lg td_gap_y_20">
                                                            <div class="col-lg-6 text-center-lg">
                                                            
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="form-one__control form-one__control--full">
                                                                    <button type="submit" class="eduhive-btn">
                                                                        <span>Register Now</span>
                                                                        <span class="eduhive-btn__icon"><i class="icon-right-up"></i></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" class="formFieldOtpResponse" >
                                                    <input type="hidden" class="lead_id" name="lead_id"> 
                                                </div>
                                                @if(isset($institute))
                                                <input type="hidden" name="institute" value="{{ $institute }}" >
                                                @endif
                                                <input type="hidden" name="utm_campaign" value="{{ getUtmCampaign(isset($contentMain->utm_campaign)?$contentMain->utm_campaign:null) }}">
                                                <input type="hidden" name="utm_source" value="{{ getUtmSource(isset($contentMain->utm_source)?$contentMain->utm_source:null) }}">
                                                <input type="hidden" name ="lead_type" value="{{ getCommunicationMedium(isset($contentMain->lead_type)?$contentMain->lead_type:null) }}" >
                                                <input type="hidden" name ="store_area" value="{{ isset($contentMain->store_area)?$contentMain->store_area:'1' }}" >
                                                <input type="hidden" name ="utm_term" value="{{ (isset($_GET['utm_term']))?$_GET['utm_term']:'' }}" >  
                                                <input type="hidden" name ="utm_device" value="{{ (isset($_GET['utm_device']))?$_GET['utm_device']:'' }}" >  
                                                <input type="hidden" name ="utm_adgroup" value="{{(isset($_GET['utm_adgroup']))?$_GET['utm_adgroup']:''}}" >  
                                                <input type="hidden" name ="utm_content" value="{{(isset($_GET['utm_content']))?$_GET['utm_content']:''}}" > 
                                                <input type="hidden" name ="utm_creative" value="{{(isset($_GET['utm_creative']))?$_GET['utm_creative']:''}}" > 
                                                <input type="hidden" name ="utm_adset" value="{{(isset($_GET['utm_adset']))?$_GET['utm_adset']:''}}" >
                                                <input type="hidden" name ="ref_code" value="{{ (isset($_GET['ref']))?$_GET['ref']:'' }}" >  
                                                <input type="hidden" name ="source_url" value="{{ url()->current() }}" >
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
                        </div>
                    </div>
                    
                </div>

            </section>

            <!-- Sub-Hero Strip -->
            <section class="section-space bg-white text-center">
                <div class="container col-lg-8 mx-auto">
                    <h2 class="sec-title__title text-dark mb-3">How to Become a UGC Creator Without Having Much Followers</h2>
                    <p class="text-muted mb-4 mx-auto col-lg-9">Learn how UGC creators are getting paid by brands for creating content — without depending on their follower count.</p>
                    <div>
                        <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                            <span>RESERVE MY SEAT</span>
                            <span class="eduhive-btn__icon">
                                <span class="eduhive-btn__icon__inner">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Right For You If -->
            <section class="section-space bg-dark">
                <div class="container">
                    <div class="sec-title sec-title--center">
                        <span class="sec-title__tagline">TARGET AUDIENCE</span>
                        <h2 class="sec-title__title text-white">This Webinar Is Right For You If…</h2>
                    </div>
                    <div class="row align-items-center g-4">
                        

                        <!-- Right Content Column -->
                        <div class="col-lg-12">
                            <div class="row row-cols-1 row-cols-md-2 g-3">
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want to become a UGC creator but don't have a large following.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You think brands won't work with you because you have only a few followers.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You don't know what type of content brands actually want from UGC creators.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want to build a professional UGC portfolio from scratch.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want to learn how to find brands and pitch yourself confidently.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want to understand how creators can earn from UGC without becoming influencers.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want to turn your content-creation skills into a potential source of income.</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-4 bg-white rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                        <i class="fas fa-check-circle text-success fs-4 flex-shrink-0 mt-1"></i>
                                        <p class="mb-0 text-dark fw-medium">You want a practical roadmap to start your UGC journey — even if you're starting from zero.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Who Should NOT Attend -->
            <section class="section-space bg-white">
                <div class="container">
                    <div class="sec-title sec-title--center">
                        <span class="sec-title__tagline text-danger">PLEASE NOTE</span>
                        <h2 class="sec-title__title">Who Should NOT Attend This Webinar</h2>
                    </div>
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You are only interested in becoming a traditional influencer based on follower growth.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You are not willing to create or experiment with different types of content.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You are looking for a shortcut to get free products without providing value to brands.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You want only theoretical information and don't want to learn the actual process.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You believe you need thousands of followers before you can approach brands.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-4 bg-light rounded-3 shadow-sm d-flex align-items-start gap-3 h-100 border">
                                <i class="fas fa-times-circle text-danger fs-4 flex-shrink-0 mt-1"></i>
                                <p class="mb-0 text-dark fw-medium">You are not interested in learning how to present, pitch or sell your content-creation skills.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- The Hard Truth -->
            <section class="section-space bg-dark text-center text-white">
                <div class="container col-lg-9 mx-auto">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3">THE HARD TRUTH</span>
                    <h2 class="text-white fw-bold mb-4 display-5">You Don't Need a Huge Following.<br>You Need the Right Content.</h2>
                    <p class="lead text-light mb-5 mx-auto col-lg-9">Many aspiring creators wait to reach 1K, 10K or even 100K followers before they approach brands. But UGC works differently. Brands can hire creators primarily for their ability to create authentic, engaging content — not simply for the size of their audience.</p>

                    <h4 class="text-warning fw-semibold mb-4">The real questions are:</h4>
                    <div class="row row-cols-1 row-cols-md-2 g-3 mb-5 text-start col-lg-10 mx-auto">
                        <div class="col">
                            <div class="p-3 bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center gap-3">
                                <i class="fas fa-arrow-right text-warning fs-5"></i>
                                <span class="text-white">Can you create content that makes a product look desirable?</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-3 bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center gap-3">
                                <i class="fas fa-arrow-right text-warning fs-5"></i>
                                <span class="text-white">Can you understand a brand's audience?</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-3 bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center gap-3">
                                <i class="fas fa-arrow-right text-warning fs-5"></i>
                                <span class="text-white">Can you create videos that feel authentic instead of looking like advertisements?</span>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-3 bg-secondary bg-opacity-25 rounded-3 d-flex align-items-center gap-3">
                                <i class="fas fa-arrow-right text-warning fs-5"></i>
                                <span class="text-white">Can you show brands what you can create for them?</span>
                            </div>
                        </div>
                    </div>

                    <p class="fs-5 text-light mb-3">That's where UGC comes in.</p>
                    <h3 class="text-warning fw-bold">Your follower count doesn't have to be your biggest asset.<br>Your content can be.</h3>
                </div>
            </section>

            <!-- Curriculum -->
            <section class="section-space bg-light">
                <div class="container">
                    <div class="sec-title sec-title--center">
                        <span class="sec-title__tagline">WEBINAR CURRICULUM</span>
                        <h2 class="sec-title__title">What You Will Learn in This Webinar</h2>
                        <p class="text-muted mt-2">A complete, step-by-step curriculum covering everything from niche to negotiation.</p>
                    </div>
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">01</div>
                                <h4 class="fw-bold text-dark mb-2">UGC vs Influencer Marketing</h4>
                                <p class="text-muted mb-0">Understand the difference between being a UGC creator and an influencer — and why follower count matters differently for each.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">02</div>
                                <h4 class="fw-bold text-dark mb-2">How UGC Actually Works</h4>
                                <p class="text-muted mb-0">Learn how brands use UGC, what they expect from creators and why they pay creators to produce content.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">03</div>
                                <h4 class="fw-bold text-dark mb-2">Finding Your UGC Niche</h4>
                                <p class="text-muted mb-0">Discover how to choose the right content categories and position yourself so brands know what you can create.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">04</div>
                                <h4 class="fw-bold text-dark mb-2">Creating UGC Without Having Followers</h4>
                                <p class="text-muted mb-0">Learn the types of content you can create even when you have a small, new or private social media account.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">05</div>
                                <h4 class="fw-bold text-dark mb-2">Building Your UGC Portfolio From Scratch</h4>
                                <p class="text-muted mb-0">Learn what to include in your portfolio, what sample videos to create and how to showcase your skills when you have no previous brand collaborations.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">06</div>
                                <h4 class="fw-bold text-dark mb-2">How to Find Brands for UGC</h4>
                                <p class="text-muted mb-0">Discover different ways to identify brands that may need UGC creators and where you can find potential opportunities.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">07</div>
                                <h4 class="fw-bold text-dark mb-2">How to Pitch Brands</h4>
                                <p class="text-muted mb-0">Learn how to introduce yourself, showcase your value and write effective UGC pitches without sounding like you're simply asking for free products.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">08</div>
                                <h4 class="fw-bold text-dark mb-2">Understanding UGC Pricing &amp; Deliverables</h4>
                                <p class="text-muted mb-0">Get an overview of common UGC deliverables, pricing considerations, revisions, usage rights and other factors creators should understand before accepting projects.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">09</div>
                                <h4 class="fw-bold text-dark mb-2">Managing UGC Projects Professionally</h4>
                                <p class="text-muted mb-0">Learn how to communicate with brands, understand briefs, manage deadlines and deliver content professionally.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
                                <div class="badge bg-primary text-white rounded-3 fs-6 p-2 mb-3 align-self-start">10</div>
                                <h4 class="fw-bold text-dark mb-2">Turning UGC Into a Sustainable Creator Career</h4>
                                <p class="text-muted mb-0">Understand how to move from creating your first few samples to building relationships with brands and creating repeat opportunities.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Speaker Snippet Section -->
            <section class="section-space bg-dark text-white position-relative">
                <div class="container">
                    <div class="sec-title sec-title--center mb-5">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3">MEET YOUR WEBINAR HOST</span>
                        <h2 class="sec-title__title text-white">Learn Live From Industry UGC Experts</h2>
                        <p class="text-light opacity-75 mt-2 col-lg-8 mx-auto">Get mentored by proven content strategists who have helped hundreds of creators pitch and collaborate with top brands.</p>
                    </div>

                    <div class="row align-items-center g-4 col-lg-11 mx-auto bg-secondary bg-opacity-10 p-4 p-md-5 rounded-4 border border-secondary border-opacity-25">
                        <!-- Speaker Image -->
                        <div class="col-lg-5 text-center">
                            <div class="position-relative d-inline-block overflow-hidden rounded-4 shadow-lg border border-warning border-opacity-50">
                                <img src="{{ asset('/assets/frontend/images/speaker.webp') }}" alt="Webinar Speaker" class="img-fluid rounded-4 object-fit-cover" style="max-height: 480px; width: 100%; object-fit: cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 p-3 bg-dark bg-opacity-75 backdrop-blur text-white text-center">
                                    <h4 class="text-white fw-bold mb-0">Yash Gupta</h4>
                                    <span class="text-warning small fw-semibold">IDCM Master Trainer</span>
                                </div>
                            </div>
                        </div>

                        <!-- Speaker Info Snippet -->
                        <div class="col-lg-7 text-start ps-lg-4">
                            
                            <h3 class="text-white fw-bold mb-3 display-6">Digital Marketing Specialist & Coach</h3>
                            <p class="lead text-light opacity-90 mb-4">
                                Yash Gupta is an experienced Digital Marketer & Coach with experience across performance marketing, social media marketing & Influencer Marketing.
                            </p>

                            <div class="vstack gap-3 mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="badge bg-warning text-dark rounded-circle p-2 fs-6"><i class="fas fa-check"></i></div>
                                    <span class="text-white fw-medium">He has worked with brands including Swiggy Instamart and HomeTriangle, and has also helped creators get started with UGC and content creation.</span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="badge bg-warning text-dark rounded-circle p-2 fs-6"><i class="fas fa-check"></i></div>
                                    <span class="text-white fw-medium">Today, Yash works closely with learners and creators to help them understand how digital platforms, content and marketing work together — and how these skills can be used to build an online presence and create opportunities..</span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="badge bg-warning text-dark rounded-circle p-2 fs-6"><i class="fas fa-check"></i></div>
                                    <span class="text-white fw-medium">For this webinar, he brings his practical understanding of UGC, content creation and digital marketing to help you understand how you can start exploring UGC as a creator — even if you're starting with 0 followers.</span>
                                </div>
                            </div>

                            <div>
                                <a href="#lead-generate-popup" class="eduhive-btn open-popup-link">
                                    <span>RESERVE MY SEAT FOR FREE</span>
                                    <span class="eduhive-btn__icon">
                                        <span class="eduhive-btn__icon__inner">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tools & Platforms -->
            <section class="section-space bg-white">
                <div class="container">
                    <div class="sec-title sec-title--center">
                        <span class="sec-title__tagline">RESOURCE TOOLKIT</span>
                        <h2 class="sec-title__title">Tools &amp; Platforms You Will Discover</h2>
                    </div>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-4 text-center">
                        <div class="col">
                            <div class="card border-0 bg-light p-4 rounded-3 h-100 shadow-sm">
                                <i class="fas fa-camera-retro fs-1 text-warning mb-3"></i>
                                <h5 class="fw-bold text-dark mb-2">Content Creation Tools</h5>
                                <p class="small text-muted mb-0">Create professional-looking UGC videos without expensive equipment.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light p-4 rounded-3 h-100 shadow-sm">
                                <i class="fas fa-video fs-1 text-primary mb-3"></i>
                                <h5 class="fw-bold text-dark mb-2">Video Editing Tools</h5>
                                <p class="small text-muted mb-0">Edit, structure and polish your videos for brand requirements.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light p-4 rounded-3 h-100 shadow-sm">
                                <i class="fas fa-laptop-code fs-1 text-success mb-3"></i>
                                <h5 class="fw-bold text-dark mb-2">Portfolio Platforms</h5>
                                <p class="small text-muted mb-0">Create a professional place to showcase your UGC work.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light p-4 rounded-3 h-100 shadow-sm">
                                <i class="fas fa-search-dollar fs-1 text-info mb-3"></i>
                                <h5 class="fw-bold text-dark mb-2">Brand Discovery Platforms</h5>
                                <p class="small text-muted mb-0">Find brands, campaigns and potential UGC opportunities.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card border-0 bg-light p-4 rounded-3 h-100 shadow-sm">
                                <i class="fas fa-robot fs-1 text-danger mb-3"></i>
                                <h5 class="fw-bold text-dark mb-2">AI Tools</h5>
                                <p class="small text-muted mb-0">Use AI to brainstorm content ideas, hooks, scripts, pitches and more.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Banner -->
            <section id="reserve" class="cta-one bg-primary section-space text-center text-white">
                <div class="container col-lg-8 mx-auto">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3">🔥 FREE WEBINAR: 03rd Oct 2026</span>
                    <h2 class="text-white fw-bold mb-4 display-6">You Don't Need More Followers.<br>You Need a Better Strategy.</h2>
                    
                    <div class="cta-timer-badge d-inline-flex flex-wrap justify-content-center align-items-center gap-2 mb-4 p-3 px-4 rounded-4 shadow-sm">
                        <span class="text-warning fw-bold me-2">Webinar Starts In:</span>
                        <div class="d-flex gap-2 font-monospace fw-bold text-white fs-5 align-items-center">
                            <span class="bg-dark px-2 py-1 rounded text-warning shadow-sm" id="cta-days">00</span><small class="text-light fs-6">d</small> :
                            <span class="bg-dark px-2 py-1 rounded text-warning shadow-sm" id="cta-hours">00</span><small class="text-light fs-6">h</small> :
                            <span class="bg-dark px-2 py-1 rounded text-warning shadow-sm" id="cta-mins">00</span><small class="text-light fs-6">m</small> :
                            <span class="bg-dark px-2 py-1 rounded text-warning shadow-sm" id="cta-secs">00</span><small class="text-light fs-6">s</small>
                        </div>
                    </div>

                    <div>
                        <a href="#lead-generate-popup" class="eduhive-btn eduhive-btn--black open-popup-link">
                            <span>RESERVE MY SEAT</span>
                            <span class="eduhive-btn__icon">
                                <span class="eduhive-btn__icon__inner">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- FAQ -->
            <section class="section-space bg-white">
                <div class="container col-lg-9 mx-auto">
                    <div class="sec-title sec-title--center">
                        <span class="sec-title__tagline">QUESTIONS &amp; ANSWERS</span>
                        <h2 class="sec-title__title">Frequently Asked Questions</h2>
                    </div>
                    <div class="accordion" id="faqAccordion">

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading1">
                                <button class="accordion-button fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                    Do I need a large number of followers to become a UGC creator?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    No. UGC is different from influencer marketing. The focus is primarily on your ability to create useful, engaging content for brands rather than simply promoting products to your own audience.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Can I become a UGC creator with 0 followers?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Yes. You can start by creating sample content and building a portfolio that demonstrates your content-creation skills.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Do I need previous brand collaborations?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    No. You can create sample UGC videos using products you already own to demonstrate what you can create for brands.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    Do I need expensive equipment?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Not necessarily. You can begin with a smartphone, good lighting, clear audio and basic editing skills.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                    Will this webinar teach me how to pitch brands?
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Yes. You'll learn the basic process of identifying potential brands, positioning yourself and approaching them with a UGC pitch.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading6">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                                    Is this webinar suitable for beginners?
                                </button>
                            </h3>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Absolutely. The webinar is designed for people who are new to UGC and want to understand how to start from scratch.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading7">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq7" aria-expanded="false" aria-controls="faq7">
                                    Can I become a UGC creator even if I don't consider myself an influencer?
                                </button>
                            </h3>
                            <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Yes. That's one of the key differences between UGC and traditional influencer marketing. Your value can come from the content you create rather than the size of your audience.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="heading8">
                                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8">
                                    Do I need to show my face in UGC videos?
                                </button>
                            </h3>
                            <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Not always. Depending on the brand and content requirement, UGC can include product demonstrations, voiceovers, unboxing videos, tutorials, lifestyle content and other formats.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <div id="lead-generate-popup" class="white-popup mfp-hide">
            @include('common.leadCaptureForm')
        </div>
    </div><!-- /.page-wrapper -->

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?get_theme_setting('enable_otp'):$contentMain->enable_otp }}
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery/jquery-3.7.0.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jarallax/jarallax.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-ui/jquery-ui.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-appear/jquery.appear.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/js/jquery.magnific-popup.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-validate/jquery.validate.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/nouislider/nouislider.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/tiny-slider/tiny-slider.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/wnumb/wNumb.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owl.carousel.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owlcarousel2-filter.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/js/owlcarousel2-progressbar.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/wow/wow.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/imagesloaded/imagesloaded.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/isotope/isotope.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/countdown/countdown.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-circleType/jquery.circleType.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/vendors/jquery-lettering/jquery.lettering.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="https://www.myidcm.com/assets/frontend/js/eduhive.js"></script>
    <!-- template js -->
    <script src="{{ url('/assets/frontend/digital-marketing-institute-v4/js/ads.js')}}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const targetDate = new Date('2026-10-03T12:00:00+05:30').getTime();
            function updateWebinarCountdown() {
                const now = new Date().getTime();
                const difference = targetDate - now;
                const pad = (num) => num.toString().padStart(2, '0');
                if (difference <= 0) {
                    ['top', 'hero', 'cta'].forEach(prefix => {
                        const d = document.getElementById(`${prefix}-days`);
                        const h = document.getElementById(`${prefix}-hours`);
                        const m = document.getElementById(`${prefix}-mins`);
                        const s = document.getElementById(`${prefix}-secs`);
                        if (d) d.textContent = '00';
                        if (h) h.textContent = '00';
                        if (m) m.textContent = '00';
                        if (s) s.textContent = '00';
                    });
                    const statusBadge = document.getElementById('webinar-status-badge');
                    if (statusBadge) {
                        statusBadge.textContent = '🔴 WEBINAR IS LIVE NOW!';
                        statusBadge.className = 'badge bg-danger text-white px-3 py-1 rounded-pill small fw-bold animate__animated animate__pulse animate__infinite';
                    }
                    return;
                }

                const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((difference % (1000 * 60)) / 1000);

                ['top', 'hero', 'cta'].forEach(prefix => {
                    const d = document.getElementById(`${prefix}-days`);
                    const h = document.getElementById(`${prefix}-hours`);
                    const m = document.getElementById(`${prefix}-mins`);
                    const s = document.getElementById(`${prefix}-secs`);
                    if (d) d.textContent = pad(days);
                    if (h) h.textContent = pad(hours);
                    if (m) m.textContent = pad(minutes);
                    if (s) s.textContent = pad(seconds);
                });
            }

            updateWebinarCountdown();
            setInterval(updateWebinarCountdown, 1000);
        });
    </script>
</body>
</html>