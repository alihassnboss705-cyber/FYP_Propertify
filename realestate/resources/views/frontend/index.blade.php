@extends('frontend.frontend_dashboard')
@section('main')

@section('title')
 PropertyBailiffs  Project  
@endsection



<!-- banner-section -->
@include('frontend.home.banner')
<!-- banner-section end -->


@php
$ptype = App\Models\PropertyType::latest()->limit(5)->get();
@endphp


<section class="category-section centred">
            <div class="auto-container">
            <div class="sec-title centred">
                    <h5>Categories</h5>
                    <h2>All Categories</h2>
                    </div>

                    <ul class="category-list clearfix">
                    @foreach($ptype as $item)
                    @php
	                $property = App\Models\Property::where('ptype_id',$item->id)->get();
                    @endphp

                        <li>
                            <div class="category-block-one">
                                <div class="inner-box">
                                    <div class="icon-box"><i class="{{ $item->type_icon }}"></i></div>
                                    <h5><a href="{{ route('property.type',$item->id) }}">{{ $item->type_name }}</a></h5>
                                    <span>{{ count($property) }}</span>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
        <!-- video-section -->
        @include('frontend.home.recently_viewed')
        <!-- video-section end -->
         <!-- video-section -->
         <section class="feature-section sec-pad">
    <div class="auto-container">
        <div class="sec-title centreds">
            <h5>Recommended For You</h5>
            <h2>Your Recommended Properties</h2>
            <p>Based on your preferences and interactions, here are some properties you might like.</p>
        </div>
        <div class="row feature-block">
            @foreach($recommendedProperties as $item)
                @if($item->status == 1) <!-- Check if the status is 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <br>
                        <div class="feature-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><img src="{{ asset($item->property_thambnail) }}" alt=""></figure>
                                    <div class="batch"><i class="icon-11"></i></div>
                                    <span class="category">Recommended</span>
                                </div>
                                <div class="lower-content">
                                    <div class="author-info clearfix">
                                        <div class="author pull-left">
                                            @if($item->agent_id == Null)
                                                <figure class="author-thumb"><img src="{{ url('upload/my.jpeg') }}" alt=""></figure>
                                                <h6>Admin</h6>
                                            @else
                                                <figure class="author-thumb"><img src="{{ (!empty($item->user->photo)) ? url('upload/agent_images/'.$item->user->photo) : url('upload/no_image.jpg') }}" alt=""></figure>
                                                <h6>{{ $item->user->name }}</h6>
                                            @endif
                                        </div>
                                        <div class="buy-btn pull-right"><a href="{{ url('property/details/'.$item->id.'/'.$item->property_slug) }}">For {{ $item->property_status }}</a></div>
                                    </div>
                                    <div class="title-text">
                                        <h4><a href="{{ url('property/details/'.$item->id.'/'.$item->property_slug) }}">{{ $item->property_name }}</a></h4>
                                    </div>
                                    <div class="price-box clearfix">
                                        <div class="price-info pull-left">
                                            <h6>Start From</h6>
                                            <h4>Rs.{{ $item->lowest_price }}</h4>
                                        </div>
                                        <ul class="other-option pull-right clearfix">
                                            <li><a aria-label="Compare" class="action-btn" id="{{ $item->id }}" onclick="addToCompare(this.id)"><i class="icon-12"></i></a></li>
                                            <li><a aria-label="Add To Wishlist" class="action-btn" id="{{ $item->id }}" onclick="addToWishList(this.id)"><i class="icon-13"></i></a></li>
                                        </ul>
                                    </div>
                                    <ul class="more-details clearfix">
                                        <li><i class="icon-14"></i>{{ $item->bedrooms }} Beds</li>
                                        <li><i class="icon-15"></i>{{ $item->bathrooms }} Baths</li>
                                        <li><i class="icon-16"></i>{{ $item->property_size }} Sq Ft</li>
                                    </ul>
                                    <div class="btn-box"><a href="{{ url('property/details/'.$item->id.'/'.$item->property_slug) }}" class="theme-btn btn-two">See Details</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="more-btn centred">
            <a href="{{ route('property') }}" class="theme-btn btn-one">View All Listings</a>
        </div>
    </div>
</section>

        <!-- video-section end -->


        <!-- feature-section -->
        @include('frontend.home.feature')
        <!-- feature-section end -->


        <!-- video-section -->
        @include('frontend.home.video')
        <!-- video-section end -->


        <!-- deals-section -->
        @include('frontend.home.deals')
        <!-- deals-section end -->


        <!-- testimonial-section end -->
        @include('frontend.home.testimonial')
        <!-- testimonial-section end -->


        <!-- chooseus-section -->
        @include('frontend.home.chooseus')
        <!-- chooseus-section end -->


        <!-- place-section -->
        @include('frontend.home.place')
        <!-- place-section end -->


        <!-- team-section  @include('frontend.home.team') -->
       
        <!-- team-section end -->


        <!-- cta-section -->
        @include('frontend.home.cta')
        <!-- cta-section end -->


        <!-- news-section -->
        @include('frontend.home.news')
        <!-- news-section end -->

         @endsection