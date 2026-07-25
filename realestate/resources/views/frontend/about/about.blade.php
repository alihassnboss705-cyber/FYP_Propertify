@extends('frontend.frontend_dashboard')
@section('main')

<!--Page Title-->
<section class="page-title-two centred" style="background-color: #6936d8">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url({{ asset('frontend/assets/images/shape/shape-9.png') }});"></div>
                <div class="pattern-2" style="background-image: url({{ asset('frontend/assets/images/shape/shape-10.png') }});"></div>
            </div>
            <div class="auto-container">
                <div class="content-box clearfix">
                    <h1>About Us</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="/">Home</a></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!--End Page Title-->


        <!-- about-section -->
        <section class="about-section about-page pb-0">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row align-items-center clearfix">
                        <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                            <div class="image_block_2">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ (!empty($about->photo)) ? url($about->photo) : url('upload/no_image.jpg') }}" alt="" style="width:440px; height:570px;" ></figure>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                            <div class="content_block_3">
                                <div class="content-box">
                                    <div class="sec-title">
                                        <h2>{{ $about->subject }}</h2>
                                    </div>
                                    <div class="text">
                                        <p>{{ $about->message }}</p>
                                        
                                    </div>
                                    <ul class="list clearfix">
                                        <li>{{ $about->bullet1 }}</li>
                                        <li>{{ $about->bullet2 }}</li>
                                    </ul>
                                    <div class="btn-box">
                                        <a href="{{ route('contact') }}" class="theme-btn btn-one">Contact With Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-section end -->

         <!-- cta-section -->
         @include('frontend.home.cta')
        <!-- cta-section end -->


        <!-- funfact-section -->
        <section class="funfact-section centred">
            <div class="auto-container">
                <div class="inner-container wow slideInLeft animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="900" data-stop="{{ $agentCount }}">0</span>
                                    </div>
                                    <p>Total agents</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="900" data-stop="{{ $propertiesForSale }}">0</span>
                                    </div>
                                    <p>Total Property Sell</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="900" data-stop="{{ $propertiesForRent }}">0</span>
                                    </div>
                                    <p>Total Property Rent</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="900" data-stop="{{ $subscriberCount }}">0</span>
                                    </div>
                                    <p>Total Customers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- funfact-section end -->


        <!-- testimonial-section end -->
        @include('frontend.home.testimonial')
        <!-- testimonial-section end -->

        <!-- chooseus-section -->
        @include('frontend.home.chooseus')
        <!-- chooseus-section end -->

        <!-- team-section -->
        <@include('frontend.home.team')
        <!-- team-section end -->
         <!-- subscribe-section -->
        <section class="subscribe-section bg-color-3">
            <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-2.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-6 col-sm-12 text-column">
                        <div class="text">
                            <span>Subscribe</span>
                            <h2>Sign Up To Our Newsletter To Get The Latest News And Offers.</h2>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 form-column">
                        <div class="form-inner">
                        <form action="{{ route('subscriber.store') }}" method="post" class="subscribe-form">
    @csrf
    <div class="form-group">
        <input type="email" name="subemail" placeholder="Enter your email" required="">
        <button type="submit">Subscribe Now</button>
    </div>
</form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- subscribe-section end -->


        
         
        @endsection