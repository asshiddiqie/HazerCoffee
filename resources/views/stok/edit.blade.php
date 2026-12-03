@extends('layout.app')

@section('title', 'Ubah Stok')

@push('styles')
<style>
    .form-card{max-width:760px}
    .info{display:flex;align-items:center;gap:14px;background:var(--peach-2);border-radius:14px;padding:16px;margin-bottom:20px}
    .info .ico{width:48px;height:48px;border-radius:12px;background:var(--ink);color:#fff;display:grid;place-items:center;font-size:22px;flex-shrink:0}
    .info small{color:var(--muted)}
    .mode{display:grid;grid-template-columns:1fr 1fr;gap:8px;background:var(--peach-2);padding:6px;border-radius:14px;margin-bottom:6px}
    .mode input{position:absolute;opacity:0;pointer-events:none}
    .mode label{margin:0;text-align:center;padding:11px;border-radius:10px;cursor:pointer;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px}
    .mode input:checked + label{background:var(--ink);color:#fff}
    .two{display:grid;grid-template-columns:1fr 1fr;gap:18px;align-items:start}
    .sim{background:var(--peach);border-radius:14px;padding:16px}
    .sim .judul{font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase}
    .sim .baris{display:flex;align-items:center;gap:12px;margin-top:8px;font-size:15px}
    .sim .akhir{font-size:24px;font-weight:800;color:var(--ink)}
    .is-invalid{border-color:var(--red) !important;background:#fff6f6}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;justify-content:flex-end;margin-top:18px;flex-wrap:wrap}
    @media(max-width:700px){.two{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Inventaris POS &bull; Ubah stok</p>
            <h1>Ubah Stok</h1>
            <p class="sub">Tambahkan stok masuk, atau atur ulang jumlah stok sesuai hasil hitung fisik.</p>
        </div>
    </div>

    <div class="card form-card">
        <div class="info">
            <div class="ico"><i class="bi bi-cup-hot"></i></div>
            <div>
                <strong>{{ $produk->nama_produk }}</strong><br>
                <small>Kode <span class="mono">{{ $produk->kode_produk }}</span> &bull; Stok saat ini
                    <strong>{{ $produk->stok }} {{ $produk->satuan }}</strong></small>
            </div>
        </div>

        {{-- Sengaja tanpa atribut required agar validasi server (Laravel) yang tampil --}}
        <form method="POST" action="{{ route('stok.update', $produk->kode_produk) }}" novalidate>
            @csrf
            @method('PUT')

            @php $mode = old('mode', 'tambah'); @endphp

            <div class="form-group">
                <label>Jenis Perubahan</label>
                <div class="mode">
                    <div>
                        <input type="radio" name="mode" id="m_tambah" value="tambah" {{ $mode === 'tambah' ? 'checked' : '' }}>
                        <label for="m_tambah"><i class="bi bi-plus-circle"></i> Tambah Stok</label>
                    </div>
                    <div>
                        <input type="radio" name="mode" id="m_atur" value="atur" {{ $mode === 'atur' ? 'checked' : '' }}>
                        <label for="m_atur"><i class="bi bi-clipboard-check"></i> Atur Stok</label>
                    </div>
                </div>
                @error('mode') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="two">
                <div class="form-group">
                    <label for="jumlah" id="labelJumlah">Jumlah</label>
                    <input type="text" inputmode="numeric" id="jumlah" name="jumlah"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           value="{{ old('jumlah') }}" placeholder="0" autofocus>
                    @error('jumlah') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint" id="hintJumlah">Bilangan bulat, maksimal 1.000.000.</div>
                </div>

                <div class="sim">
                    <div class="judul">Simulasi stok akhir</div>
                    <div class="baris">
                        <span>{{ $produk->stok }}</span>
                        <i class="bi bi-arrow-right"></i>
                        <span class="akhir" id="hasil">-</span>
                        <span>{{ $produk->satuan }}</span>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('stok.index') }}" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-dark"><i class="bi bi-check-circle"></i> Simpan Stok</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const stokSekarang = @json((int) $produk->stok);
    const input = document.getElementById('jumlah');
    const hasil = document.getElementById('hasil');
    const hint  = document.getElementById('hintJumlah');
    const label = document.getElementById('labelJumlah');

    function modeAktif() {
        return document.querySelector('input[name="mode"]:checked').value;
    }

    function hitung() {
        const tambah = modeAktif() === 'tambah';
        label.textContent = tambah ? 'Jumlah Penambahan' : 'Jumlah Stok Akhir';
        hint.textContent  = tambah
            ? 'Jumlah yang ditambahkan ke stok saat ini (minimal 1).'
            : 'Stok akan diganti dengan angka ini (hasil hitung fisik).';

        const mentah = input.value.trim();
        if (!/^\d+$/.test(mentah)) { hasil.textContent = '-'; return; }

        const n = parseInt(mentah, 10);
        const akhir = tambah ? stokSekarang + n : n;
        hasil.textContent = akhir.toLocaleString('id-ID');
    }

    input.addEventListener('input', hitung);
    document.querySelectorAll('input[name="mode"]').forEach(r => r.addEventListener('change', hitung));
    hitung();
</script>
@endpush