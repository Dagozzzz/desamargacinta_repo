<?php

namespace App\Services;

use App\Models\LogRekomendasiAi;
use App\Models\Produk;
use App\Models\User;
use App\Services\Contracts\AiPricingServiceInterface;
use App\Support\Rupiah;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Implementasi KF-016, KF-017, KF-018, AE-02, G-01 & ERR-AI-01 s.d. ERR-AI-06
class AiPricingService implements AiPricingServiceInterface
{
    protected PricingGuardrail $guardrail;

    public function __construct(PricingGuardrail $guardrail)
    {
        $this->guardrail = $guardrail;
    }

    /**
     * Dapatkan saran rekomendasi harga 3 tingkat
     */
    public function getPricingRecommendation(Produk $produk, string $targetPembeli = 'wisatawan', ?float $jamKerjaProduksi = null, ?float $biayaKemasan = null): array
    {
        $hpp = (float) $produk->hpp_terakhir;
        if ($hpp <= 0) {
            return $this->getDeterministicFallback($produk, $targetPembeli, 'HPP belum dihitung dari resep.');
        }

        $apiKey = env('GEMINI_API_KEY') ?: env('OPENAI_API_KEY');
        $provider = env('AI_PROVIDER', 'gemini');

        // Jika API Key tidak ada, langsung gunakan Fallback Rumus Determinis (ERR-AI-01)
        if (empty($apiKey)) {
            return $this->getDeterministicFallback($produk, $targetPembeli, 'Layanan AI belum dikonfigurasi. Saran menggunakan perhitungan rumus standar desa.');
        }

        try {
            if ($provider === 'openai') {
                $response = $this->callOpenAi($produk, $hpp, $targetPembeli, $jamKerjaProduksi, $biayaKemasan, $apiKey);
            } else {
                $response = $this->callGemini($produk, $hpp, $targetPembeli, $jamKerjaProduksi, $biayaKemasan, $apiKey);
            }

            return $this->validateAndSanitizeOutput($produk, $hpp, $response);
        } catch (\Throwable $e) {
            Log::warning('AI Smart Pricing Provider Gagal: ' . $e->getMessage());
            return $this->getDeterministicFallback($produk, $targetPembeli, 'Asisten cerdas sedang sibuk. Ini saran harga dari hitungan standar.');
        }
    }

    /**
     * Panggilan ke Gemini API (AE-02)
     */
    protected function callGemini(Produk $produk, float $hpp, string $targetPembeli, ?float $jamKerja, ?float $kemasan, string $apiKey): array
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";

        $prompt = $this->buildPrompt($produk, $hpp, $targetPembeli, $jamKerja, $kemasan);

