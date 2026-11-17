<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD: Entitas Pembelian Bahan Baku
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->foreignId('id_supplier')->nullable()->constrained('supplier', 'id_supplier')->nullOnDelete();
            $table->string('nomor_pembelian', 30)->unique();
            $table->date('tanggal');
            $table->decimal('total_biaya', 12, 2)->default(0.00);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['id_umkm', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
