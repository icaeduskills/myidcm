
@php
    $faqData = getFaqs($contentMain->faqs);
@endphp
@if($faqData)
<section class="faq-one my-5">
    <div class="container">
        <div class="row gutter-y-50">
            <div class="col-lg-12">
                <div class="faq-one__content">
                    <div class="sec-title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <h6 class="sec-title__tagline">faq’s</h6><!-- /.sec-title__tagline -->
                        <h3 class="sec-title__title">Got questions? <span class="sec-title__title__text color-primary">
                                We’ve got answers.</h3>
                        <!-- /.sec-title__title -->
                    </div>
                    <div class="faq-one__accordion">
                        <div class="course-details__main-tab-box tabs-box">
                            @if(count($faqData) > 1)
                            <ul class="tab-buttons">
                                @foreach($faqData as $key => $value)
                                    <li data-tab="#{{ $key }}" class="tab-btn">{{ explode('-',$value['name'])[1] }}</li>
                                @endforeach
                            </ul>
                            @endif
                            <div class="tabs-content">
                                @foreach($faqData as $key => $faqs)
                                <div id="{{ $key }}" class="tab {{ ($key == '0')?'active-tab':'' }}">
                                    <div class="eduhive-accordion" data-grp-name="eduhive-accordion">
                                        @foreach($faqs['value'] as $key => $faq)
                                        <div class="accordion">
                                            <div class="accordion-title">
                                                <h4> {{ $faq->question }} </h4>
                                                <span class="accordion-title__icon">
                                                    <i class="icon-double-arrow"></i>
                                                </span>
                                            </div><!-- /.accordion-title -->
                                            <div class="accordion-content">
                                                <div class="inner">
                                                    {!! $faq->answer !!}
                                                </div>  
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-1.png')}}" alt="shape" class="faq-one__shape-one">
    <img src="{{ url('/assets/frontend/images/shapes/faq-shape-1-4.png')}}" alt="shape" class="faq-one__shape-two">
</section>
@endif