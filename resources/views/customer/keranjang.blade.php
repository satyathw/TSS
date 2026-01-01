@extends('layout')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-6">Keranjang Belanja 🛒</h1>

<div class="card">

@forelse($keranjang as $k)
    <div class="flex justify-between items-center border-b py-3">
        <div>
            <p class="font-semibold text-green-700">{{ $k->produk->nama_produk }}</p>
            <p class="text-gray-500">Jumlah: {{ $k->jumlah }}</p>
        </div>

        <a href="/keranjang/hapus/{{ $k->id_keranjang }}" class="text-red-600 hover:text-red-800">
            Hapus
        </a>
    </div>
@empty
    <p class="text-gray-500 text-center">Keranjang kosong 🌿</p>
@endforelse

<a href="/checkout" class="btn-green w-full block mt-4 text-center">Checkout →</a>

</div>
@endsection

