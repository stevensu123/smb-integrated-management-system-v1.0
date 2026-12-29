<?php

namespace App\Models\Pusat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $table = 'pengajuan_cabang';
    protected $fillable = ['cabang_id', 'jenis_pengajuan', 'judul', 'uraian', 'data_pengajuan', 'status', 'diajukan_oleh', 'diproses_oleh', 'diproses_pada', 'catatan_pusat'];
    protected function casts(): array { return ['data_pengajuan' => 'array', 'diproses_pada' => 'datetime']; }
    public function cabang(): BelongsTo { return $this->belongsTo(Cabang::class, 'cabang_id'); }
    public function pengaju(): BelongsTo { return $this->belongsTo(User::class, 'diajukan_oleh'); }
    public function pemroses(): BelongsTo { return $this->belongsTo(User::class, 'diproses_oleh'); }
}
