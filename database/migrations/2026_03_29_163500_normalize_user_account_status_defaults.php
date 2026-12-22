<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'account_status')) {
            return;
        }

        DB::statement("UPDATE users SET account_status = 'active' WHERE account_status IS NULL OR TRIM(account_status) = ''");
        DB::statement("ALTER TABLE users MODIFY account_status VARCHAR(255) NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'account_status')) {
            return;
        }

        DB::statement("ALTER TABLE users MODIFY account_status VARCHAR(255) NULL DEFAULT NULL");
    }
};
