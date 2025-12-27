<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangHarian extends Model
{
   protected $fillable = [
    'tanggal',
    'nama_barang',
    'jumlah',
    'harga'
   ];
}
