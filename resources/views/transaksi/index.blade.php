@extends('layout.app')

@section('title', 'Melakukan Transaksi')

@push('styles')
<style>
    .trx{display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start}
    .top-forms{display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:16px}
    .form-line{display:flex;gap:8px;align-items:flex-start}
    .form-line .field{flex:1;position:relative}
    .form-line .field i{position:absolute;left:14px;top:13px;color:var(--muted)}
    .form-line input{width:100%;padding:12px 14px;border:0;border-radius:12px;background:var(--peach-2);font-size:14px;font-family:inherit}
    .form-line input.ic{padding-left:42px}
    .form-line input:focus{outline:none;box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .form-line input.err{box-shadow:0 0 0 2px var(--red)}
    .lbl{font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase;margin-bottom:8px;display:block}
    .qty-in{width:80px !important;flex:none}
    .chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
    .chip{padding:8px 16px;border-radius:999px;background:#fff;font-weight:600;font-size:13px;color:var(--ink);box-shadow:0 1px 4px rgba(93,58,36,.08)}
    .chip.active{background:var(--ink);color:#fff}
    .produk-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
    .pcard{background:#fff;border-radius:var(--radius);padding:14px;box-shadow:0 2px 10px rgba(93,58,36,.06);position:relative}
    .pcard.habis{opacity:.55}
    .inbadge{position:absolute;top:10px;left:10px;background:var(--ink);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;z-index:1}
    .pimg{height:110px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:36px;color:var(--brown);margin-bottom:10px;overflow:hidden}
    .pimg img{width:100%;height:100%;object-fit:cover}
    .pmeta{display:flex;justify-content:space-between;align-items:center;gap:6px;margin-bottom:6px}
    .pcard h4{font-size:15px;line-height:1.3;min-height:40px}
    .pcat{font-size:11px;color:var(--muted);margin-top:2px}
    .pfoot{display:flex;justify-content:space-between;align-items:center;margin-top:10px;gap:8px}
    .pfoot strong{font-size:16px}
    .addbtn{width:38px;height:38px;border:0;border-radius:10px;background:var(--ink);color:#fff;font-size:18px;cursor:pointer;display:grid;place-items:center}
    .addbtn:hover{background:var(--brown)}
    .addbtn:disabled{background:var(--peach);color:#c4a999;cursor:not-allowed}
    .cart{position:sticky;top:76px}
    .cart-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
    .cart-head h3{font-size:18px}
    .count{font-size:11px;background:var(--peach);padding:3px 10px;border-radius:999px;font-weight:700;margin-left:6px}
    .citem{background:var(--peach-2);border-radius:14px;padding:12px;margin-bottom:10px}
    .chead{display:flex;justify-content:space-between;align-items:flex-start;gap:8px}
    .chead form{margin:0}
    .xbtn{border:0;background:transparent;color:var(--muted);cursor:pointer;font-size:15px;padding:2px 4px}
    .xbtn:hover{color:var(--red)}
    .cprice{color:var(--muted);font-size:12px}
    .crow{display:flex;justify-content:space-between;align-items:center;margin-top:8px}
    .qty{display:flex;align-items:center;gap:8px;background:#fff;border-radius:10px;padding:3px}
    .qty form{margin:0}
    .qty button{width:30px;height:30px;border:0;border-radius:8px;background:var(--peach);cursor:pointer;font-size:15px;display:grid;place-items:center}
    .qty button:disabled{opacity:.4;cursor:not-allowed}
    .qty span{min-width:26px;text-align:center;font-weight:700}
    .qty button.del{background:var(--red-bg);color:var(--red)}
    .total-box{background:var(--peach);border-radius:14px;padding:14px;margin:14px 0}
    .total-box .row{display:flex;justify-content:space-between;font-size:13px;color:var(--muted)}
    .total-box .grand{font-size:26px;font-weight:800;color:var(--ink);margin-top:4px;text-align:right}
    .btn-block{width:100%;justify-content:center;padding:14px;font-size:15px}
    .btn-off{opacity:.5;cursor:not-allowed}
    .kosong{color:var(--muted);text-align:center;padding:26px 8px}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
    .pages{display:flex;gap:6px;flex-wrap:wrap}
    .pg{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;background:var(--peach-2);font-weight:600;color:var(--ink)}
    .pg.active{background:var(--ink);color:#fff}
    .pg.off{opacity:.45;pointer-events:none}
    @media(max-width:1200px){.produk-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:1000px){.trx{grid-template-columns:1fr}.cart{position:static}.top-forms{grid-template-columns:1fr}}
    @media(max-width:520px){.produk-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $adaBayar = Route::has('pembayaran.index');
        $adaFilter = $cari !== '' || $kategori !== '';
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Kasir POS &bull; Transaksi baru</p>
            <h1>Melakukan Transaksi</h1>
            <p class="sub">Pilih menu pelanggan atau masukkan kode produk, lalu atur keranjang di sebelah kanan.</p>
        </div>
    </div>

    <div class="trx">
        {{-- ===== Kiri: katalog ===== --}}
        <div>
            <div class="top-forms">
                <div class="card">
                    <span class="lbl">Cari menu</span>
                    <form method="GET" action="{{ route('transaksi.index') }}" class="form-line">
                        @if ($kategori !== '')
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                        @endif
                        <div class="field">
                            <i class="bi bi-search"></i>
                            <input type="text" name="cari" value="{{ $cari }}" class="ic" placeholder="Nama menu atau kode...">
                        </div>
                        <button type="submit" class="btn btn-soft">Cari</button>
                        @if ($cari !== '')
                            <a href="{{ route('transaksi.index', ['kategori' => $kategori ?: null]) }}" class="btn btn-soft">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="card">
                    <span class="lbl">Masukkan kode produk</span>
                    {{-- novalidate: pesan kesalahan dari server (Laravel) yang tampil --}}
                    <form method="POST" action="{{ route('keranjang.tambah') }}" class="form-line" novalidate>
                        @csrf
                        <div class="field">
                            <input type="text" name="kode_produk" value="{{ old('kode_produk') }}"
                                   class="{{ $errors->has('kode_produk') ? 'err' : '' }}" placeholder="Contoh: KP001">
                        </div>
                        <input type="text" name="jumlah" value="{{ old('jumlah') }}" inputmode="numeric"
                               class="qty-in {{ $errors->has('jumlah') ? 'err' : '' }}" placeholder="Jml">
                        <button type="submit" class="btn btn-dark">Tambah</button>
                    </form>
                    @error('kode_produk') <div class="field-error">{{ $message }}</div> @enderror
                    @error('jumlah') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Chip kategori --}}
            <div class="chips">
                <a class="chip {{ $kategori === '' ? 'active' : '' }}"
                   href="{{ route('transaksi.index', ['cari' => $cari ?: null]) }}">Semua Menu ({{ $totalMenu }})</a>
                @foreach ($daftarKategori as $k)
                    @if (($jumlahKategori[$k] ?? 0) > 0 || $kategori === $k)
                        <a class="chip {{ $kategori === $k ? 'active' : '' }}"
                           href="{{ route('transaksi.index', ['kategori' => $k, 'cari' => $cari ?: null]) }}">{{ $k }} ({{ $jumlahKategori[$k] ?? 0 }})</a>
                    @endif
                @endforeach
            </div>

            <div class="produk-grid">
                @forelse ($produk as $p)
                    @php
                        $di    = $qtyDiKeranjang[$p->kode_produk] ?? 0;
                        $habis = $p->stok < 1;
                        $penuh = $di >= $p->stok;
                    @endphp
                    <div class="pcard {{ $habis ? 'habis' : '' }}">
                        @if ($di > 0)
                            <span class="inbadge">{{ $di }}x di keranjang</span>
                        @endif
                        <div class="pimg">
                            @if ($p->foto_url)
                                <img src="{{ $p->foto_url }}" alt="{{ $p->nama_produk }}">
                            @else
                                <i class="bi bi-cup-hot"></i>
                            @endif
                        </div>
                        <div class="pmeta">
                            <span class="mono">{{ $p->kode_produk }}</span>
                            @if ($habis)
                                <span class="badge badge-red">Habis</span>
                            @elseif ($p->stok <= $batasStok)
                                <span class="badge badge-amber">Sisa {{ $p->stok }}</span>
                            @else
                                <span class="badge badge-green">Stok {{ $p->stok }}</span>
                            @endif
                        </div>
                        <h4>{{ $p->nama_produk }}</h4>
                        <div class="pcat">{{ $p->kategori }}</div>
                        <div class="pfoot">
                            <strong>{{ $rupiah($p->harga_satuan) }}</strong>
                            <form method="POST" action="{{ route('keranjang.tambah') }}">
                                @csrf
                                <input type="hidden" name="kode_produk" value="{{ $p->kode_produk }}">
                                <button type="submit" class="addbtn" {{ ($habis || $penuh) ? 'disabled' : '' }}
                                        title="{{ $habis ? 'Stok habis' : ($penuh ? 'Jumlah sudah mencapai stok' : 'Tambah ke keranjang') }}">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="card kosong" style="grid-column:1/-1">
                        {{ $adaFilter ? 'Tidak ada menu yang cocok dengan filter.' : 'Belum ada menu.' }}
                    </div>
                @endforelse
            </div>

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

        {{-- ===== Kanan: keranjang ===== --}}
        <aside class="card cart">
            <div class="cart-head">
                <h3>Keranjang <span class="count">{{ count($items) }} Menu</span></h3>
                @if (count($items) > 0)
                    <form method="POST" action="{{ route('keranjang.kosongkan') }}"
                          onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding:6px 12px;font-size:12px"><i class="bi bi-trash"></i> Reset</button>
                    </form>
                @endif
            </div>

            @forelse ($items as $it)
                @php $pr = $it['produk']; $q = $it['qty']; @endphp
                <div class="citem">
                    <div class="chead">
                        <strong>{{ $pr->nama_produk }}</strong>
                        <form method="POST" action="{{ route('keranjang.hapus', $pr->kode_produk) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="xbtn" title="Hapus dari keranjang"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                    <div class="cprice">@ {{ $rupiah($pr->harga_satuan) }} &bull; {{ $pr->kode_produk }}</div>
                    <div class="crow">
                        <div class="qty">
                            @if ($q <= 1)
                                <form method="POST" action="{{ route('keranjang.hapus', $pr->kode_produk) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="del" title="Hapus dari keranjang"><i class="bi bi-trash"></i></button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('keranjang.ubah', $pr->kode_produk) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="jumlah" value="{{ $q - 1 }}">
                                    <button type="submit" title="Kurangi"><i class="bi bi-dash"></i></button>
                                </form>
                            @endif
                            <span>{{ $q }}</span>
                            <form method="POST" action="{{ route('keranjang.ubah', $pr->kode_produk) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="jumlah" value="{{ $q + 1 }}">
                                <button type="submit" {{ $q >= $pr->stok ? 'disabled' : '' }}
                                        title="{{ $q >= $pr->stok ? 'Sudah mencapai stok' : 'Tambah' }}"><i class="bi bi-plus"></i></button>
                            </form>
                        </div>
                        <strong>{{ $rupiah($it['subtotal']) }}</strong>
                    </div>
                </div>
            @empty
                <div class="kosong">
                    <i class="bi bi-cart" style="font-size:34px"></i><br>
                    Keranjang masih kosong.<br>
                    <small>Pilih menu atau masukkan kode produk.</small>
                </div>
            @endforelse

            <div class="total-box">
                <div class="row"><span>Subtotal ({{ $jumlahItem }} item)</span><span>{{ $rupiah($total) }}</span></div>
                <div class="row" style="margin-top:6px"><span>Total pembayaran</span></div>
                <div class="grand">{{ $rupiah($total) }}</div>
            </div>

            @if ($adaBayar && count($items) > 0)
                <a href="{{ route('pembayaran.index') }}" class="btn btn-dark btn-block">
                    <i class="bi bi-cash-coin"></i> Lanjut ke Pembayaran
                </a>
            @else
                <span class="btn btn-dark btn-block btn-off"><i class="bi bi-cash-coin"></i> Lanjut ke Pembayaran</span>
            @endif
        </aside>
    </div>
@endsection