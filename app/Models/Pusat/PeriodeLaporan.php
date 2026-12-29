<?php

namespace App\Models\Pusat;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodeLaporan extends Model
{
    protected $table = 'periode_laporan_cabang';
    protected $fillable = ['cabang_id', 'nama_periode', 'tanggal_mulai', 'tanggal_selesai', 'batas_pengiriman', 'status'];
    protected function casts(): array { return ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date', 'batas_pengiriman' => 'date']; }
    public function cabang(): BelongsTo { return $this->belongsTo(Cabang::class, 'cabang_id'); }
}
