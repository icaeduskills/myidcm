@extends('layouts.main')

    @section('content')

    <section class="page-header">

        <div class="container">

            <div class="page-header__content">

                <ul class="eduhive-breadcrumb list-unstyled">

                    <li><span class="eduhive-breadcrumb__icon"><i class="icon-home"></i></span><a href="{{ url('/') }}">Home</a></li>

                    <li><span>Placement Details</span></li>

                </ul><!-- /.eduhive-breadcrumb list-unstyled -->

                <h2 class="page-header__title">{{ $contentMain->name }}</h2>

                <p class="">{{ $contentMain->excerpt }}</p>

            </div><!-- /.page-header__content -->

        </div><!-- /.container -->

        <div class="page-header__shape-three"></div><!-- /.page-header__shape-three -->

        <div class="page-header__shape-four"></div><!-- /.page-header__shape-four -->

    </section><!-- /.page-header -->

    <!-- <section class="all-placed-student section-space">

        <div class="container">

            <div class="row">

                @foreach(getPlacements() as $placement)

                    <div class="col-md-4"> 

                        <div class="placed-student-container my-2">

                            <div class="placed-student-content text-white margin-20px-right">

                                <h6 class="margin-10px-bottom"> <strong>{{$placement->name }}</strong> </h6>

                                <p> Designation: <strong>{{ $placement->dasignation}}</strong></p>

                                <p> Placed At: <strong>{{ $placement->placed_at}}</strong></p> -->

                                <!-- <p> Joining Salary : <strong>{{ $placement->joining_salary}}</strong></p> -->

                            <!-- </div>

                            <div class="student-image">                     

                                <img src="{{ getSizedImage($placement->featured_image) }}" alt="{{$placement->name }}" data-no-retina="">

                            </div>

                        </div>

                        

                    </div>

                @endforeach

            </div>

        </div>

    </section> -->




<section class="idcm-success-wrapper" id="student-success">
    <div class="container">
        <div class="row">
            @foreach(getPlacements() as $placement)
            <div class="col-lg-3 mb-4">
                <div class="idcm-success-card">

                    <!-- STUDENT IMAGE -->
                    <div class="idcm-success-card-image">
                        <img src="{{ getSizedImage($placement->featured_image) }}" alt="{{ $placement->name }}" data-no-retina="" loading="lazy">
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
            </div>
            @endforeach
        </div>
    </div>
</section>







    @endsection