<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & Ambiguity A-05: Entitas Produk dengan kategori pangan/kriya
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->string('nama_produk', 100);
            $table->enum('kategori', ['pangan', 'kriya']);
            $table->decimal('harga_jual', 12, 2)->default(0.00);
            $table->decimal('stok', 10, 2)->default(0.00);
            $table->string('satuan', 20)->default('buah');
            $table->string('gambar_url', 255)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->index(['id_umkm', 'status_aktif']);
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
