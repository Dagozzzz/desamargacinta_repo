<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Implementasi Bab 11 & Bab 12 PRD: Seeder Utama SI-UMKM Margacinta
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UmkmSeeder::class,
            UserSeeder::class,
            CoaSeeder::class,
            BahanBakuSeeder::class,
            ProdukDanBomSeeder::class,
        ]);
    }
}
