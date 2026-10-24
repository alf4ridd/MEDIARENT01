<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePetugas
{
    /**
     * Hanya petugas (dan admin) yang boleh masuk panel petugas.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, ['petugas', 'admin'], true)) {
            abort(403, 'Halaman ini hanya untuk petugas.');
        }

        return $next($request);
    }
}