<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    const MAKS_STOK = 1000000;

    public function index(Request $request)
    {
        $idToko = session('id_toko');
        $batas  = DashboardController::BATAS_STOK;
        $cari   = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua');

        if (!in_array($status, ['semua', 'kritis', 'aman', 'habis'], true)) {
            $status = 'semua';
        }

        $query = Produk::where('id_toko', $idToko);

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', '%' . $cari . '%')
                  ->orWhere('kode_produk', 'like', '%' . $cari . '%');
            });
        }

        if ($status === 'habis') {
            $query->where('stok', 0);
        } elseif ($status === 'kritis') {
            $query->where('stok', '>', 0)->where('stok', '<=', $batas);
        } elseif ($status === 'aman') {
            $query->where('stok', '>', $batas);
        }

        $produk = $query->orderBy('stok')->orderBy('nama_produk')
            ->paginate(8)->withQueryString();

        // Jumlah per status (untuk tab dan kartu)
        $jumlah = [
            'semua'  => Produk::where('id_toko', $idToko)->count(),
            'habis'  => Produk::where('id_toko', $idToko)->where('stok', 0)->count(),
            'kritis' => Produk::where('id_toko', $idToko)->where('stok', '>', 0)->where('stok', '<=', $batas)->count(),
            'aman'   => Produk::where('id_toko', $idToko)->where('stok', '>', $batas)->count(),
        ];
        $totalUnit = (int) Produk::where('id_toko', $idToko)->sum('stok');

        return view('stok.index', [
            'produk'    => $produk,
            'cari'      => $cari,
            'status'    => $status,
            'jumlah'    => $jumlah,
            'totalUnit' => $totalUnit,
            'batas'     => $batas,
        ]);
    }

    public function edit(Produk $produk)
    {
        $this->pastikanMilikToko($produk);

        return view('stok.edit', [
            'produk' => $produk,
            'batas'  => DashboardController::BATAS_STOK,
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $this->pastikanMilikToko($produk);

        $data = $request->validate([
            'mode'   => ['required', 'in:tambah,atur'],
            'jumlah' => ['required', 'integer', 'min:0', 'max:' . self::MAKS_STOK],
        ], [
            'mode.required'   => 'Pilih jenis perubahan stok.',
            'mode.in'         => 'Jenis perubahan stok tidak valid.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer'  => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'      => 'Jumlah tidak boleh kurang dari 0.',
            'jumlah.max'      => 'Jumlah melebihi batas maksimal (1.000.000).',
        ]);

        $jumlah = (int) $data['jumlah'];

        if ($data['mode'] === 'tambah' && $jumlah < 1) {
            return back()->withErrors(['jumlah' => 'Jumlah penambahan minimal 1.'])->withInput();
        }

        // Transaksi database + kunci baris agar stok tidak tertimpa proses lain
        $stokBaru = DB::transaction(function () use ($produk, $data, $jumlah) {
            $p = Produk::where('kode_produk', $produk->kode_produk)->lockForUpdate()->first();

            $baru = $data['mode'] === 'tambah' ? $p->stok + $jumlah : $jumlah;

            if ($baru > self::MAKS_STOK) {
                return null;
            }

            $p->stok = $baru;
            $p->save();

            return $baru;
        });

        if ($stokBaru === null) {
            return back()
                ->withErrors(['jumlah' => 'Stok akhir melebihi batas maksimal (1.000.000).'])
                ->withInput();
        }

        return redirect()->route('stok.index')
            ->with('success', 'Stok "' . $produk->nama_produk . '" berhasil diperbarui menjadi ' . $stokBaru . ' ' . $produk->satuan . '.');
    }

    private function pastikanMilikToko(Produk $produk): void
    {
        abort_if($produk->id_toko != session('id_toko'), 404);
    }
}