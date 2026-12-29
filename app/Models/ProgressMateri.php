<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class ProgressMateri extends Model
{
    use BelongsToCabang;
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
