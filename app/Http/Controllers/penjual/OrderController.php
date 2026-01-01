<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $order = Order::with('customer')->get();
        return view('penjual.order.index', compact('order'));
    }

    public function detail($id)
    {
        $order = Order::with('detail.produk')->find($id);
        return view('penjual.order.detail', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        Order::where('id_order', $id)->update([
            'status_order' => $request->status_order,
        ]);

        return back()->with('success', 'Status order diperbarui');
    }
}
