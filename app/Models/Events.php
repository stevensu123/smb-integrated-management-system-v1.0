<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Events extends Model
{
    use BelongsToCabang;
     protected $fillable = [
        'title',
        'location',
        'image',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'color_code',
        'color_start',
        'color_end',
        'is_gradient',
        'is_active'
    ];
}
