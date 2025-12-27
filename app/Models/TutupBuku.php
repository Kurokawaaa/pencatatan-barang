<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutupBuku extends Model
{
    protected $fillable = [
        'tanggal',
        'total_penjualan',
        'hasil_70',
        'hasil_30',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function details(){
        return $this->hasMany(TutupBukuDetail::class);
    }
}
