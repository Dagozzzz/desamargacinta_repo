<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetailBom;
use App\Models\Bom;
use App\Models\BahanBaku;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class BomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Detail BOM (Komponen Kebutuhan Bahan Baku)
        $detail1 = DetailBom::create([
            'nama_bahan_baku'  => 'Kayu Mahoni Solid Grade A',
            'jumlah_kebutuhan' => 2.50,
            'satuan'           => 'M3',
            'harga_satuan'     => 450000.00,
        ]);

        $detail2 = DetailBom::create([
            'nama_bahan_baku'  => 'Rangka Baja & Busa High-Density',
            'jumlah_kebutuhan' => 1.00,
            'satuan'           => 'Set',
            'harga_satuan'     => 320000.00,
        ]);

        $detail3 = DetailBom::create([
            'nama_bahan_baku'  => 'Plat Besi Hollow 4x4 & Cat Powder Coating',
            'jumlah_kebutuhan' => 3.00,
            'satuan'           => 'Batang',
            'harga_satuan'     => 85000.00,
        ]);

        // 2. Data Master BOM
        $bom1 = Bom::create([
            'id_detail_bom' => $detail1->id_detail_bom,
            'nama_item'     => 'Meja Kayu Mahoni Eksekutif',
            'kuantitas'     => 1.00,
            'satuan'        => 'Unit',
        ]);

        $bom2 = Bom::create([
            'id_detail_bom' => $detail2->id_detail_bom,
            'nama_item'     => 'Kursi Kerja Ergonomis',
            'kuantitas'     => 1.00,
            'satuan'        => 'Unit',
        ]);

        $bom3 = Bom::create([
            'id_detail_bom' => $detail3->id_detail_bom,
            'nama_item'     => 'Rak Besi Serbaguna 4 Tingkat',
            'kuantitas'     => 1.00,
            'satuan'        => 'Unit',
        ]);

        // 3. Data Bahan Baku (terhubung ke Detail BOM)
        BahanBaku::create([
            'id_detail_bom'   => $detail1->id_detail_bom,
            'nama_bahan_baku' => 'Kayu Mahoni Solid Grade A',
            'satuan'          => 'M3',
            'harga_beli'      => 450000.00,
        ]);

        BahanBaku::create([
            'id_detail_bom'   => $detail2->id_detail_bom,
            'nama_bahan_baku' => 'Rangka Baja & Busa High-Density',
            'satuan'          => 'Set',
            'harga_beli'      => 320000.00,
        ]);

        // 4. Data Produk (terhubung ke BOM)
        Produk::create([
            'id_bom'        => $bom1->id_bom,
            'nama_produk'   => 'Meja Direktur Mahoni Seri GTI-01',
            'jumlah_produk' => 15,
        ]);

        Produk::create([
            'id_bom'        => $bom2->id_bom,
            'nama_produk'   => 'Kursi Ergonomis Manager GTI-02',
            'jumlah_produk' => 30,
        ]);
    }
}
