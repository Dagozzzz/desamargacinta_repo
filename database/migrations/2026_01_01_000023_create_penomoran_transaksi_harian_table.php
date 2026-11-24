<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 7.3 KF-012 & ERR-POS-09, Ambiguity A-08: Penomoran Struk Transaksi Harian Anti Balapan
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penomoran_transaksi_harian', function (Blueprint $table) {
            $table->id('id_penomoran');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->date('tanggal');
            $table->unsignedInteger('nomor_terakhir')->default(0);
            $table->timestamps();

            $table->unique(['id_umkm', 'tanggal'], 'unique_umkm_tanggal_penomoran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penomoran_transaksi_harian');
    }
};
