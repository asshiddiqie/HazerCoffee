@extends('layout.app')

@section('title', 'Riwayat Transaksi')

@push('styles')
<style>
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .filter{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px}
    .filter .f{display:flex;flex-direction:column;gap:4px;min-width:140px}
    .filter .f.wide{flex:1;min-width:180px}
    .filter label{font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase}
    .filter input,.filter select{padding:10px 12px;border:0;border-radius:12px;background:var(--peach-2);font-size:14px;font-family:inherit}
    .filter input:focus,.filter select:focus{outline:none;box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .filter .act{flex-direction:row;gap:8px;min-width:0}
    .kosong{color:var(--muted);text-align:center;padding:34px 8px}
    .btn-sm{padding:7px 14px;font-size:13px}
    .badge-soft{background:var(--peach);color:var(--brown)}
    .rincian{max-width:240px;font-size:13px}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
    .pages{display:flex;gap:6px;flex-wrap:wrap}
    .pg{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;background:var(--peach-2);font-weight:600;color:var(--ink)}
    .pg.active{background:var(--ink);color:#fff}
    .pg.off{opacity:.45;pointer-events:none}
</style>
@endpush

@section('content')
    @php
        $isAdmin = session('role') === 'admin';
        $rupiah  = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $adaFilter = collect(['cari', 'dari', 'sampai', 'kasir', 'status'])
            ->contains(fn ($k) => filled(request()->query($k)));
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $isAdmin ? 'Kasir &amp; keuangan' : 'Kasir POS' }}</p>
            <h1>{{ $isAdmin ? 'Riwayat Transaksi' : 'Riwayat Transaksi Saya' }}</h1>
            <p class="sub">
                {{ $isAdmin
                    ? 'Seluruh transaksi toko. Gunakan filter untuk mencari berdasarkan kode, tanggal, kasir, atau status.'
                    : 'Daftar transaksi yang Anda selesaikan. Klik Detail untuk melihat rincian produknya.' }}
            </p>
        </div>
    </div>

    {{-- Kartu ringkasan (mengikuti filter) --}}
    <div class="grid grid-3" style="margin-bottom:20px">
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Jumlah transaksi</div>
                    <div class="stat-value">{{ $jumlah }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
            <div class="stat-note">{{ $adaFilter ? 'Sesuai filter' : 'Seluruh riwayat' }}</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Total penjualan</div>
                    <div class="stat-value" style="font-size:26px">{{ $rupiah($omzet) }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-note">Tunai {{ $rupiah($omzetTunai) }} &bull; QRIS {{ $rupiah($omzetQris) }}</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Dibatalkan</div>
                    <div class="stat-value" style="{{ $batal > 0 ? 'color:var(--red)' : '' }}">{{ $batal }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
            </div>
            <div class="stat-note">Tidak dihitung dalam penjualan</div>
        </div>
    </div>

    <div class="card">
        @foreach ($errorFilter as $e)
            <div class="alert alert-error">{{ $e }}</div>
        @endforeach

        {{-- Filter --}}
        <form method="GET" action="{{ route('riwayat.index') }}" class="filter">
            <div class="f wide">
                <label for="cari">Cari kode</label>
                <input type="text" id="cari" name="cari" value="{{ $input['cari'] }}" placeholder="Contoh: HZ2611">
            </div>
            <div class="f">
                <label for="dari">Dari tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ $input['dari'] }}">
            </div>
            <div class="f">
                <label for="sampai">Sampai tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ $input['sampai'] }}">
            </div>
            @if ($isAdmin)
                <div class="f">
                    <label for="kasir">Kasir</label>
                    <select id="kasir" name="kasir">
                        <option value="">Semua kasir</option>
                        @foreach ($daftarKasir as $k)
                            <option value="{{ $k->id_kasir }}" {{ (string) $input['kasir'] === (string) $k->id_kasir ? 'selected' : '' }}>
                                {{ $k->nama_kasir }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="f">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="selesai" {{ $input['status'] === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $input['status'] === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="f act">
                <button type="submit" class="btn btn-dark"><i class="bi bi-funnel"></i> Terapkan</button>
                @if ($adaFilter)
                    <a href="{{ route('riwayat.index') }}" class="btn btn-soft">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Waktu</th>
                        @if ($isAdmin) <th>Kasir</th> @endif
                        <th>Rincian Menu</th>
                        <th>Metode</th>
                        <th class="text-right">Total</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($riwayat as $t)
                    @php
                        $rincian = $t->details
                            ->map(fn ($d) => $d->quantity . 'x ' . ($d->produk->nama_produk ?? $d->kode_produk))
                            ->implode(', ');
                    @endphp
                    <tr>
                        <td class="mono">{{ $t->kode_jual }}</td>
                        <td>{{ $t->tgl_jual->format('d/m/Y H:i') }}</td>
                        @if ($isAdmin) <td>{{ $t->kasir->nama_kasir ?? '-' }}</td> @endif
                        <td class="rincian">{{ \Illuminate\Support\Str::limit($rincian, 70) }}</td>
                        <td><span class="badge badge-soft">{{ $t->metode_bayar === 'qris' ? 'QRIS' : 'Tunai' }}</span></td>
                        <td class="text-right"><strong>{{ $rupiah($t->total) }}</strong></td>
                        <td>
                            <span class="badge {{ $t->status === 'selesai' ? 'badge-green' : 'badge-red' }}">
                                {{ $t->status === 'selesai' ? 'Selesai' : 'Dibatalkan' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('riwayat.show', $t->kode_jual) }}" class="btn btn-soft btn-sm"><i class="bi bi-eye"></i> Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 8 : 7 }}" class="kosong">
                            {{ $adaFilter ? 'Tidak ada transaksi yang cocok dengan filter.' : 'Belum ada transaksi.' }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Nomor halaman --}}
        <div class="pager">
            <span>
                @if ($riwayat->total() > 0)
                    Menampilkan {{ $riwayat->firstItem() }} - {{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} transaksi
                @endif
            </span>
            @if ($riwayat->hasPages())
                <div class="pages">
                    <a class="pg {{ $riwayat->onFirstPage() ? 'off' : '' }}" href="{{ $riwayat->previousPageUrl() ?? '#' }}">Sebelumnya</a>
                    @for ($i = 1; $i <= $riwayat->lastPage(); $i++)
                        <a class="pg {{ $i === $riwayat->currentPage() ? 'active' : '' }}" href="{{ $riwayat->url($i) }}">{{ $i }}</a>
                    @endfor
                    <a class="pg {{ $riwayat->hasMorePages() ? '' : 'off' }}" href="{{ $riwayat->nextPageUrl() ?? '#' }}">Selanjutnya</a>
                </div>
            @endif
        </div>
    </div>
@endsection