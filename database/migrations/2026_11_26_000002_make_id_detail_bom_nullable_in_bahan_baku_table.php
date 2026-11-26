<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom id_detail_bom menjadi nullable
        DB::statement('ALTER TABLE bahan_baku MODIFY id_detail_bom INT(11) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE bahan_baku MODIFY id_detail_bom INT(11) NOT NULL');
    }
};
