<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-005, AB-01: Rekapitulasi Biaya Produksi dan HPP
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_produksi', function (Blueprint $table) {
            $table->id('id_biaya_produksi');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->date('tanggal');
            $table->decimal('jumlah_produksi', 10, 2); // batch size produksi
            $table->decimal('total_biaya_bbb', 12, 2)->default(0.00); // Biaya Bahan Baku
            $table->decimal('total_biaya_btkl', 12, 2)->default(0.00); // Tenaga Kerja Langsung
            $table->decimal('total_biaya_bop', 12, 2)->default(0.00); // Overhead Pabrik
            $table->decimal('hpp_per_unit', 12, 2)->default(0.00); // Total Biaya / Jumlah Produksi
            $table->timestamps();

            $table->index(['id_produk', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_produksi');
    }
};
