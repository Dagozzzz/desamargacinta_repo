<?php

namespace Database\Seeders;

use App\Models\Coa;
use Illuminate\Database\Seeder;

// Implementasi Bab 11 PRD & Bab 9 AB-05, KF-019, ERR-ACC-02: Seeder Bagan Akun Standar (COA)
class CoaSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Aset (1xxx)
            ['kode_akun' => '1101', 'nama_akun' => 'Kas Toko / Tunai', 'jenis_akun' => 'Aset'],
            ['kode_akun' => '1102', 'nama_akun' => 'Kas Bank / QRIS', 'jenis_akun' => 'Aset'],
            ['kode_akun' => '1104', 'nama_akun' => 'Persediaan Barang Jadi', 'jenis_akun' => 'Aset'],
            ['kode_akun' => '1105', 'nama_akun' => 'Persediaan Bahan Baku', 'jenis_akun' => 'Aset'],

            // Kewajiban (2xxx)
            ['kode_akun' => '2101', 'nama_akun' => 'Utang Usaha / Supplier', 'jenis_akun' => 'Kewajiban'],

            // Modal (3xxx)
            ['kode_akun' => '3101', 'nama_akun' => 'Modal Pemilik', 'jenis_akun' => 'Modal'],

            // Pendapatan (4xxx)
            ['kode_akun' => '4101', 'nama_akun' => 'Pendapatan Penjualan Produk', 'jenis_akun' => 'Pendapatan'],

            // Harga Pokok Penjualan (5xxx)
            ['kode_akun' => '5101', 'nama_akun' => 'Harga Pokok Penjualan (HPP)', 'jenis_akun' => 'Beban'],

            // Beban Operasional Fleksibel (6xxx) - Sesuai KF-014 Quick Icon Pad & Beban
            ['kode_akun' => '6101', 'nama_akun' => 'Beban Bahan Dapur', 'jenis_akun' => 'Beban'],
            ['kode_akun' => '6102', 'nama_akun' => 'Beban Gas Elpiji', 'jenis_akun' => 'Beban'],
            ['kode_akun' => '6103', 'nama_akun' => 'Beban Bensin & Transportasi', 'jenis_akun' => 'Beban'],
            ['kode_akun' => '6104', 'nama_akun' => 'Beban Kemasan & Plastik', 'jenis_akun' => 'Beban'],
            ['kode_akun' => '6199', 'nama_akun' => 'Beban Operasional Lain-lain', 'jenis_akun' => 'Beban'],
        ];

        foreach ($accounts as $account) {
            Coa::updateOrCreate(
                ['kode_akun' => $account['kode_akun']],
                $account
            );
        }
    }
}
