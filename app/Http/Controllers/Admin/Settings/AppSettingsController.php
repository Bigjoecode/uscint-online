<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\SettingsCont;
use Illuminate\Support\Facades\Storage;

class AppSettingsController extends Controller
{
    private function updateEnvValue(string $key, ?string $value): void
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath) || $value === null) {
            return;
        }

        $envContent = file_get_contents($envPath);
        $escapedValue = preg_match('/^[A-Za-z0-9_:\\.\\-@]+$/', $value)
            ? $value
            : "'".str_replace("'", "\\'", $value)."'";

        $pattern = "/^".preg_quote($key, '/')."=.*/m";
        $replacement = $key.'='.$escapedValue;

        if (preg_match($pattern, $envContent)) {
            $envContent = preg_replace($pattern, $replacement, $envContent);
        } else {
            $envContent .= PHP_EOL.$replacement;
        }

        file_put_contents($envPath, $envContent);
    }

    // Return view
    public function appsettingshow()
    {
        $live_timezones = timezone_identifiers_list();
        include 'currencies.php';
        return view('admin.Settings.AppSettings.show', [
            'title' => 'Website information settings',
            'timezones' => $live_timezones,
            'currencies' => $currencies,
            'timezone' => config('app.timezone'),
            'settings' => Settings::where('id', '=', '1')->first(),
        ]);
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

    // updatertransfercodes
    public function updatertransfercodes(Request $request){
        Settings::where('id', '1')
            ->update([
                'code1'=> $request->code1,
                'code2'=> $request->code2,
                'code3'=> $request->code3,
                'code4'=> $request->code4,
                'code5'=> $request->code5,
                'code1status' => $request->code1status,
                'code2status' => $request->code2status,
                'code3status' => $request->code3status,
                'code4status' => $request->code4status,
                'code5status' => $request->code5status,
                'code1message'=> $request->code1message,
                'code2message'=> $request->code2message,
                'code3message'=> $request->code3message,
                'code4message'=> $request->code4message,
                'code5message'=> $request->code5message,
                'otp'=>$request->otp,
            ]);

            $this->auditAdminAction(
                'admin.settings.transfer_codes.updated',
                'Updated transfer code settings.',
                Settings::find(1),
                [
                    'code1' => $request->code1,
                    'code2' => $request->code2,
                    'code3' => $request->code3,
                    'code4' => $request->code4,
                    'code5' => $request->code5,
                ]
            );

            return redirect()->back()->with('success', 'Settings Saved successfully');
    }
    // update wensite information
    public function updatewebinfo(Request $request)
    {
        $this->validate($request, [
            'logo' => 'mimes:jpg,jpeg,png|max:500|image',
            'favicon' => 'mimes:jpg,jpeg,png,ico|max:500',
        ]);

        $settings = Settings::where('id', '=', '1')->first();

        if ($request->hasfile('logo')) {
            $file = $request->file('logo');
            Storage::disk('public')->delete($settings->logo);
            $path = $file->store('photos', 'public');
        } else {
            $path  = $settings->logo;
        }

        if ($request->hasfile('favicon')) {
            $favfile = $request->file('favicon');
            Storage::disk('public')->delete($settings->favicon);
            $pathfav = $favfile->store('photos', 'public');
        } else {
            $pathfav = $settings->favicon;
        }
        
        Settings::where('id', '1')
            ->update([
                'newupdate' => $request['update'],
                'site_name' => $request['site_name'],
                'description' => $request['description'],
                'keywords' => $request['keywords'],
                'timezone' => $request['timezone'],
                'site_title' => $request['site_title'],
                'install_type' => $request['install_type'],
                'logo' => $path,
                'merchant_key' => $request->merchant_key,
                'favicon' => $pathfav,
                'tawk_to' => strip_tags($request['tawk_to']),
                'site_address' => $request['site_address'],
                'welcome_message' => $request->welcome_message,
                'whatsapp'=> $request->whatsapp,
                'tido'=> $request->tido,
                'address'=> $request->address,
                'sms'=> $request->sms,
                
            ]);

        $moreset = SettingsCont::find(1);
        $moreset->purchase_code = $request->purchase_code;
        $moreset->save();

        $this->auditAdminAction(
            'admin.settings.website_info.updated',
            'Updated website information settings.',
            Settings::find(1),
            [
                'site_name' => $request['site_name'],
                'site_address' => $request['site_address'],
                'timezone' => $request['timezone'],
            ]
        );

        return redirect()->back()->with('success', 'Settings Saved successfully');
    }



    public function updatepreference(Request $request)
    {

        if ($request->return_capital == 'true') {
            $return_capital = true;
        } else {
            $return_capital = false;
        }

        Settings::where('id', 1)->update([
            'contact_email' => $request['contact_email'],
            'currency' => $request['currency'],
            's_currency' => $request['s_currency'],
            'weekend_trade' => $request['weekend_trade'],
            'location' => $request['location'],
            'trade_mode' => $request['trade_mode'],
            'enable_verification' => $request['enail_verify'],
            'google_translate' => $request['googlet'],
            'enable_kyc' => $request['enable_kyc'],
            'enable_kyc_registration' => $request['enable_kyc_registration'],
            'captcha' => $request['captcha'],
            'enable_with' => $request['withdraw'],
            'return_capital' => $return_capital,
            'enable_social_login' => $request['social'],
            'enable_annoc' => $request['annouc'],
            'redirect_url' => $request->redirect_url,
            'should_cancel_plan' => $request->should_cancel_plan,
        ]);

        $this->auditAdminAction(
            'admin.settings.preference.updated',
            'Updated application preference settings.',
            Settings::find(1),
            [
                'currency' => $request['currency'],
                'contact_email' => $request['contact_email'],
                'enable_kyc' => $request['enable_kyc'],
                'enable_verification' => $request['enail_verify'],
            ]
        );

        return response()->json(['status' => 200, 'success' => 'Settings Saved successfully']);
    }

    // Update email preference
    public function updateemail(Request $request)
    {
        Settings::where('id', ' 1')
            ->update([
                'mail_server' => $request['server'],
                'emailfrom' => $request['emailfrom'],
                'emailfromname' => $request['emailfromname'],
                'smtp_host' => $request['smtp_host'],
                'smtp_port' => $request['smtp_port'],
                'smtp_encrypt' => $request['smtp_encrypt'],
                'smtp_user' => $request['smtp_user'],
                'smtp_password' => null,
                'google_id' => $request['google_id'],
                'google_secret' => $request['google_secret'],
                'google_redirect' => $request['google_redirect'],
                'capt_secret' => $request['capt_secret'],
                'capt_sitekey' => $request['capt_sitekey'],
            ]);

        $this->updateEnvValue('MAIL_MAILER', $request['server']);
        $this->updateEnvValue('MAIL_FROM_ADDRESS', $request['emailfrom']);
        $this->updateEnvValue('MAIL_FROM_NAME', $request['emailfromname']);
        $this->updateEnvValue('MAIL_HOST', $request['smtp_host']);
        $this->updateEnvValue('MAIL_PORT', $request['smtp_port']);
        $this->updateEnvValue('MAIL_ENCRYPTION', $request['smtp_encrypt']);
        $this->updateEnvValue('MAIL_USERNAME', $request['smtp_user']);

        if (filled($request['smtp_password'])) {
            $this->updateEnvValue('MAIL_PASSWORD', $request['smtp_password']);
        }

        $this->auditAdminAction(
            'admin.settings.email.updated',
            'Updated admin email and SMTP settings.',
            Settings::find(1),
            [
                'mail_server' => $request['server'],
                'smtp_host' => $request['smtp_host'],
                'smtp_port' => $request['smtp_port'],
                'smtp_user' => $request['smtp_user'],
                'smtp_password_rotated' => filled($request['smtp_password']),
            ]
        );

        return response()->json(['status' => 200, 'success' => 'Settings Saved successfully']);
        //return redirect()->back()->with('message', 'Action Sucessful');
    }
}
