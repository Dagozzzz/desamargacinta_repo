<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;

// Implementasi Ambiguity A-03 & KF-021: Seeder Profil UMKM Margacinta
class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        Umkm::firstOrCreate(
            ['id_umkm' => 1],
            [
                'nama_umkm' => 'UMKM Olahan Makanan & Ecoprint Margacinta',
                'nama_pemilik' => 'Bu Ani',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Desa Wisata Margacinta RT 02 / RW 01, Kec. Cijulang, Kab. Pangandaran',
                'qris_image_url' => '/images/qris-umkm-margacinta.png',
                'status_aktif' => true,
            ]
        );
    }
}
