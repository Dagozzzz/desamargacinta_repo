<?php

namespace App\Http\Controllers;

use App\Models\BillOfMaterial;
use App\Models\Produk;
use App\Models\BiayaTenagaKerja;
use App\Models\BiayaOverheadPabrik;
use App\Models\BiayaProduksi;
use App\Services\AiCostAllocatorService;
use App\Services\PricingGuardrail;
use Illuminate\Http\Request;

class BiayaProduksiController extends Controller
{
    protected AiCostAllocatorService $allocatorService;
    protected PricingGuardrail $guardrailService;

    public function __construct(AiCostAllocatorService $allocatorService, PricingGuardrail $guardrailService)
    {
        $this->allocatorService = $allocatorService;
        $this->guardrailService = $guardrailService;
    }

    /**
     * Tampilan utama Kalkulator HPP dan Harga Jual (Persis referensi foto UI)
     */
    public function index(Request $request)
    {
        // Ambil semua daftar BOM / Produk untuk pill tab filter di bagian atas
        $boms = BillOfMaterial::with(['details', 'produk'])->get();
        $produks = Produk::all();

        // Tentukan BOM yang sedang aktif dipilih
        $selectedBomId = $request->get('bom_id', $boms->first()?->id);
        $activeBom = $boms->firstWhere('id', $selectedBomId) ?: $boms->first();

        // Default batch kuantitas
        $batchKuantitas = (float) ($activeBom?->kuantitas ?: 20.0);
        $namaProduk = $activeBom?->produk?->nama_produk ?: ($activeBom?->nama_bom ?: 'Kerupuk Ikan 250g');

        // 1. Hitung Bahan Baku (BBB)
        $bahanItems = [];
        $subtotalBahan = 0.0;
        if ($activeBom && $activeBom->details->count() > 0) {
            foreach ($activeBom->details as $d) {
                $sub = (float) $d->subtotal_biaya;
                $subtotalBahan += $sub;
                $bahanItems[] = [
                    'nama_bahan' => $d->nama_bahan_baku ?: 'Bahan Baku',
                    'jumlah'     => (float) $d->jumlah_kebutuhan,
                    'satuan'     => $d->satuan ?: 'kg',
                    'harga'      => (float) $d->harga_satuan,
                    'formula'    => ((float) $d->jumlah_kebutuhan) . ' ' . $d->satuan . ' x Rp ' . number_format((float) $d->harga_satuan, 0, ',', '.'),
                    'biaya'      => $sub,
                ];
            }
        } else {
            // Data demo realistis default persis foto jika master BOM belum lengkap
            $bahanItems = [
                ['nama_bahan' => 'Ikan tongkol segar', 'formula' => '5 kg x Rp 32.000', 'biaya' => 160000.0],
                ['nama_bahan' => 'Tepung tapioka',     'formula' => '4 kg x Rp 13.000', 'biaya' => 52000.0],
                ['nama_bahan' => 'Bumbu dan garam',    'formula' => '1 paket',          'biaya' => 18000.0],
                ['nama_bahan' => 'Kemasan',            'formula' => '20 pcs x Rp 1.000','biaya' => 20000.0],
            ];
            $subtotalBahan = 250000.0;
        }

        // 2. Alokasikan Tenaga Kerja (BTKL) & Overhead Pabrik (BOP) via AI Allocator Service
        $alokasiAi = $this->allocatorService->allocateLaborAndOverhead(
            $activeBom?->produk,
            $activeBom,
            $batchKuantitas
        );

        $btkl = $alokasiAi['btkl'];
        $bop = $alokasiAi['bop'];

        // 3. Rekapitulasi Total HPP Batch & Per Bungkus/Unit
        $totalBatch = $subtotalBahan + $btkl['total_btkl'] + $bop['total_bop'];
        $hppPerUnit = $batchKuantitas > 0 ? ($totalBatch / $batchKuantitas) : 0;

        // Persentase komposisi biaya (untuk bar progress)
        $pctBahan = $totalBatch > 0 ? round(($subtotalBahan / $totalBatch) * 100) : 83;
        $pctTenagaKerja = $totalBatch > 0 ? round(($btkl['total_btkl'] / $totalBatch) * 100) : 11;
        $pctOverhead = $totalBatch > 0 ? (100 - $pctBahan - $pctTenagaKerja) : 6;

        // 4. Auto-Margin Simulator (Default target margin 35% persis foto)
        $targetMargin = (float) $request->get('target_margin', 35.0);
        $simulasi = $this->guardrailService->simulateSellingPrice($hppPerUnit, $targetMargin);

        // Pembulatan ke kelipatan Rp 500 sesuai foto
        $rawHargaSaran = (float) $simulasi['harga_jual_murni'];
        $hargaSaran = ceil($rawHargaSaran / 500) * 500;
        $labaPerBungkus = $hargaSaran - $hppPerUnit;
        $labaPerBatch = $labaPerBungkus * $batchKuantitas;

        // Harga Jual Sekarang (Aktif)
        $hargaSekarang = 22000.0;
        $marginSekarang = $hargaSekarang > 0 ? round((($hargaSekarang - $hppPerUnit) / $hargaSekarang) * 100) : 31;

        return view('transaksi.biaya_produksi', compact(
            'boms',
            'produks',
            'activeBom',
            'batchKuantitas',
            'namaProduk',
            'bahanItems',
            'subtotalBahan',
            'btkl',
            'bop',
            'totalBatch',
            'hppPerUnit',
            'pctBahan',
            'pctTenagaKerja',
            'pctOverhead',
            'targetMargin',
            'hargaSaran',
            'labaPerBungkus',
            'labaPerBatch',
            'hargaSekarang',
            'marginSekarang',
            'alokasiAi'
        ));
    }

    /**
     * Endpoint API untuk memanggil AI Allocator saat pengguna mengubah batch atau mengklik trigger AI
     */
    public function allocateWithAi(Request $request)
    {
        $bomId = $request->input('bom_id');
        $batch = (float) $request->input('batch_kuantitas', 20.0);

        $bom = BillOfMaterial::with(['details', 'produk'])->find($bomId);
        $alokasi = $this->allocatorService->allocateLaborAndOverhead($bom?->produk, $bom, $batch);

        return response()->json([
            'success' => true,
            'data'    => $alokasi,
        ]);
    }

    /**
     * Simpan Harga Saran ke Master Produk
     */
    public function simpanHargaSaran(Request $request)
    {
        $harga = (float) $request->input('harga_saran');
        $bomId = $request->input('bom_id');
        
        $bom = BillOfMaterial::find($bomId);
        if ($bom && $bom->produk) {
            $bom->produk->update(['harga_jual' => $harga]);
        }

        return redirect()->back()->with('success', 'Harga saran Rp ' . number_format($harga, 0, ',', '.') . ' berhasil disimpan ke katalog produk!');
    }
}
