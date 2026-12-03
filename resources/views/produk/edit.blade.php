@extends('layout.app')

@section('title', 'Ubah Menu')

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
    .locked{background:#f3ebe6;color:var(--muted);cursor:not-allowed}
    .foto-box{display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap}
    .foto-now,.preview{width:140px;height:140px;object-fit:cover;border-radius:14px;background:var(--peach)}
    .preview{display:none}
    .foto-kosong{width:140px;height:140px;border-radius:14px;background:var(--peach);display:grid;place-items:center;color:var(--brown);font-size:40px}
    .cek{display:flex;gap:8px;align-items:center;margin-top:8px;font-size:13px}
    .cek input{width:auto}
    @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Katalog kasir POS &bull; Ubah data</p>
            <h1>Ubah Menu</h1>
            <p class="sub">Perbarui nama, kategori, satuan, harga, atau foto menu. Perubahan harga tidak mengubah riwayat transaksi lama.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('produk.update', $produk->kode_produk) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Kode Produk</label>
                    <input type="text" class="form-control locked" value="{{ $produk->kode_produk }}" disabled>
                    <div class="hint">Kode tidak dapat diubah.</div>
                </div>

                <div class="form-group">
                    <label>Stok Saat Ini</label>
                    <input type="text" class="form-control locked" value="{{ $produk->stok }} {{ $produk->satuan }}" disabled>
                    <div class="hint">Stok diatur di halaman Mengelola Stok.</div>
                </div>

                <div class="form-group full">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $produk->nama_produk) }}" autofocus>
                    @error('nama_produk') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\Produk::KATEGORI as $k)
                            <option value="{{ $k }}" {{ old('kategori', $produk->kategori) === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan"
                           class="form-control @error('satuan') is-invalid @enderror"
                           value="{{ old('satuan', $produk->satuan) }}">
                    @error('satuan') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="harga_satuan">Harga Satuan</label>
                    <div class="rp-wrap">
                        <span>Rp</span>
                        <input type="text" inputmode="numeric" id="harga_satuan" name="harga_satuan"
                               class="form-control @error('harga_satuan') is-invalid @enderror"
                               value="{{ old('harga_satuan', (int) $produk->harga_satuan) }}">
                    </div>
                    @error('harga_satuan') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint">Angka saja, tanpa titik atau simbol.</div>
                </div>

                <div class="form-group full">
                    <label for="foto">Foto Menu</label>
                    <div class="foto-box">
                        @if ($produk->foto_url)
                            <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama_produk }}" class="foto-now">
                        @else
                            <div class="foto-kosong"><i class="bi bi-cup-hot"></i></div>
                        @endif
                        <div>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('foto') is-invalid @enderror">
                            @error('foto') <div class="field-error">{{ $message }}</div> @enderror
                            <div class="hint">JPG, PNG, atau WEBP, maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</div>
                            <img id="preview" class="preview" alt="Pratinjau foto baru" style="margin-top:10px">
                            @if ($produk->foto_url)
                                <label class="cek">
                                    <input type="checkbox" name="hapus_foto" value="1" {{ old('hapus_foto') ? 'checked' : '' }}>
                                    Hapus foto saat ini
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('produk.index') }}" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    // Pratinjau foto baru yang dipilih
    document.getElementById('foto').addEventListener('change', function (e) {
        const img = document.getElementById('preview');
        const f = e.target.files[0];
        if (!f) { img.style.display = 'none'; return; }
        img.src = URL.createObjectURL(f);
        img.style.display = 'block';
    });
</script>
@endpush