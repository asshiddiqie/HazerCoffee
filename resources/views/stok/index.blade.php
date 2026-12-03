@extends('layout.app')

@section('title', 'Mengelola Stok')

@push('styles')
<style>
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .tabs-row{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .tab-link{padding:8px 16px;border-radius:999px;background:var(--peach-2);font-weight:600;font-size:13px;color:var(--ink)}
    .tab-link.active{background:var(--ink);color:#fff}
    .toolbar{display:flex;gap:12px;align-items:center;margin-bottom:16px;flex-wrap:wrap}
    .search{flex:1;min-width:220px;position:relative}
    .search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted)}
    .search input{width:100%;padding:12px 14px 12px 42px;border:0;border-radius:12px;background:var(--peach-2);font-size:14px;font-family:inherit}
    .search input:focus{outline:none;box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .menu-name{display:flex;align-items:center;gap:12px}
    .menu-ico{width:42px;height:42px;border-radius:10px;background:var(--peach);display:grid;place-items:center;color:var(--brown);font-size:18px;flex-shrink:0}
    .kode-chip{display:inline-block;background:var(--peach-2);padding:3px 9px;border-radius:6px}
    .bar{height:6px;background:#f1d9cb;border-radius:99px;overflow:hidden;margin-top:6px;min-width:110px}
    .bar > span{display:block;height:100%;border-radius:99px}
    .c-red{background:var(--red)} .c-amber{background:#e0a030} .c-green{background:var(--green)}
    .kosong{color:var(--muted);text-align:center;padding:34px 8px}
    .btn-sm{padding:7px 14px;font-size:13px}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
    .pages{display:flex;gap:6px;flex-wrap:wrap}
    .pg{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;background:var(--peach-2);font-weight:600;color:var(--ink)}
    .pg.active{background:var(--ink);color:#fff}
    .pg.off{opacity:.45;pointer-events:none}
</style>
@endpush

@section('content')
    @php
        $tabs = ['semua' => 'Semua', 'kritis' => 'Menipis', 'aman' => 'Aman', 'habis' => 'Habis'];
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Inventaris POS</p>
            <h1>Mengelola Stok</h1>
            <p class="sub">Pantau ketersediaan stok setiap menu dan perbarui jumlahnya saat ada stok masuk atau hitung fisik.</p>
        </div>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-4" style="margin-bottom:20px">
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Total item dipantau</div>
                    <div class="stat-value">{{ $jumlah['semua'] }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-boxes"></i></div>
            </div>
            <div class="stat-note">Produk terdaftar</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Stok menipis</div>
                    <div class="stat-value" style="{{ $jumlah['kritis'] > 0 ? 'color:var(--amber)' : '' }}">{{ $jumlah['kritis'] }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
            <div class="stat-note">Sisa {{ $batas }} atau kurang</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Stok habis</div>
                    <div class="stat-value" style="{{ $jumlah['habis'] > 0 ? 'color:var(--red)' : '' }}">{{ $jumlah['habis'] }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-slash-circle"></i></div>
            </div>
            <div class="stat-note">Tidak bisa dipilih kasir</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Total unit stok</div>
                    <div class="stat-value">{{ number_format($totalUnit, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-archive"></i></div>
            </div>
            <div class="stat-note">Jumlah seluruh produk</div>
        </div>
    </div>

    <div class="card">
        {{-- Tab status --}}
        <div class="tabs-row">
            @foreach ($tabs as $kunci => $label)
                <a class="tab-link {{ $status === $kunci ? 'active' : '' }}"
                   href="{{ route('stok.index', ['status' => $kunci, 'cari' => $cari ?: null]) }}">
                    {{ $label }} ({{ $jumlah[$kunci] }})
                </a>
            @endforeach
        </div>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('stok.index') }}" class="toolbar">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama produk atau kode...">
            </div>
            <button type="submit" class="btn btn-soft">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('stok.index', ['status' => $status]) }}" class="btn btn-soft">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kode</th>
                        <th>Stok Saat Ini</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($produk as $p)
                    @php
                        $persen = min(100, max(4, ($p->stok / ($batas * 3)) * 100));
                        if ($p->stok == 0) { $warna = 'c-red'; $badge = 'badge-red'; $teks = 'Habis'; }
                        elseif ($p->stok <= $batas) { $warna = 'c-amber'; $badge = 'badge-amber'; $teks = 'Menipis'; }
                        else { $warna = 'c-green'; $badge = 'badge-green'; $teks = 'Aman'; }
                    @endphp
                    <tr>
                        <td>
                            <div class="menu-name">
                                <div class="menu-ico"><i class="bi bi-cup-hot"></i></div>
                                <strong>{{ $p->nama_produk }}</strong>
                            </div>
                        </td>
                        <td><span class="mono kode-chip">{{ $p->kode_produk }}</span></td>
                        <td>
                            <strong>{{ number_format($p->stok, 0, ',', '.') }} {{ $p->satuan }}</strong>
                            <div class="bar"><span class="{{ $warna }}" style="width: {{ $p->stok == 0 ? 0 : $persen }}%"></span></div>
                        </td>
                        <td><span class="badge {{ $badge }}">{{ $teks }}</span></td>
                        <td class="text-right">
                            <a href="{{ route('stok.edit', $p->kode_produk) }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-repeat"></i> Update</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="kosong">
                            {{ $cari !== '' ? 'Tidak ada produk yang cocok dengan "' . $cari . '".' : 'Tidak ada produk pada kelompok ini.' }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Nomor halaman --}}
        <div class="pager">
            <span>
                @if ($produk->total() > 0)
                    Menampilkan {{ $produk->firstItem() }} - {{ $produk->lastItem() }} dari {{ $produk->total() }} produk
                @endif
            </span>
            @if ($produk->hasPages())
                <div class="pages">
                    <a class="pg {{ $produk->onFirstPage() ? 'off' : '' }}" href="{{ $produk->previousPageUrl() ?? '#' }}">Sebelumnya</a>
                    @for ($i = 1; $i <= $produk->lastPage(); $i++)
                        <a class="pg {{ $i === $produk->currentPage() ? 'active' : '' }}" href="{{ $produk->url($i) }}">{{ $i }}</a>
                    @endfor
                    <a class="pg {{ $produk->hasMorePages() ? '' : 'off' }}" href="{{ $produk->nextPageUrl() ?? '#' }}">Selanjutnya</a>
                </div>
            @endif
        </div>
    </div>
@endsection