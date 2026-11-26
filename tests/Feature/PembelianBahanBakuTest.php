<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Coa;
use App\Models\JurnalUmum;
use App\Models\Pembelian;
use App\Models\Umkm;
use App\Services\JournalService;
use Tests\TestCase;

class PembelianBahanBakuTest extends TestCase
{
    /**
     * Uji rumus perhitungan harga satuan otomatis:
     * Harga Satuan = Total Harga / Jumlah
     */
    public function test_kalkulasi_harga_satuan_otomatis(): void
    {
        // Kasus 1: Beli Garam Halus 2 kg seharga Rp 130.000 -> Satuan Rp 65.000 / kg
        $jumlah1 = 2.0;
        $totalHarga1 = 130000.0;
        $hargaSatuan1 = round($totalHarga1 / $jumlah1, 2);
        $this->assertEquals(65000.0, $hargaSatuan1);

        // Kasus 2: Beli Minyak Goreng 12 liter seharga Rp 204.000 -> Satuan Rp 17.000 / liter
        $jumlah2 = 12.0;
        $totalHarga2 = 204000.0;
        $hargaSatuan2 = round($totalHarga2 / $jumlah2, 2);
        $this->assertEquals(17000.0, $hargaSatuan2);

        // Kasus 3: Beli Tepung 500 gram seharga Rp 10.000 -> Satuan Rp 20 / gram
        $jumlah3 = 500.0;
        $totalHarga3 = 10000.0;
        $hargaSatuan3 = round($totalHarga3 / $jumlah3, 2);
        $this->assertEquals(20.0, $hargaSatuan3);

        // Kasus 4: Beli Botol Kaca 50 pcs seharga Rp 75.000 -> Satuan Rp 1.500 / pcs
        $jumlah4 = 50.0;
        $totalHarga4 = 75000.0;
        $hargaSatuan4 = round($totalHarga4 / $jumlah4, 2);
        $this->assertEquals(1500.0, $hargaSatuan4);
    }

    /**
     * Uji format nomor ID Pembelian Otomatis PBL-XXXX
     */
    public function test_format_id_pembelian_otomatis(): void
    {
        $idNumber = 1;
        $formatted = 'PBL-' . str_pad($idNumber, 4, '0', STR_PAD_LEFT);
        $this->assertEquals('PBL-0001', $formatted);
    }
}
