<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveUnsupportedSettingsClaims extends Migration
{
    public function up()
    {
        DB::table('settings')->where('id', 1)->update([
            'site_address' => 'https://bnpersonalonline.com',
            'site_title' => 'BNP International Online',
            'description' => 'BNP International Online provides online account access and related services for personal and business clients.',
            'keywords' => 'BNP International Online, online account access, personal accounts, business accounts',
        ]);

        if (Schema::hasColumn('settings', 'address')) {
            DB::table('settings')->where('id', 1)->update(['address' => null]);
        }
    }

    public function down()
    {
        // Keep current public-facing settings when rolling this cleanup back.
    }
}
