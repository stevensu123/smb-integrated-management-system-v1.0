<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activities extends Model
{
    use BelongsToCabang;
       use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'link',
        'icon_class',
        'icon_name',
        'icon_color',
        'order_no',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_no'  => 'integer',
    ];
}
