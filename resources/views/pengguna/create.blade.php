@extends('layout.app')

@section('title', 'Tambah Pengguna')

@push('styles')
<style>
    .form-card{max-width:760px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
    .form-grid .full{grid-column:1/-1}
    .is-invalid{border-color:var(--red) !important;background:#fff6f6}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administrasi &bull; Pengguna baru</p>
            <h1>Tambah Pengguna</h1>
            <p class="sub">Buat akun baru untuk admin atau kasir. Password disimpan dalam bentuk terenkripsi.</p>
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
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-control @error('role') is-invalid @enderror">
                        <option value="kasir" {{ old('role', 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role') <div class="field-error">{{ $message }}</div> @enderror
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
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Pengguna</button>
            </div>
        </form>
    </div>
@endsection