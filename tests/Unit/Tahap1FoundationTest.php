<?php

namespace Tests\Unit;

use App\Models\BahanBaku;
use App\Models\BiayaProduksi;
use App\Models\Coa;
use App\Models\DetailPenjualan;
use App\Models\JurnalUmum;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

// Pengujian Unit Fondasi Tahap 1: Struktur Data, Model, Guardrail Immutability & Fixture
class Tahap1FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * TC-USER-01: Verifikasi 3 User & Role Sesuai Persona PRD dengan Format Email
     */
    public function test_user_roles_and_auth_password_mapping(): void
    {
        $buAni = User::where('email', 'bu_ani@gmail.com')->first();
        $this->assertNotNull($buAni);
        $this->assertTrue($buAni->isPemilik());
        $this->assertFalse($buAni->isKasir());
        $this->assertEquals('bu_ani@gmail.com', $buAni->email);
        $this->assertNotEmpty($buAni->getAuthPassword());

        $buSinta = User::where('email', 'bu_sinta@gmail.com')->first();
        $this->assertNotNull($buSinta);
        $this->assertTrue($buSinta->isKasir());
        $this->assertFalse($buSinta->isPemilik());
        $this->assertEquals('bu_sinta@gmail.com', $buSinta->email);

        $bumdes = User::where('email', 'admin_bumdes@gmail.com')->first();
        $this->assertNotNull($bumdes);
        $this->assertTrue($bumdes->isAdminDesa());
        $this->assertEquals('admin_bumdes@gmail.com', $bumdes->email);
        $this->assertNull($bumdes->id_umkm); // Lintas UMKM
    }

    /**
     * TC-MD-01: Verifikasi Master Data Bahan Baku & Penanganan Nilai Desimal
     */
    public function test_bahan_baku_master_data_and_open_issue_it01(): void
    {
        $honje = BahanBaku::where('kode_bahan', 'BB-HONJE')->first();
        $this->assertNotNull($honje);
        $this->assertEquals('20.00', (string) $honje->harga_satuan);

        // IT-01: Bahan kebun sendiri bernilai Rp0
        $daunEco = BahanBaku::where('kode_bahan', 'BB-DAUN-ECO')->first();
        $this->assertNotNull($daunEco);
        $this->assertEquals('0.00', (string) $daunEco->harga_satuan);
    }

    /**
     * TC-HPP-01: Verifikasi Fixture HPP Jus Honje (Rp 2.600) dan Kripik Singkong (Rp 4.500)
     */
    public function test_fixture_hpp_jus_honje_and_kripik_singkong(): void
    {
        // Fixture Jus Honje 250ml: Total Batch 130.000 / 50 = 2.600
        $jus = Produk::where('nama_produk', 'Jus Honje 250ml')->first();
        $this->assertNotNull($jus);
        $bpHonje = BiayaProduksi::where('id_produk', $jus->id_produk)->first();
        $this->assertNotNull($bpHonje);
        $this->assertEquals('2600.00', (string) $bpHonje->hpp_per_unit);
        $this->assertEquals('2600.00', $jus->hpp_terakhir);

        // Fixture Kripik Singkong Balado: Total Batch 90.000 / 20 = 4.500
        $kripik = Produk::where('nama_produk', 'Kripik Singkong Balado')->first();
        $this->assertNotNull($kripik);
        $bpKripik = BiayaProduksi::where('id_produk', $kripik->id_produk)->first();
        $this->assertNotNull($bpKripik);
        $this->assertEquals('4500.00', (string) $bpKripik->hpp_per_unit);
        $this->assertEquals('4500.00', $kripik->hpp_terakhir);
    }

    /**
     * TC-GRD-01: Guardrail Model Menolak Delete pada Penjualan, Detail, dan Jurnal (G-02, ERR-ACC-03, ERR-POS-07)
     */
    public function test_guardrail_deleting_immutable_records(): void
    {
        $user = User::where('email', 'bu_sinta@gmail.com')->first();
        $produk = Produk::first();

        // 1. Buat transaksi penjualan
        $penjualan = Penjualan::create([
            'id_umkm' => 1,
            'nomor_transaksi' => 'TRX-20261116-0001',
            'client_uuid' => 'e7b1a234-5678-4321-9876-abcdef012345',
            'tanggal' => now()->toDateString(),
            'total_transaksi' => 10000.00,
            'uang_diterima' => 10000.00,
            'kembalian' => 0.00,
            'metode_bayar' => 'TUNAI',
            'status' => 'lunas',
            'id_user' => $user->id_user,
        ]);

        $detail = DetailPenjualan::create([
            'id_penjualan' => $penjualan->id_penjualan,
            'id_produk' => $produk->id_produk,
            'jumlah_produk' => 2.00,
            'harga_satuan' => 5000.00,
            'hpp_satuan' => 2600.00,
            'subtotal' => 10000.00,
        ]);

        // 2. Buat entri jurnal umum
        $jurnal = JurnalUmum::create([
            'id_umkm' => 1,
            'tanggal' => now()->toDateString(),
            'nomor_bukti' => $penjualan->nomor_transaksi,
            'kode_akun' => '1101',
            'keterangan' => 'Penjualan tunai',
            'debit' => 10000.00,
            'kredit' => 0.00,
        ]);

        // Uji Delete Penjualan -> Wajib Melempar Exception (G-02)
        $this->expectException(LogicException::class);
        $penjualan->delete();
    }

    /**
     * TC-GRD-02: Guardrail Model Menolak Delete pada Jurnal Umum (G-02, ERR-ACC-03)
     */
    public function test_guardrail_deleting_jurnal_umum(): void
    {
        $jurnal = JurnalUmum::create([
            'id_umkm' => 1,
            'tanggal' => now()->toDateString(),
            'nomor_bukti' => 'TRX-TEST-0001',
            'kode_akun' => '1101',
            'keterangan' => 'Kas Toko',
            'debit' => 5000.00,
            'kredit' => 0.00,
        ]);

        $this->expectException(LogicException::class);
        $jurnal->delete();
    }

    /**
     * TC-ACC-01: Verifikasi Kelengkapan Akun COA Wajib
     */
    public function test_coa_chart_of_accounts_complete(): void
    {
        $requiredAccounts = ['1101', '1102', '1104', '1105', '4101', '5101', '6101', '6102', '6103', '6104', '6199'];
        foreach ($requiredAccounts as $kode) {
            $this->assertTrue(Coa::where('kode_akun', $kode)->exists(), "Akun COA {$kode} wajib terdaftar.");
        }
    }
}
