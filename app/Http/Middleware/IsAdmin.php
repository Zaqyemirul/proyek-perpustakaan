<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan ini
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 2. Ubah menjadi seperti ini
        if (Auth::check() && Auth::user()->role == 'admin') {
            return $next($request);
        }

        abort(403, 'ANDA TIDAK MEMILIKI AKSES.');
    }
}