<?php
use App\Http\Controllers\TutupBukuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/barang', [BarangController::class,'index'])->name('barang.index');
Route::get('/barang/create', [BarangController::class,'create'])->name('barang.create');
Route::post('/barang', [BarangController::class,'store'])->name('barang.store');

Route::get('/tutup-buku', [TutupBukuController::class,'index'])->name('tutup-buku.index');
Route::get('/tutup-buku/create', [TutupBukuController::class,'create'])->name('tutup-buku.create');
Route::post('/tutup-buku', [TutupBukuController::class,'store'])->name('tutup-buku.store');
Route::get('/tutup-buku/{id}', [TutupBukuController::class,'show'])->name('tutup-buku.show');
