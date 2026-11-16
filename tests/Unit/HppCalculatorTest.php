<?php

namespace Tests\Unit;

use App\Exceptions\HppCalculationException;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Services\HppCalculator;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// TC-HPP: Pengujian Logika Perhitungan HPP & Fixture Desa Margacinta (KF-004, KF-005, AB-01)
class HppCalculatorTest extends TestCase
{
    use RefreshDatabase;

    protected HppCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->calculator = new HppCalculator();
    }

    /**
     * TC-HPP-01: Verifikasi Fixture Jus Honje 250ml Tepat HPP Rp 2.600 (KF-004)
     * Batch 50 botol; Bahan: 90.000; BTKL: 30.000; BOP: 10.000; Total: 130.000; HPP: 2.600
     */
    public function test_calculate_batch_hpp_fixture_jus_honje(): void
    {
        $result = $this->calculator->calculateBatchHpp(
            50,        // batch_size
            '90000.00', // total_bbb
            '30000.00', // total_btkl (2 jam x 15.000)
            '10000.00'  // total_bop (gas elpiji)
        );

        $this->assertEquals('130000.00', $result['total_batch']);
        $this->assertEquals('2600.00', $result['hpp_per_unit']);
    }

    /**
     * TC-HPP-02: Verifikasi Fixture Kripik Singkong Balado Tepat HPP Rp 4.500 (KF-007)
     * Batch 20 bungkus; Bahan: 50.000; BTKL: 20.000; BOP: 20.000; Total: 90.000; HPP: 4.500
     */
    public function test_calculate_batch_hpp_fixture_kripik_singkong(): void
    {
        $result = $this->calculator->calculateBatchHpp(
            20,        // batch_size
            '50000.00', // total_bbb
            '20000.00', // total_btkl
            '20000.00'  // total_bop
        );

        $this->assertEquals('90000.00', $result['total_batch']);
        $this->assertEquals('4500.00', $result['hpp_per_unit']);
    }

    /**
     * TC-HPP-03: Validasi ERR-HPP-01 saat Kuantitas Batch Nol atau Minus
     */
    public function test_calculate_batch_hpp_rejects_zero_or_negative_batch(): void
    {
        $this->expectException(HppCalculationException::class);
        $this->expectExceptionCode(422);

        $this->calculator->calculateBatchHpp(0, '50000.00', '10000.00', '5000.00');
    }

    /**
     * TC-HPP-04: Validasi ERR-HPP-02 saat Detail Bahan Kosong
     */
    public function test_calculate_bbb_rejects_empty_items(): void
    {
        $this->expectException(HppCalculationException::class);
        $this->expectExceptionCode(422);

        $this->calculator->calculateBbb([]);
    }

    /**
     * TC-HPP-05: Peringatan ERR-HPP-03 saat Bahan Rp0 (IT-01 Daun Ecoprint Kebun Sendiri)
     */
    public function test_calculate_bbb_warns_on_zero_price_material(): void
    {
        $daun = BahanBaku::where('kode_bahan', 'BB-DAUN-ECO')->first();
        $this->assertNotNull($daun);

        $result = $this->calculator->calculateBbb([
            ['id_bahan_baku' => $daun->id_bahan_baku, 'jumlah_kebutuhan' => 10]
        ]);

        $this->assertNotEmpty($result['warnings']);
        $this->assertStringContainsString('bernilai Rp0', $result['warnings'][0]);
    }
}
