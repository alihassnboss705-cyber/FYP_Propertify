<div class="filter-widget sidebar-widget">
                        @php
                            $states = App\Models\State::latest()->get();
                            $ptypes = App\Models\PropertyType::latest()->get();
                        @endphp

                        <form action="{{ route('all.property.search') }}" method="post" class="search-form">
    @csrf 
    <div class="widget-title">
        <h5>Search Property</h5>
    </div>
    <div class="widget-content">
        <!-- City Search -->
        <div class="field-input">
            <input type="search" name="city" placeholder="Search by city" 
                   style="padding-left: 35px; border: 1px solid #ccc; border-radius: 4px; 
                          height: 35px; width: 100%; box-sizing: border-box; color: #999;">
        </div>
        <br>
        <!-- Location Search -->
        <div class="field-input">
            <input type="search" name="loc" placeholder="Search by location" 
                   style="padding-left: 35px; border: 1px solid #ccc; border-radius: 4px; 
                          height: 35px; width: 100%; box-sizing: border-box; color: #999;">
        </div>
        <br>
        <!-- Property Status -->
        <div class="select-box">
            <select name="property_status" class="wide">
                <option selected disabled>All Status</option>
                <option value="rent">Rent</option>
                <option value="buy">Buy</option>
            </select>
        </div>
        <!-- Property Type -->
        <div class="select-box">
            <select name="ptype_id" class="wide">
                <option selected disabled>Select Type</option>
                @foreach($ptypes as $type)
                    <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                @endforeach
            </select>
        </div>
        <!-- State -->
        <div class="select-box">
            <select name="state" class="wide" id="province">
                <option selected disabled>Select State</option>
                @foreach($states as $state)
                    <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                @endforeach
            </select>
        </div>
        <!-- Bedrooms -->
        <div class="select-box">
            <select name="bedrooms" class="wide">
                <option selected disabled>Max Rooms</option>
                <option value="1">1 Room</option>
                <option value="2">2 Rooms</option>
                <option value="3">3 Rooms</option>
                <option value="4">4 Rooms</option>
                <option value="5">5+ Rooms</option>
            </select>
        </div>
        <!-- Bathrooms -->
        <div class="select-box">
            <select name="bathrooms" class="wide">
                <option selected disabled>Max Bathrooms</option>
                <option value="1">1 Bathroom</option>
                <option value="2">2 Bathrooms</option>
                <option value="3">3 Bathrooms</option>
                <option value="4">4 Bathrooms</option>
                <option value="5">5+ Bathrooms</option>
            </select>
        </div>
        <!-- Minimum Price -->
        <div class="field-input">
            <input type="search" name="min_price" placeholder="Enter Min Price" 
                   style="padding-left: 35px; border: 1px solid #ccc; border-radius: 4px; 
                          height: 35px; width: 100%; box-sizing: border-box; color: #999;">
        </div>
        <br>

        <!-- Maximum Price -->
        <div class="field-input">
            <input type="search" name="max_price" placeholder="Enter Max Price" 
                   style="padding-left: 35px; border: 1px solid #ccc; border-radius: 4px; 
                          height: 35px; width: 100%; box-sizing: border-box; color: #999;">
        </div>
        <br>
        <!-- Filter Button -->
        <div class="filter-btn">
            <button type="submit" class="theme-btn btn-one">
                <i class="fas fa-filter"></i>&nbsp;Filter
            </button>
        </div>
    </div>
</form>


                    </div>
                    <!-- End Sidebar Form -->
