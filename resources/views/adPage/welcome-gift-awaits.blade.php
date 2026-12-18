<!DOCTYPE HTML>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}</title>

    <meta name="description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />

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

    <meta property="og:title" content="{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}" />

    <meta property="og:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />

    <meta property="og:url" content="{{url()->current()}}" />

    <meta name="twitter:card" content="summary_large_image" />

    <meta name="twitter:site" content="@IDCM_dmtraining" />

    <meta name="twitter:title" content="{{ isset($contentMain->title)?$contentMain->title:'IDCM: Institute of Digital & Content Marketing' }}" />

    <meta name="twitter:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'IDCM, best digital marketing Institute in Delhi & Kolkata. Get 100% job assurance at affordable fees and 100% Industry Training. Book Your Free Demo Class Now.' }}" />

    <meta name="twitter:creator" content="@IDCM_dmtraining" />

    <meta name="twitter:image" content="" />

    <meta name="twitter:label1" content="Written by" />

    <meta name="twitter:data1" content="admin" />

    <meta name="twitter:label2" content="Est. reading time" />

    <meta name="twitter:data2" content="2 minute" />

    <!-- Favicon -->

    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">

    <!-- Fonts and Styles -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Alex+Brush&family=Cormorant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/bootstrap/css/bootstrap.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/bootstrap-select/bootstrap-select.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/animate/animate.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/fontawesome/css/all.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/jquery-ui/jquery-ui.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/jarallax/jarallax.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/nouislider/nouislider.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/nouislider/nouislider.pips.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/tiny-slider/tiny-slider.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/eduhive-icons/style.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css')}}" />

    <link rel="stylesheet" href="{{ url('assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css')}}" />

    <link  rel="stylesheet" href="{{ url('assets/frontend/welcome-gift-awaits/css/ad-style.css') }}">

    <link  rel="stylesheet" href="{{ url('assets/frontend/css/eduhive.css') }}">

    @yield('style')    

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

<!-- Start of Header section

	============================================= -->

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

							<a href="tel:8335011110">+91 8335011110</a>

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

		<header class="main-header main-header--two sticky-header sticky-header--normal">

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

		</header><!-- /.main-header -->

	</div><!-- /.home-main-header -->

<!-- Start of Header section

	============================================= -->        



<div class="main-banner" style="background-image: url('{{ url('/assets/frontend/welcome-gift-awaits/images/gift-banner-background.jpg') }}');">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-xl-6 text-center text-lg-start">

                <h1 class="mb-4">Your Welcome Gift Awaits!</h1>


            </div>

            <div class="col-xl-6 my-4 text-center">

                <div class="video-thumbnail">

                    <img src="/assets/frontend/welcome-gift-awaits/images/giftimg-right-bar.png" alt="Video" class="img-fluid">

                    <!-- <div class="play-button"></div> -->

                </div>

            </div>

        </div>

    </div>

</div>



<section class="section-welcome-gift-about">
    <div class="container">
        <div class="row justify-content-center mt60">
            <div class="col-md-12 text-center">
                <div class="section-title relative-position mb20 headline ">
                    <img src="/assets/frontend/welcome-gift-awaits/images/open-gift.gif" alt="" class="open-gift">
                    <h2 class="mb-lg-5 fw-light">Complete these <span class="fw-bold">4 steps within 30 days of Admission</span> and the <span class="fw-bold"> Gift </span> is on your Way... </h2>
                </div>
            </div>
        </div>
    </div>
