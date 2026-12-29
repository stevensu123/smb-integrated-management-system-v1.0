<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class message_logs extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'target',
        'response',
        'status'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class);
    }
}
