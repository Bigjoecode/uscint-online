<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Models\Admin;
use App\Models\Settings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\NewNotification;
use App\Mail\Twofa;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
   // use AuthenticatesUsers;
/*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating admin users for the application and
    | redirecting them to your admin dashboard.
    |
    */

    /**
     * This trait has all the login throttling functionality.
     */
    // use ThrottlesLogins;


   

    /**
     * Show the login form.
     * 
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('auth.adminlogin',[
            'title' => 'Admin Login',
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }

    /**
     * Login the admin.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminlogin(Request $request)
    {
         //$this->validator($request);
        $data =  $this->validate($request, [
            'email'    => 'required|email|exists:admins|min:5|max:191',
            'password' => 'required|string|min:4|max:255',
            ]);

        $email = $request->email;
        $password = $request->password;

        if (Auth::guard('admin')->attempt(['email' => $email, 'password' => $password, 'status' => 'active'])) {
            $request->session()->regenerate();

            $settings=Settings::where('id', '=', '1')->first();
            $user = Admin::where('email',$request->email)->first();
            $useremail = $user->email;

            if($user->enable_2fa == "enabled"){

                $token  = mt_rand(10000,99999);
                Admin::where('id', $user->id)
                ->update([
                    'token_2fa' => $token,
                    'pass_2fa' =>'false',
                ]);      
                $settings=Settings::where('id', '=', '1')->first();
                $objDemo = new \stdClass();
                $objDemo->message = $token;
                $objDemo->sender = $settings->site_name;
                $objDemo->subject = "Two Factor Code";
                $objDemo->date = \Carbon\Carbon::Now();
                if (!$this->safeMailBcc($useremail, new Twofa($objDemo), [
                    'admin_id' => $user->id,
                    'action' => 'admin_login_2fa',
                ])) {
                    Admin::where('id', $user->id)->update([
                        'token_2fa' => null,
                        'pass_2fa' => 'false',
                    ]);

                    Auth::guard('admin')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('adminloginform')->with('message', 'Two-factor code could not be sent right now. Please check your mail settings and try again.');
                }

                $this->auditAdminAction(
                    'admin.auth.2fa.challenge_sent',
                    'Sent an admin two-factor authentication challenge.',
                    $user,
                    ['email' => $user->email]
                );
                
                return redirect()->intended('/admin/2fa');
            } 

            $this->auditAdminAction(
                'admin.auth.login.success',
                'Admin logged into the dashboard successfully.',
                $user,
                ['email' => $user->email]
            );

            return redirect()->intended('admin/dashboard');
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

    }


    public function validate_admin(){
        if (Auth::guard('admin')->check()){
            return redirect()
            ->intended(route('admin.dashboard'))
            ->with('message','You are Logged in as Admin!');
        }else {
            return redirect()
            ->route('adminloginform')
            ->with('message','Not allowed');
        }
    }

    /**
     * Logout the admin.
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminlogout(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        try {
            $guard = Auth::guard('admin');

            if (method_exists($guard, 'logout')) {
                $guard->logout();
            }
        } catch (\Throwable $e) {
            \Log::warning('Admin logout encountered a guard issue, falling back to session invalidation.', [
                'error' => $e->getMessage(),
            ]);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($admin) {
            \App\Helpers\AdminActivityLogger::log(
                'admin.auth.logout',
                'Admin logged out of the dashboard.',
                $admin,
                ['email' => $admin->email],
                $admin
            );
        }

        return redirect()
            ->route('adminloginform')
            ->with('status','Admin has been logged out!');
    }

   
}
