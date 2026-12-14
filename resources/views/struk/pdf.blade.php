<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $penjualan->kode_jual }}</title>
    <style>
        @page { margin: 14px 12px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5pt; color: #000; margin: 0; }
        .c { text-align: center; }
        .r { text-align: right; }
        .b { font-weight: bold; }
        .toko { font-size: 12pt; font-weight: bold; margin-bottom: 2px; }
        .kecil { font-size: 7.5pt; }
        .garis { border-top: 1px dashed #000; margin: 7px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        .nama { font-weight: bold; margin-top: 4px; }
        .total td { font-size: 10pt; font-weight: bold; padding-top: 3px; }
    </style>
</head>
<body>
@php
    $rp   = fn ($n) => number_format($n, 0, ',', '.');
    $qris = $penjualan->metode_bayar === 'qris';
@endphp

    {{-- Identitas toko --}}
    <div class="c">
        <div class="toko">{{ $toko->nama_toko ?? 'HazerCoffee' }}</div>
        @if (!empty($toko->alamat)) <div class="kecil">{{ $toko->alamat }}</div> @endif
        @if (!empty($toko->telepon)) <div class="kecil">Telp. {{ $toko->telepon }}</div> @endif
    </div>

    <div class="garis"></div>

    {{-- Info transaksi --}}
    <table>
        <tr><td style="width:30%">No. Struk</td><td>: {{ $penjualan->kode_jual }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ $penjualan->tgl_jual->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td>: {{ $penjualan->kasir->nama_kasir ?? '-' }}</td></tr>
        <tr><td>Metode</td><td>: {{ $qris ? 'QRIS' : 'Tunai' }}</td></tr>
        @if ($qris && $penjualan->ref_pembayaran)
            <tr><td>Ref</td><td>: {{ $penjualan->ref_pembayaran }}</td></tr>
        @endif
    </table>

    <div class="garis"></div>

    {{-- Daftar produk --}}
    @foreach ($penjualan->details as $d)
        <div class="nama">{{ $d->produk->nama_produk ?? $d->kode_produk }}</div>
        <table>
            <tr>
                <td>{{ $d->quantity }} x {{ $rp($d->harga_satuan) }}</td>
                <td class="r">{{ $rp($d->subtotal) }}</td>
            </tr>
        </table>
    @endforeach

    <div class="garis"></div>

    {{-- Total dan pembayaran --}}
    <table>
        <tr class="total"><td>TOTAL</td><td class="r">Rp {{ $rp($penjualan->total) }}</td></tr>
        @if ($qris)
            <tr><td>QRIS</td><td class="r">Rp {{ $rp($penjualan->uang_bayar) }}</td></tr>
        @else
            <tr><td>Tunai</td><td class="r">Rp {{ $rp($penjualan->uang_bayar) }}</td></tr>
            <tr class="b"><td>Kembalian</td><td class="r">Rp {{ $rp($penjualan->kembalian) }}</td></tr>
        @endif
    </table>

    <div class="garis"></div>

    <div class="c kecil">
        @if ($penjualan->status !== 'selesai')
            <div class="b">** TRANSAKSI DIBATALKAN **</div>
        @endif
        Terima kasih atas kunjungan Anda<br>
        Selamat menikmati
    </div>
</body>
</html>