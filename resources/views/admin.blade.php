@extends('layout.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .welcome{margin-bottom:18px}
    .welcome h1{font-size:28px;margin:4px 0}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .card-dark .stat-icon{background:rgba(255,255,255,.12);color:#fff}
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .link-more{display:inline-flex;align-items:center;gap:6px;margin-top:10px;font-weight:700;font-size:13px;color:var(--brown)}
    .section-title{font-size:18px;font-weight:800;margin:26px 0 12px}
    .shortcut{display:flex;align-items:center;gap:14px;background:#fff;border-radius:var(--radius);padding:18px;box-shadow:0 2px 10px rgba(93,58,36,.06);transition:transform .15s}
    .shortcut:hover{transform:translateY(-2px)}
    .shortcut .stat-icon{flex-shrink:0}
    .shortcut strong{display:block}
    .shortcut small{color:var(--muted)}
    .shortcut .go{margin-left:auto;color:var(--muted);font-size:18px}
    .row-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .row-head .card-title{margin:0}
    .kritis{background:var(--peach-2);border-radius:14px;padding:14px;margin-bottom:12px}
    .kritis-top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px}
    .bar{height:6px;background:#f1d9cb;border-radius:99px;overflow:hidden}
    .bar > span{display:block;height:100%;background:var(--red);border-radius:99px}
    .kritis small{display:block;color:var(--muted);margin-top:6px}
    .kosong{color:var(--muted);text-align:center;padding:26px 8px}
    @media(max-width:1100px){.welcome h1{font-size:24px}}
</style>
@endpush

@section('content')
    @php
        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $link = fn ($nama) => Route::has($nama) ? route($nama) : '#';
    @endphp

    <div class="card welcome">
        <p class="eyebrow">Ringkasan operasional admin &bull; {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        <h1>{{ $sapaan }}, {{ session('nama_kasir') }}</h1>
        <p class="sub">Pantau penjualan, katalog menu, dan ketersediaan stok HazerCoffee.</p>
    </div>

    {{-- Empat kartu ringkasan --}}
    <div class="grid grid-4">
        <div class="card card-dark">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Pendapatan hari ini</div>
                    <div class="stat-value">{{ $rupiah($pendapatanHariIni) }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-note">Dari transaksi berstatus selesai</div>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Katalog menu</div>
                    <div class="stat-value">{{ $totalMenu }} <small style="font-size:14px;font-weight:600">Produk</small></div>
                </div>
                <div class="stat-icon"><i class="bi bi-cup-hot"></i></div>
            </div>
            <a href="{{ $link('produk.index') }}" class="link-more">Kelola Menu <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Stok menipis</div>
                    <div class="stat-value" style="{{ $stokMenipis > 0 ? 'color:var(--red)' : '' }}">{{ $stokMenipis }} <small style="font-size:14px;font-weight:600">Produk</small></div>
                </div>
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            </div>
            <a href="{{ $link('stok.index') }}" class="link-more">Cek Stok <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Transaksi hari ini</div>
                    <div class="stat-value">{{ $jumlahTransaksi }} <small style="font-size:14px;font-weight:600">Nota</small></div>
                </div>
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
            <a href="{{ $link('riwayat.index') }}" class="link-more">Lihat Riwayat <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    {{-- Pintasan --}}
    <h2 class="section-title">Pintasan Navigasi Admin</h2>
    <div class="grid grid-3">
        <a href="{{ $link('produk.index') }}" class="shortcut">
            <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
            <div><strong>Mengelola Menu</strong><small>Tambah, ubah, hapus menu</small></div>
            <i class="bi bi-plus-lg go"></i>
        </a>
        <a href="{{ $link('stok.index') }}" class="shortcut">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div><strong>Mengelola Stok</strong><small>Pantau dan perbarui stok</small></div>
            <i class="bi bi-arrow-repeat go"></i>
        </a>
        <a href="{{ $link('riwayat.index') }}" class="shortcut">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div><strong>Riwayat Transaksi</strong><small>Lihat nota dan rinciannya</small></div>
            <i class="bi bi-arrow-right go"></i>
        </a>
    </div>

    {{-- Tabel dan stok kritis --}}
    <div class="grid grid-2" style="margin-top:26px">
        <div class="card">
            <div class="row-head">
                <h3 class="card-title">5 Transaksi Terakhir</h3>
                <a href="{{ $link('riwayat.index') }}" class="link-more" style="margin:0">Selengkapnya <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th><th>Kasir</th><th>Waktu</th>
                            <th class="text-right">Total</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($transaksiTerakhir as $t)
                        <tr>
                            <td class="mono">{{ $t->kode_jual }}</td>
                            <td>{{ $t->kasir->nama_kasir ?? '-' }}</td>
                            <td>{{ $t->tgl_jual->format('d/m H:i') }}</td>
                            <td class="text-right"><strong>{{ $rupiah($t->total) }}</strong></td>
                            <td>
                                <span class="badge {{ $t->status === 'selesai' ? 'badge-green' : 'badge-red' }}">
                                    {{ ucfirst($t->status) }}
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

        <div class="card">
            <div class="row-head">
                <h3 class="card-title">Stok Minimum Kritis</h3>
                <a href="{{ $link('stok.index') }}" class="link-more" style="margin:0">Kelola <i class="bi bi-arrow-right"></i></a>
            </div>
            @forelse ($produkKritis as $p)
                @php $persen = min(100, max(3, ($p->stok / $batasStok) * 100)); @endphp
                <div class="kritis">
                    <div class="kritis-top">
                        <strong>{{ $p->nama_produk }}</strong>
                        <span class="badge {{ $p->stok == 0 ? 'badge-red' : 'badge-amber' }}">
                            {{ $p->stok == 0 ? 'Habis' : 'Sisa ' . $p->stok . ' ' . $p->satuan }}
                        </span>
                    </div>
                    <div class="bar"><span style="width: {{ $persen }}%"></span></div>
                    <small>Batas aman: {{ $batasStok }} {{ $p->satuan }}</small>
                </div>
            @empty
                <div class="kosong"><i class="bi bi-check-circle" style="font-size:28px;color:var(--green)"></i><br>Semua stok masih aman.</div>
            @endforelse
        </div>
    </div>
@endsection