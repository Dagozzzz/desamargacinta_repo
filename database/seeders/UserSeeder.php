<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Implementasi Bab 4.1 & Bab 11 PRD, AK-05: Seeder Pengguna 3 Peran berbasis Email (Bu Ani, Bu Sinta, BUMDes)
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Peran Pemilik: Bu Ani (Full CRUD seluruh modul)
        User::updateOrCreate(
            ['email' => 'bu_ani@gmail.com'],
            [
                'id_umkm' => 1,
                'email' => 'bu_ani@gmail.com',
                'username' => 'bu_ani@gmail.com',
                'password_hash' => Hash::make('password123'),
                'nama_lengkap' => 'Bu Ani (Pemilik Usaha)',
                'role' => 'pemilik',
            ]
        );

        // 2. Peran Kasir: Bu Sinta (Akses terbatas POS, Beban Harian; DILARANG laba bersih & BOM)
        User::updateOrCreate(
            ['email' => 'bu_sinta@gmail.com'],
            [
                'id_umkm' => 1,
                'email' => 'bu_sinta@gmail.com',
                'username' => 'bu_sinta@gmail.com',
                'password_hash' => Hash::make('password123'),
                'nama_lengkap' => 'Bu Sinta (Kasir / Staf)',
                'role' => 'kasir',
            ]
        );

        // 3. Peran Admin Desa / Pengurus BUMDes Margacinta (Read-Only ringkasan agregat, tanpa resep BOM)
        User::updateOrCreate(
            ['email' => 'admin_bumdes@gmail.com'],
            [
                'id_umkm' => null, // Lintas UMKM di Desa Margacinta (A-03, KF-021)
                'email' => 'admin_bumdes@gmail.com',
                'username' => 'admin_bumdes@gmail.com',
                'password_hash' => Hash::make('password123'),
                'nama_lengkap' => 'Pengurus BUMDes Margacinta',
                'role' => 'admin_desa',
            ]
        );
    }
}
