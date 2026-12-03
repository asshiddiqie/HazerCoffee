<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    public $timestamps = false;

    protected $fillable = [
        'id_toko',
        'username',
        'password',
        'nama_kasir',
        'role',
    ];

    protected $hidden = ['password'];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_kasir', 'id_kasir');
    }
}