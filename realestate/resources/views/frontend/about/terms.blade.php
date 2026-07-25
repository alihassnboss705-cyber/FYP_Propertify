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
            <h1>Terms of Service</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="/">Home</a></li>
                <li>Terms of Service</li>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->

<!-- Terms of Service Content Section -->
<section class="content-section" style="padding: 40px 0;">
    <div class="auto-container">
        <div class="content-box clearfix">
            <h3>1. Introduction</h3>
            <p>Welcome to Propertify. These Terms of Service govern your use of our website and services...</p>

            <h3>2. Acceptance of Terms</h3>
            <p>By accessing or using our services, you agree to comply with and be bound by these Terms of Service...</p>

            <h3>3. Changes to the Terms</h3>
            <p>We reserve the right to update or modify these Terms of Service at any time without prior notice...</p>

            <h3>4. User Responsibilities</h3>
            <p>As a user of our website, you are responsible for ensuring that your use of our services complies with all applicable laws...</p>

            <h3>5. Intellectual Property</h3>
            <p>All content on the website, including but not limited to text, images, logos, and software, is owned by Propertify...</p>

            <h3>6. User Accounts</h3>
            <p>If you create an account, you agree to provide accurate information and keep your account secure...</p>

            <h3>7. Prohibited Activities</h3>
            <p>Users may not engage in activities that could damage, disable, or impair our website or services...</p>

            <h3>8. Disclaimers</h3>
            <p>We provide the website and services "as is" without any warranties or guarantees...</p>

            <h3>9. Limitation of Liability</h3>
            <p>In no event shall Propertify be liable for any indirect, incidental, special, or consequential damages...</p>

            <h3>10. Governing Law</h3>
            <p>These Terms of Service are governed by and construed in accordance with the laws.</p>

            <h3>11. Termination</h3>
            <p>We may suspend or terminate your account and access to the website if you violate these Terms of Service</p>

            <h3>12. Contact Us</h3>
            <p>If you have any questions regarding these Terms of Service, please contact us at:</p>
            <address>
                <strong>Propertify</strong><br>
                Email: Propertify@gmail.com<br>
                Phone: 0316 6715015<br>
                Address: Nae Abadi Jhal Road, Sahiwal
            </address>
        </div>
    </div>
</section>
<!-- End Terms of Service Content Section -->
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