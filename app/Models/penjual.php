<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    protected $table = 'penjual';
    protected $primaryKey = 'id_penjual';
    public $timestamps = false;

    // 1 Penjual punya banyak Produk
    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_penjual');
    }
}
