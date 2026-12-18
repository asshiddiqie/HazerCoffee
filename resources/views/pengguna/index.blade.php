@extends('layout.app')

@section('title', 'Kelola Pengguna')

@push('styles')
<style>
    .stat-top{display:flex;justify-content:space-between;align-items:flex-start}
    .stat-icon{width:42px;height:42px;border-radius:12px;background:var(--peach);display:grid;place-items:center;font-size:20px;color:var(--brown)}
    .filter{display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px}
    .filter .f{display:flex;flex-direction:column;gap:4px;min-width:150px}
    .filter .f.wide{flex:1;min-width:200px}
    .filter label{font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase}
    .filter input,.filter select{padding:10px 12px;border:0;border-radius:12px;background:var(--peach-2);font-size:14px;font-family:inherit}
    .filter input:focus,.filter select:focus{outline:none;box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .filter .act{flex-direction:row;gap:8px;min-width:0}
    .who{display:flex;align-items:center;gap:12px}
    .av{width:40px;height:40px;border-radius:50%;background:var(--brown);color:#fff;display:grid;place-items:center;font-weight:700;flex-shrink:0}
    .badge-dark{background:var(--ink);color:#fff}
    .badge-soft{background:var(--peach);color:var(--brown)}
    .anda{font-size:11px;color:var(--muted);font-weight:600;margin-left:6px}
    .aksi{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap}
    .aksi form{margin:0}
    .btn-sm{padding:7px 14px;font-size:13px}
    .btn-disabled{opacity:.4;cursor:not-allowed}
    .kosong{color:var(--muted);text-align:center;padding:34px 8px}
    .pager{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:var(--muted);font-size:13px}
    .pages{display:flex;gap:6px;flex-wrap:wrap}
    .pg{min-width:34px;height:34px;padding:0 10px;display:grid;place-items:center;border-radius:8px;background:var(--peach-2);font-weight:600;color:var(--ink)}
    .pg.active{background:var(--ink);color:#fff}
    .pg.off{opacity:.45;pointer-events:none}
</style>
@endpush

@section('content')
    @php
        $adaFilter = $cari !== '' || $peran !== '';
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Administrasi</p>
            <h1>Kelola Pengguna</h1>
            <p class="sub">Atur akun kasir yang dapat masuk ke aplikasi HazerCoffee.</p>
        </div>
        <a href="{{ route('pengguna.create') }}" class="btn btn-dark"><i class="bi bi-person-plus"></i> Tambah Kasir</a>
    </div>

    @error('hapus')
        <div class="alert alert-error">{{ $message }}</div>
    @enderror

    <div class="grid grid-3" style="margin-bottom:20px">
        <div class="card">
            <div class="stat-top">
                <div><div class="stat-label">Total pengguna</div><div class="stat-value">{{ $total }}</div></div>
                <div class="stat-icon"><i class="bi bi-people"></i></div>
            </div>
            <div class="stat-note">Akun terdaftar</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div><div class="stat-label">Admin</div><div class="stat-value">{{ $jumlahAdmin }}</div></div>
                <div class="stat-icon"><i class="bi bi-shield-check"></i></div>
            </div>
            <div class="stat-note">Akses penuh pengelolaan</div>
        </div>
        <div class="card">
            <div class="stat-top">
                <div><div class="stat-label">Kasir</div><div class="stat-value">{{ $jumlahKasir }}</div></div>
                <div class="stat-icon"><i class="bi bi-shop"></i></div>
            </div>
            <div class="stat-note">Akses transaksi</div>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('pengguna.index') }}" class="filter">
            <div class="f wide">
                <label for="cari">Cari</label>
                <input type="text" id="cari" name="cari" value="{{ $cari }}" placeholder="Nama atau username...">
            </div>
            <div class="f">
                <label for="peran">Role</label>
                <select id="peran" name="peran">
                    <option value="">Semua role</option>
                    <option value="admin" {{ $peran === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ $peran === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>
            <div class="f act">
                <button type="submit" class="btn btn-dark"><i class="bi bi-funnel"></i> Terapkan</button>
                @if ($adaFilter)
                    <a href="{{ route('pengguna.index') }}" class="btn btn-soft">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-right">Transaksi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pengguna as $p)
                    @php
                        $diriSendiri = $p->id_kasir == session('id_kasir');
                        $bisaKelola  = $p->role !== 'admin' || $diriSendiri;
                        $bisaHapus   = $bisaKelola && !$diriSendiri && $p->penjualan_count == 0;
                        $alasan      = !$bisaKelola ? 'Akun admin lain tidak dapat dikelola'
                                      : ($diriSendiri ? 'Akun yang sedang Anda gunakan tidak dapat dihapus'
                                                      : 'Sudah memiliki transaksi, tidak dapat dihapus');
                    @endphp
                    <tr>
                        <td>
                            <div class="who">
                                <div class="av">{{ mb_strtoupper(mb_substr($p->nama_kasir, 0, 1)) }}</div>
                                <strong>{{ $p->nama_kasir }}@if ($diriSendiri)<span class="anda">(Anda)</span>@endif</strong>
                            </div>
                        </td>
                        <td class="mono">{{ $p->username }}</td>
                        <td>
                            <span class="badge {{ $p->role === 'admin' ? 'badge-dark' : 'badge-soft' }}">
                                {{ $p->role === 'admin' ? 'Admin' : 'Kasir' }}
                            </span>
                        </td>
                        <td class="text-right">{{ $p->penjualan_count }}</td>
                        <td>
                            <div class="aksi">
                                @if ($bisaKelola)
                                    <a href="{{ route('pengguna.edit', $p->id_kasir) }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil-square"></i> Ubah</a>
                                @else
                                    <span class="btn btn-soft btn-sm btn-disabled" title="{{ $alasan }}"><i class="bi bi-pencil-square"></i> Ubah</span>
                                @endif

                                @if ($bisaHapus)
                                    <form method="POST" action="{{ route('pengguna.destroy', $p->id_kasir) }}"
                                          onsubmit="return confirm({{ Js::from('Hapus pengguna "' . $p->nama_kasir . '"? Tindakan ini tidak dapat dibatalkan.') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                @else
                                    <span class="btn btn-danger btn-sm btn-disabled" title="{{ $alasan }}"><i class="bi bi-trash"></i> Hapus</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="kosong">
                            {{ $adaFilter ? 'Tidak ada pengguna yang cocok dengan filter.' : 'Belum ada pengguna.' }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pager">
            <span>
                @if ($pengguna->total() > 0)
                    Menampilkan {{ $pengguna->firstItem() }} - {{ $pengguna->lastItem() }} dari {{ $pengguna->total() }} pengguna
                @endif
            </span>
            @if ($pengguna->hasPages())
                <div class="pages">
                    <a class="pg {{ $pengguna->onFirstPage() ? 'off' : '' }}" href="{{ $pengguna->previousPageUrl() ?? '#' }}">Sebelumnya</a>
                    @for ($i = 1; $i <= $pengguna->lastPage(); $i++)
                        <a class="pg {{ $i === $pengguna->currentPage() ? 'active' : '' }}" href="{{ $pengguna->url($i) }}">{{ $i }}</a>
                    @endfor
                    <a class="pg {{ $pengguna->hasMorePages() ? '' : 'off' }}" href="{{ $pengguna->nextPageUrl() ?? '#' }}">Selanjutnya</a>
                </div>
            @endif
        </div>
    </div>
@endsection