<?php
namespace App\Models\Concerns;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/** Isolasi data operasional berdasarkan cabang aktif. */
trait BelongsToCabang
{
    protected static function bootBelongsToCabang(): void
    {
        static::addGlobalScope('cabang', function (Builder $builder): void {
            if (! app()->bound('smb.akses_lintas_cabang')) {
                if (auth()->check()) $builder->whereRaw('1 = 0');
                return;
            }
            // Admin Pusat boleh membaca data lintas cabang.
            // Validasi cabang untuk proses create dilakukan pada event creating.
            if (app('smb.akses_lintas_cabang') === true) {
                return;
            }
            $cabangId = app()->bound('smb.cabang_id') ? app('smb.cabang_id') : null;
            if (! $cabangId) { $builder->whereRaw('1 = 0'); return; }
            $builder->where($builder->getModel()->qualifyColumn('cabang_id'), (int) $cabangId);
        });

        static::creating(function (Model $model): void {
            if (! app()->bound('smb.akses_lintas_cabang')) {
                if (auth()->check()) throw new LogicException('Konteks cabang wajib tersedia.');
                return;
            }
            if (app('smb.akses_lintas_cabang') === true) {
                if (! $model->getAttribute('cabang_id')) {
                    throw new LogicException('Admin Pusat wajib menetapkan cabang saat membuat data operasional.');
                }
                return;
            }
            $cabangId = app()->bound('smb.cabang_id') ? app('smb.cabang_id') : null;
            if (! $cabangId) throw new LogicException('Konteks cabang tidak tersedia.');
            if ($model->getAttribute('cabang_id') && (int) $model->getAttribute('cabang_id') !== (int) $cabangId) {
                throw new LogicException('Tidak boleh membuat data untuk cabang lain.');
            }
            $model->setAttribute('cabang_id', (int) $cabangId);
        });

        static::saving(function (Model $model): void {
            if (! app()->bound('smb.akses_lintas_cabang')) return;
            if (app('smb.akses_lintas_cabang') === true) {
                if ($model->exists && $model->isDirty('cabang_id')) {
                    throw new LogicException('Perubahan kepemilikan cabang harus melalui proses pemindahan resmi.');
                }
                return;
            }
            $cabangId = app()->bound('smb.cabang_id') ? app('smb.cabang_id') : null;
            if (! $cabangId || (int) $model->getAttribute('cabang_id') !== (int) $cabangId) {
                throw new LogicException('Data tidak boleh dipindahkan ke cabang lain.');
            }
        });
    }

    public function scopeUntukCabang(Builder $query, int $cabangId): Builder
    {
        return $query->where($query->getModel()->qualifyColumn('cabang_id'), $cabangId);
    }
}