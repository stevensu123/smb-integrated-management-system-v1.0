<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * Scope kepemilikan untuk model operasional yang memiliki kolom cabang_id.
 *
 * Scope hanya aktif setelah middleware menetapkan konteks SMB pada request.
 * Admin Pusat dapat melewati scope melalui flag akses_lintas_cabang.
 */
trait BelongsToCabang
{
    protected static function bootBelongsToCabang(): void
    {
        static::addGlobalScope('cabang', function (Builder $builder): void {
            if (! app()->bound('smb.akses_lintas_cabang')) {
                return;
            }

            if (app('smb.akses_lintas_cabang') === true) {
                return;
            }

            $cabangId = app()->bound('smb.cabang_id')
                ? app('smb.cabang_id')
                : null;

            if (! $cabangId) {
                // Fail closed: konteks cabang yang tidak lengkap tidak boleh
                // menghasilkan query lintas cabang.
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where(
                $builder->getModel()->qualifyColumn('cabang_id'),
                (int) $cabangId
            );
        });

        static::creating(function (Model $model): void {
            if (! app()->bound('smb.akses_lintas_cabang')
                || app('smb.akses_lintas_cabang') === true) {
                return;
            }

            $cabangId = app()->bound('smb.cabang_id')
                ? app('smb.cabang_id')
                : null;

            if (! $cabangId) {
                throw new LogicException(
                    'Tidak dapat membuat data operasional tanpa konteks SMB cabang.'
                );
            }

            if ($model->getAttribute('cabang_id')
                && (int) $model->getAttribute('cabang_id') !== (int) $cabangId) {
                throw new LogicException(
                    'Data tidak boleh dibuat untuk cabang selain cabang aktif.'
                );
            }

            $model->setAttribute('cabang_id', (int) $cabangId);
        });
    }

    public function scopeUntukCabang(Builder $query, int $cabangId): Builder
    {
        return $query->where(
            $query->getModel()->qualifyColumn('cabang_id'),
            $cabangId
        );
    }
}
