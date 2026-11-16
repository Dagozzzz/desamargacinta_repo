<?php

namespace App\Services;

// Implementasi KF-015, AK-03, ERR-VOI-04, ERR-VOI-05: Pengurai Transkrip Suara Menjadi Nominal & Kategori
class VoiceTranscriptParser
{
    // Kamus sinonim kategori deterministik (ERR-VOI-05)
    protected array $categoryKeywords = [
        'Gas Elpiji' => [
            'gas', 'elpiji', 'lpg', 'melon', 'tabung', 'gas 3kg', 'isi ulang gas', 'gas melon'
        ],
        'Bahan Dapur' => [
            'minyak', 'minyak goreng', 'gula', 'garam', 'bawang', 'cabe', 'cabai', 'terigu',
            'tepung', 'beras', 'ketan', 'singkong', 'honje', 'kecombrang', 'bumbu', 'kelapa',
            'dapur', 'sayur', 'telur'
        ],
        'Bensin/Transport' => [
            'bensin', 'pertalite', 'pertamax', 'solar', 'ongkir', 'kurir', 'ojek', 'transport',
            'parkir', 'tambal ban', 'tol', 'pengiriman'
        ],
        'Kemasan/Plastik' => [
            'plastik', 'kresek', 'pouch', 'standing pouch', 'botol', 'stiker', 'label', 'dus',
            'kardus', 'kotak', 'lakban', 'solasi', 'tali', 'kemasan'
        ],
    ];

    // Kamus kata angka Indonesia
    protected array $wordToNumber = [
        'nol' => 0, 'kosong' => 0,
        'satu' => 1, 'se' => 1, 'dua' => 2, 'tiga' => 3, 'empat' => 4,
        'lima' => 5, 'enam' => 6, 'tujuh' => 7, 'delapan' => 8, 'sembilan' => 9,
        'sepuluh' => 10, 'sebelas' => 11, 'seratus' => 100, 'seribu' => 1000, 'sejuta' => 1000000,
    ];

    /**
     * Parsing teks transkrip ujaran suara bahasa Indonesia
     * @param string $transcript Contoh: "Beli gas melon tiga puluh ribu rupiah"
     * @return array [kategori, nominal, keterangan, raw_transcript, is_parsed]
     */
    public function parse(string $transcript): array
    {
        $raw = trim($transcript);
        $lower = strtolower($raw);

        $kategori = $this->detectCategory($lower);
        $nominal = $this->extractNominal($lower);

        // Keterangan default: kalimat asli dibersihkan
        $keterangan = ucfirst(trim($raw));

        return [
            'kategori' => $kategori,
            'nominal' => $nominal > 0 ? (string) $nominal : '',
            'keterangan' => $keterangan,
            'raw_transcript' => $raw,
            'is_parsed' => ($nominal > 0),
        ];
    }

    /**
     * Deteksi kategori beban dari kata kunci sinonim (KF-015, ERR-VOI-05)
     */
    protected function detectCategory(string $text): string
    {
        foreach ($this->categoryKeywords as $cat => $keywords) {
            foreach ($keywords as $kw) {
                // Cek batas kata atau kemunculan substring
                if (str_contains($text, $kw)) {
                    return $cat;
                }
            }
        }
        return 'Lain-lain';
    }

    /**
     * Ekstraksi angka nominal rupiah dari pola angka langsung maupun kata (KF-015, ERR-VOI-04)
     */
    public function extractNominal(string $text): int
    {
        // Bersihkan tanda baca
        $clean = preg_replace('/[.,?!]/', ' ', $text);

        // Pola 1: Format angka langsung dengan k/rb/ribu/jt/juta (contoh: 30k, 30 rb, 25000, 30.000)
        if (preg_match('/(\d+)\s*(k|rb|ribu)\b/i', $clean, $m)) {
            return (int) $m[1] * 1000;
        }

        if (preg_match('/(\d+)\s*(jt|juta)\b/i', $clean, $m)) {
            return (int) $m[1] * 1000000;
        }

        if (preg_match('/\brp\s*([0-9\s]+)/i', $clean, $m)) {
            $digits = preg_replace('/\s+/', '', $m[1]);
            if (is_numeric($digits) && (int) $digits > 0) {
                return (int) $digits;
            }
        }

        if (preg_match('/\b(\d{3,8})\b/', $clean, $m)) {
            return (int) $m[1];
        }

        // Pola 2: Angka berbasis kata dalam bahasa Indonesia (contoh: "tiga puluh ribu rupiah")
        return $this->parseIndonesianWordsToNumber($clean);
    }

    /**
     * Konverter kata angka Indonesia menjadi nilai integer
     */
    protected function parseIndonesianWordsToNumber(string $text): int
    {
        $tokens = explode(' ', $text);
        $total = 0;
        $currentGroup = 0;
        $current = 0;

        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '' || in_array($token, ['rupiah', 'beli', 'buat', 'untuk', 'ongkir', 'biaya'], true)) {
                continue;
            }

            if (isset($this->wordToNumber[$token])) {
                $val = $this->wordToNumber[$token];
                if ($val === 100) {
                    $currentGroup += ($current > 0 ? $current : 1) * 100;
                    $current = 0;
                } elseif ($val === 1000) {
                    $currentGroup += ($current > 0 ? $current : 1);
                    $total += $currentGroup * 1000;
                    $currentGroup = 0;
                    $current = 0;
                } elseif ($val === 1000000) {
                    $currentGroup += ($current > 0 ? $current : 1);
                    $total += $currentGroup * 1000000;
                    $currentGroup = 0;
                    $current = 0;
                } else {
                    $current += $val;
                }
            } elseif ($token === 'belas') {
                $current += 10;
            } elseif ($token === 'puluh') {
                $current = ($current > 0 ? $current : 1) * 10;
                $currentGroup += $current;
                $current = 0;
            } elseif ($token === 'ratus') {
                $currentGroup += ($current > 0 ? $current : 1) * 100;
                $current = 0;
            } elseif ($token === 'ribu') {
                $currentGroup += $current;
                $total += ($currentGroup > 0 ? $currentGroup : 1) * 100;
                $total += ($currentGroup > 0 ? $currentGroup : 1) * 900; // total += multiplier * 1000
                $currentGroup = 0;
                $current = 0;
            } elseif ($token === 'juta') {
                $currentGroup += $current;
                $total += ($currentGroup > 0 ? $currentGroup : 1) * 1000000;
                $currentGroup = 0;
                $current = 0;
            } elseif (is_numeric($token)) {
                $current += (int) $token;
            }
        }

        $total += $currentGroup + $current;
        return $total;
    }
}
