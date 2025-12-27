@extends('layout.app')
@section('content')
<h4>Data Barang</h4>
<a href="{{ route('barang.create') }}" class="btn btn-primary mb-2">Tambah</a>
<table class="table">
<tr><th>Nama</th><th>Stok</th><th>Harga</th></tr>
@foreach($barangs as $b)
<tr>
<td>{{ $b->nama_barang }}</td>
<td>{{ $b->stok }}</td>
<td>{{ number_format($b->harga) }}</td>
</tr>
@endforeach
</table>
@endsection
