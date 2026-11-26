<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pembelian')) {
            Schema::table('pembelian', function (Blueprint $table) {
                $table->unsignedBigInteger('id_supplier')->nullable()->change();
            });
        }

        if (Schema::hasTable('detail_pembelian')) {
            Schema::table('detail_pembelian', function (Blueprint $table) {
                $table->unsignedBigInteger('id_bahan_baku')->nullable()->change();

                if (!Schema::hasColumn('detail_pembelian', 'nama_bahan_baku')) {
                    $table->string('nama_bahan_baku', 150)->nullable()->after('id_bahan_baku');
                }
                if (!Schema::hasColumn('detail_pembelian', 'satuan')) {
                    $table->string('satuan', 30)->default('kg')->after('nama_bahan_baku');
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};
