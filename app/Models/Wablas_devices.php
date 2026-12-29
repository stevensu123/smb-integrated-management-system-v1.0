<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wablas_devices extends Model
{
       protected $fillable = [
        'device_id',
        'name',
        'status',
        'qr',
        'token',
        'secret'
    ];
}
