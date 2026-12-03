<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('id_kasir')) {
            return $this->redirectByRole(session('role'));
        }

        return view('auth.login');
    }

        public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
            'peran'    => ['required', 'in:admin,kasir'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'peran.required'    => 'Pilih jenis akun terlebih dahulu.',
            'peran.in'          => 'Jenis akun tidak valid.',
        ]);

        $kasir = Kasir::where('username', $data['username'])->first();

        if (!$kasir || !Hash::check($data['password'], $kasir->password)) {
            return back()
                ->withErrors(['login' => 'Username atau password salah.'])
                ->onlyInput('username', 'peran');
        }

        // Username dan password benar, tetapi tab yang dipilih tidak sesuai role akun
        if ($kasir->role !== $data['peran']) {
            $namaTab = $data['peran'] === 'admin' ? 'Admin / Manager' : 'Kasir / Barista';
            return back()
                ->withErrors(['login' => 'Akun ini tidak terdaftar sebagai ' . $namaTab . '. Silakan pilih tab yang sesuai.'])
                ->onlyInput('username', 'peran');
        }

        // Mencegah session fixation
        $request->session()->regenerate();

        $request->session()->put([
            'id_kasir'   => $kasir->id_kasir,
            'id_toko'    => $kasir->id_toko,
            'username'   => $kasir->username,
            'nama_kasir' => $kasir->nama_kasir,
            'role'       => $kasir->role,
        ]);

        return $this->redirectByRole($kasir->role);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil logout.');
    }

    private function redirectByRole(string $role)
    {
        return $role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('kasir.dashboard');
    }
}