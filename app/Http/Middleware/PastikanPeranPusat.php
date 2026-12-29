<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeranPusat
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && $request->user()->hasAnyRole(['SuperAdmin', 'AdminPusat']), 403, 'Akses khusus pengelola SMB Pusat.');
        return $next($request);
    }
}