        $response = Http::timeout(10)->post($url, [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.2,
            ]
        ]);

        if (!$response->successful()) {
            throw new \RuntimeException('Gemini API returned status ' . $response->status());
        }

        $json = $response->json();
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $data = json_decode($text, true);

        if (!is_array($data)) {
            throw new \RuntimeException('Invalid JSON returned by Gemini');
        }

        return $data;
    }

    /**
     * Panggilan ke OpenAI API (Alternatif AE-02)
     */
    protected function callOpenAi(Produk $produk, float $hpp, string $targetPembeli, ?float $jamKerja, ?float $kemasan, string $apiKey): array
    {
        $response = Http::withToken($apiKey)->timeout(10)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Kamu adalah asisten harga UMKM Desa Margacinta. Kembalikan HANYA JSON valid.'],
                ['role' => 'user', 'content' => $this->buildPrompt($produk, $hpp, $targetPembeli, $jamKerja, $kemasan)]
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.2,
        ]);

        if (!$response->successful()) {
            throw new \RuntimeException('OpenAI API returned status ' . $response->status());
        }

        $text = $response->json()['choices'][0]['message']['content'] ?? '';
        return json_decode($text, true) ?: [];
    }

    /**
     * Susun prompt aman (tanpa data sensitif atau resep rahasia - ERR-AI-06, KF-021)
     */
    protected function buildPrompt(Produk $produk, float $hpp, string $targetPembeli, ?float $jamKerja, ?float $kemasan): string
    {
        return <<<PROMPT
Berikan rekomendasi harga jual untuk produk UMKM Desa Margacinta berikut dalam JSON:
- Kategori Produk: {$produk->kategori} (pangan/kriya)
- Nama Produk: {$produk->nama_produk}
- Biaya Pokok Bersih (HPP): Rp {$hpp}
- Target Pasar Utama: {$targetPembeli}
- Estimasi Jam Kerja Produksi: {$jamKerja} jam
- Estimasi Biaya Kemasan: Rp {$kemasan}

Format JSON WAJIB persis:
{
  "batas_bawah": 0,
  "ideal": 0,
  "premium": 0,
  "alasan": "1 sampai 2 kalimat penjelasan dalam bahasa Indonesia pasar sederhana."
}
Pastikan harga batas_bawah > HPP ({$hpp}), dan urutan: batas_bawah < ideal < premium.
PROMPT;
    }

    /**
     * Sanitasi dan validasi output AI di sisi server (ERR-AI-03)
     */
    protected function validateAndSanitizeOutput(Produk $produk, float $hpp, array $data): array
    {
        $minMargin = $produk->kategori === 'pangan' ? 0.25 : 0.35;
        $minPrice = ceil(($hpp / (1 - $minMargin)) / 100) * 100;

        $batasBawah = isset($data['batas_bawah']) ? (float) $data['batas_bawah'] : $minPrice;
        $ideal = isset($data['ideal']) ? (float) $data['ideal'] : ($minPrice * 1.2);
        $premium = isset($data['premium']) ? (float) $data['premium'] : ($minPrice * 1.4);
        $alasan = $data['alasan'] ?? 'Rekomendasi disesuaikan dengan biaya bahan dan daya beli.';

        $dikoreksi = false;

        // Cegah harga di bawah HPP (ERR-AI-03)
        if ($batasBawah < $minPrice) {
            $batasBawah = $minPrice;
            $dikoreksi = true;
        }

        if ($ideal <= $batasBawah) {
            $ideal = ceil(($batasBawah * 1.15) / 100) * 100;
            $dikoreksi = true;
        }

        if ($premium <= $ideal) {
            $premium = ceil(($ideal * 1.25) / 100) * 100;
            $dikoreksi = true;
        }

        return [
            'batas_bawah' => number_format($batasBawah, 2, '.', ''),
            'ideal' => number_format($ideal, 2, '.', ''),
            'premium' => number_format($premium, 2, '.', ''),
            'alasan' => $alasan,
            'sumber' => 'ai',
            'dikoreksi_sistem' => $dikoreksi,
        ];
    }

    /**
     * Fallback Deterministik Murni Rumus (ERR-AI-01, Scope G-01)
     * Tidak memakai probabilistik/AI sama sekali
     */
    public function getDeterministicFallback(Produk $produk, string $targetPembeli = 'wisatawan', string $alasan = ''): array
    {
        $hpp = (float) $produk->hpp_terakhir;
        if ($hpp <= 0) {
            $hpp = 1000.00;
        }

        $isPangan = ($produk->kategori === 'pangan');
        $minMargin = $isPangan ? 0.25 : 0.35;
        $idealMargin = $isPangan ? 0.38 : 0.50;
        $premiumMargin = $isPangan ? 0.50 : 0.70;

        $pPromo = ceil(($hpp / (1 - $minMargin)) / 100) * 100;
        $pIdeal = ceil(($hpp / (1 - $idealMargin)) / 100) * 100;
        $pPremium = ceil(($hpp / (1 - $premiumMargin)) / 100) * 100;

        return [
            'batas_bawah' => number_format($pPromo, 2, '.', ''),
            'ideal' => number_format($pIdeal, 2, '.', ''),
            'premium' => number_format($pPremium, 2, '.', ''),
            'alasan' => $alasan ?: 'Harga dihitung otomatis berbasis formula margin wajar UMKM Desa Margacinta.',
            'sumber' => 'rumus',
            'dikoreksi_sistem' => false,
        ];
    }

    /**
     * Terapkan Rekomendasi Harga ke Produk (KF-018, ERR-AI-05)
     */
    public function applyPrice(Produk $produk, string|int|float $hargaDipilih, User $user): Produk
    {
        if (!$user->isPemilik()) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Hanya pemilik yang bisa menerapkan harga.');
        }

        $cleanPrice = Rupiah::parse($hargaDipilih);
        // Validasi melalui guardrail
        $this->guardrail->evaluateGuardrail($produk, $cleanPrice, false, $user);

        $produk->update(['harga_jual' => $cleanPrice]);

        // Catat jejak log rekomendasi (A-08, ERR-AI-05)
        LogRekomendasiAi::create([
            'id_umkm' => $produk->id_umkm,
            'id_produk' => $produk->id_produk,
            'input_data' => ['hpp' => (string) $produk->hpp_terakhir, 'kategori' => $produk->kategori],
            'output_rekomendasi' => ['harga_diterapkan' => $cleanPrice],
            'sumber' => 'ai',
            'harga_diterapkan' => $cleanPrice,
            'id_user' => $user->id_user,
        ]);

        return $produk;
    }
}
