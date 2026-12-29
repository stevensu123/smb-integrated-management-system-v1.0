<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanKeanggotaanCabang
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user, 401);

        // Pengelola pusat bekerja lintas cabang melalui area /pusat dan tidak
        // boleh dipaksa memiliki keanggotaan pada salah satu cabang.
        if ($user->hasAnyRole(['SuperAdmin', 'AdminPusat'])) {
            app()->instance('smb.cabang_id', null);
            app()->instance('smb.akses_lintas_cabang', true);

            return $next($request);
        }

        $keanggotaan = $user->keanggotaanCabang()
            ->where('status', 'aktif')
            ->first();

        abort_unless(
            $keanggotaan && $keanggotaan->cabang_id,
            403,
            'Akun belum memiliki keanggotaan SMB cabang yang aktif.'
        );

        app()->instance('smb.cabang_id', (int) $keanggotaan->cabang_id);
        app()->instance('smb.akses_lintas_cabang', false);

        return $next($request);
    }
}
