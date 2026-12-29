<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
  protected $fillable = [
        'device_id',
        'target',
        'message',
        'status',
        'provider_message_id',
        'sent_at',
        'delivered_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Devices::class);
    }
}
