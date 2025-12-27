<?php

namespace App\Http\Controllers;
use App\Models\TutupBuku;
use App\Models\TutupBukuDetail;
use App\Models\Barang;

use Illuminate\Http\Request;

class TutupBukuController extends Controller
{
    public function index() {
        return view('tutup-buku.index', [
            'tutupBukus'=>TutupBuku::latest()->get()
        ]);
    }

    public function create() {
        return view('tutup-buku.create', [
            'barangs'=>Barang::all()
        ]);
    }

    public function store(Request $r) {
        $tanggal = now()->toDateString();

        if (TutupBuku::where('tanggal',$tanggal)->exists()) {
            return back()->with('error','Sudah tutup buku hari ini');
        }

        $tb = TutupBuku::create([
            'tanggal'=>$tanggal,
            'total_penjualan'=>0,
            'hasil_70'=>0,
            'hasil_30'=>0
        ]);

        $total = 0;

        foreach ($r->items as $barangId=>$terjual) {
            if ($terjual <= 0) continue;

            $barang = Barang::find($barangId);
            if ($terjual > $barang->stok) continue;

            $subtotal = $terjual * $barang->harga;

            TutupBukuDetail::create([
                'tutup_buku_id'=>$tb->id,
                'barang_id'=>$barangId,
                'stok_awal'=>$barang->stok,
                'terjual'=>$terjual,
                'stok_akhir'=>$barang->stok - $terjual,
                'subtotal'=>$subtotal
            ]);

            $barang->update(['stok'=>$barang->stok - $terjual]);
            $total += $subtotal;
        }

        $tb->update([
            'total_penjualan'=>$total,
            'hasil_70'=>$total * 0.7,
            'hasil_30'=>$total * 0.3
        ]);

        return redirect()->route('tutup-buku.index')->with('success','Tutup buku berhasil');
    }

    public function show($id) {
        return view('tutup-buku.show', [
            'tutupBuku'=>TutupBuku::with('details.barang')->findOrFail($id)
        ]);
    }
}
