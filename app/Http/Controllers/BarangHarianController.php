<?php

namespace App\Http\Controllers;

use App\Models\BarangHarian;
use Illuminate\Http\Request;

class BarangHarianController extends Controller
{
    public function index()
    {
        $barangs = BarangHarian::where('tanggal', today())->get();
        return view('barang-harian.index', compact('barangs'));
    }

    public function create()
    {
        return view('barang-harian.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_barang' => 'required|string',
        'jumlah' => 'required|integer|min:1',
        'harga' => 'required|integer|min:1',
    ]);

    BarangHarian::create([
        'tanggal' => today(),
        'nama_barang' => $request->nama_barang,
        'jumlah' => $request->jumlah,
        'harga' => $request->harga, 
    ]);

    return redirect()->route('barang-harian.index')
        ->with('success','Barang harian ditambahkan');
}

}

