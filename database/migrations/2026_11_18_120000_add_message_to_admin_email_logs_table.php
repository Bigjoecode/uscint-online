<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('admin_email_logs', 'message')) {
            return;
        }

        Schema::table('admin_email_logs', function (Blueprint $table) {
            $table->longText('message')->nullable()->after('subject');
        });
    }

    public function down()
    {
        Schema::table('admin_email_logs', function (Blueprint $table) {
            $table->dropColumn('message');
        });
    }
};
