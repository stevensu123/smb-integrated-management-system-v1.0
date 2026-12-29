<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuruCreateAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
           if (!$request->session()->has('allow_create_guru')) {
            return redirect()->route('guru.index')->with('error', 'Akses tidak diperbolehkan.');
        }

        return $next($request);
    }
}
