<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class AbsensiManual extends Model
{
    use BelongsToCabang;
    //
    protected $fillable = ['jadwal_id', 'siswa_id', 'status', 'tanggal'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalGuru::class);
    }
}
