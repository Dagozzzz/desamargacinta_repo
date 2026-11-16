<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-004: Detail Bahan Baku dalam BOM
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_bom', function (Blueprint $table) {
            $table->id('id_detail_bom');
            $table->foreignId('id_bom')->constrained('bom', 'id_bom')->onDelete('cascade');
            $table->foreignId('id_bahan_baku')->constrained('bahan_baku', 'id_bahan_baku')->onDelete('restrict');
            $table->decimal('jumlah_kebutuhan', 12, 2);
            $table->decimal('subtotal_biaya', 12, 2);
            $table->timestamps();

            $table->index('id_bom');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_bom');
    }
};
