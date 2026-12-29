<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanKeanggotaanCabang
{
    public function handle(Request $request, Closure $next): Response
    {
        $keanggotaan = $request->user()?->keanggotaanCabang;
        abort_unless($keanggotaan && $keanggotaan->status === 'aktif', 403, 'Akun belum terdaftar pada SMB cabang yang aktif.');
        app()->instance('smb.cabang_id', $keanggotaan->cabang_id);
        return $next($request);
    }
}
