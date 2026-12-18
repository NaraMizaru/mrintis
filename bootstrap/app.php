<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// File ini adalah pintu masuk konfigurasi Laravel.
// Di sini kita mendaftarkan route web, route console, dan halaman health check.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Belum ada middleware khusus Mrintis pada tahap desain Figma ini.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Permintaan API/JSON menerima error JSON; halaman web menerima halaman error biasa.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
