<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class WhatsappGroup extends Model
{
    use BelongsToCabang;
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
