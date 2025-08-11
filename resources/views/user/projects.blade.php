@extends('partials.user.main')

@section('content')

<main>
        <!--? Hero Start -->
        <div class="slider-area2">
            <div class="slider-height2 hero-overly d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap hero-cap2 text-center pt-80">
                                <h2>Our Portfolio</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
        <!-- Hero End -->
        <!--? our info Start -->
        <div class="our-info-area pt-170 pb-100 section-bg" data-background="{{ asset('user/assets/img/gallery/section_bg02.jpg') }}">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-info mb-60">
                            <div class="info-caption">
                                <h4>Clean and Services</h4>
                                <p>For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-info mb-60">
                            <div class="info-caption">
                                <h4>Clean and Modern</h4>
                                <p>For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                        <div class="single-info mb-60">
                            <div class="info-caption">
                                <h4>Clean and Modern</h4>
                                <p>For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Info start -->
        
    </main>

@endsection
