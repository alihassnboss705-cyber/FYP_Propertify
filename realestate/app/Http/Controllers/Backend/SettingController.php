<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\SmtpSetting;
use App\Models\SiteSetting;
use App\Models\About;
use Intervention\Image\Facades\Image;

class SettingController extends Controller
{



    public function SmtpSetting(){

        $setting = SmtpSetting::find(1);
        return view('backend.setting.smpt_update',compact('setting'));

    }// End Method
    public function UpdateSmtpSetting(Request $request){

        $stmp_id = $request->id;

        SmtpSetting::findOrFail($stmp_id)->update([

                'mailer' => $request->mailer,
                'host' => $request->host,
                'post' => $request->post,
                'username' => $request->username,
                'password' => $request->password,
                'encryption' => $request->encryption,
                'from_address' => $request->from_address, 
        ]);


           $notification = array(
            'message' => 'Smtp Setting Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);



    }// End Method 


    public function SiteSetting() {
        $sitesetting = SiteSetting::find(1);
        return view('backend.setting.site_update', compact('sitesetting'));
    }
    public function UpdateSiteSetting(Request $request)
{
    $site_id = $request->id;

    // Validate the request data
    $request->validate([
        'support_phone' => 'required|string|max:255',
        'company_address' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'facebook' => 'nullable|url|max:255',
        'twitter' => 'nullable|url|max:255',
        'copyright' => 'required|string|max:255',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096', // Validate banner file
    ]);

    // Prepare data for updating
    $data = [
        'support_phone' => $request->support_phone,
        'company_address' => $request->company_address,
        'email' => $request->email,
        'facebook' => $request->facebook,
        'twitter' => $request->twitter,
        'copyright' => $request->copyright,
    ];

    // Handle logo upload if present
    if ($request->file('logo')) {
        $logo = $request->file('logo');
        $logo_name = hexdec(uniqid()) . '.' . $logo->getClientOriginalExtension();
        Image::make($logo)->resize(1500, 386)->save('upload/logo/' . $logo_name);
        $data['logo'] = 'upload/logo/' . $logo_name;
    }

    // Handle banner upload if present
    if ($request->file('banner')) {
        $banner = $request->file('banner');
        $banner_name = hexdec(uniqid()) . '.' . $banner->getClientOriginalExtension();
        Image::make($banner)->resize(1920, 1080)->save('upload/banner/' . $banner_name); // Resize banner as needed
        $data['banner'] = 'upload/banner/' . $banner_name;
    }

    // Update the site setting
    SiteSetting::findOrFail($site_id)->update($data);

    // Notify the user
    $notification = [
        'message' => ($request->file('logo') || $request->file('banner')) 
            ? 'SiteSetting Updated with Image(s) Successfully' 
            : 'SiteSetting Updated without Image Successfully',
        'alert-type' => 'success',
    ];

    return redirect()->back()->with($notification);
}


    public function AboutSetting() {
        $aboutsetting = About::find(1);
        return view('backend.about.about_update', compact('aboutsetting'));
    }

    public function updateAboutSetting(Request $request) {
        $about = About::findOrFail($request->id);

        // Validate the request data
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'bullet1' => 'nullable|string|max:255',
            'bullet2' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Image is optional
        ]);

        // Prepare the data for updating
        $data = [
            'subject' => $request->subject,
            'message' => $request->message,
            'bullet1' => $request->bullet1,
            'bullet2' => $request->bullet2,
        ];

        // Process the image if it exists
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::make($image)->resize(440, 570)->save('upload/about/' . $name_gen);
            $data['photo'] = 'upload/about/' . $name_gen;
        }

        // Update the record
        $about->update($data);

        // Notification message
        $notification = [
            'message' => 'About Setting Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }
}
