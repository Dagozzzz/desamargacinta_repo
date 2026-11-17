<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Implementasi Bab 11 PRD & AK-05: Entitas Pengguna (pemilik, kasir, admin_desa)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->foreignId('id_umkm')->nullable()->constrained('umkm', 'id_umkm')->onDelete('cascade');
            $table->string('email', 100)->unique();
            $table->string('username', 100)->unique();
            $table->string('password_hash', 255);
            $table->string('nama_lengkap', 100);
            $table->enum('role', ['pemilik', 'kasir', 'admin_desa']);
            $table->rememberToken();
            $table->timestamps();

            $table->index('role');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
