@php
    // Get all the states with their associated properties
    $states = App\Models\State::take(6)->get();
    $properties = [];

    foreach ($states as $state) {
        $properties[$state->id] = App\Models\Property::where('state', $state->id)->count();
    }
@endphp

<section class="place-section sec-pad">
    <div class="auto-container">
        <div class="sec-title centred">
            <h5>Top Places</h5>
            <h2>Most Popular Places</h2>
            <p>Pakistan is home to diverse provinces, each with its unique culture, landscapes, and historical significance. Explore the vibrant cities, breathtaking natural beauty, and rich heritage that make these provinces stand out.</p>
            </div>
        <div class="sortable-masonry">
            <div class="items-container row clearfix">
                @foreach($states as $index => $state)
                    <div class="col-lg-4 col-md-6 col-sm-12 masonry-item small-column all 
                        @if($index == 0) illustration brand marketing software 
                        @elseif($index == 1) brand illustration print software logo 
                        @elseif($index == 2) illustration brand marketing software 
                        @elseif($index == 3) brand illustration print software logo 
                        @elseif($index == 4) illustration marketing logo 
                        @elseif($index == 5) brand illustration print software logo 
                        @endif">
                        <div class="place-block-one">
                            <div class="inner-box">
                                <figure class="image-box">
                                    <img src="{{ asset($state->state_image) }}" alt="" style="width:770px; height:370px;">
                                </figure>
                                <div class="text">
                                    <h4><a href="{{ route('state.details', $state->id) }}">{{ $state->state_name }}</a></h4>
                                    <p>{{ $properties[$state->id] }} Properties</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
