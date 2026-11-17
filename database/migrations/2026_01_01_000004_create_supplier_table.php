<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD: Entitas Supplier Penyedia Bahan Baku Lokal
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->foreignId('id_umkm')->nullable()->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->string('nama_supplier', 100);
            $table->string('no_telp', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
