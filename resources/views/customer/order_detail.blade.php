@extends('layout')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-4">Detail Pesanan</h1>

<div class="card">

    <p class="text-lg font-semibold">Order #{{ $order->id_order }}</p>
    <p>Status: <span class="text-green-600">{{ $order->status_order }}</span></p>

    <h3 class="text-xl font-semibold text-green-700 mt-4">Item Pesanan</h3>

    @foreach($order->detail as $d)
        <div class="border-b py-2">
            {{ $d->produk->nama_produk }} ({{ $d->jumlah }}) -  
            Rp {{ number_format($d->harga_satuan) }}
        </div>
    @endforeach

</div>
@endsection
