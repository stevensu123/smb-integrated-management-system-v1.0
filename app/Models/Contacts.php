<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contacts extends Model
{
    use BelongsToCabang;
     use HasFactory;
    protected $fillable = [
        'image',
        'link',
        'color_type',
        'single_color',
        'gradient_from',
        'gradient_to',
        'animation_delay',
        'order_no',
        'is_active',
    ];
}
