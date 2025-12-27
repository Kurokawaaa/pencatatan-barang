@extends('layout.app')

@section('content')
<h4>Barang Hari Ini</h4>
<a href="{{ route('barang-harian.create') }}" class="btn btn-primary mb-2">Tambah</a>

<table class="table">
<tr><th>Barang</th><th>Jumlah</th><th>Harga</th></tr>
@foreach($barangs as $b)
<tr>
<td>{{ $b->nama_barang }}</td>
<td>{{ $b->jumlah }}</td>
<td>{{ number_format($b->harga) }}</td>
</tr>
@endforeach
</table>

<a href="{{ route('tutup-buku.create') }}" class="btn btn-danger">Tutup Buku</a>
@endsection
