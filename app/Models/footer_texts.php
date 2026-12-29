<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class footer_texts extends Model
{
    use BelongsToCabang;
  protected $fillable = [
        'topbarfooter_id',
        'use_gradient',
        'bg_color',
        'gradient_css',
        'font_family',
        'font_size',
        'text_color',
        'sort_order',
        'text',
        'is_active',
    ];

    protected $casts = [
        'use_gradient' => 'boolean',
        'is_active' => 'boolean',
    ];

    /* ================= RELATION ================= */

public function topbarfooter()
{
    return $this->belongsTo(topbarfooter::class,'topbarfooter_id');
}

public function links()
{
    return $this->hasMany(footer_links::class,'footer_text_id')
        ->orderBy('sort_order');
}

public function segments()
{
    return $this->hasMany(footer_text_segments::class,'footer_text_id')
        ->orderBy('sort_order');
}

public function customTexts()
{
    return $this->hasMany(footer_custom_texts::class,'footer_text_id');
}

}
