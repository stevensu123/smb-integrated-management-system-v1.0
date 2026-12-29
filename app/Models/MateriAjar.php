<?php

namespace App\Models;

use App\Models\Materis;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class MateriAjar extends Model
{
    use BelongsToCabang;

    protected $fillable = ['jadwal_id', 'tanggal', 'judul_materi', 'rangkuman', 'materi_id'];

    public function jadwal()
    {
        return $this->belongsTo(JadwalGuru::class, 'jadwal_id');
    }

      public function materi()
    {
        return $this->belongsTo(Materis::class, 'materi_id');
    }


     public function guru()
    {
        return $this->hasOneThrough(
            Guru::class,
            JadwalGuru::class,
            'id',        // FK di jadwal_gurus
            'id',        // PK di gurus
            'jadwal_id', // FK di materi_ajars
            'guru_id'    // FK di jadwal_gurus
        );
    }
}
