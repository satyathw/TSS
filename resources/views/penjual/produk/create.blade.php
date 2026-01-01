@extends('penjual.layout.penjual')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-6">Tambah Produk 🥒</h1>

<div class="card max-w-xl mx-auto">
<form action="/admin/produk" method="POST">
    @csrf

    <input class="w-full p-3 border rounded-lg mb-4" type="text" name="nama_produk" placeholder="Nama Produk">

    <input class="w-full p-3 border rounded-lg mb-4" type="number" name="harga" placeholder="Harga">

    <input class="w-full p-3 border rounded-lg mb-4" type="number" name="stok" placeholder="Stok">

    <input class="w-full p-3 border rounded-lg mb-4" type="text" name="kategori" placeholder="Kategori">

    <button class="btn-green w-full">Simpan</button>
</form>
</div>
@endsection
