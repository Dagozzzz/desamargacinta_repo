<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('biaya_tenaga_kerja_langsung')) {
            Schema::create('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
                $table->integer('id_btk', true); // AUTO_INCREMENT
                $table->string('pekerja', 100);
                $table->decimal('tarif_per_jam', 15, 2);
            });
        }
    }

    public function down(): void
    {
        //
    }
};
