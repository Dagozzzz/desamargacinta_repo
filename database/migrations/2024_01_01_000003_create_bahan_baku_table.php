<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Dinonaktifkan agar tidak bentrok dengan 2026_01_01_000005_create_bahan_baku_table
        // dan menjaga tipe primary key BIGINT UNSIGNED untuk relasi foreign key.
    }

    public function down(): void
    {
        // Tetap menjaga tabel jika dibutuhkan modul lain
    }
};
