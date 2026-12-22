<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Mail\NewNotification;

class ManageAdminController extends Controller
{
    
   //block admin
   public function blockadmin($id){
        $admin = Admin::find($id);
        Admin::where('id',$id)
        ->update([
            'acnt_type_active' => 'blocked',
        ]);
        if ($admin) {
            $this->auditAdminAction('admin.manager.blocked', 'Blocked an admin/manager account.', $admin, [
                'email' => $admin->email,
            ]);
        }
        return redirect()->back()->with('success', 'Manager Blocked');
    }

    //unblock admin
    public function unblockadmin($id){
        $admin = Admin::find($id);
        Admin::where('id',$id)
        ->update([
            'acnt_type_active' => 'active',
        ]);
        if ($admin) {
            $this->auditAdminAction('admin.manager.unblocked', 'Unblocked an admin/manager account.', $admin, [
                'email' => $admin->email,
            ]);
        }
        return redirect()->back()->with('success', 'Manager Unblocked');
    }

    //Reset Password
    public function resetadpwd($id){
        $admin = Admin::find($id);
        Admin::where('id', $id)
        ->update([
            'password' => Hash::make('admin01236'),
        ]);
        if ($admin) {
            $this->auditAdminAction('admin.manager.password_reset', 'Reset an admin/manager password to the default value.', $admin, [
                'email' => $admin->email,
            ]);
        }
        return redirect()->back()   ->with('success', 'Password reset Successful.');
    } 

    public function deleteadminacnt($id){
        $admin = Admin::find($id);
        Admin::where('id', $id)->delete();
        if ($admin) {
            $this->auditAdminAction('admin.manager.deleted', 'Deleted an admin/manager account.', [
                'type' => Admin::class,
                'id' => $admin->id,
            ], [
                'email' => $admin->email,
                'name' => trim($admin->firstName.' '.$admin->lastName),
            ]);
        }
        return redirect()->back()->with('success', 'Manager has been deleted!');
    }  

    //update admin info
    public function editadmin(Request $request){
        $admin = Admin::find($request['user_id']);
        Admin::where('id', $request['user_id'])
        ->update([
            'firstName' => $request['fname'],
            'lastName' => $request['l_name'],
            'email' =>$request['email'], 
            'phone' =>$request['phone'], 
            'type' =>$request['type'], 
        ]);
        if ($admin) {
            $this->auditAdminAction('admin.manager.updated', 'Updated an admin/manager account.', $admin, [
                'email' => $request['email'],
                'type' => $request['type'],
            ]);
        }
        return redirect()->back()->with('success', 'Account updated Successfully!');
    }

     //Send mail to one user
     public function sendmail(Request $request){

        $mailduser=Admin::where('id',$request->user_id)->first();
        if (!$mailduser) {
            return redirect()->back()->with('message', 'Admin account not found.');
        }

        $sent = $this->safeMailTo($mailduser->email, new NewNotification($request->message, $request->subject, $mailduser->firstname), [
            'admin_id' => $mailduser->id,
            'action' => 'admin_send_mail',
        ]);
        $this->logAdminEmail('admin_account', $request->subject, $request->message, $mailduser->email, 1, $sent);

        $this->auditAdminAction('admin.manager.mail_sent', 'Sent an email to an admin/manager account.', $mailduser, [
            'subject' => $request->subject,
            'email' => $mailduser->email,
        ]);

        return redirect()->back()->with($sent ? 'success' : 'message', $sent ? 'Your message was sent successfully!' : 'Email delivery failed. Check the email settings and try again.');
    } 

    public function adminchangepassword(){
        return view('admin.Profile.changepassword')->with(array(
            'title'=>'Change Password',
            'settings' => Settings::where('id', '=', '1')->first()
        ));
    }


       //Update Password
    public function adminupdatepass(Request $request){
        if(!password_verify($request['old_password'],$request['current_password']))
        {
          return redirect()->back()
          ->with('message', 'Incorrect Old Password');
        }
        $this->validate($request, [
            'password_confirmation' => 'same:password',
            'password' => 'min:8',
        ]);

        Admin::where('id', $request['id'])
        ->update([
            'password' => Hash::make($request['password']),
        ]);
        $admin = Admin::find($request['id']);
        if ($admin) {
            $this->auditAdminAction('admin.profile.password_changed', 'Changed an admin password.', $admin, [
                'email' => $admin->email,
            ]);
        }
        return redirect()->back()
          ->with('success', 'Password Changed Sucessfully');
    } 

    public function changestyle(Request $request)
    {
        if(isset($request['style']) and $request['style']=='true'){
            $dashboard_style="dark";
        }else{
            $dashboard_style="light";
        }
        //change dashboard style
        Admin::where('id', Auth('admin')->User()->id)
        ->update([
            'dashboard_style' => $dashboard_style,
        ]);
        $this->auditAdminAction('admin.profile.style_changed', 'Changed the admin dashboard style.', Auth('admin')->user(), [
            'dashboard_style' => $dashboard_style,
        ]);
        return response()->json(['success'=>'Changed']);
    }

    public function saveadmin(Request $request){

        $this->validate($request, [
            'fname' => 'required|max:255',
            'l_name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:admins',
            'password' => 'required|min:8|confirmed',
        ]);
    
        $thisid = DB::table('admins')->insertGetId([
            'firstName'=>$request['fname'],
            'lastName'=>$request['l_name'],
            'email'=>$request['email'],
            'phone'=>$request['phone'],
            'type'=>$request['type'],
            'acnt_type_active'=>"active",
            'status'=>"active",
            'dashboard_style'=> "light",
            'password'=> Hash::make($request['password']),
            'created_at'=>\Carbon\Carbon::now(),
            'updated_at'=>\Carbon\Carbon::now(),
        ]);
        $admin = Admin::find($thisid);
        if ($admin) {
            $this->auditAdminAction('admin.manager.created', 'Created a new admin/manager account.', $admin, [
                'email' => $admin->email,
                'type' => $admin->type,
            ]);
        }
        return redirect()->back()
          ->with('success', 'Manager added Sucessfull!y');
    }

    public function updateadminprofile(Request $request){
        Admin::where('id', Auth('admin')->User()->id)
        ->update([
          'firstName' => $request->name,
          'lastName' => $request->lname,
          'phone' => $request->phone,
          'enable_2fa' => $request->token,
        ]);
        $this->auditAdminAction('admin.profile.updated', 'Updated the current admin profile.', Auth('admin')->user(), [
            'enable_2fa' => $request->token,
        ]);
        return redirect()->back()
        ->with('success', "Action successful!.");
    }



}
