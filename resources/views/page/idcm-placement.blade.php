@extends('layouts.main')
@section('content')


<!-- ========================================= IDCM SEO HERO HTML ========================================= -->





<section class="idcm-success-wrapper" id="student-success">
    <div class="container">
        <div class="row">
            @foreach(getPlacements() as $placement)
            <div class="col-lg-3">
                <div class="idcm-success-card">
                    <img src="{{ getSizedImage($placement->featured_image) }}" alt="{{$placement->name }}" data-no-retina="">
                    <div class="idcm-success-card-content">
                        <h3>{{$placement->name }}</h3>
                        <p> Designation: <strong>{{ $placement->dasignation}}</strong></p>
                        <p> Placed At: <strong>{{ $placement->placed_at}}</strong></p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>







@endsection
@section('script')
@endsection