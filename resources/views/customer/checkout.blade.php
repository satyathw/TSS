@extends('layout')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-4">Checkout</h1>

<div class="card">

    <h2 class="text-xl text-green-700 font-semibold mb-4">Ringkasan Belanja</h2>

    @foreach($keranjang as $k)
        <p class="text-gray-700">{{ $k->produk->nama_produk }} x {{ $k->jumlah }}</p>
    @endforeach

    <p class="text-2xl font-bold text-green-600 mt-5">
        Total: Rp {{ number_format($total) }}
    </p>

    <form action="/checkout/process" method="POST">
        @csrf
        <button class="btn-green w-full mt-6">Proses Pembayaran 💸</button>
    </form>

</div>
@endsection

