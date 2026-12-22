<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoAccount extends Model
{
    use HasFactory;

    protected $casts = [
        'btc' => 'decimal:8',
        'eth' => 'decimal:8',
        'ltc' => 'decimal:8',
        'xrp' => 'decimal:8',
        'link' => 'decimal:8',
        'bnb' => 'decimal:8',
        'aave' => 'decimal:8',
        'usdt' => 'decimal:8',
        'xlm' => 'decimal:8',
        'bch' => 'decimal:8',
        'ada' => 'decimal:8',
    ];
}
