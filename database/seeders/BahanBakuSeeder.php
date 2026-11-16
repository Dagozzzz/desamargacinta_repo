<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

// Implementasi Bab 7.1 KF-001 & Bab 9 AB-01: Seeder Bahan Baku Realistis Desa Margacinta
class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $idUmkm = 1;

        $items = [
            // Bahan Jus Honje 250ml (KF-004 Fixture)
            [
                'kode_bahan' => 'BB-HONJE',
                'nama_bahan_baku' => 'Buah Honje Segar (Kecombrang)',
                'satuan' => 'gram',
                'harga_satuan' => 20.00, // Rp 20.000 / 1000g = Rp 20/gram
                'stok' => 5000.00,
            ],
            [
                'kode_bahan' => 'BB-GULA',
                'nama_bahan_baku' => 'Gula Pasir Tebu',
                'satuan' => 'gram',
                'harga_satuan' => 15.00, // Rp 15.000 / 1000g = Rp 15/gram
                'stok' => 10000.00,
            ],
            [
                'kode_bahan' => 'BB-AIR',
                'nama_bahan_baku' => 'Air Bersih Galon Steril',
                'satuan' => 'ml',
                'harga_satuan' => 0.40, // Rp 5.000 / 12500ml = Rp 0.40/ml
                'stok' => 50000.00,
            ],
            [
                'kode_bahan' => 'BB-BTL250',
                'nama_bahan_baku' => 'Botol Kaca 250ml + Stiker Label Jus Honje',
                'satuan' => 'buah',
                'harga_satuan' => 1000.00, // 50 buah = Rp 50.000
                'stok' => 250.00,
            ],

            // Bahan Kripik Singkong Balado (KF-007 Fixture)
            [
                'kode_bahan' => 'BB-SINGKONG',
                'nama_bahan_baku' => 'Singkong Mentega Segar',
                'satuan' => 'kg',
                'harga_satuan' => 5000.00, // 5 kg = Rp 25.000
                'stok' => 50.00,
            ],
            [
                'kode_bahan' => 'BB-MINYAK',
                'nama_bahan_baku' => 'Minyak Goreng Nabati',
                'satuan' => 'ml',
                'harga_satuan' => 15.00, // 1000 ml = Rp 15.000
                'stok' => 10000.00,
            ],
            [
                'kode_bahan' => 'BB-BALADO',
                'nama_bahan_baku' => 'Bumbu Bubuk Balado Manis Pedas',
                'satuan' => 'gram',
                'harga_satuan' => 50.00, // 200 gram = Rp 10.000
                'stok' => 2000.00,
            ],
            [
                'kode_bahan' => 'BB-PLASTIK-KRP',
                'nama_bahan_baku' => 'Plastik Kemasan Standing Pouch 200g + Stiker',
                'satuan' => 'buah',
                'harga_satuan' => 500.00,
                'stok' => 500.00,
            ],

            // Bahan VCO & Kerajinan Ecoprint
            [
                'kode_bahan' => 'BB-KELAPA',
                'nama_bahan_baku' => 'Kelapa Tua Pilihan (Bahan VCO)',
                'satuan' => 'butir',
                'harga_satuan' => 4000.00,
                'stok' => 100.00,
            ],
            [
                'kode_bahan' => 'BB-KAIN-MORI',
                'nama_bahan_baku' => 'Kain Mori Primissima Ecoprint (2x1 m)',
                'satuan' => 'lembar',
                'harga_satuan' => 45000.00,
                'stok' => 25.00,
            ],
            [
                // Uji Open Issue IT-01: Bahan kebun sendiri bernilai Rp0
                'kode_bahan' => 'BB-DAUN-ECO',
                'nama_bahan_baku' => 'Daun Jati & Kenikir Segar (Kebun Sendiri)',
                'satuan' => 'lembar',
                'harga_satuan' => 0.00, // Rp 0.00 (IT-01, ERR-HPP-03)
                'stok' => 200.00,
            ],
            [
                'kode_bahan' => 'BB-KETAN',
                'nama_bahan_baku' => 'Beras Ketan Putih Super (Rengginang)',
                'satuan' => 'kg',
                'harga_satuan' => 15000.00,
                'stok' => 40.00,
            ],
        ];

        foreach ($items as $item) {
            BahanBaku::updateOrCreate(
                ['id_umkm' => $idUmkm, 'kode_bahan' => $item['kode_bahan']],
                [
                    'id_umkm' => $idUmkm,
                    'kode_bahan' => $item['kode_bahan'],
                    'nama_bahan_baku' => $item['nama_bahan_baku'],
                    'satuan' => $item['satuan'],
                    'harga_satuan' => $item['harga_satuan'],
                    'stok' => $item['stok'],
                ]
            );
        }
    }
}
