<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // WAJIB ADA — untuk mengecek siapa yang sedang login
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Fungsi ini dijalankan setiap kali ada request masuk ke rute yang memakai middleware ini.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Auth::check() -> true jika ada user yang sedang login
        // Auth::user()->role === 'admin' -> true jika role user tsb adalah admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Jika keduanya benar, izinkan lanjut ke halaman yang dituju
            return $next($request);
        }
        // Jika bukan admin (atau belum login), tendang balik ke halaman utama + pesan error
        return redirect('/')->with('error', 'Akses ditolak.');
    }
}