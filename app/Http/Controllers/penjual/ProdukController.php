<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('penjual.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('penjual.produk.create');
    }

    public function store(Request $request)
    {
        Produk::create([
            'id_penjual' => session('penjual'),
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
            'foto' => null,
        ]);

        return redirect('/penjual/produk')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::find($id);
        return view('penjual.produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        Produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori' => $request->kategori,
        ]);

        return redirect('/penjual/produk')->with('success', 'Produk berhasil diperbarui');
    }

    public function delete($id)
    {
        Produk::where('id_produk', $id)->delete();
        return redirect('/penjual/produk')->with('success', 'Produk berhasil dihapus');
    }
}
?>