<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AboutUs extends Model
{
    use BelongsToCabang;
     use HasFactory;

    protected $table = 'about_us';

    protected $fillable = [
        'title',
        'subtitle',
        'philosophy_title',
        'content_1',
        'content_2',
        'image',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'facebook_active',
        'instagram_active',
        'linkedin_active',
        'twitter_active',
    ];
}
