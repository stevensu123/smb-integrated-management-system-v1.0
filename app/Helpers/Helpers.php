<?php
use App\Models\Contact_information;
use App\Models\topbarfooter;
use App\Models\website_setting;


function contact_setting()
{
    return Contact_information::firstOrCreate(
        ['id' => 1],
        [
            'email' => null,
            'phone' => null,
            'address' => null,
            'facebook_active' => 0,
            'twitter_active' => 0,
            'linkedin_active' => 0,
            'instagram_active' => 0,
        ]
    );
}


function topbarfooter()
{
    return topbarfooter::firstOrCreate(
        ['id' => 1], // single row id = 1
        [
            'email' => null,
            'phone' => null,
            'image' => null,
            'alamat' => null,

            'facebook_url' => null,
            'twitter_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,

            'facebook_active' => 0,
            'twitter_active' => 0,
            'linkedin_active' => 0,
            'instagram_active' => 0,
        ]
    );
}



function auto_link($text){
    return preg_replace(
        '/(https?:\/\/[^\s|]+)/',
        '<a href="$1" target="_blank">$1</a>',
        e($text)
    );
}

