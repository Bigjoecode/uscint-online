<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\Agent;
use App\Models\User_plans;
use App\Models\Admin;
use App\Models\Faq;
use App\Models\Images;
use App\Models\Testimony;
use App\Models\Content;
use App\Models\Asset;
use App\Models\Mt4Details;
use App\Models\Deposit;
use App\Models\Wdmethod;
use App\Models\Withdrawal;
use App\Models\Cp_transaction;
use App\Models\Tp_Transaction;
use App\Models\Activity;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Traits\CPTrait;

use App\Mail\NewNotification;
use App\Models\Kyc;
use App\Traits\PingServer;
use App\Helpers\NotificationHelper;

class ManageUsersController extends Controller
{
    use PingServer;

    // See user wallet balances
    public function loginactivity($id)
    {

        $user = User::where('id', $id)->first();

        return view('admin.Users.loginactivity', [
            'activities' => Activity::where('user', $id)->orderByDesc('id')->get(),
            'title' => "$user->name login activities",
            'user' => $user,
        ]);
    }

    public function showUsers($id)
    {
        $user = User::where('id', $id)->first();
        $ref = User::whereNull('ref_by')->where('id', '!=', $id)->get();

        return view('admin.Users.referral', [
            'title' => "Add users to $user->name referral list",
            'user' => $user,
            'ref' => $ref,
        ]);
    }

    public function fetchUsers()
    {
        $users = User::orderByDesc('id')->get();
        return response()->json([
            'message' => 'Success',
            'data' => $users,
            'code' => 200
        ]);
    }


    public function addReferral(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        $ref = User::where('id', $request->ref_id)->first();

        $ref->ref_by = $user->id;
        $ref->save();
        $this->auditAdminAction('admin.user.referral_added', 'Assigned a user to a referral parent.', $ref, [
            'referrer_id' => $user->id,
            'referrer_name' => $user->name,
        ]);
        return redirect()->back()
            ->with('success', "$ref->name is now referred by $user->name successfully");
    }

    public function clearactivity($id)
    {
        $activities = Activity::where('user', $id)->get();

        if (count($activities) > 0) {
            foreach ($activities as $act) {
                Activity::where('id', $act->id)->delete();
            }
            return redirect()->back()
                ->with('success', 'Activity Cleared Successfully!');
        }
        return redirect()->back()
            ->with('message', 'No Activity to clear!');
    }

    public function markplanas($status, $id)
    {
        // Get the loan plan
        $plan = User_plans::where('id', $id)->first();
        
        // Update the loan status
        User_plans::where('id', $id)->update([
            'active' => $status,
        ]);
        
        // Make sure we have a valid plan and user
        if ($plan && $plan->user) {
            // Get the user who owns this loan
            $user = User::find($plan->user);
            
            if ($user) {
                // Create different notification messages based on status
                $title = "Loan Status Updated";
                $message = "Your loan application status has been updated to $status.";
                $icon = "clipboard-list";
                $type = "info";
                
                // Credit user account if loan is approved or activated
                if ($status == "Processed") {
                    // Only credit the account if it hasn't been credited before
                    if ($plan->active != "Processed") {
                        // Update user account balance
                        $user->account_bal += $plan->amount;
                        $user->save();
                        
                        // Create transaction record
                        Tp_Transaction::create([
                            'user' => $user->id,
                            'plan' => "Loan",
                            'amount' => $plan->amount,
                            'type' => "Loan Credit",
                        ]);
                    }
                }
                
                if ($status == "Processed") {
                    $title = "Loan Approved";
                    $message = "Congratulations! Your loan application for " . number_format($plan->amount, 2) . " has been approved and credited to your account. Your new balance is " . number_format($user->account_bal, 2) . ".";
                    $icon = "check-circle";
                    $type = "success";
                } elseif ($status == "Rejected") {
                    $title = "Loan Application Rejected";
                    $message = "We regret to inform you that your loan application has been rejected. Please contact support for more information.";
                    $icon = "x-circle";
                    $type = "danger";
                } elseif ($status == "Active") {
                    $title = "Loan Now Active";
                    $message = "Your loan of " . number_format($plan->amount, 2) . " is now active and has been credited to your account. Your new balance is " . number_format($user->account_bal, 2) . ".";
                    $icon = "credit-card";
                    $type = "success";
                } elseif ($status == "Completed") {
                    $title = "Loan Completed";
                    $message = "Your loan has been marked as completed. Thank you for your timely repayments.";
                    $icon = "check-circle";
                    $type = "success";
                }
                
                // Create notification for the user
                NotificationHelper::create(
                    $user,
                    $message,
                    $title,
                    $type,
                    $icon,
                    route('veiwloan')
                );

                $this->auditAdminAction('admin.loan.status_changed', "Changed a user's loan status to {$status}.", $plan, [
                    'user_id' => $user->id,
                    'amount' => $plan->amount,
                    'status' => $status,
                ]);
            }
        }
        
        return redirect()->back()
            ->with('success', "Loan state changed to $status");
    }

