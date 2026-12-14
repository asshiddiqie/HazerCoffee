<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'kode_jual';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_jual',
        'id_kasir',
        'id_toko',
        'tgl_jual',
        'total',
        'uang_bayar',
        'kembalian',
        'metode_bayar',
        'ref_pembayaran',
        'status',
    ];

    protected $casts = [
        'tgl_jual'   => 'datetime',
        'total'      => 'float',
        'uang_bayar' => 'float',
        'kembalian'  => 'float',
    ];

    // Satu transaksi dilakukan oleh satu kasir
    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id_kasir');
    }

    // Satu transaksi punya banyak baris produk
    public function details()
    {
        return $this->hasMany(PenjualanDetail::class, 'kode_jual', 'kode_jual');
    }
}