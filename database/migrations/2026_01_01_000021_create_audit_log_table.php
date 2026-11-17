<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 8 AK-06 & Ambiguity A-08, ERR-GRD-01: Audit Log Keamanan & Guardrail Overrides
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id('id_audit');
            $table->foreignId('id_umkm')->nullable()->constrained('umkm', 'id_umkm')->nullOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->string('aksi', 100); // SIMPAN_PAKSA_RUGI, VOID_TRANSAKSI, TERAPKAN_HARGA_AI, dll.
            $table->text('rincian'); // JSON / serialized string rincian perubahan
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['id_umkm', 'aksi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
    }
};
