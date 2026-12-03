@extends('layout.app')

@section('title', 'Tambah Menu')

@push('styles')
<style>
    .form-card{max-width:760px}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
    .form-grid .full{grid-column:1/-1}
    .is-invalid{border-color:var(--red) !important;background:#fff6f6}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
    .rp-wrap{position:relative}
    .rp-wrap span{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-weight:600}
    .rp-wrap .form-control{padding-left:44px}
    .preview{display:none;width:140px;height:140px;object-fit:cover;border-radius:14px;margin-top:10px;background:var(--peach)}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Katalog kasir POS &bull; Menu baru</p>
            <h1>Tambah Menu Baru</h1>
            <p class="sub">Isi data menu yang akan dijual. Menu langsung muncul di daftar setelah disimpan.</p>
        </div>
    </div>

    <div class="card form-card">
        {{-- Sengaja tanpa atribut required/maxlength agar validasi server (Laravel) yang tampil --}}
        <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="kode_produk">Kode Produk</label>
                    <input type="text" id="kode_produk" name="kode_produk"
                           class="form-control @error('kode_produk') is-invalid @enderror"
                           value="{{ old('kode_produk') }}" placeholder="Contoh: KP008" autofocus>
                    @error('kode_produk') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Unik, maksimal 10 karakter.</div>
                </div>

                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan"
                           class="form-control @error('satuan') is-invalid @enderror"
                           value="{{ old('satuan', 'cup') }}" placeholder="cup / pcs / botol">
                    @error('satuan') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk') }}" placeholder="Contoh: Caramel Macchiato">
                    @error('nama_produk') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\Produk::KATEGORI as $k)
                            <option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="harga_satuan">Harga Satuan</label>
                    <div class="rp-wrap">
                        <span>Rp</span>
                        <input type="text" inputmode="numeric" id="harga_satuan" name="harga_satuan"
                               class="form-control @error('harga_satuan') is-invalid @enderror"
                               value="{{ old('harga_satuan') }}" placeholder="25000">
                    </div>
                    @error('harga_satuan') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Angka saja, tanpa titik atau simbol.</div>
                </div>

                <div class="form-group">
                    <label for="stok">Stok Awal</label>
                    <input type="text" inputmode="numeric" id="stok" name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', 0) }}" placeholder="0">
                    @error('stok') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Bilangan bulat, tidak boleh negatif.</div>
                </div>

                <div class="form-group">
                    <label for="foto">Foto Menu (opsional)</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                           class="form-control @error('foto') is-invalid @enderror">
                    @error('foto') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">JPG, PNG, atau WEBP, maksimal 2 MB. Pilih ulang foto jika terjadi kesalahan pada form.</div>
                    <img id="preview" class="preview" alt="Pratinjau foto">
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('produk.index') }}" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Menu</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    // Pratinjau foto yang dipilih
    document.getElementById('foto').addEventListener('change', function (e) {
        const img = document.getElementById('preview');
        const f = e.target.files[0];
        if (!f) { img.style.display = 'none'; return; }
        img.src = URL.createObjectURL(f);
        img.style.display = 'block';
    });
</script>
@endpush