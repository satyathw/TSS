@extends('penjual.layout.penjual')

@section('content')
<h1 class="text-4xl font-bold text-green-700 mb-8">Dashboard Admin 🌿</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="card">
        <h2 class="text-lg font-bold text-green-700">Total Produk</h2>
        <p class="text-4xl text-green-600 font-bold mt-2">
            {{ \App\Models\Produk::count() }}
        </p>
    </div>

    <div class="card">
        <h2 class="text-lg font-bold text-green-700">Total Order</h2>
        <p class="text-4xl text-green-600 font-bold mt-2">
            {{ \App\Models\Order::count() }}
        </p>
    </div>

    <div class="card">
        <h2 class="text-lg font-bold text-green-700">Total Customer</h2>
        <p class="text-4xl text-green-600 font-bold mt-2">
            {{ \App\Models\Customer::count() }}
        </p>
    </div>

</div>
@endsection
