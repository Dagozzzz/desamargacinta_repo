<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 8 AK-06 & Bab 9 AB-04, Ambiguity A-08: Audit Pembatalan Transaksi (Void) Read-Only
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('void_transaksi', function (Blueprint $table) {
            $table->id('id_void');
            $table->foreignId('id_penjualan')->unique()->constrained('penjualan', 'id_penjualan')->onDelete('restrict');
            $table->string('nomor_transaksi_rujukan', 30);
            $table->text('alasan_void'); // Wajib diisi alasan (AK-06, ERR-POS-08)
            $table->dateTime('waktu_void');
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('restrict');
            $table->timestamps();

            $table->index('nomor_transaksi_rujukan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('void_transaksi');
    }
};
