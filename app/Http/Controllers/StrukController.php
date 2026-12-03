<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Toko;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StrukController extends Controller
{
    public function pdf(Request $request, string $kode)
    {
        // Hanya transaksi milik toko kasir yang sedang login
        $penjualan = Penjualan::with(['details.produk', 'kasir'])
            ->where('kode_jual', $kode)
            ->where('id_toko', session('id_toko'))
            ->firstOrFail();

        $toko = Toko::find($penjualan->id_toko);

        // Tinggi kertas mengikuti jumlah dan panjang nama menu (lebar 80 mm = 226,77 pt)
        $tinggi = 330;
        $tinggi += ceil(mb_strlen((string) ($toko->alamat ?? '')) / 34) * 12;
        foreach ($penjualan->details as $d) {
            $nama = (string) ($d->produk->nama_produk ?? $d->kode_produk);
            $tinggi += (ceil(mb_strlen($nama) / 26) * 12) + 18;
        }

        $pdf = Pdf::loadView('struk.pdf', [
            'penjualan' => $penjualan,
            'toko'      => $toko,
        ])->setPaper([0, 0, 226.77, $tinggi], 'portrait');

        $namaFile = 'struk-' . $penjualan->kode_jual . '.pdf';

        // ?unduh=1 -> diunduh, tanpa itu -> dibuka di browser (siap dicetak)
        return $request->boolean('unduh')
            ? $pdf->download($namaFile)
            : $pdf->stream($namaFile);
    }
}