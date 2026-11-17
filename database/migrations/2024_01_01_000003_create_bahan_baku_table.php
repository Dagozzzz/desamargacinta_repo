<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bahan_baku')) {
            Schema::create('bahan_baku', function (Blueprint $table) {
                $table->integer('id_bahan_baku', true); // AUTO_INCREMENT
                $table->integer('id_detail_bom')->nullable()->index();
                $table->string('nama_bahan_baku', 100);
                $table->string('satuan', 30);
                $table->decimal('harga_beli', 15, 2)->default(0.00);
            });
        }
    }

    public function down(): void
    {
        // Tetap menjaga tabel jika dibutuhkan modul lain
    }
};
