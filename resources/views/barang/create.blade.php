@extends('layout.app')
@section('content')
<form method="POST" action="{{ route('barang.store') }}">
@csrf
<input name="nama_barang" class="form-control mb-2" placeholder="Nama">
<input name="stok" type="number" class="form-control mb-2" placeholder="Stok">
<input name="harga" type="number" class="form-control mb-2" placeholder="Harga">
<button class="btn btn-success">Simpan</button>
</form>
@endsection
