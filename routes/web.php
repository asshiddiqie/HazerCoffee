<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan sesuai status login
Route::get('/', function () {
    if (session()->has('id_kasir')) {
        return session('role') === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('kasir.dashboard');
    }
    return redirect()->route('login');
});

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Khusus Admin
Route::middleware('role:admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // Kelola Menu
    Route::get('/menu', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/menu/tambah', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/menu', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/menu/{produk}/ubah', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/menu/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/menu/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    // Kelola Stok
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/{produk}/ubah', [StokController::class, 'edit'])->name('stok.edit');
    Route::put('/stok/{produk}', [StokController::class, 'update'])->name('stok.update');

    // Kelola Pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/tambah', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{pengguna}/ubah', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::put('/pengguna/{pengguna}/password', [PenggunaController::class, 'password'])->name('pengguna.password');
    Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

    // Pembatalan transaksi
    Route::post('/riwayat/{kode}/batal', [RiwayatController::class, 'batal'])->name('riwayat.batal');
});

// Khusus Kasir
Route::middleware('role:kasir')->prefix('kasir')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard');

    // Transaksi dan keranjang
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/keranjang', [TransaksiController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{kode}', [TransaksiController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{kode}', [TransaksiController::class, 'hapus'])->name('keranjang.hapus');
    Route::delete('/keranjang', [TransaksiController::class, 'kosongkan'])->name('keranjang.kosongkan');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'proses'])->name('pembayaran.proses');
    Route::get('/pembayaran/{kode}/selesai', [PembayaranController::class, 'selesai'])->name('pembayaran.selesai');

    // Struk PDF
    Route::get('/struk/{kode}', [StrukController::class, 'pdf'])->name('struk.pdf');
});

// Riwayat transaksi: admin dan kasir
Route::middleware('role:admin,kasir')->prefix('riwayat')->group(function () {
    Route::get('/', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/{kode}', [RiwayatController::class, 'show'])->name('riwayat.show');
});