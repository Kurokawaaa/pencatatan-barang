@extends('layout.app')
@section('content')
<form method="POST" action="{{ route('tutup-buku.store') }}">
@csrf
<table class="table">
<tr><th>Barang</th><th>Stok</th><th>Terjual</th></tr>
@foreach($barangs as $b)
<tr>
<td>{{ $b->nama_barang }}</td>
<td>{{ $b->stok }}</td>
<td><input name="items[{{ $b->id }}]" type="number" min="0" max="{{ $b->stok }}"></td>
</tr>
@endforeach
</table>
<button class="btn btn-success">Tutup Buku</button>
</form>
@endsection
