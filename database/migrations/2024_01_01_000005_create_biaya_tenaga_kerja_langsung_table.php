<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Dinonaktifkan agar tidak bentrok dengan 2026_01_01_000011_create_biaya_tenaga_kerja_langsung_table.
    }

    public function down(): void
    {
        //
    }
};
