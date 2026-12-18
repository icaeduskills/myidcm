<section {{ $attributes->merge(['class' => 'idcm-success-wrapper bg-g-light', 'id' => 'student-success']) }}>
    <div class="idcm-success-container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <h3 class="sec-title__title">
                        @if(!empty($heading))
                            <span>{{ $heading }}</span>
                        @else
                            <span>{{ $headingPrefix }} </span> <span class="sec-title__title__shape sec-title__title__text">{{ $headingHighlight }}</span>
                        @endif
                    </h3><!-- /.sec-title__title -->
                    <h5>{{ $subtitle }}</h5>
                </div>
            </div>
        </div>
        <div class="idcm-success-slider">
            <ul>
                @foreach(getPlacements() as $placement)
                <li>
                    <div class="idcm-success-card">
                        <div class="idcm-success-card-image">
                            <img src="{{ getSizedImage($placement->featured_image) }}" alt="{{ $placement->name }}" data-no-retina="" >
                        </div>
                        <div class="idcm-success-card-content">
                            <h3>{{ $placement->name }}</h3>
                            <div class="idcm-success-info-item">
                                <div class="idcm-success-info-icon">
                                    <i class="ri-briefcase-4-line"></i>
                                </div>
                                <div class="idcm-success-info-text">
                                    <span>DESIGNATION</span>
                                    <p>{{ $placement->dasignation }}</p>
                                </div>
                            </div>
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
        @if($showCta)
        <!-- CTA Buttons -->
        <div class="idcm-success-buttons">
            <a href="{{ $ctaUrl }}" class="eduhive-btn">
                <span>{{ $ctaText }}</span>
                <span class="eduhive-btn__icon">
                    <span class="eduhive-btn__icon__inner"><i class="icon-right-arrow"></i></span>
                </span>
            </a>
        </div>
        @endif
    </div>
</section>
