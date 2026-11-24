<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 7.5 KF-016..KF-018, ERR-AI-05 & Ambiguity A-08: Log Jejak Rekomendasi AI Smart Pricing
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_rekomendasi_ai', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->text('input_data'); // Data biaya, jam kerja, kategori pembeli (tanpa data rahasia - KF-021, ERR-AI-06)
            $table->text('output_rekomendasi'); // JSON: batas_bawah, ideal, premium, alasan
            $table->enum('sumber', ['ai', 'rumus'])->default('ai'); // 'rumus' saat fallback (ERR-AI-01)
            $table->decimal('harga_diterapkan', 12, 2)->nullable();
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamps();

            $table->index(['id_umkm', 'id_produk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_rekomendasi_ai');
    }
};
