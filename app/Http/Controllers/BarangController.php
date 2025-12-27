<?php

namespace App\Http\Controllers;
use App\Models\Barang;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index() {
        return view('barang.index', ['barangs'=>Barang::all()]);
    }

    public function create() {
        return view('barang.create');
    }

    public function store(Request $r) {
        Barang::create($r->all());
        return redirect()->route('barang.index')->with('success','Barang disimpan');
    }
}
