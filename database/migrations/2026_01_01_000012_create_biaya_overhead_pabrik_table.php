<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-003, AB-01: Rincian Biaya Overhead Pabrik (BOP) Tetap & Variabel
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_overhead_pabrik', function (Blueprint $table) {
            $table->id('id_bop');
            $table->foreignId('id_biaya_produksi')->constrained('biaya_produksi', 'id_biaya_produksi')->onDelete('cascade');
            $table->string('komponen_biaya', 100); // Gas Elpiji, Air, Listrik, Kemasan, Stiker
            $table->enum('jenis_biaya', ['tetap', 'variabel'])->default('variabel');
            $table->decimal('nominal', 12, 2);
            $table->timestamps();

            $table->index('id_biaya_produksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_overhead_pabrik');
    }
};
