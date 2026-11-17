<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Repositories\Contracts\BillOfMaterialRepositoryInterface;
use App\Models\Produk;
use App\Models\BahanBaku;

class BillOfMaterialSeeder extends Seeder
{
    protected BillOfMaterialRepositoryInterface $bomRepo;

    public function __construct(BillOfMaterialRepositoryInterface $bomRepo)
    {
        $this->bomRepo = $bomRepo;
    }

    public function run(): void
    {
        $produk1 = Produk::first();
        $bahanBaku1 = BahanBaku::first();

        // Sample BOM 1
        $this->bomRepo->create([
            'kode_bom'   => 'BOM-0001',
            'nama_bom'   => 'Meja Kayu Mahoni Eksekutif',
            'id_produk'  => $produk1 ? $produk1->id_produk : null,
            'kuantitas'  => 1.00,
            'satuan'     => 'Unit',
            'status'     => 'aktif',
            'keterangan' => 'Formula standar pembuatan Meja Direktur Kayu Mahoni Solid.',
            'components' => [
                [
                    'id_bahan_baku'    => $bahanBaku1 ? $bahanBaku1->id_bahan_baku : null,
                    'nama_bahan_baku'  => 'Kayu Mahoni Solid Grade A',
                    'jumlah_kebutuhan' => 2.50,
                    'satuan'           => 'M3',
                    'harga_satuan'     => 450000.00,
                    'keterangan'       => 'Papan utama meja dan laci',
                ],
                [
                    'id_bahan_baku'    => null,
                    'nama_bahan_baku'  => 'Sekrup & Rel Laci Besi Heavy Duty',
                    'jumlah_kebutuhan' => 3.00,
                    'satuan'           => 'Set',
                    'harga_satuan'     => 45000.00,
                    'keterangan'       => 'Fitting laci',
                ],
                [
                    'id_bahan_baku'    => null,
                    'nama_bahan_baku'  => 'Finishing Melamic Gloss Clear',
                    'jumlah_kebutuhan' => 2.00,
                    'satuan'           => 'Liter',
                    'harga_satuan'     => 75000.00,
                    'keterangan'       => 'Penyemprotan lapisan luar',
                ],
            ],
        ]);

        // Sample BOM 2
        $this->bomRepo->create([
            'kode_bom'   => 'BOM-0002',
            'nama_bom'   => 'Kursi Kerja Ergonomis',
            'id_produk'  => null,
            'kuantitas'  => 1.00,
            'satuan'     => 'Unit',
            'status'     => 'aktif',
            'keterangan' => 'Formula kursi kerja sandaran jaring dengan hidrolik gas-lift.',
            'components' => [
                [
                    'id_bahan_baku'    => null,
                    'nama_bahan_baku'  => 'Rangka Kaki Bintang & Roda Nylon',
                    'jumlah_kebutuhan' => 1.00,
                    'satuan'           => 'Set',
                    'harga_satuan'     => 120000.00,
                    'keterangan'       => 'Kaki kursi',
                ],
                [
                    'id_bahan_baku'    => null,
                    'nama_bahan_baku'  => 'Silinder Hidrolik Gas Lift Class 3',
                    'jumlah_kebutuhan' => 1.00,
                    'satuan'           => 'Pcs',
                    'harga_satuan'     => 95000.00,
                    'keterangan'       => 'Mekanisme naik turun',
                ],
                [
                    'id_bahan_baku'    => null,
                    'nama_bahan_baku'  => 'Busa Molded Foam & Kain Mesh Breathable',
                    'jumlah_kebutuhan' => 1.00,
                    'satuan'           => 'Set',
                    'harga_satuan'     => 160000.00,
                    'keterangan'       => 'Dudukan dan sandaran',
                ],
            ],
        ]);
    }
}
