<?php

namespace App\Http\Controllers;

use App\Models\BarangHarian;
use App\Models\TutupBuku;
use App\Models\TutupBukuDetail;
use Illuminate\Http\Request;

class TutupBukuController extends Controller
{
    public function index()
    {
        $tutupBukus = TutupBuku::latest()->get();
        return view('tutup-buku.index', compact('tutupBukus'));
    }

    public function create()
    {
        $barangs = BarangHarian::where('tanggal', today())->get();
        return view('tutup-buku.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        // 1️⃣ Ambil / buat tutup buku hari ini
        $tutupBuku = TutupBuku::firstOrCreate(
            ['tanggal' => today()],
            [
                'total_penjualan' => 0,
                'hasil_70' => 0,
                'hasil_30' => 0,
            ]
        );

        TutupBukuDetail::where('tutup_buku_id', $tutupBuku->id)->delete();

        $total = 0;

        foreach ($request->terjual ?? [] as $id => $qty) {

            if ($qty <= 0) continue;

            $barang = BarangHarian::find($id);
            if (!$barang) continue;

            $subtotal = $qty * $barang->harga;

            TutupBukuDetail::create([
                'tutup_buku_id' => $tutupBuku->id,
                'nama_barang' => $barang->nama_barang,
                'jumlah_awal' => $barang->jumlah,
                'terjual' => $qty,
                'sisa' => $barang->jumlah - $qty,
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        $tutupBuku->update([
            'total_penjualan' => $total,
            'hasil_70' => $total * 0.7,
            'hasil_30' => $total * 0.3,
        ]);

        return redirect()->route('tutup-buku.index')
            ->with('success','Tutup buku berhasil');
    }


    public function show($id)
    {
        $tutupBuku = TutupBuku::with('details')->findOrFail($id);
        return view('tutup-buku.show', compact('tutupBuku'));
    }
}
