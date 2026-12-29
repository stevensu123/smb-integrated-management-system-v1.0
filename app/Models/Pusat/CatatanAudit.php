<?php

namespace App\Models\Pusat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanAudit extends Model
{
    protected $table = 'catatan_audit_sistem';
    public $timestamps = false;
    protected $fillable = ['user_id', 'cabang_id', 'aksi', 'modul', 'data_sebelum', 'data_sesudah', 'alamat_ip', 'agen_pengguna', 'terjadi_pada'];
    protected function casts(): array { return ['data_sebelum' => 'array', 'data_sesudah' => 'array', 'terjadi_pada' => 'datetime']; }
    public function pengguna(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function cabang(): BelongsTo { return $this->belongsTo(Cabang::class, 'cabang_id'); }
}
