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
                'site_title' => 'Secure International Banking in Geneva',
                'description' => 'BNP International Online provides secure, convenient international banking services for personal and business clients from Geneva, Switzerland.',
                'keywords' => 'BNP International Online, international banking, online banking, personal banking, business banking, Geneva banking, Switzerland banking',
                'address' => 'Esplanade de Pont-Rouge 9A, 1212 Grand-Lancy (Geneva), Switzerland',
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
