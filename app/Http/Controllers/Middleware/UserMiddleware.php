<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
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
                ->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Cek apakah user memiliki role user (bukan admin)
        if (Auth::user()->role === 'admin') {
            // Jika admin mencoba akses halaman user khusus
            return redirect()->route('admin.dashboard')
                ->with('info', 'Anda adalah admin. Gunakan dashboard admin.');
        }
        
        return $next($request);
    }
}