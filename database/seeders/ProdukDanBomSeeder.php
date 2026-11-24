<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\BiayaOverheadPabrik;
use App\Models\BiayaProduksi;
use App\Models\BiayaTenagaKerjaLangsung;
use App\Models\Bom;
use App\Models\DetailBom;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

// Implementasi Bab 7.1 KF-004, KF-005, KF-007, Bab 9 AB-01: Seeder Produk, BOM & Biaya Produksi Fixture
class ProdukDanBomSeeder extends Seeder
{
    public function run(): void
    {
        $idUmkm = 1;
        $today = Carbon::now()->toDateString();

        // Ambil ID Bahan Baku untuk relasi
        $bahan = BahanBaku::where('id_umkm', $idUmkm)->pluck('id_bahan_baku', 'kode_bahan');

        // =========================================================================
        // FIXTURE 1: Jus Honje 250ml (KF-004 Fixture)
        // Batch 50 botol; Bahan: 90.000; BTKL: 30.000; BOP: 10.000; Total: 130.000; HPP: 2.600
        // =========================================================================
        $jusHonje = Produk::updateOrCreate(
            ['id_umkm' => $idUmkm, 'nama_produk' => 'Jus Honje 250ml'],
            [
                'id_umkm' => $idUmkm,
                'nama_produk' => 'Jus Honje 250ml',
                'kategori' => 'pangan',
                'harga_jual' => 5000.00, // Margin: (5000 - 2600)/5000 = 48% (aman batas 25%-50%)
                'stok' => 50.00,
                'satuan' => 'botol',
                'gambar_url' => '/images/products/jus-honje.jpg',
                'status_aktif' => true,
            ]
        );

        $bomHonje = Bom::updateOrCreate(
            ['id_produk' => $jusHonje->id_produk],
            [
                'id_umkm' => $idUmkm,
                'id_produk' => $jusHonje->id_produk,
                'nama_bom' => 'Resep Jus Honje Merah Segar (Batch 50 Botol)',
                'kuantitas_hasil' => 50.00,
                'satuan' => 'botol',
            ]
        );

        // Detail Bahan Baku Jus Honje
        $bomHonje->detailBom()->delete();
        $detailHonje = [
            ['id_bahan_baku' => $bahan['BB-HONJE'], 'jumlah_kebutuhan' => 1000.00, 'subtotal_biaya' => 20000.00], // Honje Rp20.000
            ['id_bahan_baku' => $bahan['BB-GULA'], 'jumlah_kebutuhan' => 1000.00, 'subtotal_biaya' => 15000.00],  // Gula Rp15.000
            ['id_bahan_baku' => $bahan['BB-AIR'], 'jumlah_kebutuhan' => 12500.00, 'subtotal_biaya' => 5000.00],   // Air Rp5.000
            ['id_bahan_baku' => $bahan['BB-BTL250'], 'jumlah_kebutuhan' => 50.00, 'subtotal_biaya' => 50000.00],  // Botol&Stiker Rp50.000
        ];
        foreach ($detailHonje as $d) {
            DetailBom::create(array_merge($d, ['id_bom' => $bomHonje->id_bom]));
        }

        // Biaya Produksi Jus Honje
        $bpHonje = BiayaProduksi::create([
            'id_umkm' => $idUmkm,
            'id_produk' => $jusHonje->id_produk,
            'tanggal' => $today,
            'jumlah_produksi' => 50.00,
            'total_biaya_bbb' => 90000.00,
            'total_biaya_btkl' => 30000.00,
            'total_biaya_bop' => 10000.00,
            'hpp_per_unit' => 2600.00, // 130.000 / 50 = 2.600 (KF-004)
        ]);

        BiayaTenagaKerjaLangsung::create([
            'id_biaya_produksi' => $bpHonje->id_biaya_produksi,
            'peran_pekerja' => 'Pemasak dan Pemeras Jus Honje',
            'jam_kerja' => 2.00,
            'tarif_per_jam' => 15000.00,
            'total_btkl' => 30000.00,
        ]);

        BiayaOverheadPabrik::create([
            'id_biaya_produksi' => $bpHonje->id_biaya_produksi,
            'komponen_biaya' => 'Gas Elpiji 3kg (Porsi Rebus Honje)',
            'jenis_biaya' => 'variabel',
            'nominal' => 10000.00,
        ]);

        // =========================================================================
        // FIXTURE 2: Kripik Singkong Balado (KF-007 Fixture)
        // Batch 20 bungkus; Bahan: 50.000; BTKL: 20.000; BOP: 20.000; Total: 90.000; HPP: 4.500
        // =========================================================================
        $kripik = Produk::updateOrCreate(
            ['id_umkm' => $idUmkm, 'nama_produk' => 'Kripik Singkong Balado'],
            [
                'id_umkm' => $idUmkm,
                'nama_produk' => 'Kripik Singkong Balado',
                'kategori' => 'pangan',
                'harga_jual' => 7500.00, // Margin: (7500 - 4500)/7500 = 40%
                'stok' => 35.00,
                'satuan' => 'bungkus',
                'gambar_url' => '/images/products/kripik-singkong.jpg',
                'status_aktif' => true,
            ]
        );

        $bomKripik = Bom::updateOrCreate(
            ['id_produk' => $kripik->id_produk],
            [
                'id_umkm' => $idUmkm,
                'id_produk' => $kripik->id_produk,
                'nama_bom' => 'Resep Kripik Singkong Balado Renyah (Batch 20 Bungkus)',
                'kuantitas_hasil' => 20.00,
                'satuan' => 'bungkus',
            ]
        );

        $bomKripik->detailBom()->delete();
        $detailKripik = [
            ['id_bahan_baku' => $bahan['BB-SINGKONG'], 'jumlah_kebutuhan' => 5.00, 'subtotal_biaya' => 25000.00], // Singkong 5kg x 5rb = 25.000
            ['id_bahan_baku' => $bahan['BB-MINYAK'], 'jumlah_kebutuhan' => 1000.00, 'subtotal_biaya' => 15000.00], // Minyak 1L = 15.000
            ['id_bahan_baku' => $bahan['BB-BALADO'], 'jumlah_kebutuhan' => 200.00, 'subtotal_biaya' => 10000.00],  // Bumbu 200g = 10.000
        ];
        foreach ($detailKripik as $d) {
            DetailBom::create(array_merge($d, ['id_bom' => $bomKripik->id_bom]));
        }

        $bpKripik = BiayaProduksi::create([
            'id_umkm' => $idUmkm,
            'id_produk' => $kripik->id_produk,
            'tanggal' => $today,
            'jumlah_produksi' => 20.00,
            'total_biaya_bbb' => 50000.00,
            'total_biaya_btkl' => 20000.00,
            'total_biaya_bop' => 20000.00,
            'hpp_per_unit' => 4500.00, // 90.000 / 20 = 4.500 (KF-007)
        ]);

        BiayaTenagaKerjaLangsung::create([
            'id_biaya_produksi' => $bpKripik->id_biaya_produksi,
            'peran_pekerja' => 'Pengirisan & Penggorengan Singkong',
            'jam_kerja' => 1.00,
            'tarif_per_jam' => 20000.00,
            'total_btkl' => 20000.00,
        ]);

        BiayaOverheadPabrik::create([
            'id_biaya_produksi' => $bpKripik->id_biaya_produksi,
            'komponen_biaya' => 'Gas Elpiji Penggorengan & Plastik Kemasan',
            'jenis_biaya' => 'variabel',
            'nominal' => 20000.00,
        ]);

        // =========================================================================
        // PRODUK TAMBAHAN: Minyak VCO 100ml, Ecoprint Selendang, Rengginang Ketan
        // =========================================================================
        $vco = Produk::updateOrCreate(
            ['id_umkm' => $idUmkm, 'nama_produk' => 'Minyak Kelapa VCO 100ml'],
            [
                'id_umkm' => $idUmkm,
                'nama_produk' => 'Minyak Kelapa VCO 100ml',
                'kategori' => 'kriya', // Kriya/produk botol kaca (AB-02)
                'harga_jual' => 25000.00, // Margin: (25000 - 15000)/25000 = 40% (rentang kriya 35%-70%)
                'stok' => 20.00,
                'satuan' => 'botol',
                'gambar_url' => '/images/products/minyak-vco.jpg',
                'status_aktif' => true,
            ]
        );

        $bpVco = BiayaProduksi::create([
            'id_umkm' => $idUmkm,
            'id_produk' => $vco->id_produk,
            'tanggal' => $today,
            'jumlah_produksi' => 10.00,
            'total_biaya_bbb' => 80000.00,
            'total_biaya_btkl' => 50000.00,
            'total_biaya_bop' => 20000.00,
            'hpp_per_unit' => 15000.00, // 150.000 / 10 = 15.000
        ]);

        $ecoprint = Produk::updateOrCreate(
            ['id_umkm' => $idUmkm, 'nama_produk' => 'Selendang Ecoprint Daun Jati Margacinta'],
            [
                'id_umkm' => $idUmkm,
                'nama_produk' => 'Selendang Ecoprint Daun Jati Margacinta',
                'kategori' => 'kriya',
                'harga_jual' => 130000.00, // Margin: (130000 - 65000)/130000 = 50%
                'stok' => 8.00,
                'satuan' => 'lembar',
                'gambar_url' => '/images/products/ecoprint-selendang.jpg',
                'status_aktif' => true,
            ]
        );

        $bpEco = BiayaProduksi::create([
            'id_umkm' => $idUmkm,
            'id_produk' => $ecoprint->id_produk,
            'tanggal' => $today,
            'jumlah_produksi' => 2.00,
            'total_biaya_bbb' => 90000.00,
            'total_biaya_btkl' => 30000.00,
            'total_biaya_bop' => 10000.00,
            'hpp_per_unit' => 65000.00, // 130.000 / 2 = 65.000
        ]);

        $rengginang = Produk::updateOrCreate(
            ['id_umkm' => $idUmkm, 'nama_produk' => 'Rengginang Ketan Gurih (Isi 10)'],
            [
                'id_umkm' => $idUmkm,
                'nama_produk' => 'Rengginang Ketan Gurih (Isi 10)',
                'kategori' => 'pangan',
                'harga_jual' => 5000.00, // Margin: (5000 - 3000)/5000 = 40%
                'stok' => 40.00,
                'satuan' => 'bungkus',
                'gambar_url' => '/images/products/rengginang.jpg',
                'status_aktif' => true,
            ]
        );

        $bpRengginang = BiayaProduksi::create([
            'id_umkm' => $idUmkm,
            'id_produk' => $rengginang->id_produk,
            'tanggal' => $today,
            'jumlah_produksi' => 30.00,
            'total_biaya_bbb' => 45000.00,
            'total_biaya_btkl' => 30000.00,
            'total_biaya_bop' => 15000.00,
            'hpp_per_unit' => 3000.00, // 90.000 / 30 = 3.000
        ]);
    }
}
