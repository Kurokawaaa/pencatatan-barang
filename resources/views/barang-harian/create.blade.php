@extends('layout.app')

@section('content')
<h4>Input Barang Harian</h4>

<form method="POST" action="{{ route('barang-harian.store') }}">
@csrf
<input class="form-control mb-2" name="nama_barang" placeholder="Nama Barang">
<input class="form-control mb-2" name="jumlah" type="number" placeholder="Jumlah">
<input class="form-control mb-2" name="harga" type="number" placeholder="Harga">
<button class="btn btn-success">Simpan</button>
</form>
@endsection
