@extends('penjual.layout.penjual')

@section('content')
<h1 class="text-3xl font-bold text-green-700 mb-6">Kelola Produk 🥬</h1>

<a href="/admin/produk/create" class="btn-green mb-4 inline-block">+ Tambah Produk</a>

<div class="card">
<table class="w-full text-left">
    <thead>
        <tr class="text-green-700 border-b">
            <th class="py-2">Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($produk as $p)
        <tr class="border-b">
            <td class="py-2">{{ $p->nama_produk }}</td>
            <td>Rp {{ number_format($p->harga) }}</td>
            <td>{{ $p->stok }}</td>
            <td>{{ $p->kategori }}</td>

            <td class="py-2 flex gap-3">
                <a href="/admin/produk/edit/{{ $p->id_produk }}" class="text-green-600 underline">Edit</a>
                <a href="/admin/produk/delete/{{ $p->id_produk }}" class="text-red-600 underline">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection
