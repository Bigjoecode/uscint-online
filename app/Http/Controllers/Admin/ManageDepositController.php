<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Settings;
use App\Models\Deposit;
use App\Models\Tp_Transaction;
use App\Mail\DepositStatus;
use App\Traits\PingServer;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ManageDepositController extends Controller
{
    use PingServer;

    //Delete deposit
    public function deldeposit($id)
    {
        $deposit = Deposit::where('id', $id)->first();
        if (!$deposit) {
            return redirect()->route('mdeposits')->with('message', 'Deposit record not found.');
        }

        Storage::disk('public')->delete($deposit->proof);
        Deposit::where('id', $id)->delete();
        $this->auditAdminAction(
            'admin.deposit.deleted',
            'Deleted a user deposit record.',
            $deposit,
            [
                'user_id' => $deposit->user,
                'amount' => $deposit->amount,
                'status' => $deposit->status,
            ]
        );
        return redirect()->back()->with('success', 'Deposit history has been deleted!');
    }

    //process deposits
    public function pdeposit($id)
    {
        $deposit = Deposit::find($id);

        if (!$deposit) {
            return redirect()->route('mdeposits')->with('message', 'Deposit record not found.');
        }

        if ($deposit->status === 'Processed') {
            return redirect()->route('mdeposits')->with('success', 'This deposit has already been processed.');
        }

        $user = User::find($deposit->user);

        if (!$user) {
            return redirect()->route('mdeposits')->with('message', 'The user attached to this deposit could not be found.');
        }

        $settings = Settings::find(1);

        if (!$settings) {
            return redirect()->route('mdeposits')->with('message', 'Application settings could not be loaded.');
        }

        try {
            $this->callServer('earnings', '/process-deposit', [
                'referral_commission' => $settings->referral_commission,
                'amount' => $deposit->amount,
                'account_bal' => $user->account_bal,
                'depositBonus' => $settings->deposit_bonus,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Deposit sync server call failed during admin processing.', [
                'deposit_id' => $deposit->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            DB::transaction(function () use ($deposit, $user, $settings) {
                if ($deposit->user != $user->id) {
                    throw new \RuntimeException('Deposit user mismatch.');
                }

                Deposit::where('id', $deposit->id)->update([
                    'status' => 'Processed',
                ]);

                User::where('id', $user->id)->update([
                    'account_bal' => $user->account_bal + $deposit->amount,
                    'cstatus' => 'Customer',
                ]);

                NotificationHelper::create(
                    $user,
                    'Your deposit of ' . $settings->currency . $deposit->amount . ' has been approved and credited to your account.',
                    'Deposit Approved',
                    'success',
                    'check-circle',
                    route('deposits')
                );

                $earnings = $settings->referral_commission * $deposit->amount / 100;

                if (!empty($user->ref_by)) {
                    $agent = User::find($user->ref_by);

                    if ($agent) {
                        User::where('id', $user->ref_by)->update([
                            'account_bal' => $agent->account_bal + $earnings,
                            'ref_bonus' => $agent->ref_bonus + $earnings,
                        ]);

                        Tp_Transaction::create([
                            'user' => $user->ref_by,
                            'plan' => "Credit",
                            'amount' => $earnings,
                            'type' => "Ref_bonus",
                        ]);

                        $this->getAncestors(User::all(), $deposit->amount, $user->id);
                    }
                }
            });
        } catch (\Throwable $e) {
            Log::error('Failed to process admin deposit approval.', [
                'deposit_id' => $deposit->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('mdeposits')->with('message', 'Deposit could not be processed right now. Please try again.');
        }

        $this->safeMailTo($user->email, new DepositStatus($deposit, $user, 'Your Deposit have been Confirmed', false), [
            'deposit_id' => $deposit->id,
            'user_id' => $user->id,
            'action' => 'admin_process_deposit',
        ]);

        $this->auditAdminAction(
            'admin.deposit.processed',
            'Processed and approved a user deposit.',
            $deposit,
            [
                'user_id' => $user->id,
                'amount' => $deposit->amount,
                'status' => 'Processed',
            ]
        );

        return redirect()->route('mdeposits')->with('success', 'Action Sucessful!');
    }


    public function viewdepositimage($id)
    {
        $deposit = Deposit::where('id', $id)->first();
        if (!$deposit) {
            return redirect()->route('mdeposits')->with('message', 'Deposit record not found.');
        }

        return view('admin.Deposits.depositimg', [
            'deposit' => $deposit,
            'title' => 'View Deposit Screenshot',
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
    }


    //Get uplines
    function getAncestors($array, $deposit_amount, $parent = 0, $level = 0)
    {
        $referedMembers = '';
        $parent = User::where('id', $parent)->first();

        foreach ($array as $entry) {
            if ($entry->id == $parent->ref_by) {
                //get settings 
                $settings = Settings::where('id', '=', '1')->first();

                if ($level == 1) {
                    $earnings = $settings->referral_commission1 * $deposit_amount / 100;
                    //add earnings to ancestor balance
                    User::where('id', $entry->id)
                        ->update([
                            'account_bal' => $entry->account_bal + $earnings,
                            'ref_bonus' => $entry->ref_bonus + $earnings,
                        ]);

                    //create history
                    Tp_Transaction::create([
                        'user' => $entry->id,
                        'plan' => "Credit",
                        'amount' => $earnings,
                        'type' => "Ref_bonus",
                    ]);
                } elseif ($level == 2) {
                    $earnings = $settings->referral_commission2 * $deposit_amount / 100;
                    //add earnings to ancestor balance
                    User::where('id', $entry->id)
                        ->update([
                            'account_bal' => $entry->account_bal + $earnings,
                            'ref_bonus' => $entry->ref_bonus + $earnings,
                        ]);

                    //create history
                    Tp_Transaction::create([
                        'user' => $entry->id,
                        'plan' => "Credit",
                        'amount' => $earnings,
                        'type' => "Ref_bonus",
                    ]);
                } elseif ($level == 3) {
                    $earnings = $settings->referral_commission3 * $deposit_amount / 100;
                    //add earnings to ancestor balance
                    User::where('id', $entry->id)
                        ->update([
                            'account_bal' => $entry->account_bal + $earnings,
                            'ref_bonus' => $entry->ref_bonus + $earnings,
                        ]);

                    //create history
                    Tp_Transaction::create([
                        'user' => $entry->id,
                        'plan' => "Credit",
                        'amount' => $earnings,
                        'type' => "Ref_bonus",
                    ]);
                } elseif ($level == 4) {
                    $earnings = $settings->referral_commission4 * $deposit_amount / 100;
                    //add earnings to ancestor balance
                    User::where('id', $entry->id)
                        ->update([
                            'account_bal' => $entry->account_bal + $earnings,
                            'ref_bonus' => $entry->ref_bonus + $earnings,
                        ]);

                    //create history
                    Tp_Transaction::create([
                        'user' => $entry->id,
                        'plan' => "Credit",
                        'amount' => $earnings,
                        'type' => "Ref_bonus",
                    ]);
                } elseif ($level == 5) {
                    $earnings = $settings->referral_commission5 * $deposit_amount / 100;
                    //add earnings to ancestor balance
                    User::where('id', $entry->id)
                        ->update([
                            'account_bal' => $entry->account_bal + $earnings,
                            'ref_bonus' => $entry->ref_bonus + $earnings,
                        ]);

                    //create history
                    Tp_Transaction::create([
                        'user' => $entry->id,
                        'plan' => "Credit",
                        'amount' => $earnings,
                        'type' => "Ref_bonus",
                    ]);
                }

                if ($level == 6) {
                    break;
                }

                //$referedMembers .= '- ' . $entry->name . '- Level: '. $level. '- Commission: '.$earnings.'<br/>';
                $referedMembers .= $this->getAncestors($array, $deposit_amount, $entry->id, $level + 1);
            }
        }
        return $referedMembers;
    }

    // for front end content management
    function RandomStringGenerator($n)
    {
        $generated_string = "";
        $domain = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
        $len = strlen($domain);
        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, $len - 1);
            $generated_string = $generated_string . $domain[$index];
        }
        // Return the random generated string 
        return $generated_string;
    }
}
