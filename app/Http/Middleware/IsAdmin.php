<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // ...
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sedang login DAN role-nya adalah 'admin'
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika tidak, arahkan ke halaman utama atau tampilkan error 403
        return redirect('/dashboard')->with('error', 'Akses ditolak. Hanya Admin yang diizinkan.');
        // Atau: abort(403);
    }
// ...
}
