@extends('layout')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-6">Pesanan Saya 📦</h1>

<div class="space-y-4">

@foreach($order as $o)
    <div class="card flex justify-between items-center">
        <div>
            <p class="font-semibold text-green-700">Order #{{ $o->id_order }}</p>
            <p>Status: <span class="text-green-600">{{ $o->status_order }}</span></p>
        </div>

        <a href="/order/{{ $o->id_order }}" class="text-green-700 underline font-semibold">
            Detail →
        </a>
    </div>
@endforeach

</div>
@endsection
