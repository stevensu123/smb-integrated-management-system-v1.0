<?php

namespace App\Models;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\JadwalGuru;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use BelongsToCabang;

    protected $fillable = ['nama_kelas', 'active','wali_kelas_id'];
    public function wali()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }
    public function students()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
    public function jadwal()
    {
        return $this->hasMany(JadwalGuru::class);
    }
    public function guruPengajar()
    {
          return $this->belongsToMany(Guru::class, 'guru_kelas', 'kelas_id', 'guru_id');
    }
}
