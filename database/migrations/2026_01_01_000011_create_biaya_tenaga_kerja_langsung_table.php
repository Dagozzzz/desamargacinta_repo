<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-002, AB-01: Rincian Biaya Tenaga Kerja Langsung (BTKL)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
            $table->id('id_btkl');
            $table->foreignId('id_biaya_produksi')->constrained('biaya_produksi', 'id_biaya_produksi')->onDelete('cascade');
            $table->string('peran_pekerja', 100);
            $table->decimal('jam_kerja', 8, 2);
            $table->decimal('tarif_per_jam', 12, 2);
            $table->decimal('total_btkl', 12, 2); // jam_kerja * tarif_per_jam
            $table->timestamps();

            $table->index('id_biaya_produksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_tenaga_kerja_langsung');
    }
};
