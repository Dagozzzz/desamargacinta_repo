<?php

namespace App\Services\Contracts;

use App\Models\Produk;

// Implementasi Bab 7.5 KF-016 & Scope Guardrail G-01: Kontrak Layanan AI Tunggal
interface AiPricingServiceInterface
{
    /**
     * Dapatkan saran rekomendasi harga 3 tingkat dari model AI atau fallback rumus deterministik
     * @param Produk $produk
     * @param string $targetPembeli 'lokal' atau 'wisatawan'
     * @param float|null $jamKerjaProduksi
     * @param float|null $biayaKemasan
     * @return array [batas_bawah, ideal, premium, alasan, sumber, dikoreksi_sistem]
     */
    public function getPricingRecommendation(Produk $produk, string $targetPembeli = 'wisatawan', ?float $jamKerjaProduksi = null, ?float $biayaKemasan = null): array;
}
