<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // Daftar kategori yang tersedia
    const KATEGORI = ['Espresso Bar', 'Manual Brew', 'Non-Coffee', 'Pastry & Bakery', 'Lainnya'];

    protected $table = 'produk';
    protected $primaryKey = 'kode_produk';
    public $incrementing = false;   // primary key bukan angka auto increment
    protected $keyType = 'string';  // primary key berupa teks (contoh: KP001)
    public $timestamps = false;

    protected $fillable = [
        'kode_produk',
        'id_toko',
        'nama_produk',
        'kategori',
        'satuan',
        'harga_satuan',
        'stok',
        'foto',
    ];

    protected $casts = [
        'harga_satuan' => 'float',
        'stok'         => 'integer',
    ];

    // Alamat foto, atau null jika menu tidak punya foto / filenya hilang
    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto || !is_file(public_path($this->foto))) {
            return null;
        }

        return asset($this->foto);
    }
}