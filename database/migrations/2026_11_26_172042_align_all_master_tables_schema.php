<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. SINKRONISASI TABEL PRODUK
        if (Schema::hasTable('produk')) {
            Schema::table('produk', function (Blueprint $table) {
                // Buat id_umkm nullable agar create form legacy/BOM tidak error foreign key
                $table->unsignedBigInteger('id_umkm')->nullable()->default(1)->change();
                // Buat kategori nullable default 'pangan'
                $table->string('kategori', 50)->nullable()->default('pangan')->change();

                if (!Schema::hasColumn('produk', 'id_bom')) {
                    $table->unsignedBigInteger('id_bom')->nullable()->after('id_produk');
                }
                if (!Schema::hasColumn('produk', 'jumlah_produk')) {
                    $table->integer('jumlah_produk')->nullable()->default(0)->after('nama_produk');
                }
            });

            // Samakan jumlah_produk dari stok jika masih kosong
            DB::statement("UPDATE produk SET jumlah_produk = stok WHERE jumlah_produk = 0 AND stok > 0");
        }

        // 2. SINKRONISASI TABEL BAHAN BAKU
        if (Schema::hasTable('bahan_baku')) {
            Schema::table('bahan_baku', function (Blueprint $table) {
                $table->unsignedBigInteger('id_umkm')->nullable()->default(1)->change();
                $table->string('kode_bahan', 50)->nullable()->change();

                if (!Schema::hasColumn('bahan_baku', 'id_detail_bom')) {
                    $table->unsignedBigInteger('id_detail_bom')->nullable()->after('id_bahan_baku');
                }
                if (!Schema::hasColumn('bahan_baku', 'harga_beli')) {
                    $table->decimal('harga_beli', 15, 2)->nullable()->default(0.00)->after('satuan');
                }
            });

            // Samakan harga_beli dari harga_satuan
            DB::statement("UPDATE bahan_baku SET harga_beli = harga_satuan WHERE (harga_beli IS NULL OR harga_beli = 0) AND harga_satuan > 0");
        }

        // 3. SINKRONISASI TABEL BIAYA OVERHEAD PABRIK
        if (Schema::hasTable('biaya_overhead_pabrik')) {
            Schema::table('biaya_overhead_pabrik', function (Blueprint $table) {
                $table->unsignedBigInteger('id_biaya_produksi')->nullable()->change();
            });
        }

        // 4. SINKRONISASI TABEL BIAYA TENAGA KERJA LANGSUNG
        if (Schema::hasTable('biaya_tenaga_kerja_langsung')) {
            Schema::table('biaya_tenaga_kerja_langsung', function (Blueprint $table) {
                $table->unsignedBigInteger('id_biaya_produksi')->nullable()->change();
                $table->string('peran_pekerja', 100)->nullable()->change();
                $table->decimal('jam_kerja', 8, 2)->nullable()->default(1.00)->change();
                $table->decimal('total_btkl', 12, 2)->nullable()->default(0.00)->change();
            });
        }
    }

    public function down(): void
    {
        //
    }
};
