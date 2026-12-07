<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\BiayaOverheadPabrik;
use App\Models\BiayaTenagaKerja;
use App\Models\BillOfMaterial;
use App\Models\Produk;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * AI Automatic Overhead and Labor Allocator Service
 * Fitur cerdas untuk mengalokasikan BTKL (Tenaga Kerja) dan BOP (Overhead)
 * secara otomatis berdasarkan karakteristik produk, volume batch, kompleksitas bahan,
 * dengan dukungan integrasi LLM (Gemini/OpenAI) serta fallback algoritma heuristik manufaktur.
 */
class AiCostAllocatorService
{
    /**
     * Alokasikan kebutuhan Tenaga Kerja (BTKL) dan Overhead (BOP) secara otomatis
     *
     * @param Produk|null $produk
     * @param BillOfMaterial|null $bom
     * @param float $batchKuantitas
     * @return array
     */
    public function allocateLaborAndOverhead(?Produk $produk, ?BillOfMaterial $bom, float $batchKuantitas = 20.0): array
    {
        $namaProduk = $produk ? $produk->nama_produk : ($bom ? $bom->nama_bom : 'Produk Olahan');
        $kategori = (stripos($namaProduk, 'kerupuk') !== false || stripos($namaProduk, 'kripik') !== false || stripos($namaProduk, 'abon') !== false || stripos($namaProduk, 'nugget') !== false) ? 'pangan' : 'manufaktur';

        // Prioritaskan data aktual BTKL dan BOP yang tertaut ke BOM terkait agar tidak ada data acak
        if ($bom) {
            $btklMasterItems = BiayaTenagaKerja::where('bill_of_material_id', $bom->id)->get();
            $bopMasterItems = BiayaOverheadPabrik::where('bill_of_material_id', $bom->id)->get();

            if ($btklMasterItems->isNotEmpty() || $bopMasterItems->isNotEmpty()) {
                $btklItems = [];
                $totalBtkl = 0.0;
                $totalJam = 0.0;

                foreach ($btklMasterItems as $row) {
                    $jam = (float) ($row->jam_kerja ?: 1.0);
                    $tarif = (float) $row->tarif_per_jam;
                    $sub = (float) $row->total_btkl;
                    if ($sub <= 0) {
                        $sub = $jam * $tarif;
                    }
                    $totalJam += $jam;
                    $totalBtkl += $sub;

                    $btklItems[] = [
                        'id_btkl'       => $row->id_btkl ?? $row->id_btk,
                        'pekerja'       => $row->pekerja,
                        'jam_kerja'     => $jam,
                        'tarif_per_jam' => $tarif,
                        'total_btkl'    => $sub,
                        'formula_teks'  => rtrim(rtrim(number_format($jam, 2, ',', '.'), '0'), ',') . ' jam x Rp ' . number_format($tarif, 0, ',', '.'),
                    ];
                }

                $bopItems = [];
                $totalBop = 0.0;
                foreach ($bopMasterItems as $row) {
                    $biaya = (float) $row->total_biaya;
                    $totalBop += $biaya;
                    $bopItems[] = [
                        'id_bop'         => $row->id_bop,
                        'komponen_biaya' => $row->komponen_biaya,
                        'dasar_alokasi'  => 'Master BOP (' . ucfirst($row->jenis_biaya ?? 'variabel') . ')',
                        'satuan_alokasi' => $bom->kode_bom,
                        'biaya'          => $biaya,
                    ];
                }

                $firstBtkl = $btklItems[0] ?? null;
                return [
                    'sumber' => "Master BTKL & BOP Terkait BOM ({$bom->kode_bom})",
                    'is_from_master' => true,
                    'analisis' => "Perhitungan biaya menggunakan data aktual Master BTKL (" . count($btklItems) . " item) dan Master BOP (" . count($bopItems) . " item) yang terhubung langsung ke BOM {$bom->kode_bom} ({$bom->nama_bom}).",
                    'btkl' => [
                        'items'          => $btklItems,
                        'pekerja'        => $firstBtkl['pekerja'] ?? 'Belum ada BTKL',
                        'jumlah_pekerja' => count($btklItems),
                        'jam_kerja'      => $totalJam,
                        'tarif_per_jam'  => $firstBtkl['tarif_per_jam'] ?? 0,
                        'total_btkl'     => $totalBtkl,
                        'formula_teks'   => $firstBtkl['formula_teks'] ?? '-',
                    ],
                    'bop' => [
                        'items'     => $bopItems,
                        'total_bop' => $totalBop,
                    ],
                    'total_alokasi_overhead_labor' => $totalBtkl + $totalBop,
                ];
            }
        }

        // Hitung total bahan baku dari detail BOM jika ada
        $totalBbb = 0.0;
        $bahanList = [];
        if ($bom && $bom->details) {
            foreach ($bom->details as $d) {
                $sub = (float) $d->subtotal_biaya;
                $totalBbb += $sub;
                $bahanList[] = ($d->nama_bahan_baku ?: 'Bahan') . " ({$d->jumlah_kebutuhan} {$d->satuan})";
            }
        }

        // Coba panggil LLM jika API Key tersedia
        $apiKey = env('GEMINI_API_KEY') ?: env('OPENAI_API_KEY');
        if (!empty($apiKey)) {
            try {
                return $this->callAiApi($namaProduk, $kategori, $batchKuantitas, $totalBbb, $bahanList, $apiKey);
            } catch (\Throwable $e) {
                Log::warning('AI Allocator API call failed, using heuristic: ' . $e->getMessage());
            }
        }

        // Fallback: Algoritma Heuristik Alokasi Cerdas Deterministik
        return $this->calculateHeuristicAllocation($namaProduk, $kategori, $batchKuantitas, $totalBbb);
    }

