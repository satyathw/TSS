@extends('layout')

@section('content')
<h1 class="text-4xl font-bold text-green-700 mb-6">Produk Segar Hari Ini 🥬</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

@foreach($produk as $p)
<div class="card">
    <img src="https://via.placeholder.com/350x230?text=Sayuran+Segar"
         class="rounded-lg mb-3">

    <h2 class="text-xl font-semibold text-green-700">{{ $p->nama_produk }}</h2>

    <p class="text-green-600 font-bold mt-1">
        Rp {{ number_format($p->harga) }}
    </p>

    <a href="/produk/{{ $p->id_produk }}" class="btn-green w-full block mt-4 text-center">
        Detail Produk
    </a>
</div>
@endforeach

</div>
@endsection
