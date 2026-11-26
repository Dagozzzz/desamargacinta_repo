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
        Schema::create('bills_of_material', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bom', 50)->unique();
            $table->string('nama_bom', 150);
            
            // Relasi opsional ke tabel produk jika ada
            if (Schema::hasTable('produk')) {
                $table->unsignedBigInteger('id_produk')->nullable()->index();
                $table->foreign('id_produk')
                      ->references('id_produk')
                      ->on('produk')
                      ->nullOnDelete();
            } else {
                $table->unsignedBigInteger('id_produk')->nullable();
            }

            $table->decimal('kuantitas', 15, 2)->default(1.00);
            $table->string('satuan', 30)->default('Unit');
            $table->string('status', 20)->default('aktif'); // aktif, draft, nonaktif
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills_of_material');
    }
};
