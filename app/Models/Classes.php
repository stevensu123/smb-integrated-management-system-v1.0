<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Classes extends Model
{
    use BelongsToCabang;
      protected $fillable = [
        'title',
        'description',
        'image',
        'button_text',
        'button_link',
        'theme_color',
        'order_no',
        'is_active',
    ];
}
