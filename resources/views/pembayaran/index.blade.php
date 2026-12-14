@extends('layout.app')

@section('title', 'Pembayaran')

@push('styles')
<style>
    .pay{display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start}
    .hero{background:linear-gradient(135deg,#2b170d,#5a3010);color:#fff;border-radius:var(--radius);padding:26px;margin-bottom:16px}
    .hero small{letter-spacing:.08em;font-weight:700;color:#e8cdbd;font-size:11px}
    .hero .big{font-size:44px;font-weight:800;line-height:1.1;margin-top:6px}
    .hero .meta{color:#e8cdbd;margin-top:8px;font-size:13px}
    .lbl{font-size:11px;font-weight:700;letter-spacing:.06em;color:var(--muted);text-transform:uppercase;margin-bottom:8px;display:block}
    .metode-grid{position:relative;display:grid;grid-template-columns:1fr 1fr;gap:8px;background:var(--peach-2);padding:6px;border-radius:14px;margin-bottom:18px}
    .metode-grid input{position:absolute;opacity:0;pointer-events:none}
    .metode-grid label{margin:0;text-align:center;padding:12px;border-radius:10px;cursor:pointer;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px}
    .metode-grid input:checked + label{background:var(--ink);color:#fff}
    .presets{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
    .preset{border:0;background:var(--peach-2);padding:10px 16px;border-radius:12px;font-weight:700;cursor:pointer;font-family:inherit;font-size:13px}
    .preset:hover{background:var(--peach)}
    .rp-wrap{position:relative}
    .rp-wrap span{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--muted);font-weight:700;font-size:18px}
    .rp-wrap input{width:100%;padding:16px 16px 16px 52px;border:1px solid var(--line);border-radius:14px;background:var(--peach-2);font-size:26px;font-weight:800;font-family:inherit;text-align:right}
    .rp-wrap input:focus{outline:none;border-color:var(--brown);box-shadow:0 0 0 3px rgba(93,58,36,.12)}
    .rp-wrap input.err{border-color:var(--red);background:#fff6f6}
    .kb-box{border-radius:14px;padding:16px;margin-top:14px;background:var(--peach-2);display:flex;justify-content:space-between;align-items:center}
    .kb-box .judul{font-size:12px;font-weight:700;letter-spacing:.05em;color:var(--muted);text-transform:uppercase}
    .kb{font-size:28px;font-weight:800}
    .kb.ok{color:var(--green)} .kb.bad{color:var(--red)}
    .qris-wrap{display:grid;grid-template-columns:240px 1fr;gap:20px;align-items:start}
    .qris-img{background:#fff;border:1px solid var(--line);border-radius:14px;padding:10px;text-align:center}
    .qris-img img{width:100%;border-radius:8px;display:block}
    .qris-missing{padding:30px 10px;color:var(--muted);font-size:13px}
    .qris-total{font-size:32px;font-weight:800;margin:2px 0 10px}
    .qris-steps{padding-left:18px;color:var(--muted);font-size:13px;line-height:1.7;margin-bottom:14px}
    .hint{color:var(--muted);font-size:12px;margin-top:4px}
    .actions{display:flex;gap:12px;margin-top:18px}
    .actions .btn-dark{flex:1;justify-content:center;padding:14px;font-size:15px}
    .ringkas .it{background:var(--peach-2);border-radius:12px;padding:10px 12px;margin-bottom:8px;display:flex;justify-content:space-between;gap:10px}
    .ringkas .it small{color:var(--muted)}
    .ringkas .tot{display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:14px;border-top:1px dashed var(--line)}
    .ringkas .tot strong{font-size:22px}
    @media(max-width:1000px){.pay{grid-template-columns:1fr}.hero .big{font-size:34px}}
    @media(max-width:700px){.qris-wrap{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $metode = old('metode', 'tunai');
        $preset = collect([$total, ceil($total / 10000) * 10000, ceil($total / 50000) * 50000, ceil($total / 100000) * 100000])
            ->map(fn ($n) => (int) $n)
            ->filter(fn ($n) => $n >= $total)
            ->unique()->values()->take(4);
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Kasir POS &bull; Proses pembayaran</p>
            <h1>Pembayaran</h1>
            <p class="sub">Pilih metode pembayaran. Untuk tunai, kembalian dihitung otomatis. Untuk QRIS, konfirmasi setelah dana masuk.</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left"></i> Kembali ke Keranjang</a>
    </div>

    @error('keranjang')
        <div class="alert alert-error">{{ $message }}</div>
    @enderror

    <div class="pay">
        <div>
            <div class="hero">
                <small>TOTAL TAGIHAN</small>
                <div class="big">{{ $rupiah($total) }}</div>
                <div class="meta">{{ $jumlah }} item &bull; {{ count($items) }} menu</div>
            </div>

            <div class="card">
                {{-- novalidate: pesan kesalahan dari server (Laravel) yang tampil --}}
                <form method="POST" action="{{ route('pembayaran.proses') }}" novalidate id="formBayar">
                    @csrf

                    <span class="lbl">Metode pembayaran</span>
                    <div class="metode-grid">
                        <input type="radio" name="metode" id="m_tunai" value="tunai" {{ $metode === 'tunai' ? 'checked' : '' }}>
                        <label for="m_tunai"><i class="bi bi-cash-coin"></i> Tunai</label>
                        <input type="radio" name="metode" id="m_qris" value="qris" {{ $metode === 'qris' ? 'checked' : '' }}>
                        <label for="m_qris"><i class="bi bi-qr-code-scan"></i> QRIS</label>
                    </div>
                    @error('metode') <div class="field-error" style="margin:-10px 0 12px">{{ $message }}</div> @enderror

                    {{-- ===== Tunai ===== --}}
                    <div id="boxTunai">
                        <span class="lbl">Pilihan cepat</span>
                        <div class="presets">
                            @foreach ($preset as $i => $n)
                                <button type="button" class="preset" data-nilai="{{ $n }}">
                                    {{ $i === 0 ? 'Uang Pas' : $rupiah($n) }}
                                </button>
                            @endforeach
                        </div>

                        <span class="lbl">Nominal uang diterima</span>
                        <div class="rp-wrap">
                            <span>Rp</span>
                            <input type="text" inputmode="numeric" name="uang_bayar" id="uang_bayar"
                                   class="{{ $errors->has('uang_bayar') ? 'err' : '' }}"
                                   value="{{ old('uang_bayar') }}" placeholder="0" autocomplete="off">
                        </div>
                        @error('uang_bayar') <div class="field-error">{{ $message }}</div> @enderror
                        <div class="hint">Angka saja, tanpa titik atau simbol.</div>

                        <div class="kb-box">
                            <span class="judul" id="labelKb">Kembalian</span>
                            <span class="kb" id="kb">-</span>
                        </div>
                    </div>

                    {{-- ===== QRIS ===== --}}
                    <div id="boxQris" style="display:none">
                        <div class="qris-wrap">
                            <div class="qris-img">
                                @if ($adaQris)
                                    <img src="{{ asset('images/qris.png') }}" alt="QRIS HazerCoffee">
                                @else
                                    <div class="qris-missing">
                                        <i class="bi bi-qr-code" style="font-size:40px"></i><br>
                                        Gambar QRIS belum dipasang.<br>Simpan file di <strong>public/images/qris.png</strong>.
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="lbl">Jumlah yang harus dibayar</span>
                                <div class="qris-total">{{ $rupiah($total) }}</div>
                                <ol class="qris-steps">
                                    <li>Minta pelanggan memindai kode QRIS dengan aplikasi bank atau e-wallet.</li>
                                    <li>Pelanggan memasukkan nominal sesuai total di atas.</li>
                                    <li>Pastikan notifikasi dana masuk muncul di HP kedai.</li>
                                    <li>Klik tombol konfirmasi di bawah.</li>
                                </ol>
                                <div class="form-group" style="margin-bottom:0">
                                    <label for="ref_pembayaran">Nomor referensi (opsional)</label>
                                    <input type="text" id="ref_pembayaran" name="ref_pembayaran"
                                           class="form-control {{ $errors->has('ref_pembayaran') ? 'is-invalid' : '' }}"
                                           style="{{ $errors->has('ref_pembayaran') ? 'border-color:var(--red)' : '' }}"
                                           value="{{ old('ref_pembayaran') }}" placeholder="Contoh: 20261123ABC123" autocomplete="off">
                                    @error('ref_pembayaran') <div class="field-error">{{ $message }}</div> @enderror
                                    <div class="hint">Dari bukti pembayaran pelanggan atau mutasi HP kedai.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-dark" id="btnBayar">
                            <i class="bi bi-check-circle" id="icoBayar"></i> <span id="txtBayar">Selesaikan Pembayaran</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <aside class="card ringkas">
            <h3 class="card-title">Daftar Menu Diproses</h3>
            @foreach ($items as $it)
                <div class="it">
                    <div>
                        <strong>{{ $it['qty'] }}x {{ $it['produk']->nama_produk }}</strong><br>
                        <small>@ {{ $rupiah($it['produk']->harga_satuan) }}</small>
                    </div>
                    <strong>{{ $rupiah($it['subtotal']) }}</strong>
                </div>
            @endforeach
            <div class="tot">
                <span>Total</span>
                <strong>{{ $rupiah($total) }}</strong>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    const total = @json((float) $total);
    const input = document.getElementById('uang_bayar');
    const kb    = document.getElementById('kb');
    const label = document.getElementById('labelKb');
    const boxT  = document.getElementById('boxTunai');
    const boxQ  = document.getElementById('boxQris');
    const btn   = document.getElementById('btnBayar');
    const txt   = document.getElementById('txtBayar');
    const ico   = document.getElementById('icoBayar');
    const rp    = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function metode() { return document.querySelector('input[name="metode"]:checked').value; }

    // Tampilkan bagian sesuai metode yang dipilih
    function atur() {
        const q = metode() === 'qris';
        boxT.style.display = q ? 'none' : 'block';
        boxQ.style.display = q ? 'block' : 'none';
        input.disabled = q;
        txt.textContent = q ? 'Konfirmasi QRIS Diterima' : 'Selesaikan Pembayaran';
        ico.className = q ? 'bi bi-qr-code-scan' : 'bi bi-check-circle';
    }

    // Pratinjau kembalian (angka resmi tetap dihitung server)
    function hitung() {
        const v = input.value.trim();
        if (!/^\d+(\.\d+)?$/.test(v)) {
            label.textContent = 'Kembalian'; kb.textContent = '-'; kb.className = 'kb'; return;
        }
        const selisih = parseFloat(v) - total;
        if (selisih >= 0) {
            label.textContent = 'Kembalian'; kb.textContent = rp(selisih); kb.className = 'kb ok';
        } else {
            label.textContent = 'Uang kurang'; kb.textContent = rp(-selisih); kb.className = 'kb bad';
        }
    }

    document.querySelectorAll('input[name="metode"]').forEach(r => r.addEventListener('change', atur));
    input.addEventListener('input', hitung);
    document.querySelectorAll('.preset').forEach(b => b.addEventListener('click', () => {
        input.value = b.dataset.nilai; hitung(); input.focus();
    }));

    document.getElementById('formBayar').addEventListener('submit', e => {
        if (metode() === 'qris' && !confirm('Pastikan pembayaran QRIS sebesar ' + rp(total) + ' sudah masuk. Lanjutkan?')) {
            e.preventDefault();
            return;
        }
        setTimeout(() => { btn.disabled = true; }, 0);   // cegah klik ganda
    });

    atur();
    hitung();
</script>
@endpush