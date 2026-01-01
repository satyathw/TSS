<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('customer.home', compact('produk'));
    }

    public function detail($id)
    {
        $produk = Produk::find($id);
        return view('customer.detail-produk', compact('produk'));
    }
}
