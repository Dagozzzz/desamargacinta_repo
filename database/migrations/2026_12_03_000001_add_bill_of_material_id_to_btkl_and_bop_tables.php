<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('biaya_tenaga_kerja_langsung')) {
            Schema::table('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
                if (!Schema::hasColumn('biaya_tenaga_kerja_langsung', 'bill_of_material_id')) {
                    $table->unsignedBigInteger('bill_of_material_id')->nullable()->after('id_biaya_produksi')->index();
                    if (Schema::hasTable('bills_of_material')) {
                        $table->foreign('bill_of_material_id')
                              ->references('id')
                              ->on('bills_of_material')
                              ->nullOnDelete();
                    }
                }
            });

            // Sinkronkan total_btkl yang masih 0 agar akurat sesuai jam_kerja * tarif_per_jam
            DB::statement("UPDATE biaya_tenaga_kerja_langsung SET total_btkl = COALESCE(jam_kerja, 1) * tarif_per_jam WHERE (total_btkl IS NULL OR total_btkl = 0) AND tarif_per_jam > 0");
        }

        if (Schema::hasTable('biaya_overhead_pabrik')) {
            Schema::table('biaya_overhead_pabrik', function (Blueprint $table) {
                if (!Schema::hasColumn('biaya_overhead_pabrik', 'bill_of_material_id')) {
                    $table->unsignedBigInteger('bill_of_material_id')->nullable()->after('id_biaya_produksi')->index();
                    if (Schema::hasTable('bills_of_material')) {
                        $table->foreign('bill_of_material_id')
                              ->references('id')
                              ->on('bills_of_material')
                              ->nullOnDelete();
                    }
                }
            });

            // Sinkronkan total_biaya dan nominal yang masih 0
            DB::statement("UPDATE biaya_overhead_pabrik SET total_biaya = nominal WHERE (total_biaya IS NULL OR total_biaya = 0) AND nominal > 0");
            DB::statement("UPDATE biaya_overhead_pabrik SET nominal = total_biaya WHERE (nominal IS NULL OR nominal = 0) AND total_biaya > 0");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('biaya_tenaga_kerja_langsung') && Schema::hasColumn('biaya_tenaga_kerja_langsung', 'bill_of_material_id')) {
            Schema::table('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
                try {
                    $table->dropForeign(['bill_of_material_id']);
                } catch (\Throwable $e) {
                    // Foreign key mungkin tidak ada pada SQLite/legacy
                }
                $table->dropColumn('bill_of_material_id');
            });
        }

        if (Schema::hasTable('biaya_overhead_pabrik') && Schema::hasColumn('biaya_overhead_pabrik', 'bill_of_material_id')) {
            Schema::table('biaya_overhead_pabrik', function (Blueprint $table) {
                try {
                    $table->dropForeign(['bill_of_material_id']);
                } catch (\Throwable $e) {
                    // Foreign key mungkin tidak ada pada SQLite/legacy
                }
                $table->dropColumn('bill_of_material_id');
            });
        }
    }
};
