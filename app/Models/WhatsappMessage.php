<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class WhatsappMessage extends Model
{
    use BelongsToCabang;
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
