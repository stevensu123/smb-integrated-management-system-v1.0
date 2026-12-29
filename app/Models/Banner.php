<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Banner extends Model
{
    use BelongsToCabang;
  protected $fillable = [
        'title',
        'button_text',
        'button_url',
        'image',
        'is_active',
        'order',
        'created_by',
        'updated_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
