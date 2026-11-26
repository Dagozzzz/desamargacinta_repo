<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Sesuaikan tabel biaya_tenaga_kerja_langsung
        if (Schema::hasTable('biaya_tenaga_kerja_langsung')) {
            Schema::table('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
                if (!Schema::hasColumn('biaya_tenaga_kerja_langsung', 'id_btk')) {
                    $table->unsignedBigInteger('id_btk')->nullable()->after('id_btkl');
                }
                if (!Schema::hasColumn('biaya_tenaga_kerja_langsung', 'pekerja')) {
                    $table->string('pekerja', 100)->nullable()->after('peran_pekerja');
                }
            });

            // Samakan data id_btk dengan id_btkl dan pekerja dengan peran_pekerja
            DB::statement("UPDATE biaya_tenaga_kerja_langsung SET id_btk = id_btkl WHERE id_btk IS NULL");
            DB::statement("UPDATE biaya_tenaga_kerja_langsung SET pekerja = peran_pekerja WHERE pekerja IS NULL AND peran_pekerja IS NOT NULL");
        }

        // 2. Sesuaikan tabel biaya_overhead_pabrik
        if (Schema::hasTable('biaya_overhead_pabrik')) {
            Schema::table('biaya_overhead_pabrik', function (Blueprint $table) {
                if (!Schema::hasColumn('biaya_overhead_pabrik', 'total_biaya')) {
                    $table->decimal('total_biaya', 15, 2)->nullable()->default(0.00)->after('nominal');
                }
            });

            DB::statement("UPDATE biaya_overhead_pabrik SET total_biaya = nominal WHERE (total_biaya IS NULL OR total_biaya = 0) AND nominal IS NOT NULL");
        }
    }

    public function down(): void
    {
        //
    }
};
