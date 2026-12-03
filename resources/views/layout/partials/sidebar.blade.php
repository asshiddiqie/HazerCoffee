@php
    $role = session('role');

    // [nama route, label, ikon]
    $menuAdmin = [
        ['admin.dashboard', 'Dashboard Admin',    'bi-speedometer2'],
        ['produk.index',    'Mengelola Menu',     'bi-journal-text'],
        ['stok.index',      'Mengelola Stok',     'bi-box-seam'],
        ['riwayat.index',   'Riwayat Transaksi',  'bi-receipt'],
        ['pengguna.index',  'Kelola Pengguna',    'bi-people'],
    ];
    $menuKasir = [
        ['kasir.dashboard', 'Dashboard Kasir',      'bi-shop'],
        ['transaksi.index', 'Melakukan Transaksi',  'bi-cart3'],
        ['riwayat.index',   'Riwayat Transaksi',    'bi-receipt'],
    ];
    $menu = $role === 'admin' ? $menuAdmin : $menuKasir;

    // Menu tetap menyala saat berada di halaman turunannya
    $pola = [
        'produk.index'    => ['produk.*'],
        'stok.index'      => ['stok.*'],
        'riwayat.index'   => ['riwayat.*'],
        'pengguna.index'  => ['pengguna.*'],
        'transaksi.index' => ['transaksi.*', 'keranjang.*', 'pembayaran.*'],
    ];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-logo"><i class="bi bi-cup-hot"></i></div>
        <span>HazerCoffee</span>
    </div>

    <div class="nav-label">{{ $role === 'admin' ? 'Menu Admin' : 'Menu Kasir' }}</div>

    @foreach ($menu as [$namaRoute, $label, $ikon])
        @php
            $ada   = Route::has($namaRoute);
            $aktif = $ada && request()->routeIs(...($pola[$namaRoute] ?? [$namaRoute]));
        @endphp
        <a href="{{ $ada ? route($namaRoute) : '#' }}" class="nav-item {{ $aktif ? 'active' : '' }}">
            <i class="bi {{ $ikon }}"></i> {{ $label }}
        </a>
    @endforeach

    <div class="nav-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i> Keluar Sistem
            </button>
        </form>
    </div>
</aside>