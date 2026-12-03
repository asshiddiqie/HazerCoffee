<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'kode_jual',
        'kode_produk',
        'quantity',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'quantity'     => 'integer',
        'harga_satuan' => 'float',
        'subtotal'     => 'float',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'kode_jual', 'kode_jual');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk');
    }
}