<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            if (!Schema::hasColumn('pembelian', 'jumlah')) {
                $table->decimal('jumlah', 12, 2)->default(1)->after('id_bahan_baku');
            }
            if (!Schema::hasColumn('pembelian', 'satuan')) {
                $table->string('satuan', 20)->default('kg')->after('jumlah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            if (Schema::hasColumn('pembelian', 'satuan')) {
                $table->dropColumn('satuan');
            }
            if (Schema::hasColumn('pembelian', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
        });
    }
};
