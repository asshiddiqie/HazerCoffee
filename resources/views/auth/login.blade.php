<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - HazerCoffee</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .login-wrap{display:grid;grid-template-columns:1fr 1fr;width:100%;max-width:1150px;min-height:620px;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 25px 60px rgba(93,58,36,.18)}

        /* Panel kiri */
        .login-left{background:linear-gradient(145deg,#2b170d 0%,#4a2c1a 60%,#5a3010 100%);color:#fff;padding:32px;display:flex;flex-direction:column;justify-content:space-between}
        .chip{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.1);font-size:11px;font-weight:700;letter-spacing:.05em}
        .chip .dot{width:8px;height:8px;border-radius:50%;background:#ffc58a}
        .logo-box{width:84px;height:84px;border-radius:18px;background:#fff;color:var(--ink);display:grid;place-items:center;font-size:42px;margin-bottom:18px}
        .tag{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.1);font-size:13px;margin-bottom:14px}
        .login-left h1{font-size:38px;line-height:1.15;margin-bottom:12px}
        .login-left p.desc{color:#e8cdbd;font-size:15px;max-width:380px}
        .quote{margin-top:28px;padding:16px 18px;border-left:3px solid #ffc58a;background:rgba(255,255,255,.07);border-radius:0 12px 12px 0;font-style:italic;font-size:15px}

        /* Panel kanan */
        .login-right{padding:56px 64px;display:flex;flex-direction:column;justify-content:center}
        .login-right h2{font-size:26px;margin-bottom:22px}
        .tabs{display:grid;grid-template-columns:1fr 1fr;gap:6px;background:var(--peach-2);padding:6px;border-radius:14px;margin-bottom:22px}
        .tab{border:0;background:transparent;padding:11px;border-radius:10px;font-weight:600;font-size:14px;cursor:pointer;color:var(--ink);display:flex;align-items:center;justify-content:center;gap:8px}
        .tab.active{background:var(--ink);color:#fff}
        .input-icon{position:relative}
        .input-icon > i.lead{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:18px}
        .input-icon .form-control{padding-left:44px}
        .eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:var(--muted);font-size:18px;cursor:pointer}
        .btn-login{width:100%;justify-content:center;padding:15px;font-size:16px;margin-top:6px}
        .foot{text-align:center;color:var(--muted);font-size:12px;margin-top:26px}

        @media(max-width:900px){
            .login-wrap{grid-template-columns:1fr}
            .login-left{display:none}
            .login-right{padding:36px 28px}
        }
    </style>
</head>
<body>
    <div class="login-wrap">

        {{-- Panel kiri --}}
        <div class="login-left">
            <div><span class="chip"><span class="dot"></span> POS HAZERCOFFEE</span></div>
            <div>
                <div class="logo-box"><i class="bi bi-cup-hot"></i></div>
                <span class="tag"><i class="bi bi-cup"></i> Specialty Coffee Roastery &amp; Bar</span>
                <h1>HazerCoffee</h1>
                <p class="desc">Sistem kasir pintar dan manajemen stok terpadu untuk kecepatan peracikan dan keakuratan transaksi kedai harian Anda.</p>
                <div class="quote">“Crafted with Passion, Served with Warmth.”</div>
            </div>
            <div></div>
        </div>

        {{-- Panel kanan --}}
        <div class="login-right">
            <h2>Selamat Datang Kembali</h2>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @error('login')
                <div class="alert alert-error">{{ $message }}</div>
            @enderror

                        @php $peranDipilih = old('peran', 'kasir'); @endphp
            <div class="tabs">
                <button type="button" class="tab {{ $peranDipilih === 'kasir' ? 'active' : '' }}" data-peran="kasir" data-label="Username Kasir"><i class="bi bi-shop"></i> Kasir / Barista</button>
                <button type="button" class="tab {{ $peranDipilih === 'admin' ? 'active' : '' }}" data-peran="admin" data-label="Username Admin"><i class="bi bi-shield-check"></i> Admin / Manager</button>
            </div>

            <form method="POST" action="{{ route('login.proses') }}" novalidate>
                @csrf
                <input type="hidden" name="peran" id="peran" value="{{ $peranDipilih }}">
                <div class="form-group">
                    <label for="username" id="labelUsername">ID Pengguna / Username</label>
                    <div class="input-icon">
                        <i class="bi bi-person-badge lead"></i>
                        <input type="text" id="username" name="username" class="form-control"
                               value="{{ old('username') }}" placeholder="Masukkan username" autofocus required>
                    </div>
                    @error('username') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <div class="input-icon">
                        <i class="bi bi-lock lead"></i>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Masukkan kata sandi" required>
                        <button type="button" class="eye" id="toggleEye" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-dark btn-login">Masuk ke Sistem</button>
            </form>

            <p class="foot">HazerCoffee POS &copy; {{ date('Y') }}. Sistem Manajemen Kedai Kopi.</p>
        </div>
    </div>

    <script>
        // Tampilkan / sembunyikan password
        const pw = document.getElementById('password');
        const eye = document.getElementById('toggleEye');
        eye.addEventListener('click', () => {
            const tampil = pw.type === 'password';
            pw.type = tampil ? 'text' : 'password';
            eye.innerHTML = tampil ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });

                // Tab Kasir / Admin: mengisi kolom tersembunyi "peran"
        const label = document.getElementById('labelUsername');
        const peran = document.getElementById('peran');
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                label.textContent = tab.dataset.label;
                peran.value = tab.dataset.peran;
            });
        });
        // Samakan label dengan tab yang aktif saat halaman dimuat
        const tabAktif = document.querySelector('.tab.active');
        if (tabAktif) label.textContent = tabAktif.dataset.label;
                // Tekan Enter di kolom username: pindah ke password (tidak langsung kirim form)
        document.getElementById('username').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('password').focus();
            }
        });
    </script>
</body>
</html>