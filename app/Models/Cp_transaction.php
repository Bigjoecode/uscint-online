<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cp_transaction extends Model
{
    use HasFactory;

    protected $casts = [
        'amount_paid' => 'decimal:2',
    ];
}
