@extends('layout.app')

@section('title', 'Dashboard Kasir')

@push('styles')
<style>
    .welcome{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px}
    .welcome h1{font-size:26px;margin:2px 0}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .hero{background:linear-gradient(135deg,#2b170d,#5a3010);color:#fff;border-radius:var(--radius);padding:26px}
    .hero small{letter-spacing:.08em;font-weight:700;color:#e8cdbd;font-size:11px}
    .hero h2{font-size:28px;line-height:1.2;margin:8px 0}
    .hero p{color:#e8cdbd;margin-bottom:18px}
    .btn-hero{background:#ffc58a;color:#2b170d;width:100%;justify-content:center;padding:14px;font-size:15px}
    .btn-hero.off{opacity:.6;cursor:not-allowed}
    .top-grid{display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:16px}
    .section-title{font-size:18px;font-weight:800;margin:26px 0 4px}
    .section-sub{color:var(--muted);margin-bottom:12px}
    .fav{background:#fff;border-radius:var(--radius);padding:18px;box-shadow:0 2px 10px rgba(93,58,36,.06)}
    .fav-img{height:100px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:34px;color:var(--brown);margin-bottom:12px;overflow:hidden}
    .fav-img img{width:100%;height:100%;object-fit:cover}
    .fav h4{font-size:15px;margin-bottom:2px}
    .fav .kode{font-family:Consolas,monospace;font-size:11px;color:var(--muted)}
    .fav-foot{display:flex;justify-content:space-between;align-items:center;margin-top:12px;gap:8px}
    .fav-foot strong{font-size:16px}
    .fav-foot form{margin:0}
    .btn-sm{padding:7px 14px;font-size:13px}
    .kosong{color:var(--muted);text-align:center;padding:26px 8px}
    .item-line{font-size:13px}
    .item-line small{color:var(--muted)}
    @media(max-width:1100px){.top-grid{grid-template-columns:1fr 1fr}.hero{grid-column:1/-1}}
    @media(max-width:560px){.top-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    @php
        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $adaTransaksi = Route::has('transaksi.index');
    @endphp

    <div class="card welcome">
        <div>
            <p class="eyebrow">Kasir aktif &bull; {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1>{{ $sapaan }}, {{ session('nama_kasir') }}</h1>
        </div>
        <span class="badge badge-green" style="font-size:13px;padding:8px 16px">Siap Menerima Pelanggan</span>
    </div>

    <div class="top-grid">
        <div class="hero">
            <small>POINT OF SALE</small>
            <h2>Kasir Siap Transaksi</h2>
            <p>Pilih menu pelanggan, atur keranjang, lalu proses pembayaran.</p>
            @if ($adaTransaksi)
                <a href="{{ route('transaksi.index') }}" class="btn btn-hero"><i class="bi bi-cart3"></i> Mulai Transaksi Baru</a>
            @else
                <span class="btn btn-hero off"><i class="bi bi-cart3"></i> Mulai Transaksi Baru</span>
            @endif
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Total struk hari ini</div>
                    <div class="stat-value">{{ $totalStruk }} <small style="font-size:14px;font-weight:600">Order</small></div>
                </div>
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
            <div class="stat-note">Transaksi selesai milik Anda</div>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Uang diterima hari ini</div>
                    <div class="stat-value" style="font-size:24px">{{ $rupiah($uangDiterima) }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-note">Total penjualan Anda</div>
        </div>
    </div>

    <h2 class="section-title">Menu Favorit Cepat</h2>
    <p class="section-sub">Menu yang paling sering dipesan. Klik Tambah untuk langsung memasukkan ke keranjang.</p>
    <div class="grid grid-4">
        @forelse ($favorit as $p)
            <div class="fav">
                <div class="fav-img">
                    @if ($p->foto_url)
                        <img src="{{ $p->foto_url }}" alt="{{ $p->nama_produk }}">
                    @else
                        <i class="bi bi-cup-hot"></i>
                    @endif
                </div>
                <h4>{{ $p->nama_produk }}</h4>
                <span class="kode">{{ $p->kode_produk }} &bull; Stok {{ $p->stok }}</span>
                <div class="fav-foot">
                    <strong>{{ $rupiah($p->harga_satuan) }}</strong>
                    <form method="POST" action="{{ route('keranjang.tambah') }}">
                        @csrf
                        <input type="hidden" name="kode_produk" value="{{ $p->kode_produk }}">
                        <input type="hidden" name="lanjut" value="transaksi">
                        <button type="submit" class="btn btn-soft btn-sm"><i class="bi bi-plus-lg"></i> Tambah</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card kosong" style="grid-column:1/-1">Belum ada menu yang tersedia.</div>
        @endforelse
    </div>

    <div class="card" style="margin-top:26px">
        <h3 class="card-title" style="margin-bottom:4px">Riwayat Transaksi Terakhir</h3>
        <p class="section-sub">5 transaksi terbaru yang Anda selesaikan</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th><th>Waktu</th><th>Rincian Item</th>
                        <th class="text-right">Total</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($riwayat as $t)
                    <tr>
                        <td class="mono">{{ $t->kode_jual }}</td>
                        <td>{{ $t->tgl_jual->format('d/m H:i') }}</td>
                        <td class="item-line">
                            @foreach ($t->details as $d)
                                {{ $d->quantity }}x {{ $d->produk->nama_produk ?? $d->kode_produk }}@if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td class="text-right"><strong>{{ $rupiah($t->total) }}</strong></td>
                        <td>
                            <span class="badge {{ $t->status === 'selesai' ? 'badge-green' : 'badge-red' }}">
                                {{ $t->status === 'selesai' ? 'Berhasil' : 'Dibatalkan' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection