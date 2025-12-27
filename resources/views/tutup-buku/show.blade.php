@extends('layout.app')

@section('content')
<h4>Detail {{ $tutupBuku->tanggal }}</h4>

<table class="table">
<tr><th>Barang</th><th>Awal</th><th>Terjual</th><th>Sisa</th><th>Subtotal</th></tr>
@foreach($tutupBuku->details as $d)
<tr>
<td>{{ $d->nama_barang }}</td>
<td>{{ $d->jumlah_awal }}</td>
<td>{{ $d->terjual }}</td>
<td>{{ $d->sisa }}</td>
<td>{{ number_format($d->subtotal) }}</td>
</tr>
@endforeach
</table>

<p><b>Total:</b> {{ number_format($tutupBuku->total_penjualan) }}</p>
<p><b>70%:</b> {{ number_format($tutupBuku->hasil_70) }}</p>
<p><b>30%:</b> {{ number_format($tutupBuku->hasil_30) }}</p>
@endsection
