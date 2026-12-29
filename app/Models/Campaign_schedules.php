<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign_schedules extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'target_count',
        'schedule_time',
        'status'
    ];

    protected $casts = [
        'schedule_time' => 'datetime'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign_schedules::class);
    }
}
