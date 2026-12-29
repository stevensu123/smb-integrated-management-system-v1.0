<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class topbarfooter extends Model
{
    
protected $fillable = [
        'image',
        'email',
        'phone',
        'alamat',


        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',

        'facebook_active',
        'twitter_active',
        'linkedin_active',
        'instagram_active',
    ];

    protected $casts = [
        'facebook_active' => 'boolean',
        'twitter_active' => 'boolean',
        'linkedin_active' => 'boolean',
        'instagram_active' => 'boolean',
    ];

public function footers()
{
    return $this->hasMany(footer_texts::class,'topbarfooter_id');
}
}
