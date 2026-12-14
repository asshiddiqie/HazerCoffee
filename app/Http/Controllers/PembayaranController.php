<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    // Halaman pembayaran: menampilkan total dan pilihan metode
    public function index()
    {
        $k = $this->muatKeranjang();

        if (count($k['items']) === 0) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Keranjang masih kosong. Pilih menu terlebih dahulu.');
        }

        return view('pembayaran.index', [
            'items'   => $k['items'],
            'total'   => $k['total'],
            'jumlah'  => $k['jumlah'],
            'adaQris' => is_file(public_path('images/qris.png')),
        ]);
    }

    // Memproses pembayaran (tunai atau QRIS)
    public function proses(Request $request)
    {
        $data = $request->validate([
            'metode'         => ['required', 'in:tunai,qris'],
            'uang_bayar'     => ['exclude_unless:metode,tunai', 'required', 'numeric', 'min:0', 'max:9999999999'],
            'ref_pembayaran' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/'],
        ], [
            'metode.required'        => 'Pilih metode pembayaran.',
            'metode.in'              => 'Metode pembayaran tidak valid.',
            'uang_bayar.required'    => 'Nominal uang wajib diisi.',
            'uang_bayar.numeric'     => 'Nominal uang harus berupa angka.',
            'uang_bayar.min'         => 'Nominal uang tidak boleh kurang dari 0.',
            'uang_bayar.max'         => 'Nominal uang melebihi batas maksimal (9.999.999.999).',
            'ref_pembayaran.max'     => 'Nomor referensi maksimal 50 karakter.',
            'ref_pembayaran.regex'   => 'Nomor referensi hanya boleh huruf, angka, titik, strip, dan garis bawah.',
        ]);

        $metode    = $data['metode'];
        $ref       = $metode === 'qris' ? (trim((string) ($data['ref_pembayaran'] ?? '')) ?: null) : null;
        $uangInput = $metode === 'tunai' ? round((float) $data['uang_bayar'], 2) : null;

        // Semua langkah di bawah berhasil bersama-sama, atau dibatalkan bersama-sama
        $kodeJual = DB::transaction(function () use ($metode, $ref, $uangInput) {
            $keranjang = session('keranjang', []);

            if (empty($keranjang)) {
                throw ValidationException::withMessages(['keranjang' => 'Keranjang masih kosong.']);
            }

            ksort($keranjang);

            // 1. Kunci setiap produk, cek stok, dan hitung total dari harga di database
            $baris = [];
            $total = 0;

            foreach ($keranjang as $kodeProduk => $qty) {
                $qty = (int) $qty;

                $p = Produk::where('id_toko', session('id_toko'))
                    ->where('kode_produk', (string) $kodeProduk)
                    ->lockForUpdate()
                    ->first();

                if (!$p) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Menu dengan kode ' . $kodeProduk . ' sudah tidak tersedia. Periksa kembali keranjang.',
                    ]);
                }

                if ($p->stok < $qty) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Stok "' . $p->nama_produk . '" tidak mencukupi (tersisa ' . $p->stok
                            . '). Ubah jumlah di keranjang terlebih dahulu.',
                    ]);
                }

                $subtotal = $qty * (float) $p->harga_satuan;
                $baris[]  = ['produk' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
                $total   += $subtotal;
            }

            $total = round($total, 2);

            // 2. Tentukan uang dibayar: QRIS = sebesar total, tunai = nominal input kasir
            $uangBayar = $metode === 'qris' ? $total : $uangInput;

            if ($uangBayar < $total) {
                $kurang = $total - $uangBayar;
                throw ValidationException::withMessages([
                    'uang_bayar' => 'Uang kurang dari total transaksi. Kurang Rp ' . number_format($kurang, 0, ',', '.') . '.',
                ]);
            }

            $kembalian = round($uangBayar - $total, 2);
            $kodeJual  = $this->buatKode();

            // 3. Simpan transaksi
            Penjualan::create([
                'kode_jual'      => $kodeJual,
                'id_kasir'       => session('id_kasir'),
                'id_toko'        => session('id_toko'),
                'tgl_jual'       => now(),
                'total'          => $total,
                'uang_bayar'     => $uangBayar,
                'kembalian'      => $kembalian,
                'metode_bayar'   => $metode,
                'ref_pembayaran' => $ref,
                'status'         => 'selesai',
            ]);

            // 4. Simpan rincian dan kurangi stok
            foreach ($baris as $b) {
                PenjualanDetail::create([
                    'kode_jual'    => $kodeJual,
                    'kode_produk'  => $b['produk']->kode_produk,
                    'quantity'     => $b['qty'],
                    'harga_satuan' => $b['produk']->harga_satuan,
                    'subtotal'     => $b['subtotal'],
                ]);

                $b['produk']->stok = $b['produk']->stok - $b['qty'];
                $b['produk']->save();
            }

            return $kodeJual;
        });

        session()->forget('keranjang');

        return redirect()->route('pembayaran.selesai', $kodeJual);
    }

    // Halaman pembayaran berhasil (hanya untuk kasir pemilik transaksi)
    public function selesai(string $kode)
    {
        $penjualan = Penjualan::with(['details.produk', 'kasir'])
            ->where('kode_jual', $kode)
            ->where('id_kasir', session('id_kasir'))
            ->firstOrFail();

        return view('pembayaran.selesai', ['penjualan' => $penjualan]);
    }

    // Kode transaksi: HZ + yymmdd + nomor urut 4 digit, contoh HZ2611140001
    private function buatKode(): string
    {
        $prefix = 'HZ' . now()->format('ymd');

        $terakhir = Penjualan::where('kode_jual', 'like', $prefix . '%')
            ->orderByDesc('kode_jual')
            ->lockForUpdate()
            ->value('kode_jual');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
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
        $total  = 0;
        $jumlah = 0;

        foreach ($mentah as $kode => $qty) {
            $p = $produk->get((string) $kode);

            if (!$p || $p->stok < 1) {
                continue;
            }

            $qty      = min((int) $qty, (int) $p->stok);
            $subtotal = $qty * (float) $p->harga_satuan;

            $items[] = ['produk' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
            $total  += $subtotal;
            $jumlah += $qty;
        }

        return ['items' => $items, 'total' => $total, 'jumlah' => $jumlah];
    }
}