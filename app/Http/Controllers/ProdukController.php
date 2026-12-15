<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $idToko   = session('id_toko');
        $cari     = trim((string) $request->query('cari', ''));
        $kategori = $request->query('kategori');
        if (!is_string($kategori) || !in_array($kategori, Produk::KATEGORI, true)) {
            $kategori = '';
        }

        $query = Produk::where('id_toko', $idToko);

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', '%' . $cari . '%')
                  ->orWhere('kode_produk', 'like', '%' . $cari . '%');
            });
        }
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $produk = $query->orderBy('kode_produk')->paginate(7)->withQueryString();

        $totalMenu = Produk::where('id_toko', $idToko)->count();
        $habis     = Produk::where('id_toko', $idToko)->where('stok', 0)->count();
        $menipis   = Produk::where('id_toko', $idToko)
            ->where('stok', '>', 0)
            ->where('stok', '<=', DashboardController::BATAS_STOK)
            ->count();

        $jumlahKategori = Produk::where('id_toko', $idToko)
            ->select('kategori', DB::raw('COUNT(*) as n'))
            ->groupBy('kategori')
            ->pluck('n', 'kategori');

        $terlaris = DB::table('penjualan_detail')
            ->join('penjualan', 'penjualan.kode_jual', '=', 'penjualan_detail.kode_jual')
            ->join('produk', 'produk.kode_produk', '=', 'penjualan_detail.kode_produk')
            ->where('penjualan.status', 'selesai')
            ->where('produk.id_toko', $idToko)
            ->select('produk.nama_produk', DB::raw('SUM(penjualan_detail.quantity) as terjual'))
            ->groupBy('produk.nama_produk')
            ->orderByDesc('terjual')
            ->first();

        return view('produk.index', [
            'produk'         => $produk,
            'cari'           => $cari,
            'kategori'       => $kategori,
            'daftarKategori' => Produk::KATEGORI,
            'jumlahKategori' => $jumlahKategori,
            'totalMenu'      => $totalMenu,
            'habis'          => $habis,
            'menipis'        => $menipis,
            'terlaris'       => $terlaris,
            'batasStok'      => DashboardController::BATAS_STOK,
        ]);
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_produk'  => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:produk,kode_produk'],
            'nama_produk'  => ['required', 'string', 'max:100'],
            'kategori'     => ['required', Rule::in(Produk::KATEGORI)],
            'satuan'       => ['required', 'string', 'max:20'],
            'harga_satuan' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stok'         => ['required', 'integer', 'min:0', 'max:1000000'],
            'foto'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->pesan());

        $foto = $request->hasFile('foto') ? $this->simpanFoto($request->file('foto')) : null;

        Produk::create([
            'kode_produk'  => strtoupper($data['kode_produk']),
            'id_toko'      => session('id_toko'),
            'nama_produk'  => $data['nama_produk'],
            'kategori'     => $data['kategori'],
            'satuan'       => $data['satuan'],
            'harga_satuan' => $data['harga_satuan'],
            'stok'         => $data['stok'],
            'foto'         => $foto,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Menu "' . $data['nama_produk'] . '" berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $this->pastikanMilikToko($produk);

        return view('produk.edit', ['produk' => $produk]);
    }

    public function update(Request $request, Produk $produk)
    {
        $this->pastikanMilikToko($produk);

        $data = $request->validate([
            'nama_produk'  => ['required', 'string', 'max:100'],
            'kategori'     => ['required', Rule::in(Produk::KATEGORI)],
            'satuan'       => ['required', 'string', 'max:20'],
            'harga_satuan' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'foto'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->pesan());

        $foto = $produk->foto;

        if ($request->hasFile('foto')) {
            // Foto baru menggantikan foto lama
            $baru = $this->simpanFoto($request->file('foto'));
            $this->hapusFile($foto);
            $foto = $baru;
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFile($foto);
            $foto = null;
        }

        $produk->update([
            'nama_produk'  => $data['nama_produk'],
            'kategori'     => $data['kategori'],
            'satuan'       => $data['satuan'],
            'harga_satuan' => $data['harga_satuan'],
            'foto'         => $foto,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Menu "' . $produk->nama_produk . '" berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->pastikanMilikToko($produk);

        $nama = $produk->nama_produk;
        $foto = $produk->foto;

        // Menu yang sudah pernah terjual tidak boleh dihapus (menjaga riwayat transaksi)
        $pernahTerjual = DB::table('penjualan_detail')
            ->where('kode_produk', $produk->kode_produk)
            ->exists();

        if ($pernahTerjual) {
            return redirect()->route('produk.index')
                ->with('error', 'Menu "' . $nama . '" tidak bisa dihapus karena sudah pernah terjual dan tercatat di riwayat transaksi.');
        }

        try {
            $produk->delete();
        } catch (QueryException $e) {
            return redirect()->route('produk.index')
                ->with('error', 'Menu "' . $nama . '" tidak dapat dihapus karena masih terhubung dengan data lain.');
        }

        $this->hapusFile($foto);

        return redirect()->route('produk.index')
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus.');
    }

    // Admin hanya boleh mengelola menu milik tokonya sendiri
    private function pastikanMilikToko(Produk $produk): void
    {
        abort_if($produk->id_toko != session('id_toko'), 404);
    }

    // Menyimpan foto dengan nama acak, mengembalikan path relatif terhadap folder public
    private function simpanFoto(UploadedFile $file): string
    {
        $nama = Str::random(24) . '.' . $file->extension();
        $file->move(public_path('uploads/produk'), $nama);

        return 'uploads/produk/' . $nama;
    }

    // Menghapus file foto (hanya yang berada di folder uploads/produk)
    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/produk/')) {
            File::delete(public_path($path));
        }
    }

    private function pesan(): array
    {
        return [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.max'      => 'Kode produk maksimal 10 karakter.',
            'kode_produk.regex'    => 'Kode produk hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_).',
            'kode_produk.unique'   => 'Kode produk sudah digunakan.',

            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 100 karakter.',

            'kategori.required'    => 'Kategori wajib dipilih.',
            'kategori.in'          => 'Kategori tidak valid.',

            'satuan.required'      => 'Satuan wajib diisi.',
            'satuan.max'           => 'Satuan maksimal 20 karakter.',

            'harga_satuan.required' => 'Harga wajib diisi.',
            'harga_satuan.numeric'  => 'Harga harus berupa angka.',
            'harga_satuan.min'      => 'Harga tidak boleh kurang dari 0.',
            'harga_satuan.max'      => 'Harga melebihi batas maksimal (9.999.999.999).',

            'stok.required' => 'Stok wajib diisi.',
            'stok.integer'  => 'Stok harus berupa bilangan bulat.',
            'stok.min'      => 'Stok tidak boleh kurang dari 0.',
            'stok.max'      => 'Stok melebihi batas maksimal (1.000.000).',

            'foto.file'     => 'Foto harus berupa file gambar.',
            'foto.mimes'    => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
        ];
    }
}