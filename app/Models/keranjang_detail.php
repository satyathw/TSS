<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeranjangDetail extends Model
{
    protected $table = 'keranjang_detail';
    protected $primaryKey = 'id_keranjang_detail';
    public $timestamps = false;

    // Satu baris keranjang milik satu Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}

