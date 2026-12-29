<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use BelongsToCabang;
    protected $table = 'siswas';
    protected $fillable =
    [
        'user_id',
        'aktivasi_status',
        'verifikasi_status',
        'nis',
        'kelas_id',
        'nama',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'umur',
        'sekolah',
        'alamat',
        'nohp',
        'hobi',
        'qr_code'
    ];
    protected $casts = [
        'hobi' => 'array',
    ];
    protected static function booted()
    {
        static::deleting(function ($student) {
            // Hapus user yang terhubung dengan student
            if ($student->user) {
                $student->user->delete();
            }
        });
    }
    public function rejectedByUsers()
    {
        return $this->belongsToMany(User::class, 'siswa_user_rejections')
            ->withPivot([
                'rejected_at',
                'nama',
                'nis',
                'sekolah',
                'verifikasi_status',
                'alasan'
            ])
            ->withTimestamps();
    }
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function contacts()
{
    return $this->hasMany(ContactsHp::class);
}

    public function class()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function details()
    {
        return $this->hasOne(DetailSiswa::class, 'siswa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function jadwalGurus()
    {
        return $this->belongsToMany(JadwalGuru::class, 'jadwal_siswa', 'siswa_id', 'jadwal_guru_id');
    }
    public function jadwalSiswa()
    {
        return $this->belongsToMany(JadwalGuru::class, 'jadwal_siswa');
    }
}
