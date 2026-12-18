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
               </ul>
               <!-- /.eduhive-breadcrumb list-unstyled -->
               <h1 class="page-header__title mb-3">{{ $contentMain->name }}</h1>
               <h6>
               {!! $contentMain->description !!}</h2>
            </div>
         </div>
      </div>
      <!-- /.page-header__content -->
   </div>
</section>


<section class="section-reviews-full-wrapper">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
               <div class="row justify-content-center">
                  <div class="col-lg-5">
                     <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                           <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Google Reviews</button>
                        </li>
                        <li class="nav-item" role="presentation">
                           <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Success Stories</button>
                        </li>
                     </ul>
                  </div>
               </div>
               
               <div class="tab-content" id="pills-tabContent">
               <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                  <section class="google-reviews-section py-5 bg-light">
                     <div class="container">
                        <div class="row mb-4">
                           <div class="col-12 text-center">
                              <!-- <h6 class="sec-title__tagline">Google Reviews</h6> -->
                              <h3 class="sec-title__title">What Our <span class="sec-title__title__shape"><span class="sec-title__title__text">Students Say</span></span> On Google</h3>
                           </div>
                        </div>

                        <div class="row g-4">
                        @foreach(getReviews() as $review)
                           <div class="col-lg-4 col-md-6 col-12">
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
                           </div>
                        @endforeach
                        </div>
                     </div>
                  </section>
               </div>
               <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                     <section class="student-reviews-wrapper">
                        <div class="container">
                           <div class="row">
                              <div class="col-lg-12 mb-5 text-center">
                                 <h3 class="sec-title__title"><span>This <span class="sec-title__title__shape">Could Be You -</span> </span><span class="sec-title__title__text">Alumni Success Stories</span></h3>
                              </div>
                           </div>
                           <div class="reviews-grid">
                              <!-- Review Item -->
                              <div class="review-card">
                              <a href="https://www.youtube.com/watch?v=g459AjT4x_E" class="review-popup">
                                 <div class="image-wrapper">
                                    <img src="https://img.youtube.com/vi/g459AjT4x_E/hqdefault.jpg" alt="Student Review Video">
                                    <div class="play-btn"></div>
                                 </div>
                              </a>
                              <div class="review-content">
                                 <h3><span class="me-2">Name : </span>Padma Bagri</h3>
                                 <p>
                                    <span>Course :</span> 
                                    <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a>
                                 </p>
                                 <p>
                                    <span>Placed At : </span>Dignexus
                                 </p>
                              </div>
                           </div>

                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=HVuPdDzdqfE" class="review-popup">
                                    <div class="image-wrapper">
                                          <img src="https://img.youtube.com/vi/HVuPdDzdqfE/hqdefault.jpg" alt="Student Review Video">
                                          <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Adarsh Balduva</h3>
                                    <p><span>Course : </span> 
                                          <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                                             Diploma in Digital Marketing
                                          </a>
                                    </p>
                                    <p><span>Placed At : </span>FloatingChip Internet Technologies</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=EK8Ugl0us7M" class="review-popup">
                                    <div class="image-wrapper">
                                          <img src="https://img.youtube.com/vi/EK8Ugl0us7M/hqdefault.jpg" alt="Student Review Video">
                                          <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Dhaani Agarwal</h3>
                                    <p><span>Course : </span> 
                                          <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                                             Diploma in Digital Marketing
                                          </a>
                                    </p>
                                    <p><span>Placed At : </span>Dignexus</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=i4nu9BIjrb0" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/i4nu9BIjrb0/hqdefault.jpg" alt="Student Review Video">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Harsh Pandit</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Classy Bubble Entertainment</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=5pBywUcCS2k" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/5pBywUcCS2k/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Riju Mukherjee</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Communnique Media</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=iyrYjUyGZiQ" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/iyrYjUyGZiQ/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Ramesh Pailan</h3>
                                    <p><span>Course : </span><a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Communnique Media</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=42q9ZNRGgsg" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/42q9ZNRGgsg/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Mannat Wadhwa</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a>
                                    <p><span>Placed At : </span>Spotlight Promotions</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=iIKFRZTZJcA" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/iIKFRZTZJcA/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Ayandeep Chakraborty</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Thatware LLP</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=qo2gy69jQbs" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/qo2gy69jQbs/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>MD Saad</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Cyc Enterprises Private Limited</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=xjorOAVkiE8" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/xjorOAVkiE8/hqdefault.jpg" alt="">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Gourab Thapa</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Monavitech Solutions</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=gYEUCiy2rSc" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/gYEUCiy2rSc/hqdefault.jpg" alt="Student Review Video">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Saransh Bajpayee</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a>
                                    <p><span>Placed At : </span>Moresco Softwares</p>
                                 </div>
                              </div>
                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=RF2x_Qy1t6o" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/RF2x_Qy1t6o/hqdefault.jpg" alt="Satyam Madhura Student Review">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Satyam Madhura</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Thatware LLP</p>
                              
                                 </div>
                              </div>

                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=BfWsJomi4-E" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/BfWsJomi4-E/hqdefault.jpg" alt="Srijita Chakrabarti Student Review">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Srijita Chakrabarti</h3>
                                    <p><span>Course : </span> 
                                       <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                                          Diploma in Digital Marketing
                                       </a>
                                    </p>
                                    <p><span>Placed At : </span>Passionate Futurist Solutions Pvt. Ltd.</p>
                                 </div>
                              </div>

                              <!-- <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=BfWsJomi4-E" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/RF2x_Qy1t6o/maxresdefault.jpg" alt="Srijita Chakrabarti Student Review">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Srijita Chakrabarti</h3>
                                    <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
                                    <p><span>Placed At : </span>Passionate Futurist Solutions Pvt. Ltd.</p>
                                 </div>
                              </div> -->
                              <!-- <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=2K5tteUrBUg" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/BfWsJomi4-E/hqdefault.jpg" alt="Anirban Chatterjee Student Review">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Anirban Chatterjee</h3>
                                    <p><span>Course : </span> 
                                       <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                                          Diploma in Digital Marketing
                                       </a>
                                    </p>
                                    <p><span>Placed At : </span>Million Tech Pvt. Ltd.</p>
                                 </div>
                              </div> -->

                              <div class="review-card">
                                 <a href="https://www.youtube.com/watch?v=2K5tteUrBUg" class="review-popup">
                                    <div class="image-wrapper">
                                       <img src="https://img.youtube.com/vi/2K5tteUrBUg/hqdefault.jpg" alt="Anirban Chatterjee Student Review">
                                       <div class="play-btn"></div>
                                    </div>
                                 </a>
                                 <div class="review-content">
                                    <h3><span class="me-2">Name : </span>Anirban Chatterjee</h3>
                                    <p><span>Course : </span> 
                                       <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                                          Diploma in Digital Marketing
                                       </a>
                                    </p>
                                    <p><span>Placed At : </span>Million Tech Pvt. Ltd.</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </section>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>



