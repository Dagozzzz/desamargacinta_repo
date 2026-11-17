<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & Ambiguity A-10: Detail Item Penjualan dengan Snapshot HPP
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail_penjualan');
            $table->foreignId('id_penjualan')->constrained('penjualan', 'id_penjualan')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('restrict');
            $table->decimal('jumlah_produk', 10, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('hpp_satuan', 12, 2)->default(0.00); // Snapshot HPP riil saat transaksi (A-10, AB-05)
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->index('id_penjualan');
            $table->index('id_produk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
