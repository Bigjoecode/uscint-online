<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ConvertUserMoneyColumnsToDecimal extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY account_bal DECIMAL(20,2) NOT NULL DEFAULT 0.00");
        DB::statement("ALTER TABLE users MODIFY roi DECIMAL(20,2) NOT NULL DEFAULT 0.00");
        DB::statement("ALTER TABLE users MODIFY bonus DECIMAL(20,2) NOT NULL DEFAULT 0.00");
        DB::statement("ALTER TABLE users MODIFY ref_bonus DECIMAL(20,2) NOT NULL DEFAULT 0.00");
        DB::statement("ALTER TABLE users MODIFY signup_bonus DECIMAL(20,2) NULL DEFAULT NULL");
        DB::statement("ALTER TABLE users MODIFY bonus_released DECIMAL(20,2) NOT NULL DEFAULT 0.00");
    }

    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY account_bal INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE users MODIFY roi INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE users MODIFY bonus INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE users MODIFY ref_bonus INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE users MODIFY signup_bonus INT NULL DEFAULT NULL");
        DB::statement("ALTER TABLE users MODIFY bonus_released INT NOT NULL DEFAULT 0");
    }
}
