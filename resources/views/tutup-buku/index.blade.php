@extends('layout.app')
@section('content')
<table class="table">
<tr><th>Tanggal</th><th>Total</th><th>70%</th><th>30%</th><th></th></tr>
@foreach($tutupBukus as $tb)
<tr>
<td>{{ $tb->tanggal->format('d-m-Y') }}</td>
<td>{{ number_format($tb->total_penjualan) }}</td>
<td>{{ number_format($tb->hasil_70) }}</td>
<td>{{ number_format($tb->hasil_30) }}</td>
<td><a href="{{ route('tutup-buku.show',$tb->id) }}">Detail</a></td>
</tr>
@endforeach
</table>
@endsection
