<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 
use App\Models\Property;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Compare;
use App\Models\PropertyView; 
use App\Models\Propertysearches;

class UserController extends Controller
{
    public function Index()
{
    $userId = auth()->id();

    // **Content-Based Filtering: Latest User Searches**
    $recentSearches = $userId 
        ? Propertysearches::where('user_id', $userId)->latest()->take(7)->get() // Latest 7 searches
        : collect(); // Return an empty collection if user ID is null

    $contentCriteria = [];
    foreach ($recentSearches as $index => $search) {
        // Adjust weight based on recency (more recent searches get a higher weight)
        $weight = 1 + (7 - $index) / 7; // Ensure higher weight for more recent searches
        $contentCriteria[] = [
            'city' => $search->city,
            'state' => $search->state,
            'property_status' => $search->property_status,
            'lowest_price' => $search->lowest_price,
            'max_price' => $search->max_price,
            'bedrooms' => $search->bedrooms,
            'bathrooms' => $search->bathrooms,
            'weight' => $weight, // Recent searches get higher weight
        ];
    }

    // Base query for content-based recommendations
    $contentRecommendations = Property::query()
        ->where('status', 1); // Only properties with status 1

    // Apply filtering based on recent searches
    foreach ($contentCriteria as $filter) {
        $contentRecommendations->orWhere(function ($query) use ($filter) {
            $query->when(!empty($filter['city']), fn($q) => $q->where('city', $filter['city']))
                  ->when(!empty($filter['state']), fn($q) => $q->where('state', $filter['state']))
                  ->when(!empty($filter['property_status']), fn($q) => $q->where('status', $filter['property_status'])) // Ensure status is 1
                  ->when(!empty($filter['lowest_price']), fn($q) => $q->where('price', '>=', $filter['lowest_price']))
                  ->when(!empty($filter['max_price']), fn($q) => $q->where('price', '<=', $filter['max_price']))
                  ->when(!empty($filter['bedrooms']), fn($q) => $q->where('bedrooms', $filter['bedrooms']))
                  ->when(!empty($filter['bathrooms']), fn($q) => $q->where('bathrooms', $filter['bathrooms']))
                  ->orderByRaw('weight * ? DESC', [$filter['weight']]); // Apply weight dynamically based on recency
        });
    }

    // Fetch content-based recommendations
    $contentRecommendations = $contentRecommendations->latest()->take(30)->get();

    // If there are fewer than 4 content-based recommendations, add additional ones to meet the minimum
    if ($contentRecommendations->count() < 4) {
        $additionalProperties = Property::query()
            ->whereNotIn('id', $contentRecommendations->pluck('id'))
            ->where('status', 1) // Only properties with status 1
            ->latest()
            ->take(4 - $contentRecommendations->count())
            ->get();
        $contentRecommendations = $contentRecommendations->merge($additionalProperties);
    }

    // **Collaborative Filtering: Latest Property Views**
    $collaborativeRecommendations = collect(); // Default to an empty collection

    if ($userId) {
        $recentViews = PropertyView::where('user_id', $userId)
            ->latest()
            ->take(7) // Limit to the latest 7 property views
            ->pluck('property_id')
            ->unique();

        if ($recentViews->isNotEmpty()) {
            // Find similar users who viewed the same properties
            $similarUsers = PropertyView::whereIn('property_id', $recentViews)
                ->where('user_id', '!=', $userId)
                ->pluck('user_id')
                ->unique();

            if ($similarUsers->isNotEmpty()) {
                // Fetch properties viewed by similar users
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
    }

    // **Combine Content-Based and Collaborative Filtering Results**
    $recommendedProperties = $contentRecommendations->merge($collaborativeRecommendations)->where('status', 1)->unique('id');

    // **Limit the recommendations to 6 properties**
    $recommendedProperties = $recommendedProperties->take(6);

    // **Handle Case with No Recommendations**
    if ($recommendedProperties->isEmpty()) {
        session()->flash('message', 'No recommended properties available at the moment.');
    }

    // **Return the view with recommendations**
    return view('frontend.index', compact('recommendedProperties'));
}

    

    public function UserDashboard()
    {
        // Get the wishlist count for the authenticated user
        $wishQty = Wishlist::where('user_id', Auth::id())->count();
        $compare = Compare::where('user_id', Auth::id())->count();
        
        // Check the role of the authenticated user
        $role = Auth::user()->role; // Assuming `role` is a column in your `users` table

        if ($role === 'user') {
            return view('dashboard', compact('wishQty','compare'));
        } elseif ($role === 'agent') {
            return redirect()->route('agent.dashboard');
        } elseif ($role === 'admin') {
            // Redirect admin to the admin dashboard route
            return redirect()->route('admin.dashboard');
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
    

    public function UserLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Create a notification array
        $notification = array(
            'message' => 'User Logout Successfully',
            'alert-type' => 'success'
        );

        return redirect('/login')->with($notification);
    }//end method

    public function UserProfile(){

        $id= Auth::user()->id;
        $userData= User::find($id);

        return view('frontend.dashboard.edit_profile',compact('userData'));
        }//end method

        public function UserProfileStore(Request $request)
        {
            $request->validate([
                'username' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'phone' => 'nullable|string|max:15',
                'address' => 'nullable|string|max:255',
                'photo' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048'
            ]);
            // Get the authenticated user's ID
            $id = Auth::user()->id;
            
            // Find the user by ID
            $data = User::find($id);
            
            // Update the user's information with data from the request
            $data->username = $request->username;
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->address = $request->address;
        
            // Check if a photo file has been uploaded
            if ($request->file('photo')) {
                // Get the uploaded file
                $file = $request->file('photo');
                
                // Delete the old photo file if it exists and is not empty
                if (!empty($data->photo)) {
                    $oldPhotoPath = public_path('upload/user_images/' . $data->photo);
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                    }
                }
                
                // Create a new filename based on the current date and the original filename
                $filename = date('YmdHi') . $file->getClientOriginalName();
                
                // Move the uploaded file to the public path 'upload/user_images'
                $file->move(public_path('upload/user_images'), $filename);
                
                // Update the user's photo attribute with the new filename
                $data['photo'] = $filename;
            }
        
            // Save the updated user information to the database
            $data->save();
        
            // Create a notification array
            $notification = array(
                'message' => 'User profile updated successfully',
                'alert-type' => 'success'
            );
        
            // Redirect back to the previous page with the notification
            return redirect()->back()->with($notification);
        }
        //end method


        public function UserPasswordChange()
    {
        return view('frontend.dashboard.change_password');   
    }
    
    //end method
    public function UserPasswordUpdate(Request $request)
    {

        $request->validate([
            'old_password'=>'required',
            'new_password'=>'required|confirmed'
        ]);
        
        if (!Hash::check($request->old_password, auth::user()->password)){
            $notification = array(
                'message' => 'Old Password Does Not Match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
        
        User::whereId(auth()->user()->id)->update([
            'password'=>Hash::make($request->new_password)
        ]);
        $notification = array(
            'message' => 'Password Change Successfully!',
            'alert-type' => 'success'
        );
        return back()->with($notification);

    
    }
    //end method
    public function LiveChat(){

        $id = Auth::user()->id;
        $userData = User::find($id);
        return view('frontend.dashboard.live_chat',compact('userData'));

    } // End Method
}