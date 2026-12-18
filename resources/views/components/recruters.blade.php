<section {{ $attributes->merge(['class' => 'idcm-alumni-wrapper']) }}>
    <div class="idcm-alumni-container">
        <!-- Section Heading -->
        <div class="idcm-alumni-heading">
            <h2>{{ $heading }}</h2>
            <p>
                @if($subtitle !== null)
                    {{ $subtitle }}
                @else
                    IDCM learners have been placed at these companies, from digital agencies and tech firms to
                    <br class="desktop-break">
                    travel, real estate, retail and wellness brands. {{ $attributes->get('addon') }}
                @endif
            </p>
        </div>
        <!-- CSS Pause Control -->
        <input type="checkbox" id="idcm-logo-pause">
        <div class="idcm-logo-slider">
            @for($row = 0; $row < $rows; $row++)
            <!-- ROW {{ $row + 1 }} -->
            <div class="idcm-logo-row">
                <div class="idcm-logo-track">
                    @foreach($recruiters as $recruiter)
                        <div class="idcm-logo-card">
                            <img src="{{ getSizedImage($recruiter->featured_image) }}" alt="{{ $recruiter->name }}">
                            <strong>{{ $recruiter->name }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
            @endfor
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
