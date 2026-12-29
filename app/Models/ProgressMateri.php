<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressMateri extends Model
{
        protected $fillable = [
        'jadwal_guru_id',
        'guru_id',
        'tanggal',
        'bab_terakhir',
        'note',
    ];



    public function jadwalGuru()
    {
        return $this->belongsTo(JadwalGuru::class, 'jadwal_guru_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
