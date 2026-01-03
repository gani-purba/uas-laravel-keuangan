<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika belum login atau role tidak sesuai, tolak akses
        if (!Auth::check() || Auth::user()->role !== $role) {
            return redirect('/')->with('error', 'Akses Ditolak: Halaman ini hanya untuk ' . $role);
        }

        return $next($request);
    }
}