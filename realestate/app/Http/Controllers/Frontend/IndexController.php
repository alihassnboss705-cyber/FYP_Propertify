<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\MultiImage;
use App\Models\Facility;
use App\Models\Amenities;
use App\Models\PropertyType; 
use App\Models\User; 
use App\Models\PackagePlan;
use Illuminate\Support\Facades\Auth;
use App\Models\PropertyMessage;  
use Carbon\Carbon;
use App\Models\State;
use App\Models\Schedule; 
use App\Models\subscribers; 
use App\Models\Contact; 
use App\Models\About; 
use App\Models\PropertyView; 
use App\Models\Propertysearches;

class IndexController extends Controller
{
    public function PropertyDetails($id, $slug)
{
    // **1. Fetch Property Details**
    $property = Property::findOrFail($id);

    // **2. Store Property Views**
    $this->storePropertyView($property);

    // **3. Manage Recently Viewed Properties**
    $this->manageRecentlyViewed($id);

    // **4. Retrieve Additional Property Data**
    $property_amen = $this->getPropertyAmenities($property);
    $multiImage = MultiImage::where('property_id', $id)->get();
    $facility = Facility::where('property_id', $id)->get();

    // Related properties based on the same property type
    $relatedProperty = Property::where('ptype_id', $property->ptype_id)
        ->where('id', '!=', $id)
        ->orderBy('id', 'DESC')
        ->limit(3)
        ->get();

    // **5. Fetch Property View Count**
    $viewCount = PropertyView::where('property_id', $id)->count();

    // **6. Return View with Data**
    return view('frontend.property.property_details', compact(
        'property',
        'multiImage',
        'property_amen',
        'facility',
        'relatedProperty',
        'viewCount'
    ));
}

private function storePropertyView($property)
{
    // Check if the view already exists for the user/IP
    $existingView = PropertyView::where('property_id', $property->id)
        ->where(function ($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('ip_address', request()->ip());
            }
        })->exists();

