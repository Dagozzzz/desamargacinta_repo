<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('detail_bom')) {
            Schema::table('detail_bom', function (Blueprint $table) {
                $table->unsignedBigInteger('id_bom')->nullable()->change();
                $table->unsignedBigInteger('id_bahan_baku')->nullable()->change();
                $table->decimal('subtotal_biaya', 12, 2)->nullable()->default(0.00)->change();

                if (!Schema::hasColumn('detail_bom', 'nama_bahan_baku')) {
                    $table->string('nama_bahan_baku', 100)->nullable()->after('id_bahan_baku');
                }
                if (!Schema::hasColumn('detail_bom', 'satuan')) {
                    $table->string('satuan', 30)->nullable()->after('jumlah_kebutuhan');
                }
                if (!Schema::hasColumn('detail_bom', 'harga_satuan')) {
                    $table->decimal('harga_satuan', 15, 2)->nullable()->default(0.00)->after('satuan');
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};
