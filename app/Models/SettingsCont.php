<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingsCont extends Model
{
    use HasFactory;

    protected $casts = [
        'use_transfer' => 'boolean',
        'fee' => 'decimal:2',
        'currency_rate' => 'decimal:8',
        'minamt' => 'decimal:2',
        'min_transfer' => 'decimal:2',
        'transfer_charges' => 'decimal:2',
        'commission_p2p' => 'decimal:2',
    ];
}
