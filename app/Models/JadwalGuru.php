<?php

namespace App\Models;

use App\Models\Materis;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class JadwalGuru extends Model
{
    use BelongsToCabang;

    protected $table = 'jadwal_gurus';

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mapel_id',
        'minggu_ke',
        'materi_id',
        'sesi_id',
        'tanggal'
    ];


    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function sesi()
    {
        return $this->belongsTo(Sesi::class);
    }

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'jadwal_siswa', 'jadwal_guru_id', 'siswa_id');
    }

    public function materi()
    {
        return $this->belongsTo(Materis::class, 'materi_id');
    }

    public function materiAjars()
    {
        return $this->hasMany(MateriAjar::class, 'jadwal_id');
    }

    public function progress()
    {
        return $this->hasMany(ProgressMateri::class, 'jadwal_guru_id');
    }

        public function absensi()
    {
        return $this->hasMany(AbsensiManual::class);
    }
}
