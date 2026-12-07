<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi halaman admin: hanya bisa diakses kalau session 'admin_id' ada
 * (di-set saat login berhasil di AuthController).
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $response = $next($request);

        // Supaya setelah logout, tombol "Back" browser tidak menampilkan halaman admin dari cache
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');

        return $response;
    }
}
