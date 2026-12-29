<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class footer_text_segments extends Model
{
    use BelongsToCabang;
    
 protected $fillable = [
        'footer_text_id',
        'type',
        'text',
        'url',
        'sort_order',

        'use_gradient',
        'color',
        'gradient_start',
        'gradient_end',
        'gradient_direction',

        'font_size',
        'is_bold',
        'font_family',

        'bg_color',
        'gradient_css',

        'is_active',
    ];

    protected $casts = [
        'use_gradient' => 'boolean',
        'is_bold' => 'boolean',
        'is_active' => 'boolean',
    ];

public function footer()
{
    return $this->belongsTo(footer_texts::class,'footer_text_id');
}
}

//Cara Ambil Data (Best Practice)
// $footer = FooterText::with('segments')->where('key', 'copyright')->first();
