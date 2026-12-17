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
        // Supaya HTTPS terbaca benar di Vercel
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // SEMENTARA: hapus setelah error ketemu
        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->query('cek') !== 'cekerror456') {
                return null;
            }

            $teks = get_class($e).': '.$e->getMessage()
                .' @ '.$e->getFile().':'.$e->getLine();

            foreach (['DB_PASSWORD', 'APP_KEY', 'GOOGLE_CLIENT_SECRET', 'MAIL_PASSWORD'] as $k) {
                if ($rahasia = getenv($k)) {
                    $teks = str_replace($rahasia, '***', $teks);
                }
            }

            return response($teks, 500, ['Content-Type' => 'text/plain']);
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();