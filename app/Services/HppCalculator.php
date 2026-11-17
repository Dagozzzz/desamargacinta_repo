<?php

namespace App\Services;

use App\Exceptions\HppCalculationException;
use App\Models\BahanBaku;
use App\Models\BiayaOverheadPabrik;
use App\Models\BiayaProduksi;
use App\Models\BiayaTenagaKerjaLangsung;
use App\Models\Bom;
use App\Models\Produk;
use App\Support\Rupiah;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Implementasi KF-004, KF-005, AB-01, G-01: Kalkulator HPP Deterministik
class HppCalculator
{
    /**
     * Hitung total BBB (Biaya Bahan Baku) dari koleksi item bahan
     * @param array $items Array asosiatif [{id_bahan_baku, jumlah_kebutuhan}]
     * @return array [total_bbb, items_calculated, warnings]
     */
    public function calculateBbb(array $items): array
    {
        if (empty($items)) {
            throw new HppCalculationException(
                'Resep belum punya bahan. Tambahkan minimal satu bahan.',
                'ERR-HPP-02',
                422
            );
        }

        $totalBbb = '0.00';
        $itemsCalculated = [];
        $warnings = [];

        foreach ($items as $item) {
            $idBahan = $item['id_bahan_baku'] ?? null;
            $jumlah = Rupiah::parse($item['jumlah_kebutuhan'] ?? 0);

            if (Rupiah::compare($jumlah, '0') <= 0) {
                throw new HppCalculationException(
                    'Jumlah kebutuhan bahan tidak boleh minus atau nol.',
                    'ERR-HPP-04',
                    422
                );
            }

            $bahan = BahanBaku::find($idBahan);
            if (!$bahan) {
                throw new HppCalculationException(
                    'Bahan baku tidak ditemukan.',
                    'ERR-HPP-06',
                    422
                );
            }

            $hargaSatuan = (string) $bahan->harga_satuan;
            // IT-01 / ERR-HPP-03: Peringatan jika bahan Rp0 (contoh: daun dari kebun sendiri)
            if (Rupiah::compare($hargaSatuan, '0') === 0) {
                $warnings[] = "Bahan {$bahan->nama_bahan_baku} bernilai Rp0. Pastikan memang gratis, karena HPP bisa jadi terlalu murah.";
            }

            $subtotal = Rupiah::mul($jumlah, $hargaSatuan, 2);
            $totalBbb = Rupiah::add($totalBbb, $subtotal, 2);

            $itemsCalculated[] = [
                'id_bahan_baku' => $bahan->id_bahan_baku,
                'nama_bahan' => $bahan->nama_bahan_baku,
                'jumlah_kebutuhan' => $jumlah,
                'satuan' => $bahan->satuan,
                'harga_satuan' => $hargaSatuan,
                'subtotal_biaya' => $subtotal,
            ];
        }

        return [
            'total_bbb' => $totalBbb,
            'items' => $itemsCalculated,
            'warnings' => $warnings,
        ];
    }

    /**
     * Hitung total BTKL secara deterministik (AB-01)
     * @param array $laborItems [{peran_pekerja, jam_kerja, tarif_per_jam}]
     */
    public function calculateBtkl(array $laborItems): array
    {
        $totalBtkl = '0.00';
        $calculated = [];

        foreach ($laborItems as $item) {
            $jam = Rupiah::parse($item['jam_kerja'] ?? 0);
            $tarif = Rupiah::parse($item['tarif_per_jam'] ?? 0);

            if (Rupiah::compare($jam, '0') < 0 || Rupiah::compare($tarif, '0') < 0) {
                throw new HppCalculationException('Angka jam kerja atau tarif upah tidak boleh minus.', 'ERR-HPP-04', 422);
            }

            $subtotal = Rupiah::mul($jam, $tarif, 2);
            $totalBtkl = Rupiah::add($totalBtkl, $subtotal, 2);

            $calculated[] = [
                'peran_pekerja' => $item['peran_pekerja'] ?? 'Pekerja Produksi',
                'jam_kerja' => $jam,
                'tarif_per_jam' => $tarif,
                'total_btkl' => $subtotal,
            ];
        }

        return [
            'total_btkl' => $totalBtkl,
            'items' => $calculated,
        ];
    }

