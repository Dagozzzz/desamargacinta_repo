<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Ambiguity A-04 & KF-014, KF-015: Beban Operasional Fleksibel (Ikon & Voice Logger)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beban_operasional', function (Blueprint $table) {
            $table->id('id_beban');
            $table->foreignId('id_umkm')->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('kategori', [
                'Bahan Dapur',
                'Gas Elpiji',
                'Bensin/Transport',
                'Kemasan/Plastik',
                'Lain-lain'
            ]);
            $table->decimal('nominal', 12, 2);
            $table->string('keterangan', 255);
            $table->enum('sumber', ['ikon', 'suara', 'manual'])->default('manual');
            $table->string('kode_akun', 10);
            $table->foreign('kode_akun')->references('kode_akun')->on('coa')->onDelete('restrict');
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('restrict');
            $table->timestamps();

            $table->index(['id_umkm', 'tanggal']);
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beban_operasional');
    }
};
