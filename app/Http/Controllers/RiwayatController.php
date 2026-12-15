<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $idToko  = session('id_toko');
        $isAdmin = session('role') === 'admin';

        // Validasi filter
        $aturan = [
            'cari'   => ['nullable', 'string', 'max:20'],
            'dari'   => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
            'kasir'  => ['nullable', 'integer'],
            'status' => ['nullable', 'in:selesai,dibatalkan'],
        ];
        if ($request->filled('dari') && is_string($request->query('dari'))) {
            $aturan['sampai'][] = 'after_or_equal:dari';
        }

        $v = Validator::make($request->query(), $aturan, [
            'cari.max'               => 'Kata kunci maksimal 20 karakter.',
            'dari.date_format'       => 'Tanggal awal tidak valid.',
            'sampai.date_format'     => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal'  => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'kasir.integer'          => 'Kasir tidak valid.',
            'status.in'              => 'Status tidak valid.',
        ]);

        // Filter yang tidak valid diabaikan, pesannya ditampilkan
        $filter = $v->fails() ? [] : $v->validated();

        $base = Penjualan::where('id_toko', $idToko);

        if (!$isAdmin) {
            $base->where('id_kasir', session('id_kasir'));
        } elseif (!empty($filter['kasir'])) {
            $base->where('id_kasir', $filter['kasir']);
        }

        if (!empty($filter['cari']))   $base->where('kode_jual', 'like', '%' . $filter['cari'] . '%');
        if (!empty($filter['dari']))   $base->whereDate('tgl_jual', '>=', $filter['dari']);
        if (!empty($filter['sampai'])) $base->whereDate('tgl_jual', '<=', $filter['sampai']);
        if (!empty($filter['status'])) $base->where('status', $filter['status']);

        // Kartu ringkasan (mengikuti filter)
        $jumlah = (clone $base)->count();
        $omzet  = (clone $base)->where('status', 'selesai')->sum('total');
        $batal  = (clone $base)->where('status', 'dibatalkan')->count();

        $omzetTunai = (clone $base)->where('status', 'selesai')->where('metode_bayar', 'tunai')->sum('total');
        $omzetQris  = (clone $base)->where('status', 'selesai')->where('metode_bayar', 'qris')->sum('total');

        $riwayat = (clone $base)
            ->with(['kasir', 'details.produk'])
            ->orderByDesc('tgl_jual')
            ->orderByDesc('kode_jual')
            ->paginate(10)
            ->withQueryString();

        $daftarKasir = $isAdmin
            ? Kasir::where('id_toko', $idToko)->orderBy('nama_kasir')->get(['id_kasir', 'nama_kasir'])
            : collect();

        $mentah = fn (string $k) => is_string($request->query($k)) ? $request->query($k) : '';

        return view('riwayat.index', [
            'riwayat'     => $riwayat,
            'jumlah'      => $jumlah,
            'omzet'       => $omzet,
            'omzetTunai'  => $omzetTunai,
            'omzetQris'   => $omzetQris,
            'batal'       => $batal,
            'daftarKasir' => $daftarKasir,
            'errorFilter' => $v->errors()->all(),
            'input'       => [
                'cari'   => $mentah('cari'),
                'dari'   => $mentah('dari'),
                'sampai' => $mentah('sampai'),
                'kasir'  => $mentah('kasir'),
                'status' => $mentah('status'),
            ],
        ]);
    }

    public function show(string $kode)
    {
        $query = Penjualan::with(['details.produk', 'kasir'])
            ->where('kode_jual', $kode)
            ->where('id_toko', session('id_toko'));

        // Kasir hanya boleh melihat transaksinya sendiri
        if (session('role') !== 'admin') {
            $query->where('id_kasir', session('id_kasir'));
        }

        return view('riwayat.show', ['penjualan' => $query->firstOrFail()]);
    }

    // Membatalkan transaksi (khusus Admin): status jadi dibatalkan dan stok dikembalikan
    public function batal(string $kode)
    {
        $hasil = DB::transaction(function () use ($kode) {
            // Kunci baris transaksi agar tidak bisa dibatalkan dua kali secara bersamaan
            $p = Penjualan::where('kode_jual', $kode)
                ->where('id_toko', session('id_toko'))
                ->lockForUpdate()
                ->first();

            if (!$p) {
                return 'tidak_ada';
            }

            if ($p->status !== 'selesai') {
                return 'sudah';
            }

            // Kembalikan stok setiap produk sesuai jumlah yang terjual
            $rincian = PenjualanDetail::where('kode_jual', $kode)->get();
            foreach ($rincian as $d) {
                Produk::where('kode_produk', $d->kode_produk)->increment('stok', (int) $d->quantity);
            }

            $p->status = 'dibatalkan';
            $p->save();

            return 'ok';
        });

        if ($hasil === 'tidak_ada') {
            abort(404);
        }

        if ($hasil === 'sudah') {
            return redirect()->route('riwayat.show', $kode)
                ->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        return redirect()->route('riwayat.show', $kode)
            ->with('success', 'Transaksi ' . $kode . ' berhasil dibatalkan dan stok produk dikembalikan.');
    }
}