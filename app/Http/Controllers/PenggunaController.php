<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $idToko = session('id_toko');
        $cari   = is_string($request->query('cari')) ? trim($request->query('cari')) : '';
        $peran  = $request->query('peran');
        if (!in_array($peran, ['admin', 'kasir'], true)) {
            $peran = '';
        }

        $query = Kasir::where('id_toko', $idToko)->withCount('penjualan');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_kasir', 'like', '%' . $cari . '%')
                  ->orWhere('username', 'like', '%' . $cari . '%');
            });
        }
        if ($peran !== '') {
            $query->where('role', $peran);
        }

        $pengguna = $query->orderBy('role')->orderBy('nama_kasir')->paginate(10)->withQueryString();

        return view('pengguna.index', [
            'pengguna'    => $pengguna,
            'cari'        => $cari,
            'peran'       => $peran,
            'total'       => Kasir::where('id_toko', $idToko)->count(),
            'jumlahAdmin' => Kasir::where('id_toko', $idToko)->where('role', 'admin')->count(),
            'jumlahKasir' => Kasir::where('id_toko', $idToko)->where('role', 'kasir')->count(),
        ]);
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kasir' => ['required', 'string', 'max:100'],
            'username'   => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:kasir,username'],
            'role'       => ['required', 'in:admin,kasir'],
            'password'   => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], $this->pesan());

        Kasir::create([
            'id_toko'    => session('id_toko'),
            'username'   => $data['username'],
            'password'   => Hash::make($data['password']),
            'nama_kasir' => $data['nama_kasir'],
            'role'       => $data['role'],
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna "' . $data['nama_kasir'] . '" berhasil ditambahkan.');
    }

    public function edit(Kasir $pengguna)
    {
        $this->pastikanMilikToko($pengguna);

        return view('pengguna.edit', [
            'pengguna'   => $pengguna,
            'diriSendiri' => $pengguna->id_kasir == session('id_kasir'),
        ]);
    }

    public function update(Request $request, Kasir $pengguna)
    {
        $this->pastikanMilikToko($pengguna);

        $diriSendiri = $pengguna->id_kasir == session('id_kasir');

        $aturan = [
            'nama_kasir' => ['required', 'string', 'max:100'],
            'username'   => [
                'required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('kasir', 'username')->ignore($pengguna->id_kasir, 'id_kasir'),
            ],
        ];

        // Role akun sendiri tidak boleh diubah
        if (!$diriSendiri) {
            $aturan['role'] = ['required', 'in:admin,kasir'];
        }

        $data = $request->validate($aturan, $this->pesan());

        $pengguna->nama_kasir = $data['nama_kasir'];
        $pengguna->username   = $data['username'];
        if (!$diriSendiri) {
            $pengguna->role = $data['role'];
        }
        $pengguna->save();

        if ($diriSendiri) {
            session(['nama_kasir' => $pengguna->nama_kasir, 'username' => $pengguna->username]);
        }

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna "' . $pengguna->nama_kasir . '" berhasil diperbarui.');
    }

    public function password(Request $request, Kasir $pengguna)
    {
        $this->pastikanMilikToko($pengguna);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], $this->pesan());

        $pengguna->password = Hash::make($data['password']);
        $pengguna->save();

        return redirect()->route('pengguna.index')
            ->with('success', 'Password "' . $pengguna->nama_kasir . '" berhasil direset.');
    }

    public function destroy(Kasir $pengguna)
    {
        $this->pastikanMilikToko($pengguna);

        if ($pengguna->id_kasir == session('id_kasir')) {
            return back()->withErrors(['hapus' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $punyaTransaksi = DB::table('penjualan')->where('id_kasir', $pengguna->id_kasir)->exists();

        if ($punyaTransaksi) {
            return back()->withErrors([
                'hapus' => 'Akun "' . $pengguna->nama_kasir . '" tidak bisa dihapus karena sudah memiliki transaksi di riwayat.',
            ]);
        }

        $nama = $pengguna->nama_kasir;

        try {
            $pengguna->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['hapus' => 'Akun "' . $nama . '" tidak dapat dihapus karena masih terhubung dengan data lain.']);
        }

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna "' . $nama . '" berhasil dihapus.');
    }

    // Admin hanya boleh mengelola pengguna di tokonya sendiri
    private function pastikanMilikToko(Kasir $pengguna): void
    {
        abort_if($pengguna->id_toko != session('id_toko'), 404);
    }

    private function pesan(): array
    {
        return [
            'nama_kasir.required' => 'Nama wajib diisi.',
            'nama_kasir.max'      => 'Nama maksimal 100 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.max'      => 'Username maksimal 50 karakter.',
            'username.regex'    => 'Username hanya boleh berisi huruf, angka, titik (.), strip (-), dan garis bawah (_), tanpa spasi.',
            'username.unique'   => 'Username sudah digunakan.',

            'role.required' => 'Role wajib dipilih.',
            'role.in'       => 'Role tidak valid.',

            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.max'       => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}