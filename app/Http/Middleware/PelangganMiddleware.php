<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PelangganMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'pelanggan') {
            if (auth()->user()->role === 'pengelola') {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Kamu tidak memiliki akses ke halaman pelanggan.');
        }

        return $next($request);
    }
}

