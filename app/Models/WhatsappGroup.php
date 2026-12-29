<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'group_id',
        'name'
    ];

    public function device()
    {
        return $this->belongsTo(Devices::class);
    }
}
