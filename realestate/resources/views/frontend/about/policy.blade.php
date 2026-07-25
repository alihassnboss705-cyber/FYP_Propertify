@extends('frontend.frontend_dashboard')
@section('main')

<!-- Page Title -->
<section class="page-title-two centred" style="background-color: #6936d8">
    <div class="pattern-layer">
        <div class="pattern-1" style="background-image: url({{ asset('frontend/assets/images/shape/shape-9.png') }});"></div>
        <div class="pattern-2" style="background-image: url({{ asset('frontend/assets/images/shape/shape-10.png') }});"></div>
    </div>
    <div class="auto-container">
        <div class="content-box clearfix">
            <h1>Privacy Policy</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="/">Home</a></li>
                <li>Privacy Policy</li>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->

<!-- Privacy Policy Content Section -->
<section class="content-section" style="padding: 40px 0;">
    <div class="auto-container">
        <div class="content-box clearfix">
            <h3>1. Information We Collect</h3>
            <p>We collect personal information when you visit our website or interact with our services...</p>

            <h3>2. How We Use Your Information</h3>
            <p>We use your information for various purposes, including providing services...</p>

            <h3>3. Sharing Your Information</h3>
            <p>We do not sell, rent, or trade your personal information. However, we may share your information...</p>

            <h3>4. Cookies and Tracking Technologies</h3>
            <p>We use cookies to enhance your browsing experience...</p>

            <h3>5. Data Security</h3>
            <p>We implement reasonable security measures to protect your personal information...</p>

            <h3>6. Your Rights</h3>
            <p>You have the right to access, rectify, and delete your personal information...</p>

            <h3>7. Third-Party Links</h3>
            <p>Our website may contain links to third-party websites that are not controlled by us...</p>

            <h3>8. Children's Privacy</h3>
            <p>We do not knowingly collect personal information from children under 18...</p>

            <h3>9. Changes to This Privacy Policy</h3>
            <p>We may update this Privacy Policy from time to time...</p>

            <h3>10. Contact Us</h3>
            <p>If you have any questions, please contact us at:</p>
            <address>
                <strong>Propertify</strong><br>
                Email: Propertify@gmail.com<br>
                Phone: 0316 6715015<br>
                Address: Nae Abadi Jhal Road, Sahiwal
            </address>
        </div>
    </div>
</section>
<!-- End Privacy Policy Content Section -->


<!-- Subscribe Section -->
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
<!-- End Subscribe Section -->

@endsection