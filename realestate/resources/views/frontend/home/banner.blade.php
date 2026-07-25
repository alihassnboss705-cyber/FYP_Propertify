@php
$states = App\Models\State::latest()->get();
$ptypes = App\Models\PropertyType::latest()->get();
 

   $setting = App\Models\SiteSetting::find(1);
   @endphp

 <section class="banner-section " style="background-image: url({{ asset($setting->banner) }});">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="content-box centred">
                    <h2 style="font-family: 'Times New Roman', Times, serif;">Create Lasting Wealth with Propertify</h2>
<p style="font-family: 'Times New Roman', Times, serif;">Unlock the potential of real estate investments and build a secure financial future.</p>


                    </div>
                    <div class="search-field">
                        <div class="tabs-box">
                            <div class="tab-btn-box">
                                <ul class="tab-btns tab-buttons centred clearfix">
                                    <li class="tab-btn active-btn" data-tab="#tab-1">BUY</li>
                                    <li class="tab-btn" data-tab="#tab-2">RENT</li>
                                </ul>
                            </div>
                            <div class="tabs-content info-group">
                                <div class="tab active-tab" id="tab-1">
                                    <div class="inner-box">
                                        <div class="top-search">
                                            
                                            <form action="{{ route('buy.property.search') }}" method="post" class="search-form">
                                            @csrf
    <div class="row clearfix">
        <div class="col-lg-4 col-md-12 col-sm-12 column">
            <div class="form-group">
                <label>Location</label>
                <div class="select-box">
                    <i class="far fa-compass"></i>
                    <select name="state" class="wide">
                        <option value="" disabled selected>Select any</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12 column">
            <div class="form-group">
                <label>Search Property</label>
                <div class="field-input">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Search by city">
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12 column">
            <div class="form-group">
                <label>Property Type</label>
                <div class="select-box">
                    <select name="ptype_id" class="wide">
                        <option value="" disabled selected>Select any</option>
                        @foreach($ptypes as $type)
                            <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="search-btn">
        <button type="submit"><i class="fas fa-search"></i>Search</button>
    </div>
</form>
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="tab" id="tab-2">
                                <div class="inner-box">
                                        <div class="top-search">
                                            
                                        <form action="{{ route('rent.property.search') }}" method="post" class="search-form">
    @csrf
    <div class="row clearfix">
        <div class="col-lg-4 col-md-12 col-sm-12 column">
            <div class="form-group">
                <label>Location</label>
                <div class="select-box">
                    <i class="far fa-compass"></i>
                    <select name="state" class="wide">
                        <option value="" disabled selected>Select any</option>
                        @foreach($states as $state)
                            <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12 column">
            <div class="form-group">
                <label>Search Property</label>
                <div class="field-input">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" placeholder="Search by city">
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-12 column">
            <div class="form-group">
                <label>Property Type</label>
                <div class="select-box">
                    <select name="ptype_id" class="wide">
                        <option value="" disabled selected>Select any</option>
                        @foreach($ptypes as $type)
                            <option value="{{ $type->id }}">{{ $type->type_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="search-btn">
        <button type="submit"><i class="fas fa-search"></i>Search</button>
    </div>
</form>

                                        </div>
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>