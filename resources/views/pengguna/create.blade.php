@extends('layout.app')

@section('title', 'Tambah Kasir')

@push('styles')
<style>
    .form-card{max-width:760px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
    .form-grid .full{grid-column:1/-1}
    .is-invalid{border-color:var(--red) !important;background:#fff6f6}
    .locked{background:#f3ebe6;color:var(--muted);cursor:not-allowed}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administrasi &bull; Kasir baru</p>
            <h1>Tambah Kasir</h1>
            <p class="sub">Buat akun kasir baru. Password disimpan dalam bentuk terenkripsi.</p>
        </div>
    </div>

    <div class="card form-card">
        {{-- Sengaja tanpa atribut required agar validasi server (Laravel) yang tampil --}}
        <form method="POST" action="{{ route('pengguna.store') }}" novalidate autocomplete="off">
            @csrf

            <div class="form-grid">
                <div class="form-group full">
                    <label for="nama_kasir">Nama Lengkap</label>
                    <input type="text" id="nama_kasir" name="nama_kasir"
                           class="form-control @error('nama_kasir') is-invalid @enderror"
                           value="{{ old('nama_kasir') }}" placeholder="Contoh: Budi Santoso" autofocus>
                    @error('nama_kasir') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username') }}" placeholder="Contoh: budi" autocomplete="off">
                    @error('username') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Unik, maksimal 50 karakter, tanpa spasi.</div>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <input type="text" class="form-control locked" value="Kasir" disabled>
                    <div class="hint">Akun baru otomatis berperan sebagai Kasir.</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Minimal 8 karakter.</div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('pengguna.index') }}" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Kasir</button>
            </div>
        </form>
    </div>
@endsection