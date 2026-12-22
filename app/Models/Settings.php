<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

    protected $casts = [
        'return_capital' => 'boolean',
        'should_cancel_plan' => 'boolean',
        'modules' => 'array',
        'referral_commission' => 'decimal:2',
        'referral_commission1' => 'decimal:2',
        'referral_commission2' => 'decimal:2',
        'referral_commission3' => 'decimal:2',
        'referral_commission4' => 'decimal:2',
        'referral_commission5' => 'decimal:2',
        'signup_bonus' => 'decimal:2',
        'deposit_bonus' => 'decimal:2',
        'commission_fee' => 'decimal:2',
        'monthlyfee' => 'decimal:2',
        'quarterlyfee' => 'decimal:2',
        'yearlyfee' => 'decimal:2',
    ];

    // public function getModulesAttribute($value)
    // {
    //     return ucfirst($value);
    // }
}
