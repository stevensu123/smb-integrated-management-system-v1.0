<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSuperadmin extends Model
{
    protected $fillable = [
        'nama',
        'user_id',
        'jabatan',
        'alamat',
        'nohp',
        'verifikasi_status',
        'aktivasi_status',
        'level'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
