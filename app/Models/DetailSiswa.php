<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSiswa extends Model
{
     protected $fillable = [
        'siswa_id', 
        'nama_ayah',
        'umur_ayah',
        'nohp_ayah',
        'nama_ibu', 
        'umur_ibu', 
        'nohp_ibu',
    ];

    public function student()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
