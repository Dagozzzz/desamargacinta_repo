<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 5.1 butir 1 & Ambiguity A-08: Riwayat Perubahan Harga Bahan Baku
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_harga_bahan', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->foreignId('id_bahan_baku')->constrained('bahan_baku', 'id_bahan_baku')->onDelete('cascade');
            $table->decimal('harga_lama', 12, 2);
            $table->decimal('harga_baru', 12, 2);
            $table->dateTime('tanggal_perubahan');
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->timestamps();

            $table->index('id_bahan_baku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_harga_bahan');
    }
};
