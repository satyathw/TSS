<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    // Produk milik Penjual
    public function penjual()
    {
        return $this->belongsTo(Penjual::class, 'id_penjual');
    }

    // Produk dipakai banyak OrderDetail
    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class, 'id_produk');
    }

    // Produk ada di banyak keranjang
    public function keranjang()
    {
        return $this->hasMany(KeranjangDetail::class, 'id_produk');
    }
}