    public function viewuser($id)
    {
        $user = User::where('id', $id)->first();
        return view('admin.Users.userdetails', [
            'user' => $user,
            'pl' => Plans::orderByDesc('id')->get(),
            'title' => "Manage $user->name",
        ]);
    }
    //block user
    public function ublock($id)
    {
        User::where('id', $id)->update([
            'status' => 'blocked',
        ]);
        return redirect()->back()->with('success', 'Action Sucessful!');
    }

    /**
     * Ban user with custom message
     */
    public function banUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'ban_message' => 'required|string|max:1000',
            'ban_duration' => 'required|in:permanent,temporary',
            'ban_expires_at' => 'required_if:ban_duration,temporary|nullable|date|after:now'
        ]);

        $user = User::findOrFail($request->user_id);
        
        $banData = [
            'is_banned' => true,
            'ban_message' => $request->ban_message,
            'banned_at' => now(),
            'banned_by' => Auth::id(), // Assuming admin is authenticated
        ];

        // Set expiry date if temporary ban
        if ($request->ban_duration === 'temporary' && $request->ban_expires_at) {
            $banData['ban_expires_at'] = $request->ban_expires_at;
        } else {
            $banData['ban_expires_at'] = null; // Permanent ban
        }

        $user->update($banData);

        $this->auditAdminAction('admin.user.banned', 'Banned a user account.', $user, [
            'ban_duration' => $request->ban_duration,
            'ban_expires_at' => $request->ban_expires_at,
        ]);

        $banType = $request->ban_duration === 'permanent' ? 'permanently' : 'temporarily';
        return redirect()->back()->with('success', "User {$user->name} has been banned $banType!");
    }

    /**
     * Unban user
     */
    public function unbanUser(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            $user->update([
                'is_banned' => false,
                'ban_message' => null,
                'banned_at' => null,
                'ban_expires_at' => null,
                'banned_by' => null
            ]);

            $this->auditAdminAction('admin.user.unbanned', 'Removed a ban from a user account.', $user, [
                'email' => $user->email,
            ]);

            return redirect()->back()->with('success', "User {$user->name} has been unbanned successfully!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to unban user. Please try again.');
        }
    }
    public function dormant($id)
    {
    $user = User::find($id);
    User::where('id', $id)->update([
        'account_status' => 'inactive',
    ]);
    if ($user) {
        $this->auditAdminAction('admin.user.marked_dormant', 'Marked a user account as dormant.', $user, [
            'email' => $user->email,
        ]);
    }

    return redirect()->back()->with('success', 'Action Successful! Account marked as dormant.');
    }

    public function undormant($id)
    {
    $user = User::find($id);
    User::where('id', $id)->update([
        'account_status' => 'active',
    ]);
    if ($user) {
        $this->auditAdminAction('admin.user.reactivated', 'Reactivated a dormant user account.', $user, [
            'email' => $user->email,
        ]);
    }

    return redirect()->back()->with('success', 'Action Successful! Account reactivated from dormant.');
    }

      //Return create users route
    
    //unblock user
    public function unblock($id)
    {
        $user = User::find($id);
        User::where('id', $id)->update([
            'status' => 'active',
        ]);
        if ($user) {
            $this->auditAdminAction('admin.user.unblocked', 'Unblocked a user account.', $user, [
                'email' => $user->email,
            ]);
        }
        return redirect()->back()->with('success', 'Action Sucessful!');
    }

    //Turn on/off user trade
    public function usertrademode($id, $action)
    {
        if ($action == "on") {
            $action = "on";
        } elseif ($action == "off") {
            $action = "off";
        } else {
            return redirect() - back()->with('message', "Unknown action!");
        }

        User::where('id', $id)->update([
            'trade_mode' => $action,
        ]);
        return redirect()->back()->with('success', "User trade mode has been turned $action.");
    }

    //Manually Verify users email
    public function emailverify($id)
    {
        User::where('id', $id)->update([
            'email_verified_at' => \Carbon\Carbon::now(),
        ]);
        return redirect()->back()->with('success', 'User Email have been verified');
    }

    //Reset Password
    public function resetpswd($id)
    {
        $user = User::find($id);
        User::where('id', $id)
            ->update([
                'password' => Hash::make('user01236'),
            ]);
        if ($user) {
            $this->auditAdminAction('admin.user.password_reset', 'Reset a user password to the default value.', $user, [
                'email' => $user->email,
            ]);
        }
        return redirect()->back()->with('success', 'Password has been reset to default');
    }

    //Clear user Account
    public function clearacct(Request $request, $id)
    {
        $settings = Settings::where('id', 1)->first();
        $user = User::find($id);

        $deposits = Deposit::where('user', $id)->get();
        if (!empty($deposits)) {
            foreach ($deposits as $deposit) {
                Deposit::where('id', $deposit->id)->delete();
            }
        }

        $withdrawals = Withdrawal::where('user', $id)->get();
        if (!empty($withdrawals)) {
            foreach ($withdrawals as $withdrawals) {
                Withdrawal::where('id', $withdrawals->id)->delete();
            }
        }

        User::where('id', $id)->update([
            'account_bal' => '0',
            'roi' => '0',
            'bonus' => '0',
            'ref_bonus' => '0',
        ]);
        if ($user) {
            $this->auditAdminAction('admin.user.fiat_balance_cleared', 'Cleared a user fiat account balances and history.', $user, [
                'currency' => $settings->currency ?? '$',
            ]);
        }
        return redirect()->back()->with('success', "Account cleared to $settings->currency 0.00");
    }
    
    //Clear user BTC Account
