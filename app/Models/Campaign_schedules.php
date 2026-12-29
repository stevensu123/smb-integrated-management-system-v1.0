<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use App\Models\Concerns\BelongsToCabang;

class Campaign_schedules extends Model
{
    use BelongsToCabang;
    use BelongsToCabang;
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
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }
}
