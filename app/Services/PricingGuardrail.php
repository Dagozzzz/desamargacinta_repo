<?php

namespace App\Services;

use App\Exceptions\PricingGuardrailException;
use App\Models\AuditLog;
use App\Models\Produk;
use App\Models\User;
use App\Support\Rupiah;

// Implementasi KF-006, KF-007, KF-008, AB-02, AB-03 & Ambiguity A-01, A-02
class PricingGuardrail
{
    /**
     * Hitung simulator margin keuntungan atas harga jual:
     * Harga Jual = HPP / (1 - (Target Margin % / 100)) (KF-006 / AB-02)
     * Mengembalikan nominal harga jual dan saran pembulatan kelipatan Rp100 (A-07)
     */
    public function simulateSellingPrice(string|int|float $hppPerUnit, float $targetMarginPercent): array
    {
        $hpp = Rupiah::parse($hppPerUnit);

        if (Rupiah::compare($hpp, '0') <= 0) {
            throw new PricingGuardrailException('HPP harus lebih besar dari 0 untuk simulasi margin.', 'ERR-HPP-01', 422);
        }

        if ($targetMarginPercent < 0 || $targetMarginPercent >= 100) {
            throw new PricingGuardrailException('Target untung harus di bawah 100%.', 'ERR-SIM-01', 422);
        }

        // Pembagi: 1 - (margin / 100)
        $factor = (100 - $targetMarginPercent) / 100;
        $rawSellingPrice = (float) $hpp / $factor;

        $roundedPrice = Rupiah::roundUpToHundred($rawSellingPrice);
        $profitNominal = Rupiah::sub($roundedPrice, $hpp, 2);
        $actualMarginPercent = (float) $roundedPrice > 0 ? (((float) $roundedPrice - (float) $hpp) / (float) $roundedPrice) * 100 : 0;

        return [
            'hpp_per_unit' => $hpp,
            'target_margin_percent' => $targetMarginPercent,
            'harga_jual_murni' => number_format($rawSellingPrice, 2, '.', ''),
            'harga_jual_saran' => $roundedPrice, // Bulat ke atas kelipatan Rp100 (A-07)
            'laba_per_unit' => $profitNominal,
            'margin_aktual_percent' => round($actualMarginPercent, 2),
        ];
    }

    /**
     * Evaluasi Guardrail Harga Jual (KF-007 Underprice Blocker & KF-008 Overprice Warning)
     * @param Produk $produk
     * @param string|int|float $hargaJual
     * @param bool $konfirmasiRugi Flag simpan paksa dari dialog merah
     * @param User|null $user Pengguna yang melakukan aksi
     * @return array [status, status_code, message, is_underprice, is_overprice, selisih_rugi]
     */
    public function evaluateGuardrail(Produk $produk, string|int|float $hargaJual, bool $konfirmasiRugi = false, ?User $user = null): array
    {
        $harga = Rupiah::parse($hargaJual);
        $hpp = Rupiah::parse($produk->hpp_terakhir);

        // Jika belum ada HPP (ERR-GRD-03)
        if (Rupiah::compare($hpp, '0') <= 0) {
            throw new PricingGuardrailException(
                'Lengkapi resep dan jenis produk dulu supaya sistem bisa menjaga harga.',
                'ERR-GRD-03',
                422
            );
        }

        // A-01 / KF-007 / AB-03: Underprice Blocker saat harga jual <= HPP
        $cmp = Rupiah::compare($harga, $hpp, 2);
        $isUnderprice = ($cmp <= 0);

        if ($isUnderprice) {
            $selisih = Rupiah::sub($hpp, $harga, 2);

            if (!$konfirmasiRugi) {
                throw new PricingGuardrailException(
                    "PERINGATAN JUAL RUGI: Harga jual di bawah modal bersih Rp" . Rupiah::format($hpp, false) . " (Rugi Rp" . Rupiah::format($selisih, false) . " per unit).",
                    'ERR-GRD-01',
                    409,
                    [
                        'hpp' => $hpp,
                        'harga_jual' => $harga,
                        'selisih_rugi' => $selisih,
                        'membutuhkan_konfirmasi' => true,
                    ]
                );
            }

            // Jika konfirmasi_rugi disetujui (Simpan Paksa), catat ke Audit Log (AK-06, ERR-GRD-01)
            if ($user) {
                AuditLog::create([
                    'id_umkm' => $produk->id_umkm,
                    'id_user' => $user->id_user,
                    'aksi' => 'SIMPAN_PAKSA_RUGI',
                    'rincian' => [
                        'id_produk' => $produk->id_produk,
                        'nama_produk' => $produk->nama_produk,
                        'hpp' => $hpp,
                        'harga_jual_paksa' => $harga,
                        'selisih_rugi' => $selisih,
                        'waktu' => now()->toIso8601String(),
                    ],
                    'ip_address' => request()->ip() ?? '127.0.0.1',
                ]);
            }

            return [
                'status' => 'underprice_force_saved',
                'is_underprice' => true,
                'is_overprice' => false,
                'selisih_rugi' => $selisih,
                'message' => 'Harga di bawah modal disimpan dengan konfirmasi paksa.',
            ];
        }

        // KF-008 / AB-02 / A-02: Overprice Warning
        // Margin dihitung atas harga jual: (Harga - HPP) / Harga * 100
        $marginPercent = (((float) $harga - (float) $hpp) / (float) $harga) * 100;
        $maxMargin = $produk->kategori === 'pangan'
            ? (float) config('app.margin_max_pangan', 50)
            : (float) config('app.margin_max_kriya', 70);

        $isOverprice = ($marginPercent > $maxMargin);
        $warningMessage = null;

        if ($isOverprice) {
            $warningMessage = 'Harga ini cukup tinggi dibanding kebiasaan pasar (' . round($marginPercent, 1) . '%). Pembeli bisa berpikir ulang.';
        }

        return [
            'status' => 'valid',
            'is_underprice' => false,
            'is_overprice' => $isOverprice,
            'margin_percent' => round($marginPercent, 2),
            'warning_message' => $warningMessage,
        ];
    }
}