public function clearbtc(Request $request, $id)
{
    $user = User::where('id', $id)->first();
    User::where('id', $id)->update([
        'btc_balance' => '0.00000000',
    ]);
    
    if ($user) {
        $this->auditAdminAction('admin.user.btc_balance_cleared', 'Cleared a user BTC balance.', $user, [
            'email' => $user->email,
        ]);
    }
    return redirect()->back()->with('success', "BTC Account cleared to 0.00000000 BTC for {$user->name}");
}

    //Access users account
    public function switchuser($id)
    {
        $user = User::where('id', $id)->first();
        Auth::loginUsingId($user->id, true);
        return redirect()->route('dashboard')->with('success', "You are logged in as $user->name !");
    }

    //Manually Add Trading History to Users Route
    public function addHistory(Request $request)
    {
        Tp_Transaction::create([
            'user' => $request->user_id,
            'plan' => $request->plan,
            'amount' => $request->amount,
            'type' => $request->type,
        ]);
        $user = User::where('id', $request->user_id)->first();
        $user_bal = $user->account_bal;

        if (isset($request['amount']) > 0) {
            User::where('id', $request->user_id)
                ->update([
                    'account_bal' => $user_bal + $request->amount,
                ]);
        }
        $user_roi = $user->roi;
        if (isset($request['type']) == "ROI") {
            User::where('id', $request->user_id)
                ->update([
                    'roi' => $user_roi + $request->amount,
                ]);
        }

        return redirect()->back()
            ->with('success', 'Action Sucessful!');
    }


    //Delete user
    public function delsystemuser($id)
    {
        $user = User::find($id);
        //delete the user's withdrawals and deposits
        $deposits = Deposit::where('user', $id)->get();
        if (!empty($deposits)) {
            foreach ($deposits as $deposit) {
                Deposit::where('id', $deposit->id)->delete();
            }
        }
        $withdrawals = Withdrawal::where('user', $id)->get();
        if (!empty($withdrawals)) {
            foreach ($withdrawals as $withdrawals) {
                Withdrawal::where('id', $withdrawals->id)->delete();
            }
        }
        //delete the user plans
        $userp = User_plans::where('user', $id)->get();
        if (!empty($userp)) {
            foreach ($userp as $p) {
                //delete plans that their owner does not exist 
                User_plans::where('id', $p->id)->delete();
            }
        }
        //delete the user from agent model if exists
        $agent = Agent::where('agent', $id)->first();
        if (!empty($agent)) {
            Agent::where('id', $agent->id)->delete();
        }

        // delete user from verification list
        if (DB::table('kycs')->where('user_id', $id)->exists()) {
            Kyc::where('user_id', $id)->delete();
        }

        User::where('id', $id)->delete();
        if ($user) {
            $this->auditAdminAction('admin.user.deleted', 'Deleted a user account and related records.', [
                'type' => User::class,
                'id' => $user->id,
            ], [
                'email' => $user->email,
                'name' => $user->name,
            ]);
        }
        return redirect()->route('manageusers')
            ->with('success', 'User Account deleted successfully!');
    }

    //update users info
   public function edituser(Request $request)
    {
    $user = User::find($request['user_id']);
    User::where('id', $request['user_id'])
        ->update([
            'name' => $request['name'],
            'email' => $request['email'],
            'username' => $request['username'],
            'phone' => $request['phone'],
            'dob' => $request['dob'],
            'ref_link' => Null,
            'usernumber' => $request['usernumber'],
            'irs_filing_id' => $request['irs_filing_id'],
            'code1' => $request['code1'],
            'code2' => $request['code2'],
            'code3' => $request['code3'],
             'code4' => $request['code4'],
              'code5' => $request['code5'],
            'accounttype' => $request['accounttype'],
            'btc_address' => $request['btc_address'],
            'pin' => $request['pin'],
            'country' => $request['country'],
            'address' => $request['address'],
            'limit' => $request['limit'],
            'grant_limit' => $request['grant_limit'],
            'curr' => $request['curr'],
            's_curr' => $request['s_curr'],
            'middlename' => $request['middlename'],
            'lastname' => $request['lastname'],
            'account_status' => $request['account_status'],
            'created_at'=>$request['created_at'],
        ]);

    if ($user) {
        $this->auditAdminAction('admin.user.updated', 'Updated a user profile from the admin panel.', $user, [
            'email' => $request['email'],
            'username' => $request['username'],
            'account_status' => $request['account_status'],
        ]);
    }
    
    return redirect()->back()->with('success', 'User details updated Successfully!');
    }
    
    
    
    
    //update users info
    public function useage(Request $request)
    {
        // Validate the transfer limits
        $request->validate([
            'dailyTotal' => 'required|integer',
            'weeklyTotal' => 'required|integer',
            'monthlyTotal' => 'required|integer',
            'min_transfer_amount' => 'required|numeric|min:0',
            'max_transfer_amount' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id'
        ]);

        // Additional validation to ensure max is greater than min
        if ($request->max_transfer_amount <= $request->min_transfer_amount) {
            return redirect()->back()->with('message', 'Maximum transfer amount must be greater than minimum transfer amount.');
        }

        User::where('id', $request['user_id'])
            ->update([
                'dailyTotal' => $request['dailyTotal'],
                'weeklyTotal' => $request['weeklyTotal'],
                'monthlyTotal' => $request['monthlyTotal'],
                'min_transfer_amount' => $request['min_transfer_amount'],
                'max_transfer_amount' => $request['max_transfer_amount'],
            ]);

        $user = User::find($request['user_id']);
        if ($user) {
            $this->auditAdminAction('admin.user.usage_limits_updated', 'Updated user usage and transfer limits.', $user, [
                'daily_total' => $request['dailyTotal'],
                'weekly_total' => $request['weeklyTotal'],
                'monthly_total' => $request['monthlyTotal'],
                'min_transfer_amount' => $request['min_transfer_amount'],
                'max_transfer_amount' => $request['max_transfer_amount'],
            ]);
        }

        return redirect()->back()->with('success', 'User Usage details and transfer limits updated Successfully!');
    }
    
    /**
     * Update user transfer limits only
     */
    public function updateTransferLimits(Request $request)
    {
        // Validate the transfer limits
        $request->validate([
            'min_transfer_amount' => 'required|numeric|min:0',
            'max_transfer_amount' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id'
        ]);

        // Additional validation to ensure max is greater than min
        if ($request->max_transfer_amount <= $request->min_transfer_amount) {
            return redirect()->back()->with('message', 'Maximum transfer amount must be greater than minimum transfer amount.');
        }

        User::where('id', $request['user_id'])
            ->update([
                'min_transfer_amount' => $request['min_transfer_amount'],
                'max_transfer_amount' => $request['max_transfer_amount'],
            ]);

        $user = User::find($request['user_id']);
        if ($user) {
            $this->auditAdminAction('admin.user.transfer_limits_updated', 'Updated a user transfer limits.', $user, [
                'min_transfer_amount' => $request['min_transfer_amount'],
                'max_transfer_amount' => $request['max_transfer_amount'],
            ]);
        }

        return redirect()->back()->with('success', 'Transfer limits updated successfully!');
    }
    
    
   
    
    
    
     public function  balanceupdate(Request $request)
    {


        User::where('id', $request['user_id'])

            ->update([
                'account_bal' => $request['balance'],
               


            ]);

        $user = User::find($request['user_id']);
        if ($user) {
            $this->auditAdminAction('admin.user.balance_updated', 'Updated a user fiat account balance.', $user, [
                'balance' => $request['balance'],
            ]);
        }


        return redirect()->back()->with('success', 'User  account balance updated Successfully!');
    }

    //Send mail to one user
    public function sendmailtooneuser(Request $request)
    {

        $mailduser = User::where('id', $request->user_id)->first();
        if (!$mailduser) {
            return redirect()->back()->with('message', 'User account not found.');
        }

        $sent = $this->safeMailTo($mailduser->email, new NewNotification($request->message, $request->subject, $mailduser->name), [
            'user_id' => $mailduser->id,
            'action' => 'admin_send_mail_single_user',
        ]);
        $this->logAdminEmail('single_user', $request->subject, $request->message, $mailduser->email, 1, $sent);

        $this->auditAdminAction('admin.user.mail_sent', 'Sent an email to a single user.', $mailduser, [
            'subject' => $request->subject,
            'email' => $mailduser->email,
        ]);

        return redirect()->back()->with($sent ? 'success' : 'message', $sent ? 'Your message was sent successfully!' : 'Email delivery failed. Check the email settings and try again.');
    }

    // Send Mail to all users
    public function sendmailtoall(Request $request)
    {
        $request->validate([
            'category' => 'required|in:All,No active plans,No deposit,Select Users,Custom recipients',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($request->category === 'Custom recipients') {
            $recipients = preg_split('/[,;\s]+/', (string) $request->custom_recipients, -1, PREG_SPLIT_NO_EMPTY);
            $recipients = array_values(array_unique(array_map('trim', $recipients)));

            Validator::make(['recipients' => $recipients], [
                'recipients' => 'required|array|min:1|max:100',
                'recipients.*' => 'required|email',
            ], [
                'recipients.max' => 'You can send to a maximum of 100 custom recipients at a time.',
                'recipients.*.email' => 'Enter valid email addresses, separated by commas, semicolons, or new lines.',
            ])->validate();

            $sent = $this->safeMailBcc($recipients, new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet), [
                'action' => 'admin_send_mail_custom_recipients',
                'recipient_count' => count($recipients),
            ]);
            $this->logAdminEmail('custom_recipients', $request->subject, $request->message, $recipients[0], count($recipients), $sent);
            $this->auditAdminAction('admin.user.custom_mail_sent', 'Sent an email to custom recipients.', null, [
                'recipient_count' => count($recipients),
                'subject' => $request->subject,
            ]);

            return redirect()->back()->with($sent ? 'success' : 'message', $sent ? 'Your message was sent successfully!' : 'Email delivery failed. Check the email settings and try again.');
        }

        if ($request->category == "All") {
            $users = User::all();
        } elseif ($request->category == "No active plans") {
            $users = User::whereDoesntHave('plans', function (Builder $query) {
                $query->where('active', '!=', 'yes');
            })->get();
        } elseif ($request->category == "No deposit") {
            $users = User::doesntHave('dp')->get();
        } elseif ($request->category == "Select Users") {
            $users = DB::table('users')
                ->whereIn('id', $request->users ?? [])
                ->get();
        }
        if (count($users) > 0) {
            $sent = $this->safeMailTo($users, new NewNotification($request->message, $request->subject, $request->title, null, null, $request->greet), [
                'action' => 'admin_send_mail_all_users',
                'category' => $request->category,
            ]);
            $this->logAdminEmail('user_broadcast', $request->subject, $request->message, null, count($users), $sent);

            $this->auditAdminAction('admin.user.bulk_mail_sent', 'Sent a bulk email to users.', null, [
                'category' => $request->category,
                'recipient_count' => count($users),
                'subject' => $request->subject,
            ]);

            return redirect()->back()->with($sent ? 'success' : 'message', $sent ? 'Your message was sent successfully!' : 'Email delivery failed. Check the email settings and try again.');
        } else {
            return redirect()->back()->with("success", "No user under selected category to send mail to");
        }
    }

    // Delete User investment Plan
    public function deleteplan($id)
    {
        User_plans::where('id', $id)->delete();
        return redirect()->back()->with('success', 'User Loan deleted successfully!');
    }
    
    
       //action 
     public function action(Request $request){
   
       $user = User::where('id', $request->user_id)->first();
       User::where('id', $request['user_id'])
            ->update([
            'amount'=> $request['amount'],
            'action'=> $request->type,
            ]);

        if ($user) {
            $this->auditAdminAction('admin.user.authorization_action_updated', 'Updated a user authorization/code action.', $user, [
                'amount' => $request['amount'],
                'type' => $request->type,
            ]);
        }
        
     return redirect()->back()->with('success', 'Action added Successful!');
}



 //action 
     public function signalaction(Request $request){
   
       $user = User::where('id', $request->user_id)->first();
       User::where('id', $request['user_id'])
            ->update([
            'signalamount'=> $request['signalamount'],
            'signalname'=> $request['signalname'],
            'signalstatus'=> $request->signalstatus,
            ]);
        
     return redirect()->back()->with('success', 'signal action added Successful!');
}

public function saveuser(Request $request){

    $validated = $request->validate([
        'name' => 'required|max:255',
        'username'=> 'required|unique:users,username',
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|min:8|confirmed',
        'photo' => 'mimes:jpg,jpeg,png|max:4000|image',
    ]);

    $strtxt = $this->RandomStringGenerator(6);

        $thisid = DB::table('users')->insertGetId([
            'name'=>$request['name'],
            'email'=>$request['email'],
            'phone'=>$request['phone'],
            'ref_by'=>NULL,
            'username'=> $request['username'],
            'password' => Hash::make($request->password),
            'created_at'=>\Carbon\Carbon::now(),
            'updated_at'=>\Carbon\Carbon::now(),
            'lastname'=>$request['lastname'],
            'middlename'=> $request['middlename'],
            'accounttype' => $request['accounttype'],
            'pin' =>$request['pin'],
            'dob'=>$request['dob'],
            'curr' => "USD",
            's_curr' => "$",
            'country'=>$request['country'],
            'address'=>$request['address'],
            'usernumber'=> $request['usernumber'],
            'code1'  => $request['code1'],
            'code2'=> $request['code2'],
            'code3' => $request['code3'],
            'code4' => $request['code4'],
            'code5' => $request['code5'],
            'account_verify' =>'Verified',
            'email_verified_at' => \Carbon\Carbon::now(),
            'account_bal' => $request['balance'] ?? 0,
            'status' => 'active',
            'account_status' => 'active',

           
        ]); 
     
    //assign referal link to user
    $settings=Settings::where('id', '=', '1')->first();
    $user = User::where('id', $thisid)->first();

    User::where('id', $thisid)
    ->update([
        'ref_link' => $settings->site_address.'/ref/'.$user->username,


    ]);
    $this->auditAdminAction('admin.user.created', 'Created a new user account from the admin panel.', $user, [
        'email' => $user->email,
        'username' => $user->username,
        'opening_balance' => $request['balance'] ?? 0,
    ]);
    
    if($request->hasfile('photo')){

        $document1 = $request->file('photo');
        $filename1 = $document1->getClientOriginalName();
        $ext = array_pop(explode(".", $filename1));
        $whitelist = array('jpeg','jpg','png');

        if (in_array($ext, $whitelist)) {

              $cardname = $strtxt . $filename1 . time();
              // save to storage/app/uploads as the new $filename
              $path = $document1->storeAs('public/photos', $cardname);
          

        } else {
          return redirect()->back()
          ->with('message', 'Unaccepted Profile Image Uploaded, try renaming the image file');
        }
      
    //update user photo path
    User::where('id',$thisid)
    ->update([
        'profile_photo_path' => $cardname,
       
    ]);
  }

    
    return redirect()->back()->with('success', 'User Registered Sucessful!');
}

//changing user profile image
 
 
 
 function profileimage(Request $request){
    
    $user = User::where('id', $request->id)->first();
    $this->validate($request, [
        'photo' => 'mimes:jpg,jpeg,png|max:4000|image',
    ]);
    
    

    $strtxt = $this->RandomStringGenerator(6);
    
    if($request->hasfile('photo')){

        $document1 = $request->file('photo');
        $filename1 = $document1->getClientOriginalName();
        $ext = array_pop(explode(".", $filename1));
        $whitelist = array('jpeg','jpg','png');

        if (in_array($ext, $whitelist)) {

              $cardname = $strtxt . $filename1 . time();
              // save to storage/app/uploads as the new $filename
              $path = $document1->storeAs('public/photos', $cardname);
          

        } else {
          return redirect()->back()
          ->with('message', 'Unaccepted Profile Image Uploaded, try renaming the image file');
        }
     
    //update user
    User::where('id',$request->user_id)
    ->update([
        'profile_photo_path' => $cardname,
       
    ]);
  }
    return redirect()->back()
        ->with('success', 'Action Sucessful!Profile Photo Uploaded Successfully.');
    
 }



function RandomStringGenerator($n)
{
    $generated_string = "";
    $domain = "12345678900123456789023456789034567890456789056789067890890";
    $len = strlen($domain);
    for ($i = 0; $i < $n; $i++) {
        $index = rand(0, $len - 1);
        $generated_string = $generated_string . $domain[$index];
    }
    // Return the random generated string 
    return $generated_string;
}

// Toggle Two-Factor Authentication for a user
public function toggle2fa(Request $request)
{
    $user = User::findOrFail($request->user_id);
    
    // Toggle the two-factor authentication status
    $user->two_factor_enabled = !$user->two_factor_enabled;
    
    // If disabling 2FA, clear the code and expiry
    if (!$user->two_factor_enabled) {
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
    }
    
    $user->save();
    
    $status = $user->two_factor_enabled ? 'enabled' : 'disabled';
    
     return redirect()->back()->with('success', "Two-Factor Authentication has been {$status} for {$user->name}.");
}
}
