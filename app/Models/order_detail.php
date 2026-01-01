<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_detail';
    protected $primaryKey = 'id_order_detail';
    public $timestamps = false;

    // Detail milik Order
    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }

    // Detail milik Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
class OrderDetail extends Model
{
    protected $table = 'order_detail';
    protected $primaryKey = 'id_order_detail';
    public $timestamps = false;

    // Detail milik Order
    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }

    // Detail milik Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
