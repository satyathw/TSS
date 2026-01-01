<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order';
    protected $primaryKey = 'id_order';
    public $timestamps = false;

    // Order milik Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer');
    }

    // Order punya banyak detail
    public function detail()
    {
        return $this->hasMany(OrderDetail::class, 'id_order');
    }
}

