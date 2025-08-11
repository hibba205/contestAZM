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
                                <h2>Our Services</h2>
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
         <!--? Services Ara Start -->
         <div class="services-area section-padding3">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Our Professional Services</span>
                            <h2>Best Interitor Services</h2>
                        </div> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services1.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                                <h3><a href="services.html">Living Room</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services2.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                                <h3><a href="services.html">Bedroom</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services3.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                                <h3><a href="services.html">Kitchen</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services4.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                               <h3><a href="services.html">Elegant Look Styles</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services5.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                                 <h3><a href="services.html">Contemporary Styles</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="single-services mb-200">
                            <div class="services-img">
                                <img src="{{ asset('user/assets/img/gallery/services6.png') }}" alt="">
                             </div>
                             <div class="services-caption">
                                <h3><a href="services.html">Bathroom</a></h3>
                                <p class="pera1">For each project we establish </p>
                                <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services Ara End -->
       
    </main>

@endsection

