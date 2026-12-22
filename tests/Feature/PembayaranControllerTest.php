<?php

namespace Tests\Feature;

use App\Models\Kasir;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PembayaranControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('toko', function (Blueprint $table) {
            $table->id('id_toko');
            $table->string('nama_toko');
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
        });

        Schema::create('kasir', function (Blueprint $table) {
            $table->id('id_kasir');
            $table->unsignedBigInteger('id_toko');
            $table->string('username');
            $table->string('password');
            $table->string('nama_kasir');
            $table->string('role');
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->string('kode_produk', 10)->primary();
            $table->unsignedBigInteger('id_toko');
            $table->string('nama_produk', 100);
            $table->string('kategori', 30);
            $table->string('satuan', 20);
            $table->decimal('harga_satuan', 12, 2);
            $table->integer('stok');
            $table->string('foto')->nullable();
        });

        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('kode_jual', 15)->primary();
            $table->unsignedBigInteger('id_kasir');
            $table->unsignedBigInteger('id_toko');
            $table->dateTime('tgl_jual');
            $table->decimal('total', 12, 2);
            $table->decimal('uang_bayar', 12, 2);
            $table->decimal('kembalian', 12, 2);
            $table->string('metode_bayar');
            $table->string('ref_pembayaran', 50)->nullable();
            $table->string('status');
        });

        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id('id_detail');
            $table->string('kode_jual', 15);
            $table->string('kode_produk', 10);
            $table->integer('quantity');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
        });

        DB::table('toko')->insert([
            'id_toko' => 1,
            'nama_toko' => 'HazerCoffee',
            'alamat' => 'Purwokerto',
            'telepon' => '08123456789',
        ]);

        Kasir::create([
            'id_kasir' => 1,
            'id_toko' => 1,
            'username' => 'kasirtest',
            'password' => bcrypt('password'),
            'nama_kasir' => 'Kasir Test',
            'role' => 'kasir',
        ]);

        Produk::create([
            'kode_produk' => 'KP001',
            'id_toko' => 1,
            'nama_produk' => 'Kopi Test',
            'kategori' => 'Espresso Bar',
            'satuan' => 'Gelas',
            'harga_satuan' => 20000,
            'stok' => 10,
        ]);
    }

    // 1. Pembayaran tunai berhasil
    public function test_pembayaran_tunai_berhasil(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'tunai',
            'uang_bayar' => 50000,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('penjualan', [
            'id_kasir' => 1,
            'total' => 40000,
            'uang_bayar' => 50000,
            'kembalian' => 10000,
            'metode_bayar' => 'tunai',
        ]);

        $this->assertDatabaseHas('produk', [
            'kode_produk' => 'KP001',
            'stok' => 8,
        ]);
    }

    // 2. Pembayaran QRIS berhasil
    public function test_pembayaran_qris_berhasil(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'qris',
            'ref_pembayaran' => 'QRIS-TEST-001',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('penjualan', [
            'id_kasir' => 1,
            'total' => 40000,
            'uang_bayar' => 40000,
            'kembalian' => 0,
            'metode_bayar' => 'qris',
            'ref_pembayaran' => 'QRIS-TEST-001',
        ]);
    }

    // 3. Pembayaran tunai ditolak jika uang kurang
    public function test_pembayaran_tunai_ditolak_jika_uang_kurang(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'tunai',
            'uang_bayar' => 10000,
        ]);

        $response->assertSessionHasErrors('uang_bayar');

        $this->assertDatabaseCount('penjualan', 0);
    }

    // 4. Metode pembayaran tidak valid
    public function test_metode_pembayaran_tidak_valid_ditolak(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'transfer',
            'uang_bayar' => 50000,
        ]);

        $response->assertSessionHasErrors('metode');

        $this->assertDatabaseCount('penjualan', 0);
    }

    // 5. Keranjang kosong saat proses pembayaran
    public function test_pembayaran_ditolak_jika_keranjang_kosong(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => [],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'qris',
        ]);

        $response->assertSessionHasErrors('keranjang');

        $this->assertDatabaseCount('penjualan', 0);
    }

    // 6. Stok tidak cukup
    public function test_pembayaran_ditolak_jika_stok_tidak_cukup(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 20],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'tunai',
            'uang_bayar' => 500000,
        ]);

        $response->assertSessionHasErrors('keranjang');

        $this->assertDatabaseCount('penjualan', 0);
    }

    // 7. Kasir tidak dapat membuka transaksi kasir lain
    public function test_kasir_tidak_bisa_membuka_transaksi_milik_kasir_lain(): void
    {
        Kasir::create([
            'id_kasir' => 2,
            'id_toko' => 1,
            'username' => 'kasirdua',
            'password' => bcrypt('password'),
            'nama_kasir' => 'Kasir Dua',
            'role' => 'kasir',
        ]);

        Penjualan::create([
            'kode_jual' => 'HZ2612210001',
            'id_kasir' => 2,
            'id_toko' => 1,
            'tgl_jual' => now(),
            'total' => 20000,
            'uang_bayar' => 20000,
            'kembalian' => 0,
            'metode_bayar' => 'qris',
            'ref_pembayaran' => null,
            'status' => 'selesai',
        ]);

        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
        ])->get(route('pembayaran.selesai', 'HZ2612210001'));

        $response->assertNotFound();
    }

    // 8. Pengguna belum login
    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $response = $this->get(route('pembayaran.index'));

        $response->assertRedirect(route('login'));
    }

    // 9. Halaman pembayaran menampilkan isi keranjang
    public function test_halaman_pembayaran_menampilkan_isi_keranjang(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->get(route('pembayaran.index'));

        $response->assertOk();
        $response->assertViewHas('total', 40000);
        $response->assertViewHas('jumlah', 2);
    }

    // 10. Halaman pembayaran mengarahkan kembali jika keranjang kosong
    public function test_halaman_pembayaran_mengarahkan_kembali_jika_keranjang_kosong(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => [],
        ])->get(route('pembayaran.index'));

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHas('error');
    }

    // 11. Dua transaksi memiliki kode berbeda
    public function test_dua_transaksi_pada_hari_yang_sama_memiliki_kode_berbeda(): void
    {
        $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 1],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'tunai',
            'uang_bayar' => 20000,
        ])->assertRedirect();

        $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 1],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'tunai',
            'uang_bayar' => 20000,
        ])->assertRedirect();

        $this->assertDatabaseCount('penjualan', 2);

        $kode = DB::table('penjualan')
            ->orderBy('kode_jual')
            ->pluck('kode_jual');

        $this->assertNotEquals($kode[0], $kode[1]);
    }

    // 12. Referensi QRIS dengan format tidak valid
    public function test_referensi_qris_dengan_format_tidak_valid_ditolak(): void
    {
        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
            'keranjang' => ['KP001' => 2],
        ])->post(route('pembayaran.proses'), [
            'metode' => 'qris',
            'ref_pembayaran' => 'QRIS@TEST!',
        ]);

        $response->assertSessionHasErrors('ref_pembayaran');

        $this->assertDatabaseCount('penjualan', 0);
    }

    // 13. Kasir dapat membuka transaksi miliknya sendiri
    public function test_kasir_dapat_membuka_transaksi_miliknya_sendiri(): void
    {
        Penjualan::create([
            'kode_jual' => 'HZ2612210002',
            'id_kasir' => 1,
            'id_toko' => 1,
            'tgl_jual' => now(),
            'total' => 20000,
            'uang_bayar' => 20000,
            'kembalian' => 0,
            'metode_bayar' => 'tunai',
            'ref_pembayaran' => null,
            'status' => 'selesai',
        ]);

        $response = $this->withSession([
            'id_kasir' => 1,
            'id_toko' => 1,
        ])->get(route('pembayaran.selesai', 'HZ2612210002'));

        $response->assertOk();
    }
}
