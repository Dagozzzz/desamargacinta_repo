<?php

namespace Tests\Unit;

use App\Exceptions\PricingGuardrailException;
use App\Models\Produk;
use App\Models\User;
use App\Services\PricingGuardrail;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// TC-GRD & TC-SIM: Pengujian Smart Pricing Guardrail & Simulator Margin (KF-006, KF-007, KF-008, AB-02, AB-03)
class PricingGuardrailTest extends TestCase
{
    use RefreshDatabase;

    protected PricingGuardrail $guardrail;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->guardrail = new PricingGuardrail();
    }

    /**
     * TC-SIM-01: Formula Margin Jual & Pembulatan Kelipatan Rp100 (KF-006, AB-02, A-07)
     * HPP = 2.600, Margin = 40% -> Harga Murni = 2600 / (1 - 0.40) = 4333.33 -> Pembulatan Rp 4.400
     */
    public function test_margin_simulator_formula_and_rounding(): void
    {
        $result = $this->guardrail->simulateSellingPrice('2600.00', 40);

        $this->assertEquals('4333.33', $result['harga_jual_murni']);
        $this->assertEquals('4400.00', $result['harga_jual_saran']);
        $this->assertEquals('1800.00', $result['laba_per_unit']);
    }

    /**
     * TC-SIM-02: Batasi Margin 100% Memicu ERR-SIM-01
     */
    public function test_margin_simulator_rejects_100_percent(): void
    {
        $this->expectException(PricingGuardrailException::class);
        $this->expectExceptionCode(422);

        $this->guardrail->simulateSellingPrice('2600.00', 100);
    }

    /**
     * TC-GRD-01: Fixture Kripik Singkong (HPP 4.500) diinput 4.000 Memblokir UNDERPRICE (KF-007, ERR-GRD-01)
     */
    public function test_guardrail_blocks_underprice_selling(): void
    {
        $kripik = Produk::where('nama_produk', 'Kripik Singkong Balado')->first();
        $this->assertNotNull($kripik);

        $this->expectException(PricingGuardrailException::class);
        $this->expectExceptionCode(409);

        // Input harga Rp 4.000 di bawah modal Rp 4.500 tanpa konfirmasi paksa
        $this->guardrail->evaluateGuardrail($kripik, '4000.00', false);
    }

    /**
     * TC-GRD-02: Simpan Paksa Rugi dengan Konfirmasi Ganda Dicatat di Audit Log (KF-007, AK-06)
     */
    public function test_guardrail_allows_underprice_force_save_with_audit_trail(): void
    {
        $kripik = Produk::where('nama_produk', 'Kripik Singkong Balado')->first();
        $pemilik = User::where('email', 'bu_ani@gmail.com')->first();

        $result = $this->guardrail->evaluateGuardrail($kripik, '4000.00', true, $pemilik);

        $this->assertEquals('underprice_force_saved', $result['status']);
        $this->assertTrue($result['is_underprice']);
        $this->assertEquals('500.00', $result['selisih_rugi']);

        // Verifikasi audit log tercatat
        $this->assertDatabaseHas('audit_log', [
            'id_user' => $pemilik->id_user,
            'aksi' => 'SIMPAN_PAKSA_RUGI',
        ]);
    }

    /**
     * TC-GRD-03: Indikator Kuning Overprice Warning Saat Margin Melebihi Batas Kategori (KF-008, AB-02)
     */
    public function test_guardrail_warns_overprice(): void
    {
        $jus = Produk::where('nama_produk', 'Jus Honje 250ml')->first(); // Pangan max 50%
        // HPP 2.600, Harga jual 8.000 -> Margin = (8000 - 2600)/8000 = 67.5% > 50%
        $result = $this->guardrail->evaluateGuardrail($jus, '8000.00', false);

        $this->assertTrue($result['is_overprice']);
        $this->assertNotNull($result['warning_message']);
    }
}
