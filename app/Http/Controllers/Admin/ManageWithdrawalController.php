<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Wdmethod;
use App\Models\Withdrawal;
use App\Mail\NewNotification;
use App\Traits\PingServer;
use App\Helpers\NotificationHelper;

class ManageWithdrawalController extends Controller
{
    use PingServer;

    public function delwithdrawal($id)
    {
        $withdrawal = Withdrawal::where('id', $id)->first();

        if (!$withdrawal) {
            return redirect()->route('mwithdrawals')->with('message', 'Transfer record not found.');
        }

        $this->auditAdminAction(
            'admin.withdrawal.deleted',
            'Deleted a transfer/withdrawal record.',
            $withdrawal,
            [
                'user_id' => $withdrawal->user,
                'amount' => $withdrawal->amount,
                'payment_mode' => $withdrawal->payment_mode,
                'status' => $withdrawal->status,
            ]
        );

        $withdrawal->delete();

        return redirect()->back()->with('success', 'Transfer record has been deleted!');
    }

    //process withdrawals
    public function pwithdrawal(Request $request)
    {
        $withdrawal=Withdrawal::where('id',$request->id)->first();
        if (!$withdrawal) {
            return redirect()->route('mwithdrawals')->with('message', 'Withdrawal record not found.');
        }

        $user=User::where('id',$withdrawal->user)->first();
        if (!$user) {
            return redirect()->route('mwithdrawals')->with('message', 'The user attached to this withdrawal could not be found.');
        }
       
        if($request->date!=' '){
         $created_at = $request->date;
         
        }else{
         $created_at = $withdrawal->created_at;
        }
   
        if ($request->action == "Paid") {
            Withdrawal::where('id',$request->id)
            ->update([
                'status' => 'Processed',
                'created_at'=> $created_at,
            ]);

            // Create notification for successful withdrawal
            NotificationHelper::create(
                $user,
                'Your withdrawal request of ' . $withdrawal->amount . ' via ' . $withdrawal->payment_mode . ' has been processed and approved.',
                'Withdrawal Approved',
                'success',
                'check-circle',
                route('withdrawalsdeposits')
            );

            $settings=Settings::where('id', '=', '1')->first();
            $message = "Your transfer request has been approved.\n\n"
                . "Details of the transaction are shown below;\n\n"
                . "Payment Method: {$withdrawal->payment_mode}\n\n"
                . "Account Name: {$withdrawal->accountname}\n\n"
                . "Total Amount: {$settings->currency}{$withdrawal->amount}\n\n"
                . "Date: " . now()->toDayDateTimeString() . "\n\n"
                . "Status: Processed";

            $this->safeMailTo($user->email, new NewNotification($message, 'Successful Transfer', $user->name), [
                'user_id' => $user->id,
                'withdrawal_id' => $withdrawal->id,
                'action' => 'admin_withdrawal_paid',
            ]);

            $this->auditAdminAction(
                'admin.withdrawal.processed',
                'Marked a withdrawal as processed.',
                $withdrawal,
                [
                    'user_id' => $user->id,
                    'amount' => $withdrawal->amount,
                    'payment_mode' => $withdrawal->payment_mode,
                ]
            );
        }elseif($request->action == "On-hold"){
            Withdrawal::where('id',$request->id)
            ->update([
                'status' => 'On-hold',
                'created_at'=> $created_at,
            ]);

            // Create notification for on-hold withdrawal
            NotificationHelper::create(
                $user,
                'Your withdrawal request of ' . $withdrawal->amount . ' via ' . $withdrawal->payment_mode . ' has been placed on hold. Please contact support for more information.',
                'Withdrawal On Hold',
                'warning',
                'alert-triangle',
                route('withdrawalsdeposits')
            );

            $settings=Settings::where('id', '=', '1')->first();
            $message = "Your transfer request is currently on hold.\n\n"
                . "Details of the transaction are shown below;\n\n"
                . "Payment Method: {$withdrawal->payment_mode}\n\n"
                . "Account Name: {$withdrawal->accountname}\n\n"
                . "Total Amount: {$settings->currency}{$withdrawal->amount}\n\n"
                . "Date: " . now()->toDayDateTimeString() . "\n\n"
                . "Status: On-hold\n\n"
                . "Support Contact: {$settings->contact_email}";
     
            $this->safeMailTo($user->email, new NewNotification($message, 'On-hold transfer Transction', $user->name), [
                'user_id' => $user->id,
                'withdrawal_id' => $withdrawal->id,
                'action' => 'admin_withdrawal_on_hold',
            ]);

            $this->auditAdminAction(
                'admin.withdrawal.on_hold',
                'Placed a withdrawal on hold.',
                $withdrawal,
                [
                    'user_id' => $user->id,
                    'amount' => $withdrawal->amount,
                    'payment_mode' => $withdrawal->payment_mode,
                ]
            );
        }
        else {

            if($withdrawal->user==$user->id){
                User::where('id',$user->id)
                ->update([
                    'account_bal' => $user->account_bal+$withdrawal->to_deduct,
                ]); 
               
               Withdrawal::where('id',$request->id)
            ->update([
                'status' => 'Rejected',
                'created_at'=> $created_at,
            ]);

                // Create notification for rejected withdrawal
                NotificationHelper::create(
                    $user,
                    'Your withdrawal request of ' . $withdrawal->amount . ' via ' . $withdrawal->payment_mode . ' has been rejected. The funds have been returned to your account.',
                    'Withdrawal Rejected',
                    'danger',
                    'x-circle',
                    route('withdrawalsdeposits')
                );

                if ($request->emailsend == "true") {
                    $this->safeMailTo($user->email, new NewNotification($request->reason,$request->subject, $user->name), [
                        'user_id' => $user->id,
                        'withdrawal_id' => $withdrawal->id,
                        'action' => 'admin_withdrawal_rejected',
                    ]);
                }

                $this->auditAdminAction(
                    'admin.withdrawal.rejected',
                    'Rejected a withdrawal and returned funds to the user.',
                    $withdrawal,
                    [
                        'user_id' => $user->id,
                        'amount' => $withdrawal->amount,
                        'refunded_amount' => $withdrawal->to_deduct,
                        'payment_mode' => $withdrawal->payment_mode,
                    ]
                );
                
              }
            
        }

        return redirect()->route('mwithdrawals')->with('success', 'Action Sucessful!');
    }

    
    public function processwithdraw($id){
         $with = Withdrawal::where('id',$id)->first();
         if (!$with) {
            return redirect()->route('mwithdrawals')->with('message', 'Withdrawal record not found.');
         }

         $method = Wdmethod::where('name', $with->payment_mode)->first();
         $user = User::where('id', $with->user)->first();
        return view('admin.Withdrawals.pwithrdawal',[
            'withdrawal' => $with,
            'method' => $method,
            'user' => $user,
            'title'=>'Process withdrawal Request',
        ]);
    }
}
