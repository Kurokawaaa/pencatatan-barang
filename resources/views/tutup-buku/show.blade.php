@extends('layout.app')
@section('content')
<h4>{{ $tutupBuku->tanggal->format('d-m-Y') }}</h4>
<table class="table">
<tr><th>Barang</th><th>Terjual</th><th>Subtotal</th></tr>
@foreach($tutupBuku->details as $d)
<tr>
<td>{{ $d->barang->nama_barang }}</td>
<td>{{ $d->terjual }}</td>
<td>{{ number_format($d->subtotal) }}</td>
</tr>
@endforeach
</table>
<p>Total: {{ number_format($tutupBuku->total_penjualan) }}</p>
<p>70%: {{ number_format($tutupBuku->hasil_70) }}</p>
<p>30%: {{ number_format($tutupBuku->hasil_30) }}</p>
@endsection
