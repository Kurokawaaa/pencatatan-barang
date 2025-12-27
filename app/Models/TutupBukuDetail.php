<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutupBukuDetail extends Model
{
    protected $fillable = [
        'tutup_buku_id',
        'nama_barang',
        'jumlah_awal',
        'terjual',
        'sisa',
        'subtotal'
    ];
}
