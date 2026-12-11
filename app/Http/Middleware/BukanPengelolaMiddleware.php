<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BukanPengelolaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika pengguna sudah login sebagai pengelola,
        // arahkan ke dashboard pengelola.
        if (
            auth()->check() &&
            auth()->user()->role === 'pengelola'
        ) {
            return redirect()->route('admin.dashboard');
        }

        // Pengunjung dan pelanggan boleh melanjutkan.
        return $next($request);
    }
}
