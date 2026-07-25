@extends('frontend.frontend_dashboard')
@section('main')
@section('title')
  {{ $breadcat->category_name }} | PropertyBailiffs   
@endsection

 <!--Page Title-->
       <section class="page-title-two centred" style="background-color: #6936d8">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url({{ asset('frontend/assets/images/shape/shape-9.png') }});"></div>
                <div class="pattern-2" style="background-image: url({{ asset('frontend/assets/images/shape/shape-10.png') }});"></div>
            </div>
            <div class="auto-container">
                <div class="content-box clearfix">
                    <h1> {{ $breadcat->category_name }}  </h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="/">Home</a></li>
                        <li>{{ $breadcat->category_name }} </li>
                    </ul>
                </div>
            </div>
        </section>
        <!--End Page Title-->


        <!-- sidebar-page-container -->
        <section class="sidebar-page-container blog-grid sec-pad-2">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="blog-grid-content">
                            <div class="row clearfix">


@foreach($blog as $item)
<div class="col-lg-6 col-md-6 col-sm-12 news-block">
<div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
    <div class="inner-box">
        <div class="image-box">
            <figure class="image"><a href="{{ url('blog/details/'.$item->post_slug) }}"><img src="{{ asset($item->post_image) }}" alt=""></a></figure>
            <span class="category">Featured</span>
        </div>
        <div class="lower-content">
            <h4><a href="{{ url('blog/details/'.$item->post_slug) }}">{{ $item->post_title }}</a></h4>
            <ul class="post-info clearfix">
                <li class="author-box">
                    <figure class="author-thumb"><img src="{{ (!empty($item->user->photo)) ? url('upload/admin_images/'.$item->user->photo) : url('upload/no_image.jpg') }}" alt=""></figure>
  <h5><a href=" ">{{ $item['user']['name'] }}</a></h5>
                </li>
                <li>{{ $item->created_at->format('M d Y') }}</li>
            </ul>
            <div class="text">
            <p>{{ \Illuminate\Support\Str::limit($item->short_descp, 75, '...') }}</p>
            </div>
            <div class="btn-box">
                <a href="{{ url('blog/details/'.$item->post_slug) }}" class="theme-btn btn-two">See Details</a>
            </div>
        </div>
    </div>
</div>
</div>
@endforeach



                            </div>
                            <div class="pagination-wrapper">
            {{ $blog->links('vendor.pagination.custom') }}
        </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="blog-sidebar">
                            
                            <div class="sidebar-widget category-widget">
                                <div class="widget-title">
                                    <h4>Category</h4>
                                </div>
     <div class="widget-content">
        <ul class="category-list clearfix">
           @foreach($bcategory as $cat)

           @php
        $post = App\Models\BlogPost::where('blogcat_id',$cat->id)->get();
           @endphp


  <li><a href="{{ url('blog/cat/list/'.$cat->id) }}">{{ $cat->category_name }}<span>({{ count($post) }})</span></a></li>
            @endforeach
        </ul>
    </div>
                            </div>
                            <div class="sidebar-widget post-widget">
                                <div class="widget-title">
                                    <h4>Recent Posts</h4>
                                </div>
       <div class="post-inner">

    	@foreach($blog as $post)
        <div class="post">
            <figure class="post-thumb"><a href="{{ url('blog/details/'.$post->post_slug) }}"><img src="{{ asset($post->post_image) }}" alt=""></a></figure>
            <h5><a href="{{ url('blog/details/'.$post->post_slug) }}">{{ $post->post_title }}</a></h5>
            <span class="post-date">{{ $post->created_at->format('M d Y') }}</span>
        </div>
      	@endforeach


    </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- sidebar-page-container -->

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