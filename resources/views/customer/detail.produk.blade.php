@extends('layout')

@section('content')
<div class="card max-w-2xl mx-auto">

    <img src="https://via.placeholder.com/450x280?text=Sayuran+Hijau" class="rounded-lg mb-4">

    <h1 class="text-3xl font-bold text-green-700">{{ $produk->nama_produk }}</h1>

    <p class="text-2xl text-green-600 mt-2 font-semibold">
        Rp {{ number_format($produk->harga) }}
    </p>

    <p class="text-gray-500 mt-2">Stok: {{ $produk->stok }}</p>

    <form action="/keranjang/tambah/{{ $produk->id_produk }}" method="POST">
        @csrf
        <button class="btn-green w-full mt-4">Tambah ke Keranjang 🛒</button>
    </form>

    <a href="/" class="block text-center text-green-700 underline mt-4">← Kembali</a>

</div>
@endsection
