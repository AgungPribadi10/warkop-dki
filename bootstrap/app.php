<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            '/midtrans/callback',
        ]);

        // When a logged-in user visits /login, redirect to their role dashboard
        $middleware->redirectUsersTo(function ($request) {
            return match ($request->user()?->role) {
                'owner'    => route('owner.dashboard'),
                'admin'    => route('admin.dashboard'),
                'karyawan' => route('karyawan.absensi'),
                default    => route('home'),
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
