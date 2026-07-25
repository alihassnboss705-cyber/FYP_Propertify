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
                    <h1>Contact Us</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="/">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!--End Page Title-->


        <!-- contact-info-section -->
        <section class="contact-info-section sec-pad centred">
            <div class="auto-container">
                <div class="sec-title">
                    <h5>Contact us</h5>
                    <h2>Get In Touch</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                        <div class="info-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-32"></i></div>
                                <h4>Email Address</h4>
                                <p><a href="mailto:zainrock41@gmail.com">zainrock41@gmail.com</a><br /><a href="Propertify@gmail.com">Propertify@gmail.com</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                        <div class="info-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-33"></i></div>
                                <h4>Phone Number</h4>
                                <p><a href="tel:+03166715015">+92 3166715015</a><br /><a href="tel:+03046018741">+92 3046018741</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                        <div class="info-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-34"></i></div>
                                <h4>Office Address</h4>
                                <p>Nae Abadi Jhal Road, <br />Sahiwal</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-info-section end -->


        <!-- contact-section -->
        <section class="contact-section"style="background-color: #e1d6fa">
            <div class="auto-container">
                <div class="row align-items-center clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title">
                                
                                <h2>Contact Us</h2>
                            </div>
                            <div class="default-form">
                            <form method="post" action="{{ route('contact.store') }}" id="contact-form">
    @csrf
    <div class="row clearfix">
        <!-- Name Field -->
        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
            <input type="text" name="username" placeholder="Your Name" value="{{ old('username') }}" required="">
            @error('username')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email Field -->
        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
            <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required="">
            @error('email')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Phone Field -->
        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
            <input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}" required="">
            @error('phone')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Subject Field -->
        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
            <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}" required="">
            @error('subject')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Message Field -->
        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
            <textarea name="message" placeholder="Message">{{ old('message') }}</textarea>
            @error('message')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
            <button class="theme-btn btn-one" type="submit" name="submit-form">Send Message</button>
        </div>
    </div>
</form>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 map-column">
    <div class="google-map-area">
                    <iframe class="map" style="border:0;" src="https://maps.google.com/maps?q=30.641777997933975,73.14910699588594&hl=es;z=14&amp;output=embed" width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
</div>

                </div>
            </div>
        </section>
        <!-- contact-section end -->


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