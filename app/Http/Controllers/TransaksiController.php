<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $idToko   = session('id_toko');
        $cari     = trim((string) $request->query('cari', ''));
        $kategori = $request->query('kategori');
        if (!is_string($kategori) || !in_array($kategori, Produk::KATEGORI, true)) {
            $kategori = '';
        }

        $query = Produk::where('id_toko', $idToko);

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', '%' . $cari . '%')
                  ->orWhere('kode_produk', 'like', '%' . $cari . '%');
            });
        }
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $produk    = $query->orderBy('nama_produk')->paginate(12)->withQueryString();
        $keranjang = $this->muatKeranjang();

        $jumlahKategori = Produk::where('id_toko', $idToko)
            ->selectRaw('kategori, COUNT(*) as n')
            ->groupBy('kategori')
            ->pluck('n', 'kategori');

        return view('transaksi.index', [
            'produk'         => $produk,
            'cari'           => $cari,
            'kategori'       => $kategori,
            'daftarKategori' => Produk::KATEGORI,
            'jumlahKategori' => $jumlahKategori,
            'totalMenu'      => $jumlahKategori->sum(),
            'items'          => $keranjang['items'],
            'total'          => $keranjang['total'],
            'jumlahItem'     => $keranjang['jumlah'],
            'qtyDiKeranjang' => $keranjang['qty'],
            'batasStok'      => DashboardController::BATAS_STOK,
        ]);
    }

    // Menambah produk ke keranjang (dari tombol +, input kode produk, atau menu favorit di dashboard)
    public function tambah(Request $request)
    {
        $data = $request->validate([
            'kode_produk' => ['required', 'string', 'max:10'],
            'jumlah'      => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.max'      => 'Kode produk maksimal 10 karakter.',
            'jumlah.integer'       => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'           => 'Jumlah minimal 1.',
            'jumlah.max'           => 'Jumlah maksimal 1000.',
        ]);

        $kodeInput = trim($data['kode_produk']);
        $jumlah    = (int) ($data['jumlah'] ?? 1);

        $produk = Produk::where('id_toko', session('id_toko'))
            ->where('kode_produk', $kodeInput)
            ->first();

        if (!$produk) {
            return $this->kembali($request)
                ->withErrors(['kode_produk' => 'Kode produk "' . $kodeInput . '" tidak ditemukan.'])
                ->withInput();
        }

        if ($produk->stok < 1) {
            return $this->kembali($request)
                ->withErrors(['kode_produk' => 'Menu "' . $produk->nama_produk . '" sedang habis.'])
                ->withInput();
        }

        $keranjang = session('keranjang', []);
        $kode      = $produk->kode_produk;
        $sudahAda  = (int) ($keranjang[$kode] ?? 0);
        $baru      = $sudahAda + $jumlah;

        if ($baru > $produk->stok) {
            return $this->kembali($request)
                ->withErrors([
                    'jumlah' => 'Jumlah melebihi stok. Stok "' . $produk->nama_produk . '" tersisa '
                        . $produk->stok . ', di keranjang sudah ' . $sudahAda . '.',
                ])
                ->withInput();
        }

        $keranjang[$kode] = $baru;
        session(['keranjang' => $keranjang]);

        // Dari dashboard: buka halaman transaksi agar keranjang langsung terlihat
        if ($this->dariDashboard($request)) {
            return redirect()->route('transaksi.index')
                ->with('success', '"' . $produk->nama_produk . '" ditambahkan ke keranjang.');
        }

        return back();
    }

    // Mengubah jumlah produk di keranjang
    public function ubah(Request $request, string $kode)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer'  => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'      => 'Jumlah minimal 1.',
            'jumlah.max'      => 'Jumlah maksimal 1000.',
        ]);

        $keranjang = session('keranjang', []);

        if (!isset($keranjang[$kode])) {
            return back()->with('error', 'Produk tidak ada di keranjang.');
        }

        $produk = Produk::where('id_toko', session('id_toko'))->where('kode_produk', $kode)->first();

        if (!$produk) {
            unset($keranjang[$kode]);
            session(['keranjang' => $keranjang]);
            return back()->with('error', 'Menu sudah tidak tersedia dan dihapus dari keranjang.');
        }

        if ((int) $data['jumlah'] > $produk->stok) {
            return back()->with('error',
                'Jumlah melebihi stok. Stok "' . $produk->nama_produk . '" tersisa ' . $produk->stok . '.');
        }

        $keranjang[$kode] = (int) $data['jumlah'];
        session(['keranjang' => $keranjang]);

        return back();
    }

    // Menghapus satu produk dari keranjang
    public function hapus(string $kode)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$kode]);
        session(['keranjang' => $keranjang]);

        return back();
    }

    // Mengosongkan seluruh keranjang
    public function kosongkan()
    {
        session()->forget('keranjang');

        return back();
    }

    // Permintaan berasal dari tombol Tambah di Menu Favorit (dashboard)?
    private function dariDashboard(Request $request): bool
    {
        return $request->input('lanjut') === 'transaksi';
    }

    // Tujuan pengalihan saat gagal: halaman transaksi (dari dashboard) atau halaman sebelumnya
    private function kembali(Request $request)
    {
        return $this->dariDashboard($request)
            ? redirect()->route('transaksi.index')
            : back();
    }

    // Menyusun isi keranjang dari data produk terbaru di database
    private function muatKeranjang(): array
    {
        $mentah = session('keranjang', []);

        $produk = Produk::where('id_toko', session('id_toko'))
            ->whereIn('kode_produk', array_map('strval', array_keys($mentah)))
            ->get()
            ->keyBy('kode_produk');

        $items  = [];
        $bersih = [];
        $qtyMap = [];
        $total  = 0;
        $jumlah = 0;

        foreach ($mentah as $kode => $qty) {
            $p = $produk->get((string) $kode);

            // Menu sudah dihapus atau stok habis: keluarkan dari keranjang
            if (!$p || $p->stok < 1) {
                continue;
            }

            // Stok berkurang setelah ditambahkan: sesuaikan jumlahnya
            $qty      = min((int) $qty, (int) $p->stok);
            $subtotal = $qty * $p->harga_satuan;

            $items[]  = ['produk' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
            $bersih[$p->kode_produk] = $qty;
            $qtyMap[$p->kode_produk] = $qty;
            $total  += $subtotal;
            $jumlah += $qty;
        }

        session(['keranjang' => $bersih]);

        return ['items' => $items, 'total' => $total, 'jumlah' => $jumlah, 'qty' => $qtyMap];
    }
}