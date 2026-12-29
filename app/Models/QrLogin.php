<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrLogin extends Model
{
    
     protected $fillable = [
        'token',
        'user_id',
        'expired_at',
        'used_at'
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'used_at' => 'datetime',
    ];
}
