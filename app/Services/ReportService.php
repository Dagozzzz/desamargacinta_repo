<?php

namespace App\Services;

use App\Models\BebanOperasional;
use App\Models\DetailPenjualan;
use App\Models\JurnalUmum;
use App\Models\Penjualan;
use App\Support\Rupiah;
use Illuminate\Support\Carbon;

// Implementasi Bab 7.6 KF-020, KF-021, KB-04: Layanan Laporan Laba Rugi & Arus Kas
class ReportService
{
    /**
     * Hitung Laporan Laba Rugi Sederhana (KF-020)
     * Total Pendapatan - Total HPP Terjual = Laba Kotor
     * Laba Kotor - Beban Operasional = Laba Bersih
     */
    public function getIncomeStatement(int $idUmkm, string $startDate, string $endDate): array
    {
        $penjualan = Penjualan::where('id_umkm', $idUmkm)
            ->where('status', 'lunas')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        $totalPendapatan = '0.00';
        $totalHpp = '0.00';

        foreach ($penjualan as $p) {
            $totalPendapatan = Rupiah::add($totalPendapatan, (string) $p->total_transaksi, 2);
            foreach ($p->detailPenjualan as $d) {
                $subHpp = Rupiah::mul((string) $d->jumlah_produk, (string) $d->hpp_satuan, 2);
                $totalHpp = Rupiah::add($totalHpp, $subHpp, 2);
            }
        }

        $labaKotor = Rupiah::sub($totalPendapatan, $totalHpp, 2);

        // Beban operasional fleksibel (KF-014)
        $beban = BebanOperasional::where('id_umkm', $idUmkm)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        $totalBeban = '0.00';
        $rincianBeban = [
            'Bahan Dapur' => '0.00',
            'Gas Elpiji' => '0.00',
            'Bensin/Transport' => '0.00',
            'Kemasan/Plastik' => '0.00',
            'Lain-lain' => '0.00',
        ];

        foreach ($beban as $b) {
            $nom = (string) $b->nominal;
            $totalBeban = Rupiah::add($totalBeban, $nom, 2);
            if (isset($rincianBeban[$b->kategori])) {
                $rincianBeban[$b->kategori] = Rupiah::add($rincianBeban[$b->kategori], $nom, 2);
            }
        }

        $labaBersih = Rupiah::sub($labaKotor, $totalBeban, 2);

        return [
            'periode' => ['mulai' => $startDate, 'selesai' => $endDate],
            'total_pendapatan' => $totalPendapatan,
            'total_hpp' => $totalHpp,
            'laba_kotor' => $labaKotor,
            'total_beban' => $totalBeban,
            'rincian_beban' => $rincianBeban,
            'laba_bersih' => $labaBersih,
            'jumlah_transaksi' => $penjualan->count(),
        ];
    }

    /**
     * Hitung Rekapitulasi Kas Harian (KB-04 & KP-07)
     */
    public function getDailyCashSummary(int $idUmkm, string $tanggal): array
    {
        $penjualanTunai = Penjualan::where('id_umkm', $idUmkm)
            ->where('status', 'lunas')
            ->where('metode_bayar', 'TUNAI')
            ->where('tanggal', $tanggal)
            ->sum('total_transaksi');

        $penjualanQris = Penjualan::where('id_umkm', $idUmkm)
            ->where('status', 'lunas')
            ->where('metode_bayar', 'QRIS')
            ->where('tanggal', $tanggal)
            ->sum('total_transaksi');

        $pengeluaranBeban = BebanOperasional::where('id_umkm', $idUmkm)
            ->where('tanggal', $tanggal)
            ->sum('nominal');

        $kasMasukTunai = Rupiah::parse($penjualanTunai);
        $kasKeluar = Rupiah::parse($pengeluaranBeban);
        $sisaKasFisikSistem = Rupiah::sub($kasMasukTunai, $kasKeluar, 2);

        return [
            'tanggal' => $tanggal,
            'penjualan_tunai' => $kasMasukTunai,
            'penjualan_qris' => Rupiah::parse($penjualanQris),
            'total_omzet' => Rupiah::add($kasMasukTunai, Rupiah::parse($penjualanQris), 2),
            'pengeluaran_kas' => $kasKeluar,
            'saldo_kas_sistem' => $sisaKasFisikSistem,
        ];
    }
}
