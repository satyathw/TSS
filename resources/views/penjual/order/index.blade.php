@extends('penjual.layout.penjual')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-6">Daftar Order 📦</h1>

<div class="card">
<table class="w-full">
    <thead>
        <tr class="text-green-700 border-b">
            <th class="py-2">ID</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($order as $o)
        <tr class="border-b">
            <td class="py-2">{{ $o->id_order }}</td>
            <td>{{ $o->customer->nama_customer }}</td>
            <td>Rp {{ number_format($o->total_harga) }}</td>
            <td>{{ $o->status_order }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection

