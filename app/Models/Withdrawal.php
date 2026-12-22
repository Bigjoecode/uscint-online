<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $casts = [
        'amount' => 'decimal:2',
        'to_deduct' => 'decimal:2',
        'bal' => 'decimal:2',
        'btc_amount' => 'decimal:8',
    ];
    
    public function duser(){
    	return $this->belongsTo(User::class , 'user');
    }
}