    /**
     * Hitung total BOP secara deterministik (AB-01)
     * @param array $overheadItems [{komponen_biaya, jenis_biaya, nominal}]
     */
    public function calculateBop(array $overheadItems): array
    {
        $totalBop = '0.00';
        $calculated = [];

        foreach ($overheadItems as $item) {
            $nominal = Rupiah::parse($item['nominal'] ?? 0);

            if (Rupiah::compare($nominal, '0') < 0) {
                throw new HppCalculationException('Nominal BOP tidak boleh minus.', 'ERR-HPP-04', 422);
            }

            $totalBop = Rupiah::add($totalBop, $nominal, 2);
            $calculated[] = [
                'komponen_biaya' => $item['komponen_biaya'] ?? 'Biaya Overhead',
                'jenis_biaya' => $item['jenis_biaya'] ?? 'variabel',
                'nominal' => $nominal,
            ];
        }

        return [
            'total_bop' => $totalBop,
            'items' => $calculated,
        ];
    }

    /**
     * Rumus Inti KF-005 & AB-01:
     * Total HPP Batch = BBB + BTKL + BOP
     * HPP per Unit = Total HPP Batch / kuantitas_hasil
     */
    public function calculateBatchHpp(
        string|int|float $batchSize,
        string|int|float $totalBbb,
        string|int|float $totalBtkl,
        string|int|float $totalBop
    ): array {
        $batch = Rupiah::parse($batchSize);
        if (Rupiah::compare($batch, '0') <= 0) {
            throw new HppCalculationException(
                'Isi jumlah hasil satu kali masak/produksi, minimal 1.',
                'ERR-HPP-01',
                422
            );
        }

        $bbb = Rupiah::parse($totalBbb);
        $btkl = Rupiah::parse($totalBtkl);
        $bop = Rupiah::parse($totalBop);

        $totalBatch = Rupiah::add(Rupiah::add($bbb, $btkl, 2), $bop, 2);
        // HPP per unit dihitung dengan pembagian presisi (pembulatan 2 desimal standar uang)
        $hppPerUnit = number_format((float) Rupiah::div($totalBatch, $batch, 4), 2, '.', '');

        return [
            'batch_size' => $batch,
            'total_bbb' => $bbb,
            'total_btkl' => $btkl,
            'total_bop' => $bop,
            'total_batch' => $totalBatch,
            'hpp_per_unit' => $hppPerUnit,
        ];
    }

    /**
     * Simpan proses produksi dan perbarui HPP Produk terkait di DB
     */
    public function recordProductionBatch(
        Produk $produk,
        string|int|float $batchSize,
        array $rawMaterialItems,
        array $laborItems = [],
        array $overheadItems = [],
        ?string $tanggal = null
    ): BiayaProduksi {
        return DB::transaction(function () use ($produk, $batchSize, $rawMaterialItems, $laborItems, $overheadItems, $tanggal) {
            $bbbData = $this->calculateBbb($rawMaterialItems);
            $btklData = $this->calculateBtkl($laborItems);
            $bopData = $this->calculateBop($overheadItems);

            $result = $this->calculateBatchHpp(
                $batchSize,
                $bbbData['total_bbb'],
                $btklData['total_btkl'],
                $bopData['total_bop']
            );

            $biayaProduksi = BiayaProduksi::create([
                'id_umkm' => $produk->id_umkm,
                'id_produk' => $produk->id_produk,
                'tanggal' => $tanggal ?: Carbon::now()->toDateString(),
                'jumlah_produksi' => $result['batch_size'],
                'total_biaya_bbb' => $result['total_bbb'],
                'total_biaya_btkl' => $result['total_btkl'],
                'total_biaya_bop' => $result['total_bop'],
                'hpp_per_unit' => $result['hpp_per_unit'],
            ]);

            foreach ($btklData['items'] as $item) {
                BiayaTenagaKerjaLangsung::create([
                    'id_biaya_produksi' => $biayaProduksi->id_biaya_produksi,
                    'peran_pekerja' => $item['peran_pekerja'],
                    'jam_kerja' => $item['jam_kerja'],
                    'tarif_per_jam' => $item['tarif_per_jam'],
                    'total_btkl' => $item['total_btkl'],
                ]);
            }

            foreach ($bopData['items'] as $item) {
                BiayaOverheadPabrik::create([
                    'id_biaya_produksi' => $biayaProduksi->id_biaya_produksi,
                    'komponen_biaya' => $item['komponen_biaya'],
                    'jenis_biaya' => $item['jenis_biaya'],
                    'nominal' => $item['nominal'],
                ]);
            }

            return $biayaProduksi;
        }, 3);
    }
}
