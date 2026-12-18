<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HazerCoffee') - HazerCoffee POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    @include('layout.partials.sidebar')
    <div class="overlay" id="overlay"></div>

    <div class="main">
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="pill"><i class="bi bi-shop"></i> {{ optional(\App\Models\Toko::find(session('id_toko')))->nama_toko ?? 'HazerCoffee' }}</span>
            <span class="pill-plain hide-sm"><i class="bi bi-clock"></i> <span id="jam">--</span></span>
            <div class="spacer"></div>
            <span class="role-badge hide-sm">{{ session('role') }}</span>
            <div class="user">
                <div class="hide-sm">
                    <strong>{{ session('nama_kasir') }}</strong>
                    <small>{{ ucfirst(session('role')) }}</small>
                </div>
                <div class="avatar">{{ strtoupper(substr(session('nama_kasir', 'U'), 0, 1)) }}</div>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Jam di topbar
        function perbaruiJam() {
            const t = new Date().toLocaleString('id-ID', {
                weekday: 'short', day: 'numeric', month: 'short',
                hour: '2-digit', minute: '2-digit'
            });
            document.getElementById('jam').textContent = t + ' WIB';
        }
        perbaruiJam();
        setInterval(perbaruiJam, 30000);

        // Buka-tutup sidebar di layar kecil
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
        document.getElementById('menuToggle').addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>
    @stack('scripts')
</body>
</html>