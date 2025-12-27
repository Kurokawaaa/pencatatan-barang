@extends('layout.app')

@section('content')
<h4>Laporan Tutup Buku</h4>

<table class="table">
<tr><th>Tanggal</th><th>Total</th><th>70%</th><th>30%</th><th></th></tr>
@foreach($tutupBukus as $t)
<tr>
<td>{{ $t->tanggal }}</td>
<td>{{ number_format($t->total_penjualan) }}</td>
<td>{{ number_format($t->hasil_70) }}</td>
<td>{{ number_format($t->hasil_30) }}</td>
<td><a href="{{ route('tutup-buku.show',$t->id) }}">Detail</a></td>
</tr>
@endforeach
</table>
@endsection
