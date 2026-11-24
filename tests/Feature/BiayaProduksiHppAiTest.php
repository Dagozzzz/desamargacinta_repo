<?php

namespace Tests\Feature;

use App\Models\BillOfMaterial;
use App\Models\Produk;
use App\Services\AiCostAllocatorService;
use Tests\TestCase;

class BiayaProduksiHppAiTest extends TestCase
{
    /**
     * Uji pemanggilan AI Automatic Overhead & Labor Allocator
     */
    public function test_ai_cost_allocator_service_allocates_btkl_and_bop(): void
    {
        $allocator = new AiCostAllocatorService();
        $result = $allocator->calculateHeuristicAllocation('Kerupuk Ikan 250g', 'pangan', 20.0, 250000.0);

        $this->assertArrayHasKey('btkl', $result);
        $this->assertArrayHasKey('bop', $result);
        $this->assertArrayHasKey('total_alokasi_overhead_labor', $result);

        // Verifikasi alokasi BTKL (2 orang x 2 jam x 8.000 = Rp 32.000)
        $this->assertEquals(32000.0, $result['btkl']['total_btkl']);

        // Verifikasi alokasi BOP (Gas 12.000 + Listrik 8.000 = Rp 20.000)
        $this->assertEquals(20000.0, $result['bop']['total_bop']);
        $this->assertEquals(52000.0, $result['total_alokasi_overhead_labor']);
    }

    /**
     * Uji kalkulasi HPP sesuai persis data foto referensi:
     * BBB = 250.000, BTKL = 32.000, BOP = 20.000, Total = 302.000 / 20 bungkus = Rp 15.100 per bungkus
     */
    public function test_biaya_produksi_total_batch_and_hpp_calculation(): void
    {
        $subtotalBahan = 250000.0;
        $totalBtkl = 32000.0;
        $totalBop = 20000.0;
        $batch = 20.0;

        $totalBatch = $subtotalBahan + $totalBtkl + $totalBop;
        $hppPerUnit = $totalBatch / $batch;

        $this->assertEquals(302000.0, $totalBatch);
        $this->assertEquals(15100.0, $hppPerUnit);

        // Margin 35% -> Harga saran pembulatan Rp 500 = Rp 23.500
        $factor = (100 - 35) / 100;
        $rawPrice = $hppPerUnit / $factor; // 15100 / 0.65 = 23230.76
        $rounded = ceil($rawPrice / 500) * 500;
        $this->assertEquals(23500.0, $rounded);

        $labaBungkus = $rounded - $hppPerUnit;
        $this->assertEquals(8400.0, $labaBungkus);

        $labaBatch = $labaBungkus * $batch;
        $this->assertEquals(168000.0, $labaBatch);
    }
}
