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