    /**
     * Hitung alokasi menggunakan aturan industri cerdas (Smart Heuristic)
     */
    public function calculateHeuristicAllocation(string $namaProduk, string $kategori, float $batchKuantitas, float $totalBbb): array
    {
        // 1. Tentukan estimasi jam kerja berdasarkan volume batch & kompleksitas
        // Rasio rata-rata pengolahan UMKM pangan/kriya
        $pekerja = 'Pengolah (2 orang)';
        $jamKerja = 2.0;
        $tarifPerJam = 8000.0;

        // Ambil tarif real jika ada dari master BTKL jika tabel tersedia
        try {
            $btkMaster = BiayaTenagaKerja::first();
            if ($btkMaster) {
                $pekerja = $btkMaster->pekerja;
                $tarifPerJam = (float) $btkMaster->tarif_per_jam;
            }
        } catch (\Throwable $e) {
            // Gunakan nilai default jika tabel belum dimigrasi
        }

        // Penyesuaian jam kerja berdasarkan kuantitas batch
        if ($batchKuantitas > 50) {
            $jamKerja = round(2.0 + ($batchKuantitas - 50) * 0.03, 1);
        } elseif ($batchKuantitas < 10) {
            $jamKerja = 1.0;
        }

        // Total BTKL = 2 orang x $jamKerja x $tarifPerJam
        $jumlahPekerja = 2;
        $totalBtkl = $jumlahPekerja * $jamKerja * $tarifPerJam;

        // 2. Tentukan alokasi Overhead Pabrik (BOP)
        // Gas LPG & Listrik/Penyusutan berbasis jam produksi
        $tarifLpgPerJam = 6000.0;
        $tarifListrikPerJam = 4000.0;

        $biayaGas = $tarifLpgPerJam * $jamKerja;
        $biayaListrik = $tarifListrikPerJam * $jamKerja;

        $bopItems = [
            [
                'komponen_biaya' => 'Gas LPG',
                'dasar_alokasi'  => 'Per jam produksi',
                'satuan_alokasi' => "{$jamKerja} jam",
                'biaya'          => $biayaGas,
            ],
            [
                'komponen_biaya' => 'Listrik & Utilitas',
                'dasar_alokasi'  => 'Per jam produksi',
                'satuan_alokasi' => "{$jamKerja} jam",
                'biaya'          => $biayaListrik,
            ]
        ];

        $totalBop = $biayaGas + $biayaListrik;

        return [
            'sumber' => 'AI Allocator (Smart Heuristic Engine)',
            'analisis' => "Alokasi otomatis untuk batch {$batchKuantitas} unit produk '{$namaProduk}' dialokasikan berdasarkan estimasi {$jamKerja} jam proses produksi untuk {$jumlahPekerja} orang pekerja serta utilitas energi gas & listrik proporsional.",
            'btkl' => [
                'pekerja'        => $pekerja,
                'jumlah_pekerja' => $jumlahPekerja,
                'jam_kerja'      => $jamKerja,
                'tarif_per_jam'  => $tarifPerJam,
                'total_btkl'     => $totalBtkl,
                'formula_teks'   => "{$jumlahPekerja} orang x {$jamKerja} jam x Rp " . number_format($tarifPerJam, 0, ',', '.'),
            ],
            'bop' => [
                'items'     => $bopItems,
                'total_bop' => $totalBop,
            ],
            'total_alokasi_overhead_labor' => $totalBtkl + $totalBop,
        ];
    }

