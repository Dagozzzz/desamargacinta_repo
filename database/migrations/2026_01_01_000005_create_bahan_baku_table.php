<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-001: Master Data Bahan Baku
return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('bahan_baku')) {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id('id_bahan_baku');
            $table->unsignedBigInteger('id_umkm')->nullable()->default(1);
            $table->string('kode_bahan', 50)->nullable();
            $table->string('nama_bahan_baku', 100);
            $table->string('satuan', 20);
            $table->decimal('harga_satuan', 12, 2)->default(0.00);
            $table->decimal('stok', 12, 2)->default(0.00);
            $table->timestamps();

            $table->index(['id_umkm', 'kode_bahan']);
        });
    }
}

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};
