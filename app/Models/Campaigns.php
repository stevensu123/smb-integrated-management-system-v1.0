<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Campaigns extends Model
{
    use BelongsToCabang;
      use HasFactory;

    protected $fillable = [
        'device_id',
        'target_type',
        'target',
        'message',
        'file',
        'schedule_type',
        'schedule_at',
        'status'
    ];

    protected $casts = [
        'schedule_at' => 'datetime'
    ];

    // RELATIONS

    public function device()
    {
        return $this->belongsTo(Devices::class);
    }

    public function schedules()
    {
        return $this->hasMany(Campaign_schedules::class);
    }

    public function logs()
    {
        return $this->hasMany(message_logs::class);
    }
}
