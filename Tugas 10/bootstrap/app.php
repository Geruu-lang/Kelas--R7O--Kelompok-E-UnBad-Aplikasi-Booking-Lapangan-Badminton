<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
        // Belum login dan membuka halaman admin -> ke halaman login admin
        $middleware->redirectGuestsTo(fn (Request $request) => route('admin.login'));
        // Sudah login tapi membuka halaman login -> ke dashboard
        $middleware->redirectUsersTo(fn (Request $request) => route('admin.dashboard'));
        $middleware->append(\App\Http\Middleware\HeaderKeamanan::class);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
