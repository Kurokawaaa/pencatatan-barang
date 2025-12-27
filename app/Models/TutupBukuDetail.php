<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutupBukuDetail extends Model
{
    protected $fillable = [
        'tutup_buku_id',
        'barang_id',
        'stok_awal',
        'terjual',
        'stok_akhir',
        'subtotal'
    ];

    public function tutupBuku(){
        return $this->belongsTo(TutupBuku::class);
    }

    public function barang(){
        return $this->belongsTo(Barang::class);
    }
}
