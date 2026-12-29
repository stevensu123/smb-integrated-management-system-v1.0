<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Setting extends Model
{
    use BelongsToCabang;
     protected $fillable = ['key', 'value'];
    public $timestamps = true;

    public static function get($key, $default = false)
    {
        return self::where('key', $key)->value('value') ?? $default;
    }

    public static function set($key, $value)
    {
        return self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
