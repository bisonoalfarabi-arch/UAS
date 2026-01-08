<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }
        
        // Cek apakah user memiliki role admin
        if (Auth::user()->role !== 'admin') {
            // Jika user bukan admin, redirect ke home dengan pesan error
            return redirect()->route('home')
                ->with('error', 'Akses ditolak. Hanya administrator yang dapat mengakses halaman ini.');
        }
        
        return $next($request);
    }
}