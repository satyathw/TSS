<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\KeranjangDetail;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = KeranjangDetail::where('id_customer', session('customer'))
                                    ->with('produk')
                                    ->get();

        $total = 0;
        foreach ($keranjang as $k) {
            $total += $k->produk->harga * $k->jumlah;
        }

        return view('customer.checkout', compact('keranjang', 'total'));
    }

    public function process()
    {
        $keranjang = KeranjangDetail::where('id_customer', session('customer'))
                                    ->with('produk')
                                    ->get();

        $total = 0;
        foreach ($keranjang as $k) {
            $total += $k->produk->harga * $k->jumlah;
        }

        $order = Order::create([
            'id_customer' => session('customer'),
            'total_harga' => $total,
            'status_order' => 'diproses',
        ]);

        foreach ($keranjang as $k) {
            OrderDetail::create([
                'id_order' => $order->id_order,
                'id_produk' => $k->id_produk,
                'jumlah' => $k->jumlah,
                'harga_satuan' => $k->produk->harga,
            ]);
        }

        KeranjangDetail::where('id_customer', session('customer'))->delete();

        return redirect('/order')->with('success', 'Checkout berhasil');
    }
}
