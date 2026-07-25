@extends('frontend.frontend_dashboard')

@section('main')

@section('title')
  {{ $property->property_name }} | PropertyBailiffs  
@endsection


   <!--Page Title-->
        <section class="page-title-two centred" style="background-color: #6936d8">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url({{ asset('frontend/assets/images/shape/shape-9.png') }});"></div>
                <div class="pattern-2" style="background-image: url({{ asset('frontend/assets/images/shape/shape-10.png') }});"></div>
            </div>
            <div class="auto-container">
                <div class="content-box clearfix">
                    <h1>{{ $property->property_name }}</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="/">Home</a></li>
                        <li>{{ $property->property_name }}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!--End Page Title-->


        <!-- property-details -->
        <section class="property-details property-details-one">
            <div class="auto-container">
                <div class="top-details clearfix">
                    <div class="left-column pull-left clearfix">
                        <h3>{{ $property->property_name }}</h3>
                        <div class="author-info clearfix">
                            <div class="author-box pull-left">
                  @if($property->agent_id == Null)
  <figure class="author-thumb"><img src="{{ url('upload/my.jpeg') }}" alt=""></figure>
                      <h6>Admin</h6>
                  @else

                    <figure class="author-thumb"><img src="{{ (!empty($property->user->photo)) ? url('upload/agent_images/'.$property->user->photo) : url('upload/no_image.jpg') }}" alt=""></figure>
                                <h6>{{ $property->user->name }}</h6>

                  @endif         



                            </div>
                            
                        </div>
                    </div>
                    <div class="right-column pull-right clearfix">
                        <div class="price-inner clearfix">
                            <ul class="category clearfix pull-left">
     <li><a>{{ $property->type->type_name }}</a></li>
                                <li><a>For {{ $property->property_status }}</a></li>
                            </ul>
                            <div class="price-box pull-right">
                                <h3>Rs.{{ $property->lowest_price }}</h3>
                            </div>
                        </div>
                        <ul class="other-option pull-right clearfix">
                        <li><a aria-label="Compare" class="action-btn" id="{{ $property->id }}" onclick="addToCompare(this.id)"><i class="icon-12"></i></a></li>
                            <li><a aria-label="Add To Wishlist" class="action-btn" id="{{ $property->id }}" onclick="addToWishList(this.id)" ><i class="icon-13"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="property-details-content">
    <div class="carousel-inner">
        <div class="single-item-carousel owl-carousel owl-theme owl-dots-none">
        	@foreach($multiImage as $img)
            <figure class="image-box"><img src="{{ asset($img->photo_name) }}" alt=""></figure>
            @endforeach
        </div>
    </div>
                            <div class="discription-box content-widget">
                                <div class="title-box">
                                    <h4>Property Description</h4>
                                </div>
                                <div class="text">
                                <p>{!! $property->long_descp !!}</p>
                                </div>
                            </div>
                            <div class="details-box content-widget">
                                <div class="title-box">
                                    <h4>Property Details</h4>
                                </div>
                                <ul class="list clearfix">
        <li>Property ID: <span>{{ $property->property_code }}</span></li>
        <li>Rooms: <span>{{ $property->bedrooms }}</span></li>
        <li>Garage Size: <span>{{ $property->garage_size }} Sq Ft</span></li>  

        <li>Property Type: <span>{{ $property->type->type_name }}</span></li>
        <li>Bathrooms: <span>{{ $property->bathrooms }}</span></li>
        <li>Property Status: <span>For {{ $property->property_status }}</span></li>
        <li>Property Size: <span>{{ $property->property_size }} Sq Ft</span></li>
        <li>Garage: <span>{{ $property->garage }}</span></li>
    </ul>

                            </div>
                            <div class="amenities-box content-widget">
                                <div class="title-box">
                                    <h4>Amenities</h4>
                                </div>
                                <ul class="list clearfix">
                                @foreach($property_amen as $amen)
                                    <li>{{ $amen }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="location-box content-widget">
                                <div class="title-box">
                                    <h4>Location</h4>
                                </div>
                                <ul class="info clearfix">
    <li><span>Address:</span> {{ $property->address }}</li> 
    <li><span>State/county:</span> {{ $property->state }}</li>
    <li><span>Neighborhood:</span> {{ $property->neighborhood }}</li>
    <li><span>Zip/Postal Code:</span> {{ $property->postal_code }}</li>
    <li><span>City:</span> {{ $property->city }}</li>
</ul>
<div class="google-map-area">
    <iframe 
        class="map" 
        src="https://maps.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}&hl=es;z=14&amp;output=embed" 
        width="100%" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

                            </div>
                            <div class="nearby-box content-widget">
                                <div class="title-box">
                                    <h4>What’s Nearby?</h4>
                                </div>
                                <div class="inner-box">


    <div class="single-item">
        <div class="icon-box"><i class="fas fa-book-reader"></i></div>
        <div class="inner">
            <h5>Places:</h5>

            @foreach($facility as $item)
            <div class="box clearfix">
                <div class="text pull-left">
                    <h6>{{ $item->facility_name }} <span>({{ $item->distance }} km)</span></h6>
                </div>
            </div>
            @endforeach
        </div>
    </div>
                                </div>
                            </div>
                            @if($property->property_video)
<div class="statistics-box content-widget">
    <div class="title-box">
        <h4>Property Video</h4>
    </div>
    <iframe 
        width="700" 
        height="415" 
        src="{{ $property->property_video }}" 
        title="YouTube video player" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
        referrerpolicy="strict-origin-when-cross-origin" 
        allowfullscreen>
    </iframe>
</div>
@endif

                            

    <div class="schedule-box content-widget">
        <div class="title-box">
            <h4>Schedule A Tour</h4>
        </div>
        <div class="form-inner">
            <form action="{{ route('store.schedule') }}" method="post">
                @csrf 


                <div class="row clearfix">

  <input type="hidden" name="property_id" value="{{ $property->id }}">  

  @if($property->agent_id == Null)
  <input type="hidden" name="agent_id" value="">

  @else
<input type="hidden" name="agent_id" value="{{ $property->agent_id }}">
  @endif       

                    <div class="col-lg-6 col-md-12 col-sm-12 column">
                        <div class="form-group">
                            <i class="far fa-calendar-alt"></i>
                            <input type="text" name="tour_date" placeholder="Tour Date" id="datepicker">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 column">
                        <div class="form-group">
                            <i class="far fa-clock"></i>
                            <input type="text" name="tour_time" placeholder="Any Time">
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 column">
                        <div class="form-group">
                            <textarea name="message" placeholder="Your message"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 column">
                        <div class="form-group message-btn">
                            <button type="submit" class="theme-btn btn-one">Submit Now</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                    <div class="property-sidebar default-sidebar">
        <div class="author-widget sidebar-widget">
            <div class="author-box">

             @if($property->agent_id == Null)

              <figure class="author-thumb"><img src="{{ url('upload/my.jpeg') }}" alt=""></figure>
                <div class="inner">
                    <h4>Admin </h4>
                    <ul class="info clearfix">
                        <li><i class="fas fa-map-marker-alt"></i>Nae Abadi Jhal Road, Sahiwal</li>
                        <li><i class="fas fa-phone"></i><a href="tel:03166715015">03166715015</a></li>
                    </ul>
                    <div class="btn-box"><a href="{{ url('/agent/details/'.'1') }}">View Listing</a></div>
  <br>
  @auth                  
  <div id="app">
  
  </div>
  @else
  <div class="btn-box"><a href="{{ url('/login') }}" class="text-danger">For Chat Login First</a></div>
  @endauth
  </div>

             @else

              <figure class="author-thumb"><img src="{{ (!empty($property->user->photo)) ? url('upload/agent_images/'.$property->user->photo) : url('upload/no_image.jpg') }}" alt=""></figure>
                <div class="inner">
                    <h4>{{ $property->user->name }}</h4>
                    <ul class="info clearfix">
                    <li>
            <i class="fas fa-map-marker-alt"></i>
            {{ !empty($property->user->address) ? $property->user->address : 'Not available' }}
        </li>
        <li>
            <i class="fas fa-phone"></i>
            <a href="tel:{{ !empty($property->user->phone) ? $property->user->phone : '#' }}">
                {{ !empty($property->user->phone) ? $property->user->phone : 'Not available' }}
            </a>
        </li>
                    </ul>
                    <div class="btn-box"><a href="{{ url('/agent/details/'.$property->agent_id) }}">View Listing</a></div>
                    <br>
  @auth                  
  <div id="app">
  <send-message :recevierid="{{ $property->agent_id }}" receivername="{{ $property->user->name }}" ></send-message>
  </div>
  @else
  <div class="btn-box"><a href="{{ url('/login') }}" class="text-danger">For Chat Login First</a></div>
  @endauth
  </div>
                </div>

             @endif 

                                </div>
                                <div class="form-inner">
@auth

@php
    $id = Auth::user()->id;
    $userData = App\Models\User::find($id);
@endphp

 <form action="{{ route('property.message') }}" method="post" class="default-form">
    @csrf 

    <input type="hidden" name="property_id" value="{{ $property->id }}">

    @if($property->agent_id == Null)
    <input type="hidden" name="agent_id" value="">

    @else
    <input type="hidden" name="agent_id" value="{{ $property->agent_id }}">
    @endif

            <div class="form-group">
                <input type="text" name="msg_name" placeholder="Your name" value="{{ $userData->name }}">
            </div>
            <div class="form-group">
                <input type="email" name="msg_email" placeholder="Your Email" value="{{ $userData->email }}">
            </div>
            <div class="form-group">
                <input type="text" name="msg_phone" placeholder="Phone" value="{{ $userData->phone }}">
            </div>
            <div class="form-group">
                <textarea name="message" placeholder="Message"></textarea>
            </div>
            <div class="form-group message-btn">
                <button type="submit" class="theme-btn btn-one">Send Message</button>
            </div>
        </form>

@else

<form action="{{ route('property.message') }}" method="post" class="default-form">
    @csrf 

    <input type="hidden" name="property_id" value="{{ $property->id }}">

    @if($property->agent_id == Null)
    <input type="hidden" name="agent_id" value="">

    @else
    <input type="hidden" name="agent_id" value="{{ $property->agent_id }}">
    @endif

            <div class="form-group">
                <input type="text" name="msg_name" placeholder="Your name" required="">
            </div>
            <div class="form-group">
                <input type="email" name="msg_email" placeholder="Your Email" required="">
            </div>
            <div class="form-group">
                <input type="text" name="msg_phone" placeholder="Phone" required="">
            </div>
            <div class="form-group">
                <textarea name="message" placeholder="Message"></textarea>
            </div>
            <div class="form-group message-btn">
                <button type="submit" class="theme-btn btn-one">Send Message</button>
            </div>
        </form>

@endauth



    </div>



</div>


                        </div>
                    </div>
                </div>
                <br><br>
                
                @if($relatedProperty->isNotEmpty())
<div class="auto-container">
    <div class="sec-title centred">
        <h5>Similar Properties</h5>
        <h2>Similar Property</h2>
    </div>
    <div class="row clearfix">
        @foreach($relatedProperty as $item)
        <div class="col-lg-4 col-md-6 col-sm-12 feature-block">
            <div class="feature-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><img src="{{ asset($item->property_thambnail) }}" alt=""></figure>
                        <div class="batch"><i class="icon-11"></i></div>
                        <span class="category">{{ $item->type->type_name }}</span>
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
                            <div class="buy-btn pull-right"><a>For {{ $item->property_status }}</a></div>
                        </div>
                        <div class="title-text"><h4><a href="{{ url('property/details/'.$item->id.'/'.$item->property_slug) }}">{{ $item->property_name }}</a></h4></div>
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
        @endforeach
    </div>
</div>
@endif

            </div>
        </section>
        <!-- property-details end -->


        <!-- subscribe-section -->
        <section class="subscribe-section bg-color-3">
            <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-2.png') }});"></div>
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