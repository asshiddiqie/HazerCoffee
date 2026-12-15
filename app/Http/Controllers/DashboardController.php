<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Stok dengan jumlah sama atau di bawah angka ini dianggap menipis
    const BATAS_STOK = 10;

    public function admin()
    {
        $idToko = session('id_toko');

        // Transaksi selesai pada hari ini
        $hariIni = Penjualan::where('id_toko', $idToko)
            ->where('status', 'selesai')
            ->whereDate('tgl_jual', today());

        $pendapatanHariIni = (clone $hariIni)->sum('total');
        $jumlahTransaksi   = (clone $hariIni)->count();

        $totalMenu   = Produk::where('id_toko', $idToko)->count();
        $stokMenipis = Produk::where('id_toko', $idToko)
            ->where('stok', '<=', self::BATAS_STOK)
            ->count();

        // 4 produk dengan stok paling sedikit (hanya yang menipis)
        $produkKritis = Produk::where('id_toko', $idToko)
            ->where('stok', '<=', self::BATAS_STOK)
            ->orderBy('stok')
            ->limit(4)
            ->get();

        // 5 transaksi terakhir beserta nama kasirnya
        $transaksiTerakhir = Penjualan::with('kasir')
            ->where('id_toko', $idToko)
            ->orderByDesc('tgl_jual')
            ->limit(5)
            ->get();

        return view('admin', [
            'pendapatanHariIni' => $pendapatanHariIni,
            'jumlahTransaksi'   => $jumlahTransaksi,
            'totalMenu'         => $totalMenu,
            'stokMenipis'       => $stokMenipis,
            'produkKritis'      => $produkKritis,
            'transaksiTerakhir' => $transaksiTerakhir,
            'batasStok'         => self::BATAS_STOK,
        ]);
    }

    public function kasir()
    {
        $idKasir = session('id_kasir');
        $idToko  = session('id_toko');

        // Transaksi selesai milik kasir ini pada hari ini
        $hariIni = Penjualan::where('id_kasir', $idKasir)
            ->where('status', 'selesai')
            ->whereDate('tgl_jual', today());

        $totalStruk    = (clone $hariIni)->count();
        $uangDiterima  = (clone $hariIni)->sum('total');

        // Menu favorit: 4 produk paling banyak terjual (transaksi dibatalkan tidak dihitung)
        $kodeTerlaris = DB::table('penjualan_detail')
            ->join('penjualan', 'penjualan.kode_jual', '=', 'penjualan_detail.kode_jual')
            ->where('penjualan.status', 'selesai')
            ->select('penjualan_detail.kode_produk', DB::raw('SUM(penjualan_detail.quantity) as terjual'))
            ->groupBy('penjualan_detail.kode_produk')
            ->orderByDesc('terjual')
            ->limit(4)
            ->pluck('kode_produk');

        $favorit = Produk::where('id_toko', $idToko)
            ->where('stok', '>', 0)
            ->whereIn('kode_produk', $kodeTerlaris)
            ->get();

        // Kalau belum ada penjualan, isi dengan produk lain agar bagian ini tidak kosong
        if ($favorit->count() < 4) {
            $tambahan = Produk::where('id_toko', $idToko)
                ->where('stok', '>', 0)
                ->whereNotIn('kode_produk', $favorit->pluck('kode_produk'))
                ->orderBy('nama_produk')
                ->limit(4 - $favorit->count())
                ->get();
            $favorit = $favorit->concat($tambahan);
        }

        // 5 transaksi terakhir milik kasir ini
        $riwayat = Penjualan::with('details.produk')
            ->where('id_kasir', $idKasir)
            ->orderByDesc('tgl_jual')
            ->limit(5)
            ->get();

        return view('kasir', [
            'totalStruk'   => $totalStruk,
            'uangDiterima' => $uangDiterima,
            'favorit'      => $favorit,
            'riwayat'      => $riwayat,
        ]);
    }
}