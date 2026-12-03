<?php

namespace App\Http\Middleware;

use App\Models\Kasir;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Belum login -> arahkan ke halaman login
        $idKasir = $request->session()->get('id_kasir');

        if (!$idKasir) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        // 2. Pastikan akun masih ada dan pakai role terbaru dari database
        $kasir = Kasir::select('id_kasir', 'id_toko', 'role')->find($idKasir);

        if (!$kasir) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Akun tidak ditemukan. Silakan login kembali.']);
        }

        $request->session()->put([
            'role'    => $kasir->role,
            'id_toko' => $kasir->id_toko,
        ]);

        // 3. Role tidak sesuai -> tolak (403)
        if (!in_array($kasir->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // 4. Lolos -> lanjutkan, dan larang browser menyimpan halaman ini di cache
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}