<?php

namespace App\Models;

use App\Models\JadwalGuru;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sesi extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama',
        'jam_mulai',
        'jam_selesai',
    ];

    public function jadwalGurus()
    {
        return $this->hasMany(JadwalGuru::class);
    }
}
