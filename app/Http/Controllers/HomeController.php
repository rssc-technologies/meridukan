<?php

namespace App\Http\Controllers;


use App\Models\BasicPage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function aboutUs()
    {
        return view('aboutus');
    }
    public function help()
    {
        return view('help');
    }
    public function faq()
    {
        return view('faq');
    }
    public function termsConditions()
    {   
        
        $terms_conditions = BasicPage::where('id',2)->first(); 
        return view('terms-conditions')->with('terms_conditions',$terms_conditions); 
    }
    public function privacyPolicy()
    {
        $privacy_policy = BasicPage::where('id',1)->first(); 
        return view('privacy-policy')->with('privacy_policy',$privacy_policy);
    }
    public function merchantPolicy()
    {
        $merchant_policy = BasicPage::where('id',6)->first(); 
        return view('merchant-policy')->with('merchant_policy',$merchant_policy);
    }
    public function cookiePolicy()
    {
        $cookie_policy = BasicPage::where('id',7)->first(); 
        return view('cookie-policy')->with('cookie_policy',$cookie_policy);
    }
    public function deleteRequest()
    { 
        return view('delete-request');
    }
    public function deleteRequestSubmit(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'This email address is not registered.',
            'password.required' => 'Please enter your password.',
        ]);
    
        $user = User::where('email', $validated['email'])->first();
    
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withInput($request->only('email'))->with('error', 'Invalid email or password.');
        }
        if($user->delete_request == 0){
            $user->delete_request = 1;
            $user->delete_request_date = date("Y-m-d H:i:s");
            $user->save();
        }else{
            return back()->with('error', 'Your account is already scheduled for deletion.Your deletion request date was : '.date('Y M d h:i:s A', strtotime($user->delete_request_date)) );
        }
         
    
        return back()->with( 'success', 'Your account deletion request has been submitted successfully.');
    }
    
    public function removeDeleteRequest()
    { 
        return view('remove-delete-request');
    }
    public function removeDeleteRequestSubmit(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'This email address is not registered.',
            'password.required' => 'Please enter your password.',
        ]);
    
        $user = User::where('email', $validated['email'])->first();
    
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withInput($request->only('email'))->with('error', 'Invalid email or password.');
        }
        if($user->delete_request == 1){
            $user->delete_request = 0;
            $user->delete_request_date = null;
            $user->save();
        }else{
            return back()->withInput($request->only('email'))->with('error', 'Your account is not scheduled for deletion.');
        }
        
         
    
        return back()->with( 'success', 'Your account removed from scheduled deletion successfully.');
    }
    
    public function scheduledDeleteRequest(Request $request)
    {
         
        $users = User::where('delete_request', 1)->where('deleted_at',null)->get();
        if($users->count() > 0){
            foreach($users as $user){
                // if(strtotime(date("Y-m-d H:i:s")) > strtotime($user->delete_request_date) ){
                if(strtotime(date("Y-m-d H:i:s")) > strtotime($user->delete_request_date . ' +7 days') ){    
                    $user->deleted_at = date("Y-m-d H:i:s");  
                    $user->status = 'inactive';
                    $user->save();
                }
            }
            
        }
        
    }
}