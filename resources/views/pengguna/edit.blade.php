@extends('layout.app')

@section('title', 'Ubah Pengguna')

@push('styles')
<style>
    .form-card{max-width:760px;margin-bottom:20px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
    .form-grid .full{grid-column:1/-1}
    .is-invalid{border-color:var(--red) !important;background:#fff6f6}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
    .locked{background:#f3ebe6;color:var(--muted);cursor:not-allowed}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administrasi &bull; Ubah data</p>
            <h1>Ubah Pengguna</h1>
            <p class="sub">Perbarui data akun {{ $pengguna->nama_kasir }}{{ $diriSendiri ? ' (akun Anda)' : '' }}.</p>
        </div>
    </div>

    {{-- Data akun --}}
    <div class="card form-card">
        <h3 class="card-title">Data Akun</h3>
        <form method="POST" action="{{ route('pengguna.update', $pengguna->id_kasir) }}" novalidate autocomplete="off">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group full">
                    <label for="nama_kasir">Nama Lengkap</label>
                    <input type="text" id="nama_kasir" name="nama_kasir"
                           class="form-control @error('nama_kasir') is-invalid @enderror"
                           value="{{ old('nama_kasir', $pengguna->nama_kasir) }}" autofocus>
                    @error('nama_kasir') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $pengguna->username) }}" autocomplete="off">
                    @error('username') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    @if ($diriSendiri)
                        <select id="role" class="form-control locked" disabled>
                            <option>{{ $pengguna->role === 'admin' ? 'Admin' : 'Kasir' }}</option>
                        </select>
                        <div class="hint">Role akun Anda sendiri tidak dapat diubah.</div>
                    @else
                        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror">
                            <option value="kasir" {{ old('role', $pengguna->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="admin" {{ old('role', $pengguna->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <div class="field-error">{{ $message }}</div> @enderror
                    @endif
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('pengguna.index') }}" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>

    {{-- Reset password --}}
    <div class="card form-card">
        <h3 class="card-title">Reset Password</h3>
        <form method="POST" action="{{ route('pengguna.password', $pengguna->id_kasir) }}" novalidate autocomplete="off">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Minimal 8 karakter.</div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-dark"><i class="bi bi-key"></i> Reset Password</button>
            </div>
        </form>
    </div>
@endsection