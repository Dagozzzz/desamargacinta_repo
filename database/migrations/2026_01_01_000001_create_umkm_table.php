<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Ambiguity A-03 & KF-021: Entitas UMKM Desa Margacinta
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id('id_umkm');
            $table->string('nama_umkm', 150);
            $table->string('nama_pemilik', 100);
            $table->string('no_telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('qris_image_url', 255)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
