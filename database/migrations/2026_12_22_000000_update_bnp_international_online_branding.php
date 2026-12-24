<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateBnpInternationalOnlineBranding extends Migration
{
    public function up()
    {
        DB::table('settings')->updateOrInsert(
            ['id' => 1],
            [
                'site_name' => 'BNP International Online',
                'site_address' => 'https://bnpersonalonline.com',
                'site_title' => 'BNP International Online',
                'description' => 'BNP International Online provides online account access and related services for personal and business clients.',
                'keywords' => 'BNP International Online, online account access, personal accounts, business accounts',
            ]
        );
    }

    public function down()
    {
        DB::table('settings')->where('id', 1)->update([
            'site_name' => 'xsefton',
            'site_title' => 'Welcome to Remedygrandpro',
            'description' => null,
            'keywords' => 'online bank',
            'address' => '55 Aylmer Road, East Finchley, London, United Kingdom, N2 0AT',
        ]);
    }
}
