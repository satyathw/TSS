<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\KeranjangDetail;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = KeranjangDetail::where('id_customer', session('customer'))
                                    ->with('produk')
                                    ->get();

        return view('customer.keranjang', compact('keranjang'));
    }

    public function tambah($id_produk)
    {
        $cek = KeranjangDetail::where('id_customer', session('customer'))
                               ->where('id_produk', $id_produk)
                               ->first();

        if ($cek) {
            $cek->increment('jumlah');
        } else {
            KeranjangDetail::create([
                'id_customer' => session('customer'),
                'id_produk' => $id_produk,
                'jumlah' => 1,
            ]);
        }

        return redirect('/keranjang')->with('success', 'Produk ditambahkan');
    }

    public function hapus($id)
    {
        KeranjangDetail::where('id_keranjang', $id)->delete();
        return back()->with('success', 'Item dihapus');
    }
}