</section>


    <section class="section-welcome-gift">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>1</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-3">Follow IDCM Social Profiles</h5>
                            <p class="mb-2">Follow our official pages</p>
							<ul>
								<li><a href="https://www.facebook.com/Instituteofdigitalandcontentmarketing" target="_blank"><i class="fab fa-facebook-f me-3"></i>Facebook</a></li>
								<li><a href="https://www.instagram.com/idcm.digitalmarketinginstitute/" target="_blank"><i class="fab fa-instagram me-3"></i>Instagram</a></li>
							</ul>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>2</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Click a photo</h5>
							<p>Take a photo inside your IDCM centre <br>OR outside with the IDCM signage clearly visible </p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>3</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Write a Short Caption</h5>
							<p>Just mention that you’ve taken admission at IDCM and are starting your journey</p>
                        </div>
                    </div>
				</div>
				<div class="col-lg-6">
                    <div class="welcome-gift-box d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="number-box"><h3>4</h3></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-3">Post the Photo & Tag IDCM</h5>
                            <p class="mb-2">Share it on your Facebook and Instagram and tag us</p>
							<ul>
								<li><a href="https://www.facebook.com/Instituteofdigitalandcontentmarketing" target="_blank"><i class="fab fa-facebook-f me-3"></i>Facebook</a></li>
								<li><a href="https://www.instagram.com/idcm.digitalmarketinginstitute/" target="_blank"><i class="fab fa-instagram me-3"></i>Instagram</a></li>
							</ul>
                            
                        </div>
                    </div>
				</div>
				<div class="col-lg-12 text-center mt-4">
					<h4 class="gift-Welcome-text">Once verified, your Welcome Gift is CONFIRMED!<i class="fas fa-gift"></i></h4>
				</div>
			</div>
		</div>
	</section>




    <section class="section-social-bar">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 class="mb-5">They got their Welcome Gifts. <br>Yours is just one Post away 😉</h2>
				</div>
			</div>
			<div class="owl-carousel social-slider">
				
				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/1st-slide-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/2st-slide-in-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/3st-slide-in-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/4st-slide-in-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/5st-slide-in-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('/assets/frontend/welcome-gift-awaits/images/7st-slide-in-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

			</div>
		</div>
	</section>



    <div class="section-get-the-gift" style="background-image: url('{{ url('/assets/frontend/welcome-gift-awaits/images/get-the-gift.jpg') }}');">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-7">
					<div class="get-gift">
						<h2>Where will you get the gift?</h2>
						<ul class="mb-2">
							<li>You can collect the Welcome Gift from the IDCM Centre</li>
							<li>Once your post is verified, the centre team will inform you when your gift is ready</li>
						</ul>
						<p class="text-white mt-4">Great careers deserve a warm and memorable welcome</p>
					</div>
				</div>
			</div>
		</div>
	</div>






<footer class="main-footer section-space-top">

    <div class="main-footer__bottom">

        <div class="container">

            <div class="main-footer__bottom__inner">

                <p class="main-footer__copyright">

                    &copy; Copyright <span class="dynamic-year"></span> by MYDICM

                </p>

            </div><!-- /.main-footer__inner -->

        </div><!-- /.container -->

    </div><!-- /.main-footer__bottom -->

    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-1.png') }}" alt="shape" class="main-footer__shape-one">

    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-2.png') }}" alt="shape" class="main-footer__shape-two">

    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-3.png') }}" alt="shape" class="main-footer__shape-three">

    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-4.png') }}" alt="shape" class="main-footer__shape-four">

    <img src="{{ url('/assets/frontend/images/shapes/footer-shape-5.png') }}" alt="shape" class="main-footer__shape-five">

</footer><!-- /.main-footer section-space-top -->



</div><!-- /.page-wrapper -->

    <div id="lead-generate-popup" class="white-popup mfp-hide">

        @include('common.leadCaptureForm')

    </div>

</div><!-- /.page-wrapper -->



    <script>

        let globalUrl = "{{ env("APP_URL") }}"

        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?get_theme_setting('enable_otp'):$contentMain->enable_otp }}

        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"

    </script>



    <script src="{{ url('/assets/frontend/vendors/jquery/jquery-3.7.0.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/jarallax/jarallax.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/jquery-ui/jquery-ui.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/jquery-appear/jquery.appear.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/jquery-circle-progress/jquery.circle-progress.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owlcarousel2-filter.min.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/owl-carousel/js/owlcarousel2-progressbar.js') }}"></script>

    <script src="{{ url('/assets/frontend/vendors/wow/wow.js') }}"></script>

    <!-- template js -->
    <script src="{{ url('/assets/frontend/welcome-gift-awaits/js/ads.js')}}"></script>
    <script src="{{ url('/assets/frontend/js/eduhive.js')}}"></script>

</body>



</html>