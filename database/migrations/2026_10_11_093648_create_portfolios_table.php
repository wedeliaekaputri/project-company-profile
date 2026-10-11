<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('judul');      // Kolom 1
            $table->string('kategori');   // Kolom 2 (Contoh: Photography / Desain)
            $table->text('deskripsi');    // Kolom 3
            $table->string('klien');      // Kolom 4
            $table->string('tahun');      // Kolom 5
            $table->string('gambar');     // Kolom 6 (URL atau nama file gambar)
            $table->text('galeri')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};