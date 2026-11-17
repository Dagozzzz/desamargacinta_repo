<?php

namespace App\Support;

/**
 * Helper Sentral Perhitungan Uang dan Pembulatan Rupiah
 * Sesuai Aturan Teknis PRD:
 * - Tidak boleh menggunakan float untuk nilai uang (wajib BCMath / decimal string).
 * - Ambiguity A-07: Simpan DECIMAL(12,2), sarankan pembulatan ke atas kelipatan Rp100 pada simulator.
 */
class Rupiah
{
    public const DEFAULT_SCALE = 2;

    /**
     * Format nilai nominal menjadi format Rupiah Indonesia (contoh: "Rp 2.600" atau "Rp 2.600,50")
     */
    public static function format(string|int|float|null $amount, bool $withPrefix = true, bool $showDecimalsIfZero = false): string
    {
        if ($amount === null || $amount === '') {
            return $withPrefix ? 'Rp 0' : '0';
        }

        $numeric = (float) $amount;
        $hasCents = fmod(abs($numeric), 1) !== 0.0;

        if ($hasCents || $showDecimalsIfZero) {
            $formatted = number_format($numeric, 2, ',', '.');
        } else {
            $formatted = number_format($numeric, 0, ',', '.');
        }

        return $withPrefix ? 'Rp ' . $formatted : $formatted;
    }

    /**
     * Konversi input string/nomor pengguna dari UI (contoh: "Rp 20.000", "30k", "30.000,00") menjadi string decimal murni
     */
    public static function parse(string|int|float|null $input): string
    {
        if ($input === null || $input === '') {
            return '0.00';
        }

        $clean = trim((string) $input);
        $clean = str_ireplace(['rp', ' ', 'idr'], '', $clean);

        // Ubah format angka Indonesia (1.000,50) ke standar desimal (1000.50)
        if (str_contains($clean, '.') && str_contains($clean, ',')) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (str_contains($clean, ',')) {
            $clean = str_replace(',', '.', $clean);
        }

        // Sanitasi karakter selain angka, titik, dan minus
        $clean = preg_replace('/[^0-9.-]/', '', $clean);

        return is_numeric($clean) ? number_format((float) $clean, self::DEFAULT_SCALE, '.', '') : '0.00';
    }

    /**
     * Implementasi Ambiguity A-07: Pembulatan ke atas kelipatan 100 untuk rekomendasi harga jual
     * Contoh: 2510 -> 2600, 2500 -> 2500, 2501 -> 2600
     */
    public static function roundUpToHundred(string|int|float $amount): string
    {
        $num = ceil(((float) $amount) / 100) * 100;
        return number_format($num, self::DEFAULT_SCALE, '.', '');
    }

    /**
     * Operasi Penjumlahan Presisi Tinggi (BCMath)
     */
    public static function add(string|int|float $left, string|int|float $right, int $scale = self::DEFAULT_SCALE): string
    {
        $l = self::normalizeForBc($left);
        $r = self::normalizeForBc($right);
        return bcadd($l, $r, $scale);
    }

    /**
     * Operasi Pengurangan Presisi Tinggi (BCMath)
     */
    public static function sub(string|int|float $left, string|int|float $right, int $scale = self::DEFAULT_SCALE): string
    {
        $l = self::normalizeForBc($left);
        $r = self::normalizeForBc($right);
        return bcsub($l, $r, $scale);
    }

    /**
     * Operasi Perkalian Presisi Tinggi (BCMath)
     */
    public static function mul(string|int|float $left, string|int|float $right, int $scale = self::DEFAULT_SCALE): string
    {
        $l = self::normalizeForBc($left);
        $r = self::normalizeForBc($right);
        return bcmul($l, $r, $scale);
    }

    /**
     * Operasi Pembagian Presisi Tinggi (BCMath) dengan proteksi pembagian nol
     */
    public static function div(string|int|float $dividend, string|int|float $divisor, int $scale = 4): string
    {
        $d1 = self::normalizeForBc($dividend);
        $d2 = self::normalizeForBc($divisor);

        if (bccomp($d2, '0', 6) === 0) {
            throw new \InvalidArgumentException('Pembagian dengan nol tidak diizinkan.');
        }

        return bcdiv($d1, $d2, $scale);
    }

    /**
     * Pembandingan nilai:
     * Mengembalikan 0 jika sama, 1 jika left > right, -1 jika left < right
     */
    public static function compare(string|int|float $left, string|int|float $right, int $scale = self::DEFAULT_SCALE): int
    {
        $l = self::normalizeForBc($left);
        $r = self::normalizeForBc($right);
        return bccomp($l, $r, $scale);
    }

    /**
     * Normalisasi tipe ke string angka bersih untuk fungsi bcmath
     */
    private static function normalizeForBc(string|int|float $val): string
    {
        if (is_string($val)) {
            $clean = preg_replace('/[^0-9.-]/', '', $val);
            return is_numeric($clean) ? $clean : '0';
        }
        return (string) $val;
    }
}
