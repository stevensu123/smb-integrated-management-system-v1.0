<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact_information extends Model
{
    use BelongsToCabang;
         use HasFactory;

         protected static function booted()
{
    static::creating(function ($model) {
        if (self::count() == 0) {
            $model->id = 1;
        }
    });
}
    protected $fillable = [
        'email',
        'phone',
        'address',
        'facebook_link',
        'twitter_link',
        'linkedin_link',
        'instagram_link',
        'facebook_active',
        'instagram_active',
        'linkedin_active',
        'twitter_active',
    ];
    
}
