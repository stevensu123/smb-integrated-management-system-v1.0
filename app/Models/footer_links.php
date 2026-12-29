<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class footer_links extends Model
{
    use BelongsToCabang;
      protected $fillable = [
        'label',
        'url',
   'footer_text_id',
        'use_gradient',
        'bg_color',
        'gradient_css',

        'sort_order',
        'is_active',
    ];

        protected $casts = [
        'use_gradient' => 'boolean',
        'is_active'    => 'boolean',
        'sort_order'   => 'integer',
    ];

    public function footer()
{
    return $this->belongsTo(footer_texts::class,'footer_text_id');
}
}
