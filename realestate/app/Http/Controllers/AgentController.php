<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use App\Models\subscribers;
use Illuminate\Validation\Rules;
use App\Models\PropertyMessage;  
use App\Models\Property;



class AgentController extends Controller
{
    public function AgentDashboard()
    {
        // Get all property messages for the authenticated agent
        $usermsg = PropertyMessage::latest()->where('agent_id', auth()->id())->get();
    
    
        // Fetch all properties for the authenticated agent
        $property = Property::where('agent_id', auth()->id())->get();
    
        // Count active and inactive properties
        $activeProperties = $property->where('status', '1')->count();
        $inactiveProperties = $property->where('status', '0')->count();
    
        // Total properties for the authenticated agent
        $totalProperties = $property->count();
    
        return view('agent.index', compact(
            'usermsg',
            'property', 
            'activeProperties',
            'inactiveProperties',
            'totalProperties'
        ));
    }
    

    public function AgentLogin(){

        return view('agent.agent_login');
    
        } // End Method 
        public function AgentRegister(){

            return view('agent.agent_register');
        
            } // End Method

            

            public function AgentRegister1(Request $request)
            {
                // Validate input data
                $request->validate([
                    'name' => ['required', 'string', 'max:255', 'unique:'.User::class],
                    'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
                    'password' => ['required', 'confirmed', Rules\Password::defaults()],
                ]);
            
                // Create user as an agent
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'agent',
                    'credit' => '1',
                    'status' => 'inactive',
                ]);

                
                // Trigger the Registered event
                event(new Registered($user));
            
                // Log in the new user
                Auth::login($user);
            
                // Redirect to the agent-specific dashboard
                return redirect(RouteServiceProvider::AGENT);
            }
            
// End Method 

        public function AgentLogout(Request $request){
            Auth::guard('web')->logout();
    
            $request->session()->invalidate();
    
            $request->session()->regenerateToken();
    
             $notification = array(
                'message' => 'Agent Logout Successfully',
                'alert-type' => 'success'
            ); 
    
            return redirect('/agent/login')->with($notification);
        }// End Method 
        
    public function AgentProfile(){

        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('agent.agent_profile_view',compact('profileData'));

     }// End Method 


public function AgentProfileStore(Request $request){

        $id = Auth::user()->id;
        $data = User::find($id);
        $data->username = $request->username;
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->address = $request->address; 

        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('upload/agent_images/'.$data->photo));
            $filename = date('YmdHi').$file->getClientOriginalName(); 
            $file->move(public_path('upload/agent_images'),$filename);
            $data['photo'] = $filename;  
        }

        $data->save();

        $notification = array(
            'message' => 'Agent Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

     }// End Method 


     public function AgentChangePassword(){

        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('agent.agent_change_password',compact('profileData'));

     }// End Method 


       public function AgentUpdatePassword(Request $request){

        // Validation 
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'

        ]);

        /// Match The Old Password

        if (!Hash::check($request->old_password, auth::user()->password)) {

           $notification = array(
            'message' => 'Old Password Does not Match!',
            'alert-type' => 'error'
        );

        return back()->with($notification);
        }

        /// Update The New Password 

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)

        ]);

         $notification = array(
            'message' => 'Password Change Successfully',
            'alert-type' => 'success'
        );

        return back()->with($notification); 

     }// End Method 





    
}
