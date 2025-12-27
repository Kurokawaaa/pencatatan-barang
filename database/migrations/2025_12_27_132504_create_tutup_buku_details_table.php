<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tutup_buku_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutup_buku_id')->constrained()->cascadeOnDelete();
            $table->string('nama_barang');
            $table->integer('jumlah_awal');
            $table->integer('terjual');
            $table->integer('sisa');
            $table->integer('subtotal');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('tutup_buku_details');
    }
};

