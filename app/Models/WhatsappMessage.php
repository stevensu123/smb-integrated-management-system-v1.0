<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappMessage extends Model
{
     protected $fillable = [
        'device_id',
        'fonnte_id',
        'stateid',
        'target',
        'message',
        'state',
        'type',
        'status',
        'time',
        'schedule'
    ];

        public function device()
    {
        return $this->belongsTo(Devices::class, 'device_id');
    }
}
