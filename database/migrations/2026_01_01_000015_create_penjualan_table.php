<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-011, KF-012, AB-04, AK-04: Transaksi Penjualan POS Kasir Visual
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->string('nomor_transaksi', 30)->unique(); // TRX-YYYYMMDD-NNNN (KF-012)
            $table->uuid('client_uuid')->nullable()->unique(); // Idempotensi sinkronisasi offline (AK-04, ERR-OFF-02)
            $table->date('tanggal');
            $table->decimal('total_transaksi', 12, 2)->default(0.00);
            $table->decimal('uang_diterima', 12, 2)->nullable();
            $table->decimal('kembalian', 12, 2)->nullable();
            $table->enum('metode_bayar', ['TUNAI', 'QRIS'])->default('TUNAI');
            $table->enum('status', ['lunas', 'void'])->default('lunas'); // AB-04: Immutable, koreksi via void
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggan', 'id_pelanggan')->nullOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('restrict');
            $table->timestamps();

            $table->index(['id_umkm', 'tanggal']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
