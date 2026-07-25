@php
$setting = App\Models\SiteSetting::find(1);
$blog = App\Models\BlogPost::latest()->limit(2)->get();
@endphp

<footer class="main-footer">
    <div class="footer-top bg-color-2">
        <div class="auto-container">
            <div class="row clearfix">
                <!-- About Widget -->
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget about-widget">
                        <div class="widget-title">
                            <h3>About</h3>
                        </div>
                        <div class="text">
                        <p>Propertify is a cutting-edge real estate platform designed to connect buyers, sellers, and renters with the best property opportunities.</p>
<p>Our platform is built with user-friendly features to help you navigate the real estate market with confidence. </p>

                        </div>
                    </div>
                </div>
                
                <!-- Services Widget -->
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget links-widget ml-70">
                        <div class="widget-title">
                            <h3>Services</h3>
                        </div>
                        <div class="widget-content">
                            <ul class="links-list">
                                <li><a href="/">Home</a></li>
                                <li><a href="{{ route('agent.login') }}">Add Listing</a></li>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('property') }}">Our Properties</a></li>
                                <li><a href="{{ route('blog.list') }}">Our Blog</a></li>
                                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Top News Widget -->
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget post-widget">
                        <div class="widget-title">
                            <h3>Top News</h3>
                        </div>
                        <div class="post-inner">
                            @foreach($blog as $item)
                            <div class="post">
                                <figure class="post-thumb">
                                    <a href="{{ url('blog/details/'.$item->post_slug) }}">
                                        <img src="{{ asset($item->post_image) }}" alt="{{ $item->post_title }}">
                                    </a>
                                </figure>
                                <h5><a href="{{ url('blog/details/'.$item->post_slug) }}">{{ $item->post_title }}</a></h5>
                                <p>{{ $item->created_at->format('M d, Y') }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Contacts Widget -->
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget contact-widget">
                        <div class="widget-title">
                            <h3>Contacts</h3>
                        </div>
                        <div class="widget-content">
                            <ul class="info-list clearfix">
                                <li><i class="fas fa-map-marker-alt"></i> {{ $setting->company_address }}</li>
                                <li><i class="fas fa-microphone"></i> <a href="tel:+{{ $setting->support_phone }}">+{{ $setting->support_phone }}</a></li>
                                <li><i class="fas fa-envelope"></i> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="auto-container">
            <div class="inner-box clearfix">
                <figure class="footer-logo">
                    <a href="{{ url('/') }}"><img src="{{ asset('frontend/assets/images/footer-logo.png') }}" alt="Footer Logo"></a>
                </figure>
                <div class="copyright pull-left">
                    <p>&copy; {{ $setting->copyright }}</p>
                </div>
                <ul class="footer-nav pull-right clearfix">
                    <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                    <li><a href="{{ route('policy') }}">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
