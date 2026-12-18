@extends('layouts.main')

    @section('content')

    <!-- <section class="section-space">

        <div class="container">

            <div class="row">

                {!! $contentMain->description !!}

            </div>

        </div>

    </section> -->

    <section class="unique-thankyou-section">
        <div class="thankyou-dots thankyou-dots-left"></div>
        <div class="thankyou-dots thankyou-dots-right"></div>
        <div class="unique-thankyou-card">
            <div class="thankyou-success-icon"></div>
            {!! $contentMain->description !!}
            <div class="thankyou-divider"></div>
            <a href="/" class="thankyou-home-btn">
                Back to Home
            </a>
        </div>
    </section>

    @endsection