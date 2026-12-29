<?php

namespace App\Models\Pusat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeanggotaanPengguna extends Model
{
    protected $table = 'keanggotaan_pengguna_cabang';
    protected $fillable = ['user_id', 'cabang_id', 'peran_cabang', 'status', 'ditetapkan_oleh', 'ditetapkan_pada'];
    protected function casts(): array { return ['ditetapkan_pada' => 'datetime']; }
    public function pengguna(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function cabang(): BelongsTo { return $this->belongsTo(Cabang::class, 'cabang_id'); }
}
