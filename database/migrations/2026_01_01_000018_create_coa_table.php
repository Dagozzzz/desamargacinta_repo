<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & KF-019, AB-05: Chart of Accounts (COA / Bagan Akun)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coa', function (Blueprint $table) {
            $table->string('kode_akun', 10)->primary(); // Contoh: '1101', '4101', '5101', '1104'
            $table->string('nama_akun', 100);
            $table->enum('jenis_akun', ['Aset', 'Kewajiban', 'Modal', 'Pendapatan', 'Beban']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coa');
    }
};
