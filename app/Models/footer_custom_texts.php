<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class footer_custom_texts extends Model
{
    use BelongsToCabang;
   protected $fillable = [
    'footer_text_id', 
        'content',

        'color',
        'font_size',
        'is_bold',
        'font_family',

        'sort_order',
        'is_active',
    ];

       protected $casts = [
        'is_bold'    => 'boolean',
        'is_active'  => 'boolean',
        'font_size'  => 'integer',
        'sort_order' => 'integer',
    ];

    public function footer()
{
    return $this->belongsTo(footer_texts::class,'footer_text_id');
}


}
