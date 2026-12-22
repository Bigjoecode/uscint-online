<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plans extends Model
{
    use HasFactory;

    protected $casts = [
        'price' => 'decimal:2',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'gift' => 'decimal:2',
        'minr' => 'decimal:2',
        'maxr' => 'decimal:2',
        'increment_amount' => 'decimal:2',
    ];
}
