<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangHarianController;
use App\Http\Controllers\TutupBukuController;

Route::get('/', [BarangHarianController::class,'create'])->name('barang-harian.create');

Route::get('/barang-harian', [BarangHarianController::class,'index'])->name('barang-harian.index');
Route::get('/barang-harian/create', [BarangHarianController::class,'create'])->name('barang-harian.create');
Route::post('/barang-harian', [BarangHarianController::class,'store'])->name('barang-harian.store');

Route::get('/tutup-buku', [TutupBukuController::class,'index'])->name('tutup-buku.index');
Route::get('/tutup-buku/create', [TutupBukuController::class,'create'])->name('tutup-buku.create');
Route::post('/tutup-buku', [TutupBukuController::class,'store'])->name('tutup-buku.store');
Route::get('/tutup-buku/{id}', [TutupBukuController::class,'show'])->name('tutup-buku.show');
