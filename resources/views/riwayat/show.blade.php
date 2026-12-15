@extends('layout.app')

@section('title', 'Detail Transaksi')

@push('styles')
<style>
    .detail{max-width:760px}
    .head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:16px}
    .kode{font-family:Consolas,monospace;font-weight:800;font-size:20px}
    .meta{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px}
    .meta div{background:var(--peach-2);border-radius:12px;padding:12px}
    .meta small{display:block;font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase;margin-bottom:2px}
    .sum{background:var(--peach-2);border-radius:14px;padding:16px;margin-top:16px}
    .sum .r{display:flex;justify-content:space-between;padding:5px 0}
    .sum .kembali{border-top:1px dashed var(--line);margin-top:8px;padding-top:12px;font-size:20px;font-weight:800}
    .btns{display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;align-items:center}
    .btns form{margin:0;margin-left:auto}
    .dibatalkan .table-wrap,.dibatalkan .sum{opacity:.6}
    @media(max-width:700px){.meta{grid-template-columns:1fr 1fr}.btns form{margin-left:0}}
</style>
@endpush

@section('content')
    @php
        $rupiah  = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $isKasir = session('role') === 'kasir';
        $isAdmin = session('role') === 'admin';
        $qris    = $penjualan->metode_bayar === 'qris';
        $batal   = $penjualan->status === 'dibatalkan';
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Riwayat transaksi &bull; Detail</p>
            <h1>Detail Transaksi</h1>
        </div>
        <a href="{{ route('riwayat.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
    </div>

    <div class="card detail {{ $batal ? 'dibatalkan' : '' }}">
        @if ($batal)
            <div class="alert alert-error" style="opacity:1">
                <i class="bi bi-x-octagon"></i> Transaksi ini telah dibatalkan. Stok produk sudah dikembalikan dan transaksi tidak dihitung sebagai penjualan.
            </div>
        @endif

        <div class="head">
            <span class="kode">{{ $penjualan->kode_jual }}</span>
            <span class="badge {{ $batal ? 'badge-red' : 'badge-green' }}" style="font-size:13px;padding:6px 14px">
                {{ $batal ? 'Dibatalkan' : 'Selesai' }}
            </span>
        </div>

        <div class="meta">
            <div><small>Tanggal</small><strong>{{ $penjualan->tgl_jual->format('d/m/Y') }}</strong></div>
            <div><small>Jam</small><strong>{{ $penjualan->tgl_jual->format('H:i') }} WIB</strong></div>
            <div><small>Kasir</small><strong>{{ $penjualan->kasir->nama_kasir ?? '-' }}</strong></div>
            <div><small>Metode</small><strong>{{ $qris ? 'QRIS' : 'Tunai' }}</strong></div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Menu</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Jml</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($penjualan->details as $d)
                    <tr>
                        <td class="mono">{{ $d->kode_produk }}</td>
                        <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                        <td class="text-right">{{ $rupiah($d->harga_satuan) }}</td>
                        <td class="text-right">{{ $d->quantity }}</td>
                        <td class="text-right"><strong>{{ $rupiah($d->subtotal) }}</strong></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="sum">
            <div class="r"><span>Total</span><strong>{{ $rupiah($penjualan->total) }}</strong></div>
            <div class="r"><span>{{ $qris ? 'Dibayar via QRIS' : 'Uang dibayar' }}</span><strong>{{ $rupiah($penjualan->uang_bayar) }}</strong></div>
            @if ($qris && $penjualan->ref_pembayaran)
                <div class="r"><span>Nomor referensi</span><span class="mono">{{ $penjualan->ref_pembayaran }}</span></div>
            @endif
            @unless ($qris)
                <div class="r kembali"><span>Kembalian</span><span>{{ $rupiah($penjualan->kembalian) }}</span></div>
            @endunless
        </div>

        @if ($isKasir || ($isAdmin && !$batal))
            <div class="btns">
                @if ($isKasir)
                    <a href="{{ route('struk.pdf', $penjualan->kode_jual) }}" target="_blank" rel="noopener" class="btn btn-soft">
                        <i class="bi bi-printer"></i> Cetak Struk
                    </a>
                    <a href="{{ route('struk.pdf', ['kode' => $penjualan->kode_jual, 'unduh' => 1]) }}" class="btn btn-soft">
                        <i class="bi bi-download"></i> Unduh PDF
                    </a>
                @endif

                @if ($isAdmin && !$batal)
                    <form method="POST" action="{{ route('riwayat.batal', $penjualan->kode_jual) }}"
                          onsubmit="return confirm({{ Js::from('Batalkan transaksi ' . $penjualan->kode_jual . '? Stok produk akan dikembalikan dan transaksi tidak dihitung sebagai penjualan. Tindakan ini tidak dapat dibatalkan.') }})">
                        @csrf
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-octagon"></i> Batalkan Transaksi</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
@endsection