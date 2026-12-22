<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'signup_bonus_claimed')) {
            DB::statement("ALTER TABLE users ADD signup_bonus_claimed TINYINT(1) NOT NULL DEFAULT 0 AFTER signup_bonus");
            DB::statement("UPDATE users SET signup_bonus_claimed = 1 WHERE signup_bonus IS NOT NULL AND signup_bonus > 0");
        }

        $this->modifyColumn('deposits', 'amount', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('withdrawals', 'amount', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('withdrawals', 'to_deduct', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('withdrawals', 'bal', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('plans', 'price', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('plans', 'min_price', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('plans', 'max_price', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('plans', 'gift', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('plans', 'minr', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('plans', 'maxr', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('plans', 'increment_amount', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('user_plans', 'amount', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('user_plans', 'profit_earned', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('wdmethods', 'minimum', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('wdmethods', 'maximum', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('wdmethods', 'charges_amount', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('cp_transactions', 'amount_paid', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('tp__transactions', 'amount', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('settings', 'referral_commission', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'referral_commission1', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'referral_commission2', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'referral_commission3', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'referral_commission4', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'referral_commission5', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'signup_bonus', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('settings', 'deposit_bonus', 'DECIMAL(10,2) NOT NULL DEFAULT 0.00');
        $this->modifyColumn('settings', 'commission_fee', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings', 'monthlyfee', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('settings', 'quarterlyfee', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('settings', 'yearlyfee', 'DECIMAL(30,2) NULL');

        $this->modifyColumn('settings_conts', 'fee', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings_conts', 'currency_rate', 'DECIMAL(20,8) NULL');
        $this->modifyColumn('settings_conts', 'minamt', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('settings_conts', 'min_transfer', 'DECIMAL(30,2) NULL');
        $this->modifyColumn('settings_conts', 'transfer_charges', 'DECIMAL(10,2) NULL');
        $this->modifyColumn('settings_conts', 'commission_p2p', 'DECIMAL(10,2) NULL');

        foreach (['btc', 'eth', 'ltc', 'xrp', 'link', 'bnb', 'aave', 'usdt', 'xlm', 'bch', 'ada'] as $coinColumn) {
            $this->modifyColumn('crypto_accounts', $coinColumn, 'DECIMAL(24,8) NULL');
        }

        $this->modifyColumn('crypto_records', 'amount', 'DECIMAL(24,8) NULL');
        $this->modifyColumn('crypto_records', 'quantity', 'DECIMAL(24,8) NULL');
    }

    public function down()
    {
        $this->modifyColumn('deposits', 'amount', 'VARCHAR(255) NULL');

        $this->modifyColumn('withdrawals', 'amount', 'VARCHAR(255) NULL');
        $this->modifyColumn('withdrawals', 'to_deduct', 'VARCHAR(255) NULL');
        $this->modifyColumn('withdrawals', 'bal', 'VARCHAR(255) NULL');

        $this->modifyColumn('plans', 'price', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'min_price', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'max_price', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'gift', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'minr', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'maxr', 'VARCHAR(255) NULL');
        $this->modifyColumn('plans', 'increment_amount', 'VARCHAR(255) NULL');

        $this->modifyColumn('user_plans', 'amount', 'VARCHAR(255) NULL');
        $this->modifyColumn('user_plans', 'profit_earned', 'FLOAT NULL');

        $this->modifyColumn('wdmethods', 'minimum', 'VARCHAR(255) NULL');
        $this->modifyColumn('wdmethods', 'maximum', 'VARCHAR(255) NULL');
        $this->modifyColumn('wdmethods', 'charges_amount', 'VARCHAR(255) NULL');

        $this->modifyColumn('cp_transactions', 'amount_paid', 'VARCHAR(255) NULL');
        $this->modifyColumn('tp__transactions', 'amount', 'VARCHAR(255) NULL');

        $this->modifyColumn('settings', 'referral_commission', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'referral_commission1', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'referral_commission2', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'referral_commission3', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'referral_commission4', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'referral_commission5', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'signup_bonus', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'deposit_bonus', 'INT NOT NULL DEFAULT 0');
        $this->modifyColumn('settings', 'commission_fee', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'monthlyfee', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'quarterlyfee', 'VARCHAR(255) NULL');
        $this->modifyColumn('settings', 'yearlyfee', 'VARCHAR(255) NULL');

        $this->modifyColumn('settings_conts', 'fee', 'FLOAT NULL');
        $this->modifyColumn('settings_conts', 'currency_rate', 'INT NULL');
        $this->modifyColumn('settings_conts', 'minamt', 'INT NULL');
        $this->modifyColumn('settings_conts', 'min_transfer', 'INT NULL');
        $this->modifyColumn('settings_conts', 'transfer_charges', 'INT NULL');
        $this->modifyColumn('settings_conts', 'commission_p2p', 'FLOAT NULL');

        foreach (['btc', 'eth', 'ltc', 'xrp', 'link', 'bnb', 'aave', 'usdt', 'xlm', 'bch', 'ada'] as $coinColumn) {
            $this->modifyColumn('crypto_accounts', $coinColumn, 'FLOAT NULL');
        }

        $this->modifyColumn('crypto_records', 'amount', 'DOUBLE(8,2) NULL');
        $this->modifyColumn('crypto_records', 'quantity', 'DOUBLE(8,2) NULL');

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'signup_bonus_claimed')) {
            DB::statement("ALTER TABLE users DROP COLUMN signup_bonus_claimed");
        }
    }

    private function modifyColumn(string $table, string $column, string $definition): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        DB::statement(sprintf('ALTER TABLE `%s` MODIFY `%s` %s', $table, $column, $definition));
    }
};
