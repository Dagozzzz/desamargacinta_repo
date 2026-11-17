<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-004: Formula Bill of Materials (BOM) per Produk
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bom', function (Blueprint $table) {
            $table->id('id_bom');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_produk')->unique()->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->string('nama_bom', 100);
            $table->decimal('kuantitas_hasil', 10, 2); // batch size (KF-004)
            $table->string('satuan', 20); // botol, bungkus, lembar, dll.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom');
    }
};
