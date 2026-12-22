<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wdmethod extends Model
{
    use HasFactory;

    protected $casts = [
        'minimum' => 'decimal:2',
        'maximum' => 'decimal:2',
        'charges_amount' => 'decimal:2',
    ];
}
