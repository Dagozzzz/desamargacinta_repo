<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bill_of_material_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_of_material_id')
                  ->constrained('bills_of_material')
                  ->cascadeOnDelete();

            // Relasi opsional ke tabel bahan_baku jika ada
            if (Schema::hasTable('bahan_baku')) {
                $table->unsignedBigInteger('id_bahan_baku')->nullable()->index();
                $table->foreign('id_bahan_baku')
                      ->references('id_bahan_baku')
                      ->on('bahan_baku')
                      ->nullOnDelete();
            } else {
                $table->unsignedBigInteger('id_bahan_baku')->nullable();
            }

            $table->string('nama_bahan_baku', 150);
            $table->decimal('jumlah_kebutuhan', 15, 2)->default(1.00);
            $table->string('satuan', 30)->default('Pcs');
            $table->decimal('harga_satuan', 15, 2)->default(0.00);
            $table->decimal('subtotal_biaya', 15, 2)->default(0.00);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_of_material_details');
    }
};
