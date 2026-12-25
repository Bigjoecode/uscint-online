<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('admin_email_logs')) {
            return;
        }

        Schema::create('admin_email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('email_type', 40);
            $table->string('recipient_email')->nullable();
            $table->unsignedInteger('recipient_count')->default(1);
            $table->string('subject');
            $table->string('status', 20);
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_email_logs');
    }
};
