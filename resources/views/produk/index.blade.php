@extends('layout.app')

@section('title', 'Mengelola Menu')

@push('styles')
<style>
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .toolbar{display:flex;gap:12px;align-items:center;margin-bottom:16px;flex-wrap:wrap}
    .search{flex:1;min-width:220px;position:relative}
    .search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted)}
    .search input{width:100%;padding:12px 14px 12px 42px;border:0;border-radius:12px;background:var(--peach-2);font-size:14px;font-family:inherit}
    .search input:focus{outline:none;box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .chip{padding:8px 16px;border-radius:999px;background:var(--peach-2);font-weight:600;font-size:13px;color:var(--ink)}
    .chip.active{background:var(--ink);color:#fff}
    .menu-name{display:flex;align-items:center;gap:12px}
    .menu-ico{width:44px;height:44px;border-radius:10px;background:var(--peach);display:grid;place-items:center;color:var(--brown);font-size:18px;flex-shrink:0}
    .thumb{width:44px;height:44px;border-radius:10px;object-fit:cover;flex-shrink:0;background:var(--peach)}
    .kode-chip{display:inline-block;background:var(--peach-2);padding:3px 9px;border-radius:6px}
    .badge-soft{background:var(--peach);color:var(--brown)}
    .kosong{color:var(--muted);text-align:center;padding:34px 8px}
    .btn-sm{padding:7px 14px;font-size:13px}
    .aksi{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap}
    .aksi form{margin:0}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
    .pages{display:flex;gap:6px;flex-wrap:wrap}
    .pg{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;background:var(--peach-2);font-weight:600;color:var(--ink)}
    .pg.active{background:var(--ink);color:#fff}
    .pg.off{opacity:.45;pointer-events:none}
</style>
@endpush

@section('content')
    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $adaTambah = Route::has('produk.create');
        $adaFilter = $cari !== '' || $kategori !== '';
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Katalog kasir POS</p>
            <h1>Mengelola Menu &amp; Produk</h1>
            <p class="sub">Kelola daftar menu yang dijual dan dipilih kasir saat transaksi.</p>
        </div>
        @if ($adaTambah)
            <a href="{{ route('produk.create') }}" class="btn btn-dark"><i class="bi bi-plus-circle"></i> Tambah Menu Baru</a>
        @endif
    </div>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-4" style="margin-bottom:20px">
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Total menu</div>
                    <div class="stat-value">{{ $totalMenu }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-cup-hot"></i></div>
            </div>
            <div class="stat-note">Terdaftar di katalog</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Stok menipis</div>
                    <div class="stat-value" style="{{ $menipis > 0 ? 'color:var(--amber)' : '' }}">{{ $menipis }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
            <div class="stat-note">Sisa {{ $batasStok }} atau kurang</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Menu habis</div>
                    <div class="stat-value" style="{{ $habis > 0 ? 'color:var(--red)' : '' }}">{{ $habis }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-slash-circle"></i></div>
            </div>
            <div class="stat-note">Perlu restok</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Produk terlaris</div>
                    <div class="stat-value" style="font-size:20px">{{ $terlaris->nama_produk ?? '-' }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-fire"></i></div>
            </div>
            <div class="stat-note">{{ $terlaris ? $terlaris->terjual . ' terjual' : 'Belum ada penjualan' }}</div>
        </div>
    </div>

    {{-- Tabel menu --}}
    <div class="card">
        {{-- Chip kategori --}}
        <div class="chips">
            <a class="chip {{ $kategori === '' ? 'active' : '' }}"
               href="{{ route('produk.index', ['cari' => $cari ?: null]) }}">Semua Menu ({{ $totalMenu }})</a>
            @foreach ($daftarKategori as $k)
                @if (($jumlahKategori[$k] ?? 0) > 0 || $kategori === $k)
                    <a class="chip {{ $kategori === $k ? 'active' : '' }}"
                       href="{{ route('produk.index', ['kategori' => $k, 'cari' => $cari ?: null]) }}">{{ $k }} ({{ $jumlahKategori[$k] ?? 0 }})</a>
                @endif
            @endforeach
        </div>

        <form method="GET" action="{{ route('produk.index') }}" class="toolbar">
            @if ($kategori !== '')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari berdasarkan nama menu atau kode produk...">
            </div>
            <button type="submit" class="btn btn-soft">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('produk.index', ['kategori' => $kategori ?: null]) }}" class="btn btn-soft">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Kode</th>
                        <th>Satuan</th>
                        <th class="text-right">Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($produk as $p)
                    <tr>
                        <td>
                            <div class="menu-name">
                                @if ($p->foto_url)
                                    <img src="{{ $p->foto_url }}" alt="{{ $p->nama_produk }}" class="thumb">
                                @else
                                    <div class="menu-ico"><i class="bi bi-cup-hot"></i></div>
                                @endif
                                <strong>{{ $p->nama_produk }}</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-soft">{{ $p->kategori }}</span></td>
                        <td><span class="mono kode-chip">{{ $p->kode_produk }}</span></td>
                        <td>{{ $p->satuan }}</td>
                        <td class="text-right"><strong>{{ $rupiah($p->harga_satuan) }}</strong></td>
                        <td>
                            @if ($p->stok == 0)
                                <span class="badge badge-red">Habis</span>
                            @elseif ($p->stok <= $batasStok)
                                <span class="badge badge-amber">{{ $p->stok }} {{ $p->satuan }}</span>
                            @else
                                <span class="badge badge-green">{{ $p->stok }} {{ $p->satuan }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('produk.edit', $p->kode_produk) }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil-square"></i> Ubah</a>
                                <form method="POST" action="{{ route('produk.destroy', $p->kode_produk) }}"
                                      onsubmit="return confirm({{ Js::from('Hapus menu "' . $p->nama_produk . '"? Tindakan ini tidak dapat dibatalkan.') }})">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="kosong">
                            {{ $adaFilter ? 'Tidak ada menu yang cocok dengan filter.' : 'Belum ada menu.' }}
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
                    Menampilkan {{ $produk->firstItem() }} - {{ $produk->lastItem() }} dari {{ $produk->total() }} menu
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