<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminEmailLog extends Model
{
    protected $fillable = [
        'admin_id',
        'email_type',
        'recipient_email',
        'recipient_count',
        'subject',
        'message',
        'status',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
