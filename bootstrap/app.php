<?php

use App\Http\Middleware\AuthAs404;
use App\Http\Middleware\PastikanKeanggotaanCabang;
use App\Http\Middleware\PastikanPeranPusat;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
        then: function () {
            // Route SMB Pusat didaftarkan terpisah agar tidak bercampur dengan route operasional cabang.
            require __DIR__ . '/../routes/pusat.php';
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'guru.create.access' => \App\Http\Middleware\GuruCreateAccess::class,
            'auth.404' => AuthAs404::class,
            'peran.pusat' => PastikanPeranPusat::class,
            // Dipasang pada route operasional setelah proses migrasi dan pemetaan data cabang selesai.
            'keanggotaan.cabang' => PastikanKeanggotaanCabang::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'webhook/fonnte',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