    /**
     * Panggilan ke API LLM Gemini/OpenAI
     */
    protected function callAiApi(string $namaProduk, string $kategori, float $batchKuantitas, float $totalBbb, array $bahanList, string $apiKey): array
    {
        $prompt = "Sebagai Manufacturing Cost Accountant AI, analisislah produk UMKM '$namaProduk' (kategori: $kategori, batch: $batchKuantitas unit, total BBB: Rp $totalBbb). " .
                  "Alokasikan Tenaga Kerja Langsung (BTKL) dan Overhead Pabrik (BOP) seperti gas LPG & listrik secara proporsional. " .
                  "Kembalikan HANYA format JSON valid tanpa markdown:\n" .
                  json_encode([
                      "jumlah_pekerja" => 2,
                      "jam_kerja" => 2.0,
                      "tarif_per_jam" => 8000,
                      "gas_lpg" => 12000,
                      "listrik" => 8000,
                      "alasan" => "Penjelasan 1-2 kalimat"
                  ]);

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";
        $response = Http::timeout(8)->post($url, [
            'contents' => [['parts' => [['text' => $prompt]]]]
        ]);

        if ($response->successful()) {
            $json = $response->json();
            $rawText = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $data = json_decode(trim(str_replace(['```json', '```'], '', $rawText)), true);

            if (is_array($data) && isset($data['jam_kerja'])) {
                $jmlPekerja = (int) ($data['jumlah_pekerja'] ?? 2);
                $jam = (float) ($data['jam_kerja'] ?? 2.0);
                $tarif = (float) ($data['tarif_per_jam'] ?? 8000);
                $totalBtkl = $jmlPekerja * $jam * $tarif;

                $gas = (float) ($data['gas_lpg'] ?? 12000);
                $listrik = (float) ($data['listrik'] ?? 8000);
                $totalBop = $gas + $listrik;

                return [
                    'sumber' => 'AI LLM (Gemini Automatic Allocator)',
                    'analisis' => $data['alasan'] ?? 'Alokasi overhead dan tenaga kerja dioptimasi oleh AI berdasarkan profil produksi.',
                    'btkl' => [
                        'pekerja'        => "Pengolah ({$jmlPekerja} orang)",
                        'jumlah_pekerja' => $jmlPekerja,
                        'jam_kerja'      => $jam,
                        'tarif_per_jam'  => $tarif,
                        'total_btkl'     => $totalBtkl,
                        'formula_teks'   => "{$jmlPekerja} orang x {$jam} jam x Rp " . number_format($tarif, 0, ',', '.'),
                    ],
                    'bop' => [
                        'items' => [
                            ['komponen_biaya' => 'Gas LPG', 'dasar_alokasi' => 'Per jam produksi', 'satuan_alokasi' => "{$jam} jam", 'biaya' => $gas],
                            ['komponen_biaya' => 'Listrik & Utilitas', 'dasar_alokasi' => 'Per jam produksi', 'satuan_alokasi' => "{$jam} jam", 'biaya' => $listrik],
                        ],
                        'total_bop' => $totalBop,
                    ],
                    'total_alokasi_overhead_labor' => $totalBtkl + $totalBop,
                ];
            }
        }

        return $this->calculateHeuristicAllocation($namaProduk, $kategori, $batchKuantitas, $totalBbb);
    }
}
