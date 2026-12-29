<?php

namespace App\Models\Pusat;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $table = 'cabang_smb';
    protected $fillable = ['kode_cabang', 'nama_cabang', 'slug', 'alamat', 'kota', 'provinsi', 'telepon', 'email', 'nama_penanggung_jawab', 'status', 'tanggal_bergabung', 'catatan'];

    protected function casts(): array { return ['tanggal_bergabung' => 'date']; }
    public function keanggotaanPengguna(): HasMany { return $this->hasMany(KeanggotaanPengguna::class, 'cabang_id'); }
    public function periodeLaporan(): HasMany { return $this->hasMany(PeriodeLaporan::class, 'cabang_id'); }
    public function pengajuan(): HasMany { return $this->hasMany(Pengajuan::class, 'cabang_id'); }
}
