@extends('layout.app')

@section('title', 'Pembayaran Berhasil')

@push('styles')
<style>
    .done{max-width:680px;margin:0 auto}
    .ok-ico{width:76px;height:76px;border-radius:50%;background:var(--green-bg);color:var(--green);display:grid;place-items:center;font-size:42px;margin:0 auto 12px}
    .center{text-align:center}
    .kode{font-family:Consolas,monospace;font-weight:800;font-size:18px;background:var(--peach-2);display:inline-block;padding:6px 14px;border-radius:10px;margin-top:6px}
    .sum{background:var(--peach-2);border-radius:14px;padding:16px;margin-top:16px}
    .sum .r{display:flex;justify-content:space-between;padding:5px 0}
    .sum .kembali{border-top:1px dashed var(--line);margin-top:8px;padding-top:12px;font-size:22px;font-weight:800;color:var(--green)}
    .badge-soft{background:var(--peach);color:var(--brown)}
    .btns{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap}
    .btns .btn{flex:1;justify-content:center;padding:13px;white-space:nowrap}
</style>
@endpush

@section('content')
    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $qris = $penjualan->metode_bayar === 'qris';
    @endphp

    <div class="done">
        <div class="card">
            <div class="center">
                <div class="ok-ico"><i class="bi bi-check-lg"></i></div>
                <h1 style="font-size:26px">Pembayaran Berhasil</h1>
                <p class="sub" style="margin:4px auto">{{ $penjualan->tgl_jual->format('d/m/Y H:i') }} &bull; Kasir {{ $penjualan->kasir->nama_kasir ?? '-' }}</p>
                <span class="kode">{{ $penjualan->kode_jual }}</span>
            </div>

            <div class="table-wrap" style="margin-top:20px">
                <table>
                    <thead>
                        <tr><th>Menu</th><th class="text-right">Harga</th><th class="text-right">Jml</th><th class="text-right">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($penjualan->details as $d)
                        <tr>
                            <td>{{ $d->produk->nama_produk ?? $d->kode_produk }}</td>
                            <td class="text-right">{{ $rupiah($d->harga_satuan) }}</td>
                            <td class="text-right">{{ $d->quantity }}</td>
                            <td class="text-right"><strong>{{ $rupiah($d->subtotal) }}</strong></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="sum">
                <div class="r"><span>Metode pembayaran</span><span class="badge badge-soft">{{ $qris ? 'QRIS' : 'Tunai' }}</span></div>
                @if ($qris && $penjualan->ref_pembayaran)
                    <div class="r"><span>Nomor referensi</span><span class="mono">{{ $penjualan->ref_pembayaran }}</span></div>
                @endif
                <div class="r"><span>Total</span><strong>{{ $rupiah($penjualan->total) }}</strong></div>
                <div class="r"><span>{{ $qris ? 'Dibayar via QRIS' : 'Uang dibayar' }}</span><strong>{{ $rupiah($penjualan->uang_bayar) }}</strong></div>
                @unless ($qris)
                    <div class="r kembali"><span>Kembalian</span><span>{{ $rupiah($penjualan->kembalian) }}</span></div>
                @endunless
            </div>

            <div class="btns">
                <a href="{{ route('struk.pdf', $penjualan->kode_jual) }}" target="_blank" rel="noopener" class="btn btn-soft">
                    <i class="bi bi-printer"></i> Cetak Struk
                </a>
                <a href="{{ route('struk.pdf', ['kode' => $penjualan->kode_jual, 'unduh' => 1]) }}" class="btn btn-soft">
                    <i class="bi bi-download"></i> Unduh PDF
                </a>
                <a href="{{ route('transaksi.index') }}" class="btn btn-dark">
                    <i class="bi bi-plus-circle"></i> Transaksi Baru
                </a>
            </div>
        </div>
    </div>
@endsection