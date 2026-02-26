<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles  // Menangkap parameter role yang dikirim dari route
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login (lewat sanctum)
        // 2. Cek apakah role user ada di dalam daftar $roles yang diizinkan
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            return response()->json([
                'message' => 'Forbidden: You do not have the required role to access this resource.',
                'your_role' => $request->user() ? $request->user()->role : 'Guest'
            ], 403); // Error 403 artinya 'Dilarang'
        }

        return $next($request);
    }
}
