<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->integer('id_produk', true); // AUTO_INCREMENT
                $table->integer('id_bom')->nullable()->index();
                $table->string('nama_produk', 100);
                $table->integer('jumlah_produk')->default(0);
            });
        }
    }

    public function down(): void
    {
        //
    }
};
