<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Session;
use Stripe;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Models\User;
use App\Models\PackagePlan;

class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe()
    {
        return view('stripe');
    }
    
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripePost(Request $request)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    
        Stripe\Charge::create ([
            "amount" => 1000 * 100,
            "currency" => "pkr",
            "source" => $request->stripeToken,
            "description" => "Payment successful!" 
    ]);
      
        Session::flash('success', 'Payment successful!');
              
        $id = Auth::user()->id;
        $uid = User::findOrFail($id);
        $nid = $uid->credit;

      PackagePlan::insert([

        'user_id' => $id,
        'package_name' => 'Business',
        'package_credits' => '3',
        'invoice' => 'ERS'.mt_rand(10000000,99999999),
        'package_amount' => '1000',
        'created_at' => Carbon::now(), 
      ]);

      if($nid<0){
        $nid=0;
    }

        User::where('id',$id)->update([
            'credit' => DB::raw('3 + '.$nid),
        ]);



       $notification = array(
            'message' => 'You have purchase Basic Package Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('agent.all.property')->with($notification);
    }
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe1()
    {
        return view('stripe1');
    }
    
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripePost1(Request $request)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    

        Stripe\Charge::create ([
                "amount" => 5000 * 100,
                "currency" => "pkr",
                "source" => $request->stripeToken,
                "description" => "Payment successful!" 
        ]);
      
        Session::flash('success', 'Payment successful!');
              
        $id = Auth::user()->id;
        $uid = User::findOrFail($id);
        $nid = $uid->credit;

      PackagePlan::insert([

        'user_id' => $id,
        'package_name' => 'Professional',
        'package_credits' => '10',
        'invoice' => 'ERS'.mt_rand(10000000,99999999),
        'package_amount' => '5000',
        'created_at' => Carbon::now(), 
      ]);

      //////////////////////
      if($nid<0){
        $nid=0;
    }

        User::where('id',$id)->update([
            'credit' => DB::raw('10 + '.$nid),
        ]);



       $notification = array(
            'message' => 'You have purchase Professional Package Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('agent.all.property')->with($notification);
    }
}
