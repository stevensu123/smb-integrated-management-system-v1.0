<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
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
