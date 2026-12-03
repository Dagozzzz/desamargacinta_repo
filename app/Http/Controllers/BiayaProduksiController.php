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
     * Tampilan utama Kalkulator HPP dan Harga Jual 
     */
    public function index(Request $request)
    {
        // Ambil semua daftar BOM beserta relasi detail bahan, produk, BTKL, dan BOP
        $boms = BillOfMaterial::with(['details', 'produk', 'btklItems', 'bopItems'])->get();
        $produks = Produk::all();

        // Tentukan BOM yang sedang aktif dipilih
        $selectedBomId = $request->get('bom_id', $boms->first()?->id);
        $activeBom = $boms->firstWhere('id', $selectedBomId) ?: $boms->first();

        // Default batch kuantitas dan satuan dari BOM
        $batchKuantitas = (float) ($activeBom?->kuantitas ?: 1.0);
        $satuanOutput = strtolower($activeBom?->satuan ?: 'unit');
        $namaProduk = $activeBom?->produk?->nama_produk ?: ($activeBom?->nama_bom ?: 'Belum ada BOM');

        // 1. Hitung Bahan Baku (BBB) murni dari isi detail BOM
        $bahanItems = [];
        $subtotalBahan = 0.0;
        if ($activeBom && $activeBom->details->count() > 0) {
            foreach ($activeBom->details as $d) {
                $sub = (float) $d->subtotal_biaya;
                $subtotalBahan += $sub;
                $bahanItems[] = [
                    'nama_bahan' => $d->nama_bahan_baku ?: 'Bahan Baku',
                    'jumlah'     => (float) $d->jumlah_kebutuhan,
                    'satuan'     => $d->satuan ?: 'unit',
                    'harga'      => (float) $d->harga_satuan,
                    'formula'    => rtrim(rtrim(number_format((float) $d->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') . ' ' . $d->satuan . ' x Rp ' . number_format((float) $d->harga_satuan, 0, ',', '.'),
                    'biaya'      => $sub,
                ];
            }
        }

        // 2. Ambil Tenaga Kerja (BTKL) & Overhead Pabrik (BOP) murni dari master yang tertaut ke BOM
        $btklItems = [];
        $totalBtkl = 0.0;
        if ($activeBom && $activeBom->btklItems->isNotEmpty()) {
            foreach ($activeBom->btklItems as $row) {
                $jam = (float) ($row->jam_kerja ?: 1.0);
                $tarif = (float) $row->tarif_per_jam;
                $sub = (float) $row->total_btkl;
                if ($sub <= 0) {
                    $sub = $jam * $tarif;
                }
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
        }

        $bopItems = [];
        $totalBop = 0.0;
        if ($activeBom && $activeBom->bopItems->isNotEmpty()) {
            foreach ($activeBom->bopItems as $row) {
                $biaya = (float) $row->total_biaya;
                $totalBop += $biaya;
                $bopItems[] = [
                    'id_bop'         => $row->id_bop,
                    'komponen_biaya' => $row->komponen_biaya,
                    'dasar_alokasi'  => 'Master BOP (' . ucfirst($row->jenis_biaya ?? 'variabel') . ')',
                    'biaya'          => $biaya,
                ];
            }
        }

        $btkl = [
            'items'           => $btklItems,
            'pekerja'         => $btklItems[0]['pekerja'] ?? 'Belum ada BTKL untuk BOM ini',
            'formula_teks'    => $btklItems[0]['formula_teks'] ?? '-',
            'total_btkl'      => $totalBtkl,
            'has_master_data' => !empty($btklItems),
        ];

        $bop = [
            'items'           => $bopItems,
            'total_bop'       => $totalBop,
            'has_master_data' => !empty($bopItems),
        ];

        $alokasiAi = [
            'sumber' => $activeBom
                ? "Data Terintegrasi BOM ({$activeBom->kode_bom})"
                : 'Belum Ada BOM',
            'analisis' => !$activeBom
                ? 'Buat Bill of Material (BOM) terlebih dahulu untuk memulai perhitungan HPP.'
                : (($btkl['has_master_data'] && $bop['has_master_data'])
                    ? "Seluruh komponen BBB, BTKL, dan BOP diambil langsung dari data Master yang terhubung ke BOM {$activeBom->kode_bom} ({$activeBom->nama_bom}) tanpa estimasi acak."
                    : "Data BBB diambil dari {$activeBom->kode_bom}. Lengkapi input BTKL dan BOP yang tertaut ke BOM ini agar perhitungan HPP 100% akurat."),
        ];

        // 3. Rekapitulasi Total HPP Batch & Per Unit
        $totalBatch = $subtotalBahan + $btkl['total_btkl'] + $bop['total_bop'];
        $hppPerUnit = $batchKuantitas > 0 ? ($totalBatch / $batchKuantitas) : 0;

        // Persentase komposisi biaya (untuk bar progress)
        $pctBahan = $totalBatch > 0 ? (int) round(($subtotalBahan / $totalBatch) * 100) : 0;
        $pctTenagaKerja = $totalBatch > 0 ? (int) round(($btkl['total_btkl'] / $totalBatch) * 100) : 0;
        $pctOverhead = $totalBatch > 0 ? max(0, 100 - $pctBahan - $pctTenagaKerja) : 0;

        // 4. Auto-Margin Simulator (Default target margin 35%)
        $targetMargin = (float) $request->get('target_margin', 35.0);
        if ($hppPerUnit > 0) {
            $simulasi = $this->guardrailService->simulateSellingPrice($hppPerUnit, $targetMargin);
            $rawHargaSaran = (float) $simulasi['harga_jual_murni'];
            $hargaSaran = ceil($rawHargaSaran / 500) * 500;
            $labaPerBungkus = $hargaSaran - $hppPerUnit;
            $labaPerBatch = $labaPerBungkus * $batchKuantitas;
        } else {
            $hargaSaran = 0.0;
            $labaPerBungkus = 0.0;
            $labaPerBatch = 0.0;
        }

        // Harga Jual Sekarang (Aktif dari Master Produk terkait jika ada)
        $hargaSekarang = (float) ($activeBom?->produk?->harga_jual ?? 0.0);
        $marginSekarang = ($hargaSekarang > 0 && $hppPerUnit > 0)
            ? round((($hargaSekarang - $hppPerUnit) / $hargaSekarang) * 100)
            : 0;

        return view('transaksi.biaya_produksi', compact(
            'boms',
            'produks',
            'activeBom',
            'batchKuantitas',
            'satuanOutput',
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
