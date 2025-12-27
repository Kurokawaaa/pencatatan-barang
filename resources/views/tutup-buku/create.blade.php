@extends('layout.app')

@section('content')
<h4>Tutup Buku Hari Ini</h4>

<form method="POST" action="{{ route('tutup-buku.store') }}">
@csrf
<table class="table">
<tr><th>Barang</th><th>Jumlah</th><th>Terjual</th></tr>

@foreach($barangs as $b)
<tr>
<td>{{ $b->nama_barang }}</td>
<td>{{ $b->jumlah }}</td>
<td>
<input type="number"
       name="terjual[{{ $b->id }}]"
       class="form-control"
       min="0"
       max="{{ $b->jumlah }}">
</td>
</tr>
@endforeach
</table>

<button class="btn btn-success">Proses Tutup Buku</button>
</form>
@endsection
