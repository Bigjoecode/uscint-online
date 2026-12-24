<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Settings;
use App\Models\Paystack;
use App\Models\SettingsCont;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $settings = Settings::where('id', '1')->first();
        $paystack = Schema::hasTable('paystacks') ? Paystack::where('id', '1')->first() : null;
        $settings2 = Schema::hasTable('settings_conts') ? SettingsCont::find(1) : null;

        if (!$settings) {
            return;
        }


        if ($settings->install_type == 'Sub-Folder') {
            $urls = explode('/', $settings->site_address);
            $assetUrl = '/' . end($urls);
        } else {
            $assetUrl = null;
        }

        $defaultMailer = in_array($settings->mail_server, ['smtp', 'sendmail', 'mailgun', 'ses', 'postmark', 'log', 'array'], true)
            ? $settings->mail_server
            : env('MAIL_MAILER', 'smtp');

        // Set configuration values at run time
        config([
            'captcha.secret' => $settings->capt_secret,
            'captcha.sitekey' => $settings->capt_sitekey,
            'services.google.client_id' =>  $settings->google_id,
            'services.google.client_secret' =>  $settings->google_secret,
            'services.google.redirect' =>  $settings->google_redirect,
            'mail.mailers.smtp.host' =>  env('MAIL_HOST') ?: $settings->smtp_host,
            'mail.mailers.smtp.port' =>  env('MAIL_PORT') ?: $settings->smtp_port,
            'mail.mailers.smtp.encryption' =>  env('MAIL_ENCRYPTION') ?: $settings->smtp_encrypt,
            'mail.mailers.smtp.username' =>  env('MAIL_USERNAME') ?: $settings->smtp_user,
            'mail.mailers.smtp.password' =>  env('MAIL_PASSWORD') ?: $settings->smtp_password,
            'mail.default' => $defaultMailer,
            'mail.from.address' => env('MAIL_FROM_ADDRESS') ?: $settings->emailfrom,
            // The configured app setting is the source of truth; .env is only a fallback.
            'mail.from.name' => $settings->emailfromname ?: env('MAIL_FROM_NAME'),
            'app.timezone' => $settings->timezone,
            'app.name' => $settings->site_name,
            'app.url' => $settings->site_address,
            'paystack.publicKey' => optional($paystack)->paystack_public_key,
            'paystack.secretKey' => optional($paystack)->paystack_secret_key,
            'paystack.paymentUrl' => optional($paystack)->paystack_url,
            'paystack.merchantEmail' => optional($paystack)->paystack_email,
            'livewire.asset_url' => $assetUrl,
            'flutterwave.publicKey' => optional($settings2)->flw_public_key,
            'flutterwave.secretKey' => optional($settings2)->flw_secret_key,
            'flutterwave.secretHash' => optional($settings2)->flw_secret_hash,
            'services.telegram-bot-api.token' =>  optional($settings2)->telegram_bot_api,
        ]);
    }
}