<!-- <section class="google-reviews-section py-5 bg-light">
   <div class="container">
      <div class="row mb-4">
         <div class="col-12 text-center">
            <h6 class="sec-title__tagline">Google Reviews</h6>
            <h3 class="sec-title__title">What Our <span class="sec-title__title__shape"><span class="sec-title__title__text">Students Say</span></span> On Google</h3>
         </div>
      </div>

      <div class="row g-4">
      @foreach(getReviews() as $review)
         <div class="col-lg-4 col-md-6 col-12">
            <div class="google-review-card">
               
               <div class="gr-header">
                  <div class="gr-user-details">
                     
                      @if(!empty($review->featured_image))
                        <img src="{{ getSizedImage($review->featured_image,'thumb') }}" alt="{{ $review->name }}" class="rounded-circle gr-avatar">
                      @else
                        <div class="gr-avatar" style="background-color: {{ getAvatarBgColor($review->name) }}">{{ getInitials($review->name) }}</div>
                      @endif
                     <div class="gr-user-info">
                        <h6 class="gr-name">{{ $review->name }}</h6>
                     </div>
                  </div>
                  
                  <div class="gr-google-icon">
                     <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.1c-.22-.66-.35-1.36-.35-2.1s.13-1.44.35-2.1V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                     </svg>
                  </div>
               </div>

               
               <div class="gr-rating-row">
                  <div class="gr-stars">
                     @for($i = 1; $i <= ($review->rating ?? 5); $i++)
                        <i class="fas fa-star"></i>
                     @endfor
                  </div>
                  <span class="gr-date">{{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}</span>
               </div>

               
               <div class="gr-body">
                  {!! substr($review->review, 0, 300) !!}... <a href="{{ $review->link }}" target="_blank">Read More</a>
               </div>
               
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
         </div>
      @endforeach
      </div>
   </div>
</section> -->

<!-- <section class="student-reviews-wrapper">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 mb-5 text-center">
            <h3 class="sec-title__title"><span>This <span class="sec-title__title__shape">Could Be You -</span> </span><span class="sec-title__title__text">Alumni Success Stories</span></h3>
         </div>
      </div>
      <div class="reviews-grid">
         
         <div class="review-card">
         <a href="https://www.youtube.com/watch?v=g459AjT4x_E" class="review-popup">
            <div class="image-wrapper">
               <img src="https://img.youtube.com/vi/g459AjT4x_E/hqdefault.jpg" alt="Student Review Video">
               <div class="play-btn"></div>
            </div>
         </a>
         <div class="review-content">
            <h3><span class="me-2">Name : </span>Padma Bagri</h3>
            <p>
               <span>Course :</span> 
               <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a>
            </p>
            <p>
               <span>Placed At : </span>Dignexus
            </p>
         </div>
      </div>

         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=HVuPdDzdqfE" class="review-popup">
               <div class="image-wrapper">
                     <img src="https://img.youtube.com/vi/HVuPdDzdqfE/hqdefault.jpg" alt="Student Review Video">
                     <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Adarsh Balduva</h3>
               <p><span>Course : </span> 
                     <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                        Diploma in Digital Marketing
                     </a>
               </p>
               <p><span>Placed At : </span>FloatingChip Internet Technologies</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=EK8Ugl0us7M" class="review-popup">
               <div class="image-wrapper">
                     <img src="https://img.youtube.com/vi/EK8Ugl0us7M/hqdefault.jpg" alt="Student Review Video">
                     <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Dhaani Agarwal</h3>
               <p><span>Course : </span> 
                     <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                        Diploma in Digital Marketing
                     </a>
               </p>
               <p><span>Placed At : </span>Dignexus</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=i4nu9BIjrb0" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/i4nu9BIjrb0/hqdefault.jpg" alt="Student Review Video">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Harsh Pandit</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Classy Bubble Entertainment</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=5pBywUcCS2k" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/5pBywUcCS2k/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Riju Mukherjee</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Communnique Media</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=iyrYjUyGZiQ" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/iyrYjUyGZiQ/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Ramesh Pailan</h3>
               <p><span>Course : </span><a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Communnique Media</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=42q9ZNRGgsg" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/42q9ZNRGgsg/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Mannat Wadhwa</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a>
               <p><span>Placed At : </span>Spotlight Promotions</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=iIKFRZTZJcA" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/iIKFRZTZJcA/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Ayandeep Chakraborty</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Thatware LLP</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=qo2gy69jQbs" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/qo2gy69jQbs/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>MD Saad</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Cyc Enterprises Private Limited</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=xjorOAVkiE8" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/xjorOAVkiE8/hqdefault.jpg" alt="">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Gourab Thapa</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Monavitech Solutions</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=gYEUCiy2rSc" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/gYEUCiy2rSc/hqdefault.jpg" alt="Student Review Video">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Saransh Bajpayee</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a>
               <p><span>Placed At : </span>Moresco Softwares</p>
            </div>
         </div>
         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=RF2x_Qy1t6o" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/RF2x_Qy1t6o/hqdefault.jpg" alt="Satyam Madhura Student Review">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Satyam Madhura</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Advanced Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Thatware LLP</p>
         
            </div>
         </div>

         <div class="review-card">
            <a href="https://www.youtube.com/watch?v=BfWsJomi4-E" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/BfWsJomi4-E/hqdefault.jpg" alt="Srijita Chakrabarti Student Review">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Srijita Chakrabarti</h3>
               <p><span>Course : </span> 
                  <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                     Diploma in Digital Marketing
                  </a>
               </p>
               <p><span>Placed At : </span>Passionate Futurist Solutions Pvt. Ltd.</p>
            </div>
         </div> -->

         <!-- <div class="review-card">
            <a href="https://www.youtube.com/watch?v=BfWsJomi4-E" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/RF2x_Qy1t6o/maxresdefault.jpg" alt="Srijita Chakrabarti Student Review">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Srijita Chakrabarti</h3>
               <p><span>Course : </span> <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Diploma in Digital Marketing</a></p>
               <p><span>Placed At : </span>Passionate Futurist Solutions Pvt. Ltd.</p>
            </div>
         </div> -->
         <!-- <div class="review-card">
            <a href="https://www.youtube.com/watch?v=2K5tteUrBUg" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/BfWsJomi4-E/hqdefault.jpg" alt="Anirban Chatterjee Student Review">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Anirban Chatterjee</h3>
               <p><span>Course : </span> 
                  <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                     Diploma in Digital Marketing
                  </a>
               </p>
               <p><span>Placed At : </span>Million Tech Pvt. Ltd.</p>
            </div>
         </div> -->

         <!-- <div class="review-card">
            <a href="https://www.youtube.com/watch?v=2K5tteUrBUg" class="review-popup">
               <div class="image-wrapper">
                  <img src="https://img.youtube.com/vi/2K5tteUrBUg/hqdefault.jpg" alt="Anirban Chatterjee Student Review">
                  <div class="play-btn"></div>
               </div>
            </a>
            <div class="review-content">
               <h3><span class="me-2">Name : </span>Anirban Chatterjee</h3>
               <p><span>Course : </span> 
                  <a target="_blank" href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                     Diploma in Digital Marketing
                  </a>
               </p>
               <p><span>Placed At : </span>Million Tech Pvt. Ltd.</p>
            </div>
         </div>
      </div>
   </div>
</section> -->

<!-- Lightbox Image Modal -->
<div id="gr-lightbox-modal" class="gr-lightbox" onclick="closeGrLightbox(event)">
   <span class="gr-lightbox-close" onclick="closeGrLightbox(event)">&times;</span>
   <img class="gr-lightbox-content" id="gr-lightbox-img" alt="Enlarged Review Image">
   <div id="gr-lightbox-caption" class="gr-lightbox-caption"></div>
</div>


<script>
function openGrLightbox(element) {
   const img = element.querySelector('img');
   const modal = document.getElementById('gr-lightbox-modal');
   const modalImg = document.getElementById('gr-lightbox-img');
   const caption = document.getElementById('gr-lightbox-caption');
   
   if (img && modal) {
      modal.style.display = 'flex';
      modalImg.src = img.src;
      caption.innerHTML = img.alt || '';
      document.body.style.overflow = 'hidden';
   }
}

function closeGrLightbox(event) {
   if (event.target.id === 'gr-lightbox-modal' || event.target.classList.contains('gr-lightbox-close')) {
      const modal = document.getElementById('gr-lightbox-modal');
      if (modal) {
         modal.style.display = 'none';
         document.body.style.overflow = '';
      }
   }
}
</script>

<!-- Lightbox Image Modal -->
<div id="gr-lightbox-modal" class="gr-lightbox" onclick="closeGrLightbox(event)">
   <span class="gr-lightbox-close" onclick="closeGrLightbox(event)">&times;</span>
   <img class="gr-lightbox-content" id="gr-lightbox-img" alt="Enlarged Review Image">
   <div id="gr-lightbox-caption" class="gr-lightbox-caption"></div>
</div>

<style>
/* Google Review Card Styles */
.google-review-card {
   background: #ffffff;
   border: 1px solid #e6e8ec;
   border-radius: 16px;
   padding: 24px;
   box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
   transition: transform 0.25s ease, box-shadow 0.25s ease;
   height: 100%;
   display: flex;
   flex-direction: column;
}
.google-review-card:hover {
   transform: translateY(-4px);
   box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
}

/* Card Header & Avatar */
.gr-header {
   display: flex;
   align-items: center;
   justify-content: space-between;
   margin-bottom: 12px;
}
.gr-user-details {
   display: flex;
   align-items: center;
   gap: 12px;
}
.gr-avatar {
   width: 44px;
   height: 44px;
   border-radius: 50%;
   display: flex;
   align-items: center;
   justify-content: center;
   font-weight: 700;
   font-size: 15px;
   color: #ffffff;
   text-transform: uppercase;
   flex-shrink: 0;
}
.gr-name {
   font-weight: 600;
   font-size: 16px;
   color: #202124;
   margin: 0;
   line-height: 1.2;
}
.gr-meta {
   font-size: 12px;
   color: #70757a;
   display: block;
   margin-top: 2px;
}
.gr-google-icon {
   flex-shrink: 0;
}

/* Rating Stars & Date */
.gr-rating-row {
   display: flex;
   align-items: center;
   gap: 10px;
   margin-bottom: 12px;
}
.gr-stars {
   color: #fbbc04;
   font-size: 14px;
   display: flex;
   gap: 2px;
}
.gr-date {
   font-size: 12px;
   color: #70757a;
}

/* Review Text Paragraph */
.gr-body {
   flex-grow: 1;
}
.gr-body p {
   font-size: 14px;
   line-height: 1.6;
   color: #3c4043;
   margin-bottom: 0;
}

/* Thumbnail Image Grid */
.gr-thumb-grid {
   margin-top: 16px;
}
.gr-thumb-item {
   position: relative;
   border-radius: 10px;
   overflow: hidden;
   cursor: pointer;
   aspect-ratio: 1;
   background: #f1f3f4;
}
.gr-thumb-item img {
   width: 100%;
   height: 100%;
   object-fit: cover;
   transition: transform 0.3s ease, filter 0.3s ease;
}
.gr-thumb-item:hover img {
   transform: scale(1.06);
   filter: brightness(0.9);
}

/* Lightbox Modal */
.gr-lightbox {
   display: none;
   position: fixed;
   z-index: 99999;
   left: 0;
   top: 0;
   width: 100%;
   height: 100%;
   background-color: rgba(0, 0, 0, 0.88);
   backdrop-filter: blur(5px);
   align-items: center;
   justify-content: center;
   flex-direction: column;
   padding: 20px;
}
.gr-lightbox-content {
   max-width: 90%;
   max-height: 80vh;
   border-radius: 12px;
   box-shadow: 0 10px 30px rgba(0,0,0,0.5);
   animation: grZoomIn 0.25s ease-out;
}
.gr-lightbox-caption {
   color: #ffffff;
   margin-top: 15px;
   font-size: 14px;
   text-align: center;
}
.gr-lightbox-close {
   position: absolute;
   top: 20px;
   right: 30px;
   color: #ffffff;
   font-size: 36px;
   font-weight: 300;
   cursor: pointer;
   transition: color 0.2s;
   line-height: 1;
}
.gr-lightbox-close:hover {
   color: #ea4335;
}
@keyframes grZoomIn {
   from { transform: scale(0.85); opacity: 0; }
   to { transform: scale(1); opacity: 1; }
}
</style>

<script>
function openGrLightbox(element) {
   const img = element.querySelector('img');
   const modal = document.getElementById('gr-lightbox-modal');
   const modalImg = document.getElementById('gr-lightbox-img');
   const caption = document.getElementById('gr-lightbox-caption');
   
   if (img && modal) {
      modal.style.display = 'flex';
      modalImg.src = img.src;
      caption.innerHTML = img.alt || '';
      document.body.style.overflow = 'hidden';
   }
}

function closeGrLightbox(event) {
   if (event.target.id === 'gr-lightbox-modal' || event.target.classList.contains('gr-lightbox-close')) {
      const modal = document.getElementById('gr-lightbox-modal');
      if (modal) {
         modal.style.display = 'none';
         document.body.style.overflow = '';
      }
   }
}
</script>

<section class="testimonials-one section-space" id="testimonials">
   <div class="container">
      <div class="row gutter-y-50">
         <div class="col-xl-4">
            <div class="testimonials-one__content">
               <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                  <h6 class="sec-title__tagline">Students' Experiences</h6>
                  <!-- /.sec-title__tagline -->
                  <h3 class="sec-title__title">Pick <span class="sec-title__title__shape"><span class="sec-title__title__text">On IDCM</span></span></h3>
                  <!-- /.sec-title__title -->
               </div>
               <!-- /.sec-title -->
               <div class="testimonials-one__description wow fadeInUp" data-wow-duration="1500ms">
                  <p class="testimonials-one__text">Our students don't just learn, they celebrate about their experience!</p>
                  <!-- /.testimonials-one__text -->
               </div>
               <!-- /.testimonial-one__description -->
               <div class="testimonials-one__custome-navs"></div>
               <!-- /.testimonials-one__custome-navs -->
            </div>
            <!-- /.testimonials-one__content -->
         </div>
         <!-- /.col-xl-4 -->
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
                           </div>
                           <!-- /.testimonial-card__image -->
                           <div class="testimonial-card__identity">
                              <h5 class="testimonial-card__name">{{ $testimonial->name }}</h5>
                              <p class="testimonial-card__designation">{{ $testimonial->dasignation }}</p>
                           </div>
                           <!-- /.testimonial-card__identity -->
                        </div>
                        <!-- /.testimonial-card__top -->
                        <div class="testimonial-card__content">
                           <div class="testimonial-card__quote">
                              {!! $testimonial->comment !!}
                           </div>
                           <!-- /.testimonial-card__quote -->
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
                           </div>
                           <!-- /.product-ratings -->
                        </div>
                        <!-- /.testimonial-card__content -->
                     </div>
                     <!-- /.testimonial-card -->
                  </div>
                  <!-- /.owl-slide-item-->
                  @endforeach
               </div>
               <!-- /.testimonials-one__carousel -->
            </div>
            <!-- /.eduhive-stretch-element-inside-column -->
         </div>
         <!-- /.col-xl-8 -->
      </div>
      <!-- /.row gutter-y-50 -->
   </div>
   
</section>
<!-- /.testimonials-one section-space -->
@if($contentMain->faqs != null)
<section class="faq-one my-5">
   <div class="container">
      <div class="row gutter-y-50">
         <div class="col-lg-12">
            <div class="faq-one__content">
               <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                  <h6 class="sec-title__tagline">faq’s</h6>
                  <!-- /.sec-title__tagline -->
                  <h3 class="sec-title__title">We Are Always Ensure <span class="sec-title__title__text">Best <br> Course</span> For <span class="sec-title__title__shape">Your Learning</span></h3>
                  <!-- /.sec-title__title -->
               </div>
               <!-- /.sec-title -->
               <div class="faq-one__accordion">
                  <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                     @foreach(getFaqsById($contentMain->faqs) as $faq)
                     <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                        <div class="accordion-title">
                           <h4>{{ $faq->question }}</h4>
                           <span class="accordion-title__icon">
                           <i class="icon-double-arrow"></i>
                           </span>
                        </div>
                        <!-- /.accordion-title -->
                        <div class="accordion-content">
                           <div class="inner">
                              {!! $faq->answer !!}
                           </div>
                           <!-- /.inner -->
                        </div>
                        <!-- /.accordion-content -->
                     </div>
                     @endforeach
                  </div>
                  <!-- /.faq-accordion -->
               </div>
               <!-- /.faq-one__accordion -->
            </div>
            <!-- /.faq-one__content -->
         </div>
      </div>
      <!-- /.row gutter-y-50 -->
   </div>
   <!-- /.container -->
   <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-1.png')}}" alt="shape" class="faq-one__shape-one">
   <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-4.png')}}" alt="shape" class="faq-one__shape-two">
</section>
<!-- /.faq-one section-space -->
@endif
@endsection