        PropertyView::create([
            'user_id' => Auth::id() ?? null, // Null for guest usersi
            'property_id' => $property->id,
            'ip_address' => request()->ip(),
            'city' => $property->city,
            'property_status' => $property->property_status,
            'address' => $property->address,
            'ptype_id' => $property->ptype_id,
            'lowest_price' => $property->lowest_price,
            'max_price' => $property->max_price,
            'state' => $property->state,
            'bedrooms' => $property->bedrooms,
            'bathrooms' => $property->bathrooms,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
}

private function manageRecentlyViewed($propertyId)
{
    $recentlyViewed = session()->get('recently_viewed_properties', []);

    if (!in_array($propertyId, $recentlyViewed)) {
        $recentlyViewed[] = $propertyId;
        session()->put('recently_viewed_properties', array_slice($recentlyViewed, -5)); // Keep only the last 5 properties
    }
}

private function getPropertyAmenities($property)
{
    return explode(',', $property->amenities_id ?? '');
}


public function RecentlyViewedProperties($propertyId)
{
    // **1. Get the list of recently viewed property IDs from the session**
    $recentlyViewedIds = session()->get('recently_viewed_properties', []);

    if (!in_array($propertyId, $recentlyViewedIds)) {
        array_unshift($recentlyViewedIds, $propertyId);

        if (count($recentlyViewedIds) > 3) {
            array_pop($recentlyViewedIds); // Remove the last property to keep the list size consistent
        }

        session()->put('recently_viewed_properties', $recentlyViewedIds);
    }
    $recentlyViewedProperties = Property::whereIn('id', $recentlyViewedIds)
        ->orderByRaw("FIELD(id, " . implode(',', $recentlyViewedIds) . ")")
        ->get();
    $latestProperties = Property::orderBy('created_at', 'DESC')
        ->latest(3) // Adjust the number of latest properties as needed
        ->get();

    return view('frontend.home.recently_viewed', compact(
        'recentlyViewedProperties',
        'latestProperties'
    ));
}


public function showRecommendedProperties()
{
    // Get the authenticated user's ID, or null if not logged in
    $userId = auth()->id();

    // **Content-Based Filtering: User Preferences**
    $recentSearches = $userId 
        ? Propertysearches::where('user_id', $userId)->latest()->take(7)->get() // Latest 7 searches
        : collect(); // Return an empty collection if user ID is null

    $contentCriteria = [];
    foreach ($recentSearches as $search) {
        $weight = 1 + (7 - $search->key()) / 7; // Assign weight based on recency
        $contentCriteria[] = [
            'city' => $search->city,
            'state' => $search->state,
            'property_status' => $search->property_status,
            'lowest_price' => $search->lowest_price,
            'max_price' => $search->max_price,
            'bedrooms' => $search->bedrooms,
            'bathrooms' => $search->bathrooms,
            'weight' => $weight,
        ];
    }

    $contentRecommendations = Property::query()
        ->where('status', 1); // Only properties with status 1

    foreach ($contentCriteria as $filter) {
        $contentRecommendations->orWhere(function ($query) use ($filter) {
            $query->when(!empty($filter['city']), fn($q) => $q->where('city', $filter['city']))
                  ->when(!empty($filter['state']), fn($q) => $q->where('state', $filter['state']))
                  ->when(!empty($filter['property_status']), fn($q) => $q->where('status', $filter['property_status'])) // Ensure status is 1
                  ->when(!empty($filter['lowest_price']), fn($q) => $q->where('price', '>=', $filter['lowest_price']))
                  ->when(!empty($filter['max_price']), fn($q) => $q->where('price', '<=', $filter['max_price']))
                  ->when(!empty($filter['bedrooms']), fn($q) => $q->where('bedrooms', $filter['bedrooms']))
                  ->when(!empty($filter['bathrooms']), fn($q) => $q->where('bathrooms', $filter['bathrooms']))
                  ->orderByRaw('weight * ? DESC', [$filter['weight']]); // Apply weight
        });
    }

    // Ensure we get at least 4 content-related properties
    $contentRecommendations = $contentRecommendations->latest()->take(30)->get();

    // If less than 4 content-related properties, get more recommendations to meet the minimum
    if ($contentRecommendations->count() < 4) {
        $additionalProperties = Property::query()
            ->whereNotIn('id', $contentRecommendations->pluck('id'))
            ->where('status', 1) // Only properties with status 1
            ->latest()
            ->take(4 - $contentRecommendations->count())
            ->get();
        $contentRecommendations = $contentRecommendations->merge($additionalProperties);
    }

    // **Collaborative Filtering: Similar Users' Preferences**
    $collaborativeRecommendations = collect(); // Default to an empty collection

    if ($userId) {
        $similarUsers = PropertyView::whereIn('property_id', function ($query) use ($userId) {
            $query->select('property_id')
                  ->from('property_views')
                  ->where('user_id', $userId);
        })->where('user_id', '!=', $userId)
          ->pluck('user_id')
          ->unique();

        if ($similarUsers->isNotEmpty()) {
            $collaborativeRecommendations = Property::query()
                ->whereIn('id', function ($query) use ($similarUsers) {
                    $query->select('property_id')
                          ->from('property_views')
                          ->whereIn('user_id', $similarUsers);
                })
                ->where('status', 1) // Only properties with status 1
                ->latest()
                ->take(30)
                ->get();
        }
    }

    // **Combine Content-Based and Collaborative Filtering Results**
    $recommendedProperties = $contentRecommendations->merge($collaborativeRecommendations)->unique('id');

    // **Handle Case with No Recommendations**
    if ($recommendedProperties->isEmpty()) {
        session()->flash('message', 'No recommended properties available at the moment.');
    }

    // Return the view with the recommended properties
    return view('frontend.home.recommended_viewed', compact('recommendedProperties'));
}


    public function PropertyMessage(Request $request){

        $pid = $request->property_id;
        $aid = $request->agent_id;

        if (Auth::check()) {

        PropertyMessage::insert([

            'user_id' => Auth::user()->id,
            'agent_id' => $aid,
            'property_id' => $pid,
            'msg_name' => $request->msg_name,
            'msg_email' => $request->msg_email,
            'msg_phone' => $request->msg_phone,
            'message' => $request->message,
            'created_at' => Carbon::now(), 

        ]);

        $notification = array(
            'message' => 'Send Message Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);



        }else{

            $notification = array(
            'message' => 'Plz Login Your Account First',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);
        }

    }// End Method 

    // IndexController.php
public function AgentAll() {
    $agents = User::where('status', 'active')
                              ->where('role', 'agent')->orderBy('id', 'DESC')->paginate(3);
    $buy = Property::where('status', '1')->where('property_status', 'buy')->count();
    $rent = Property::where('status', '1')->where('property_status', 'rent')->count();
    

    return view('frontend.agent.agent_all', compact( 'agents','buy', 'rent'));
}

    

public function AgentDetails($id) {
    // Retrieve the agent by ID
    $agent = User::findOrFail($id);

    // Check if the agent_id is '1'
    if ($agent->id == '1') {
        // Fetch properties where agent_id is null or not set, if that's your intention
        $property = Property::whereNull('agent_id')->paginate(3);
    } else {
        // Fetch properties for the specific agent
        $property = Property::where('agent_id', $id)->paginate(3);
    }

    // Fetch featured properties with a limit of 3
    $featured = Property::where('featured', '1')->limit(3)->get();

    // Fetch properties based on status
    $rentproperty = Property::where('property_status', 'rent')->get();
    $buyproperty = Property::where('property_status', 'buy')->get();

    // Return the view with the data
    return view('frontend.agent.agent_details', compact('agent', 'property', 'featured', 'rentproperty', 'buyproperty'));
}



    
    public function AgentDetailsMessage(Request $request){

        $aid = $request->agent_id;

        if (Auth::check()) {

        PropertyMessage::insert([

            'user_id' => Auth::user()->id,
            'agent_id' => $aid, 
            'msg_name' => $request->msg_name,
            'msg_email' => $request->msg_email,
            'msg_phone' => $request->msg_phone,
            'message' => $request->message,
            'created_at' => Carbon::now(), 

        ]);

        $notification = array(
            'message' => 'Send Message Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);



        }else{

            $notification = array(
            'message' => 'Plz Login Your Account First',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);
        }

    }// End Method 


    public function Property(){

        $buy = Property::where('status','1')->where('property_status','buy')->count();
        $rent = Property::where('status','1')->where('property_status','rent')->count();
        $property = Property::where('status','1')->paginate(3);

        return view('frontend.property.all_property',compact('property','rent','buy'));

    }// End Method 
    public function RentProperty(){

        $buy = Property::where('status','1')->where('property_status','buy')->count();
        $rent = Property::where('status','1')->where('property_status','rent')->count();
        $property = Property::where('status','1')->where('property_status','rent')->paginate(3);

        return view('frontend.property.rent_property',compact('property','rent','buy'));

    }// End Method 

    
    public function BuyProperty(){
        $buy = Property::where('status','1')->where('property_status','buy')->count();
        $rent = Property::where('status','1')->where('property_status','rent')->count();

        $property = Property::where('status','1')->where('property_status','buy')->paginate(3);

        return view('frontend.property.buy_property',compact('property','rent','buy'));

    }// End Method 

    
    public function PropertyType($id){
        $buy = Property::where('status','1')->where('property_status','buy')->count();
        $rent = Property::where('status','1')->where('property_status','rent')->count();

        $property = Property::where('status','1')->where('ptype_id',$id)->paginate(3);

        $pbread = PropertyType::where('id',$id)->first();

        return view('frontend.property.property_type',compact('property','pbread','rent','buy'));

    }// End Method 

    
    public function StateDetails($id){
        $buy = Property::where('status','1')->where('property_status','buy')->count();
        $rent = Property::where('status','1')->where('property_status','rent')->count();

        $property = Property::where('status','1')->where('state',$id)->paginate(3);
 
        $bstate = State::where('id',$id)->first();
         return view('frontend.property.state_property',compact('property','bstate','rent','buy'));
     }// End Method 
 

     
     
     public function BuyPropertySeach(Request $request)
{
    // Convert empty strings to null before validation
    $request->merge([
        'state'    => $request->state    ?: null,
        'ptype_id' => $request->ptype_id ?: null,
        'search'   => $request->search   ?: null,
    ]);

    // Validate input
    $validated = $request->validate([
        'search' => 'nullable|string|max:255',
        'state' => 'nullable|exists:states,id',
        'ptype_id' => 'nullable|exists:property_types,id',
    ]);

    // Destructure validated inputs
    $city = $validated['search'] ?? null;
    $state = $validated['state'] ?? null;
    $ptype = $validated['ptype_id'] ?? null;

    // Build query
    $query = Property::where('property_status', 'buy')
                     ->where('status', '1'); // Only active properties

    if ($city) $query->where('city', 'LIKE', "%$city%");
    if ($state) $query->where('state', $state);
    if ($ptype) $query->where('ptype_id', $ptype);

    // Fetch paginated results
    $property = $query->paginate(3);

    // Log the search in the database
    Propertysearches::create([
        'user_id' => Auth::id(),
        'city' => $city,
        'property_status' => 'buy',
        'state' => $state,
        'ptype_id' => $ptype,
        'ip_address' => $request->ip(),
    ]);

    // Count properties for UI display
    $buy = Property::where('status', '1')->where('property_status', 'buy')->count();
    $rent = Property::where('status', '1')->where('property_status', 'rent')->count();

    return view('frontend.property.property_search', compact('property', 'buy', 'rent'));
}

public function RentPropertySeach(Request $request)
{
    // Convert empty strings to null before validation
    $request->merge([
        'state'    => $request->state    ?: null,
        'ptype_id' => $request->ptype_id ?: null,
        'search'   => $request->search   ?: null,
    ]);

    // Same structure as BuyPropertySearch, only change the property_status filter
    $validated = $request->validate([
        'search' => 'nullable|string|max:255',
        'state' => 'nullable|exists:states,id',
        'ptype_id' => 'nullable|exists:property_types,id',
    ]);

    $city = $validated['search'] ?? null;
    $state = $validated['state'] ?? null;
    $ptype = $validated['ptype_id'] ?? null;

    $query = Property::where('property_status', 'rent')
                     ->where('status', '1');

    if ($city) $query->where('city', 'LIKE', "%$city%");
    if ($state) $query->where('state', $state);
    if ($ptype) $query->where('ptype_id', $ptype);

    $property = $query->paginate(3);

    Propertysearches::create([
        'user_id' => Auth::id(),
        'city' => $city,
        'property_status' => 'rent',
        'state' => $state,
        'ptype_id' => $ptype,
        'ip_address' => $request->ip(),
    ]);

    $buy = Property::where('status', '1')->where('property_status', 'buy')->count();
    $rent = Property::where('status', '1')->where('property_status', 'rent')->count();

    return view('frontend.property.property_search', compact('property', 'buy', 'rent'));
}

public function AllPropertySeach(Request $request)
{
    // Convert empty strings to null before validation
    $request->merge([
        'state'           => $request->state           ?: null,
        'ptype_id'        => $request->ptype_id        ?: null,
        'property_status' => $request->property_status ?: null,
        'city'            => $request->city            ?: null,
        'loc'             => $request->loc             ?: null,
        'min_price'       => $request->min_price       ?: null,
        'max_price'       => $request->max_price       ?: null,
        'bedrooms'        => $request->bedrooms        ?: null,
        'bathrooms'       => $request->bathrooms       ?: null,
    ]);

    // Count properties for buy and rent
    $buy = Property::where('status', '1')->where('property_status', 'buy')->count();
    $rent = Property::where('status', '1')->where('property_status', 'rent')->count();

    // Validate and sanitize input
    $filters = $request->validate([
        'property_status' => 'nullable|in:buy,rent',
        'ptype_id' => 'nullable|exists:property_types,id',
        'state' => 'nullable|exists:states,id',
        'bedrooms' => 'nullable|integer|min:1|max:5',
        'bathrooms' => 'nullable|integer|min:1|max:5',
        'min_price' => 'nullable|numeric|min:0',
        'max_price' => 'nullable|numeric|min:0',
        'city' => 'nullable|string|max:255',
        'loc' => 'nullable|string|max:255',
        'amenities' => 'nullable|array',
        'amenities.*' => 'exists:amenities,id',
    ]);

    // Store search details
    Propertysearches::create([
        'user_id' => Auth::id() ?? null, // Null for guest users
        'property_status' => $filters['property_status'] ?? null,
        'ptype_id' => $filters['ptype_id'] ?? null,
        'state' => $filters['state'] ?? null,
        'bedrooms' => $filters['bedrooms'] ?? null,
        'bathrooms' => $filters['bathrooms'] ?? null,
        'lowest_price' => $filters['min_price'] ?? null,
        'max_price' => $filters['max_price'] ?? null,
        'city' => $filters['city'] ?? null,
        'address' => $filters['loc'] ?? null,
        'ip_address' => $request->ip(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Initialize the base query
    $query = Property::where('status', '1');

    // Apply filters dynamically
    $this->applyFilters($query, $filters);

    // Paginate results
    $property = $query->paginate(3);

    // Return results to the view
    return view('frontend.property.property_search', compact('property', 'rent', 'buy'));
}

private function applyFilters($query, $filters)
{
    // Map of filterable fields to query conditions
    $filterConditions = [
        'property_status' => fn($q, $value) => $q->where('property_status', $value),
        'ptype_id' => fn($q, $value) => $q->where('ptype_id', $value),
        'state' => fn($q, $value) => $q->where('state', $value),
        'bedrooms' => fn($q, $value) => $q->where('bedrooms', $value == 5 ? '>=' : '=', $value),
        'bathrooms' => fn($q, $value) => $q->where('bathrooms', $value == 5 ? '>=' : '=', $value),
        'min_price' => fn($q, $value) => $q->where('lowest_price', '>=', $value),
        'max_price' => fn($q, $value) => $q->where('max_price', '<=', $value),
        'city' => fn($q, $value) => $q->where('city', 'LIKE', "%$value%"),
        'loc' => fn($q, $value) => $q->where('address', 'LIKE', "%$value%"),
    ];

    // Apply filter conditions
    foreach ($filters as $field => $value) {
        if (!empty($value) && isset($filterConditions[$field])) {
            $filterConditions[$field]($query, $value);
        }
    }

    // Amenities filter (special handling for many-to-many relationship)
    if (!empty($filters['amenities'])) {
        $query->whereHas('amenities', function ($q) use ($filters) {
            $q->whereIn('id', $filters['amenities']);
        });
    }

    // Order results (customizable based on requirements)
    $query->orderBy('created_at', 'desc');
}


    public function StoreSchedule(Request $request){

        $aid = $request->agent_id;
        $pid = $request->property_id;

        if (Auth::check()) {

            Schedule::insert([

                'user_id' => Auth::user()->id,
                'property_id' => $pid,
                'agent_id' => $aid,
                'tour_date' => $request->tour_date,
                'tour_time' => $request->tour_time,
                'message' => $request->message,
                'created_at' => Carbon::now(), 
            ]);

             $notification = array(
            'message' => 'Send Request Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);


        }else{

           $notification = array(
            'message' => 'Plz Login Your Account First',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);

        }

    }// End Method
    
    public function StoreSub(Request $request)
{
    // Validate the email input
    $request->validate([
        'subemail' => 'required|email|unique:subscribers,email',
    ]);

    $subcount= subscribers::count();
    // Create a new subscriber
    subscribers::create([
        'email' => $request->subemail,
        'count'=> $subcount+1
    ]);

    $notification = array(
        'message' => 'You subscribed successfully!',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);
}


public function Contact()
{
    

    return view('frontend.contact.contact');
}

public function ContactStore(Request $request)
{
    // Validate the contact form inputs
    $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:20',
        'subject' => 'required|string|max:255',
        'message' => 'nullable|string',
    ]);

    // Create a new contact record
    Contact::insert([
        'username' => $request->input('username'),
        'email' => $request->input('email'),
        'phone' => $request->input('phone'),
        'subject' => $request->input('subject'),
        'message' => $request->input('message'),
    ]);

    // Notification array
    $notification = array(
        'message' => 'Your message has been sent successfully!',
        'alert-type' => 'success'
    );

    // Redirect back with notification
    return redirect()->back()->with($notification);
}


public function About()
{
    // Get the about information
    $about = About::findOrFail(1);

    // Count the number of properties for rent
    $propertiesForRent = Property::where('property_status', 'rent')->count();

    // Count the number of properties for sale
    $propertiesForSale = Property::where('property_status', 'buy')->count();

    // Count the number of subscribers
    $subscriberCount = User::where('role', 'user')->count();;

    // Count the number of agents (users with the role 'agent')
    $agentCount = User::where('role', 'agent')->count();

    // Pass the counts and other data to the view
    return view('frontend.about.about', compact('about', 'propertiesForRent', 'propertiesForSale', 'subscriberCount', 'agentCount'));
}

public function Terms()
{
    
    return view('frontend.about.terms');
}

public function Policy()
{
    
    return view('frontend.about.policy');
}
}
