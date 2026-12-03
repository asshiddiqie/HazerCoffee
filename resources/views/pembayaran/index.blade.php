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
    .metode{display:inline-flex;align-items:center;gap:8px;background:var(--peach);padding:8px 16px;border-radius:12px;font-weight:700;margin-bottom:18px}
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
    .actions{display:flex;gap:12px;justify-content:space-between;margin-top:18px;flex-wrap:wrap}
    .actions .btn-dark{flex:1;justify-content:center;padding:14px;font-size:15px}
    .ringkas .it{background:var(--peach-2);border-radius:12px;padding:10px 12px;margin-bottom:8px;display:flex;justify-content:space-between;gap:10px}
    .ringkas .it small{color:var(--muted)}
    .ringkas .tot{display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:14px;border-top:1px dashed var(--line)}
    .ringkas .tot strong{font-size:22px}
    @media(max-width:1000px){.pay{grid-template-columns:1fr}.hero .big{font-size:34px}}
</style>
@endpush

@section('content')
    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $preset = collect([$total, ceil($total / 10000) * 10000, ceil($total / 50000) * 50000, ceil($total / 100000) * 100000])
            ->map(fn ($n) => (int) $n)
            ->filter(fn ($n) => $n >= $total)
            ->unique()->values()->take(4);
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Kasir POS &bull; Proses pembayaran</p>
            <h1>Pembayaran</h1>
            <p class="sub">Masukkan nominal uang dari pelanggan. Kembalian dihitung otomatis.</p>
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
                <span class="lbl">Metode pembayaran</span>
                <div class="metode"><i class="bi bi-cash-coin"></i> Tunai</div>

                {{-- novalidate: pesan kesalahan dari server (Laravel) yang tampil --}}
                <form method="POST" action="{{ route('pembayaran.proses') }}" novalidate id="formBayar">
                    @csrf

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
                               value="{{ old('uang_bayar') }}" placeholder="0" autofocus autocomplete="off">
                    </div>
                    @error('uang_bayar') <div class="field-error">{{ $message }}</div> @enderror
                    <div class="hint" style="color:var(--muted);font-size:12px;margin-top:4px">Angka saja, tanpa titik atau simbol.</div>

                    <div class="kb-box">
                        <span class="judul" id="labelKb">Kembalian</span>
                        <span class="kb" id="kb">-</span>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-dark" id="btnBayar"><i class="bi bi-check-circle"></i> Selesaikan Pembayaran</button>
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
    const rp    = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    // Pratinjau kembalian (angka resmi tetap dihitung server)
    function hitung() {
        const v = input.value.trim();
        if (!/^\d+(\.\d+)?$/.test(v)) {
            label.textContent = 'Kembalian';
            kb.textContent = '-';
            kb.className = 'kb';
            return;
        }
        const selisih = parseFloat(v) - total;
        if (selisih >= 0) {
            label.textContent = 'Kembalian';
            kb.textContent = rp(selisih);
            kb.className = 'kb ok';
        } else {
            label.textContent = 'Uang kurang';
            kb.textContent = rp(-selisih);
            kb.className = 'kb bad';
        }
    }

    input.addEventListener('input', hitung);
    document.querySelectorAll('.preset').forEach(b => b.addEventListener('click', () => {
        input.value = b.dataset.nilai;
        hitung();
        input.focus();
    }));

    // Cegah klik ganda saat memproses
    document.getElementById('formBayar').addEventListener('submit', () => {
        const btn = document.getElementById('btnBayar');
        setTimeout(() => { btn.disabled = true; }, 0);
    });

    hitung();
</script>
@endpush