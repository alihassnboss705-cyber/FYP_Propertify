<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\PropertyMessage;  
use Illuminate\Support\Facades\Hash; 
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\BlogPost; 
use App\Models\subscribers;
use App\Models\Property;


class AdminController extends Controller
{
    public function AdminDashboard()
    {
        $usermsg = PropertyMessage::latest()->get();
        $newCustomers = subscribers::count();
        $post = BlogPost::latest()->get();

        // Count total, active, and inactive properties
        $totalProperties = Property::count();
        $activeProperties = Property::where('status', '1')->count();
        $inactiveProperties = Property::where('status', '0')->count();

        return view('admin.index', compact(
            'usermsg', 
            'newCustomers', 
            'post', 
            'totalProperties', 
            'activeProperties', 
            'inactiveProperties'
        ));
    }



    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Create a notification array
        $notification = array(
            'message' => 'Admin Logout Successfully',
            'alert-type' => 'success'
        );

        return redirect('/admin/login')->with($notification);
    }//end method


    public function AdminLogin(Request $request)
    {
        return view('admin.admin_login');
    }//end method

    public function AdminProfile()
    {
        $id= Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_profile_view',compact('profileData'));
    }//end method

    public function AdminProfileStore(Request $request)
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
            
            // Delete the old photo file if it exists
            unlink(public_path('upload/admin_images/' . $data->photo));
            
            // Create a new filename based on the current date and the original filename
            $filename = date('YmdHi') . $file->getClientOriginalName();
            
            // Move the uploaded file to the public path 'upload/admin_images'
            $file->move(public_path('upload/admin_images'), $filename);
            
            // Update the user's photo attribute with the new filename
            $data['photo'] = $filename;
        }
    
        // Save the updated user information to the database
        $data->save();
    
        // Create a notification array
        $notification = array(
            'message' => 'Admin profile updated successfully',
            'alert-type' => 'success'
        );
    
        // Redirect back to the previous page with the notification
        return redirect()->back()->with($notification);
    }
    //end method

    public function AdminChangePassword()
    {
        // Get the authenticated user's ID
        $id = Auth::user()->id;
        
        // Find the user by ID
        $profileData= User::find($id);

        return view('admin.admin_change_password',compact('profileData'));
        
    }
    
    //end method
    public function AdminUpdatePassword(Request $request)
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


         ///////////////// Agent User All Method ////////////////////////////////////////////

  public function AllAgent(){

    $allagent = User::where('role','agent')->get();
    return view('backend.agentuser.all_agent',compact('allagent'));

  }// End Method 

  

  public function AddAgent(){

    return view('backend.agentuser.add_agent');

  }// End Method 

/////Add Agent BY admin
  public function StoreAgent(Request $request){

    User::insert([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'password' => Hash::make($request->password),
        'role' => 'agent',
        'status' => 'active', 
    ]);


       $notification = array(
            'message' => 'Agent Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.agent')->with($notification); 


  }// End Method 

  public function EditAgent($id){

    $allagent = User::findOrFail($id);
    return view('backend.agentuser.edit_agent',compact('allagent'));

  }// End Method 


  public function UpdateAgent(Request $request){

    $user_id = $request->id;

    User::findOrFail($user_id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address, 
    ]);


       $notification = array(
            'message' => 'Agent Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.agent')->with($notification);  

  }// End Method 


  public function DeleteAgent($id){

    User::findOrFail($id)->delete();

     $notification = array(
            'message' => 'Agent Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 

  }// End Method 



  public function changeStatus(Request $request){

    $user = User::find($request->user_id);
    $user->status = $request->status;
    $user->save();

    return response()->json(['success'=>'Status Change Successfully']);

  }// End Method 


       /////////// Admin User All Method ////////////

       public function AllAdmin(){

        $alladmin = User::where('role','admin')->get();
        return view('backend.pages.admin.all_admin',compact('alladmin'));
    
      }// End Method 
    
    



      public function AddAdmin(){

        $roles = Role::all();
        return view('backend.pages.admin.add_admin',compact('roles'));
    
      }// End Method 
    
    
      public function StoreAdmin(Request $request)
      {
          // Validate the incoming request data
          $request->validate([
              'username' => 'required|string|max:255|unique:users,username',
              'name' => 'required|string|max:255',
              'email' => 'required|email|unique:users,email',
              'phone' => 'nullable|string|max:15|regex:/^\+?[0-9\s\-]+$/',
              'address' => 'nullable|string|max:500',
              'password' => [
                  'required',
                  'string',
                  'min:10', // Minimum 10 characters
              ],
              'roles' => 'nullable|exists:roles,id', // Ensure the role ID exists
          ]);
      
          // Create the new user
          $user = new User();
          $user->username = $request->username;
          $user->name = $request->name;
          $user->email = $request->email;
          $user->phone = $request->phone;
          $user->address = $request->address;
          $user->password = Hash::make($request->password);
          $user->role = 'admin';
          $user->status = 'active';
          $user->save();
      
          // Assign role if provided
          if ($request->roles) {
              $role = Role::findById($request->roles);
              $user->assignRole($role->name);
          }
      
          // Notification message
          $notification = [
              'message' => 'New Admin User Inserted Successfully',
              'alert-type' => 'success',
          ];
      
          return redirect()->route('all.admin')->with($notification);
      }
      
    public function EditAdmin($id){

        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('backend.pages.admin.edit_admin',compact('user','roles'));
    
      }// End Method
    
       public function UpdateAdmin(Request $request,$id){
    
        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address; 
        $user->role = 'admin';
        $user->status = 'active';
        $user->save();
    
        $user->roles()->detach();
        if ($request->roles) {
            $role = Role::findById($request->roles);
            $user->assignRole($role->name);
        }
    
        $notification = array(
                'message' => 'New Admin User Updated Successfully',
                'alert-type' => 'success'
            );
    
            return redirect()->route('all.admin')->with($notification); 
    
      }// End Method 
    
      public function DeleteAdmin($id){

        $user = User::findOrFail($id);
        if (!is_null($user)) {
            $user->delete();
        }
    
        $notification = array(
                'message' => 'New Admin User Deleted Successfully',
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification); 
    
      }// End Method 
    
    
    
        
    }
    
