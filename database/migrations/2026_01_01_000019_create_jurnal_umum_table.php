<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-019, AB-05: Jurnal Umum Double-Entry Otomatis
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_umum', function (Blueprint $table) {
            $table->id('id_jurnal');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('nomor_bukti', 50); // Merujuk ke nomor_transaksi, nomor_pembelian, atau nomor_beban
            $table->string('kode_akun', 10);
            $table->foreign('kode_akun')->references('kode_akun')->on('coa')->onDelete('restrict');
            $table->string('keterangan', 255);
            $table->decimal('debit', 12, 2)->default(0.00);
            $table->decimal('kredit', 12, 2)->default(0.00);
            $table->timestamps();

            $table->index(['id_umkm', 'tanggal']);
            $table->index('nomor_bukti');
            $table->index('kode_akun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_umum');
    }
};
