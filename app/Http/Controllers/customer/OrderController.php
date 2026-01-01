<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $order = Order::where('id_customer', session('customer'))->get();
        return view('customer.order', compact('order'));
    }

    public function detail($id)
    {
        $order = Order::with('detail.produk')
                      ->where('id_customer', session('customer'))
                      ->find($id);

        return view('customer.order-detail', compact('order'));
    }
}
