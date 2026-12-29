<?php

namespace App\Models;

use App\Models\User;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use BelongsToCabang;

    protected $table = 'gurus';
    protected $fillable = [
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',
        'alamat',
        'nohp',
        'hobi',
        'nis',
        'pendidikan_terakhir',
        'qr_code',
        'aktivasi_status',
        'verifikasi_status',
        'user_id',
        'mapel_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

  public function mapel()
{
    return $this->belongsTo(Mapel::class);
}
    public function waliKelas()
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id');
    }
    public function jadwal()
    {
        return $this->hasMany(JadwalGuru::class);
    }
    public function kelasMengajar()
    {
        return $this->belongsToMany(Kelas::class, 'guru_kelas', 'guru_id', 'kelas_id');
    }
    public function rejectedByUsers()
    {
        return $this->belongsToMany(User::class, 'guru_user_rejections')
            ->withPivot(['rejected_at', 'nama', 'nis', 'pendidikan_terakhir', 'verifikasi_status'])
            ->withTimestamps();
    }
    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'jadwal_siswa');
    }
}
