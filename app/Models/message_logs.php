<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class message_logs extends Model
{
    use BelongsToCabang;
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
