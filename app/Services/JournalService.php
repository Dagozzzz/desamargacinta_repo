<?php

namespace App\Services;

use App\Exceptions\JournalException;
use App\Models\Coa;
use App\Models\JurnalUmum;
use App\Models\Umkm;
use App\Support\Rupiah;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Implementasi KF-019, AB-05, G-02, ERR-ACC-01, ERR-ACC-02: Layanan Jurnal Umum Double-Entry
class JournalService
{
    /**
     * Catat pasangan jurnal berimbang ke tabel jurnal_umum
     * @param int $idUmkm
     * @param string $nomorBukti
     * @param string $tanggal Format YYYY-MM-DD
     * @param array $entries Array pasangan [['kode_akun' => '1101', 'keterangan' => '...', 'debit' => 1000, 'kredit' => 0], ...]
     */
    public function recordBalancedJournal(int $idUmkm, string $nomorBukti, string $tanggal, array $entries): array
    {
        if (empty($entries)) {
            throw new JournalException('Baris jurnal tidak boleh kosong.', 'ERR-ACC-01', 500);
        }

        $totalDebit = '0.00';
        $totalKredit = '0.00';
        $validAccounts = Coa::pluck('kode_akun')->toArray();

        foreach ($entries as $entry) {
            $kode = $entry['kode_akun'] ?? '';
            if (!in_array($kode, $validAccounts, true)) {
                throw new JournalException("Kode akun {$kode} tidak terdaftar di COA.", 'ERR-ACC-02', 500);
            }

            $debit = Rupiah::parse($entry['debit'] ?? 0);
            $kredit = Rupiah::parse($entry['kredit'] ?? 0);

            $totalDebit = Rupiah::add($totalDebit, $debit, 2);
            $totalKredit = Rupiah::add($totalKredit, $kredit, 2);
        }

        // ERR-ACC-01: Jumlah debit wajib sama persis dengan jumlah kredit
        if (Rupiah::compare($totalDebit, $totalKredit, 2) !== 0) {
            throw new JournalException(
                "Jurnal tidak seimbang! Total Debit: Rp{$totalDebit}, Total Kredit: Rp{$totalKredit}.",
                'ERR-ACC-01',
                500
            );
        }

        $inserted = [];
        foreach ($entries as $entry) {
            $inserted[] = JurnalUmum::create([
                'id_umkm' => $idUmkm,
                'tanggal' => $tanggal,
                'nomor_bukti' => $nomorBukti,
                'kode_akun' => $entry['kode_akun'],
                'keterangan' => $entry['keterangan'] ?? 'Pencatatan transaksi',
                'debit' => Rupiah::parse($entry['debit'] ?? 0),
                'kredit' => Rupiah::parse($entry['kredit'] ?? 0),
            ]);
        }

        return $inserted;
    }

    /**
     * Buat Jurnal Penjualan Tunai / QRIS dan Jurnal HPP (AB-05 / KF-019)
     * Debit 1101/1102 Kas/QRIS, Kredit 4101 Pendapatan Penjualan
     * Debit 5101 HPP, Kredit 1104 Persediaan Barang Jadi
     */
    public function recordSalesJournal(int $idUmkm, string $nomorTransaksi, string $tanggal, string $totalNominal, string $totalHpp, string $metodeBayar = 'TUNAI'): void
    {
        $akunKas = ($metodeBayar === 'QRIS') ? '1102' : '1101';
        $keteranganKas = ($metodeBayar === 'QRIS') ? 'Penerimaan Penjualan QRIS' : 'Penerimaan Penjualan Tunai';

        $entries = [
            // 1. Pengakuan Pendapatan
            [
                'kode_akun' => $akunKas,
                'keterangan' => "{$keteranganKas} - {$nomorTransaksi}",
                'debit' => $totalNominal,
                'kredit' => '0.00',
            ],
            [
                'kode_akun' => '4101',
                'keterangan' => "Pendapatan Penjualan Produk - {$nomorTransaksi}",
                'debit' => '0.00',
                'kredit' => $totalNominal,
            ],
        ];

        // 2. Pengakuan Beban Pokok Penjualan (HPP) jika total HPP > 0
        if (Rupiah::compare($totalHpp, '0', 2) > 0) {
            $entries[] = [
                'kode_akun' => '5101',
                'keterangan' => "Beban HPP Penjualan - {$nomorTransaksi}",
                'debit' => $totalHpp,
                'kredit' => '0.00',
            ];
            $entries[] = [
                'kode_akun' => '1104',
                'keterangan' => "Pengurangan Persediaan Barang Jadi - {$nomorTransaksi}",
                'debit' => '0.00',
                'kredit' => $totalHpp,
            ];
        }

        $this->recordBalancedJournal($idUmkm, $nomorTransaksi, $tanggal, $entries);
    }

    /**
     * Buat Jurnal Pengeluaran Beban Operasional Fleksibel (KF-014, KF-015, AB-05)
     * Debit 6xxx Beban Terkait, Kredit 1101 Kas
     */
    public function recordExpenseJournal(int $idUmkm, string $nomorBukti, string $tanggal, string $kodeAkunBeban, string $nominal, string $keterangan): void
    {
        $entries = [
            [
                'kode_akun' => $kodeAkunBeban,
                'keterangan' => $keterangan,
                'debit' => $nominal,
                'kredit' => '0.00',
            ],
            [
                'kode_akun' => '1101',
                'keterangan' => "Pembayaran Beban Kas - {$keterangan}",
                'debit' => '0.00',
                'kredit' => $nominal,
            ],
        ];

        $this->recordBalancedJournal($idUmkm, $nomorBukti, $tanggal, $entries);
    }

    /**
     * Buat Jurnal Pembelian Bahan Baku Tunai (AB-05 / KF-019)
     * Debit 1105 Persediaan Bahan Baku (atau 1201), Kredit 1101 Kas Toko / Tunai
     */
    public function recordPurchaseJournal(int $idUmkm, string $nomorBukti, string $tanggal, string $nominal, string $namaBahan): void
    {
        // Cari akun persediaan bahan baku (1105 atau 1201)
        $akunBahan = Coa::where('kode_akun', '1105')->exists() ? '1105' : (Coa::where('kode_akun', '1201')->exists() ? '1201' : '1104');

        $entries = [
            [
                'kode_akun'  => $akunBahan,
                'keterangan' => "Pembelian Bahan Baku - {$namaBahan} ({$nomorBukti})",
                'debit'      => $nominal,
                'kredit'     => '0.00',
            ],
            [
                'kode_akun'  => '1101',
                'keterangan' => "Kas Keluar Pembelian Bahan Baku - {$namaBahan} ({$nomorBukti})",
                'debit'      => '0.00',
                'kredit'     => $nominal,
            ],
        ];

        $this->recordBalancedJournal($idUmkm, $nomorBukti, $tanggal, $entries);
    }

    /**
     * Buat Jurnal Pembalik untuk Transaksi Retur/Void (AB-04, AB-05, G-02)
     * Membalik seluruh posisi Debit dan Kredit transaksi asal
     */
    public function reverseJournalForVoid(int $idUmkm, string $nomorTransaksiAsal, string $nomorBuktiVoid, string $alasan): void
    {
        $originalJournals = JurnalUmum::where('id_umkm', $idUmkm)
            ->where('nomor_bukti', $nomorTransaksiAsal)
            ->get();

        if ($originalJournals->isEmpty()) {
            return;
        }

        $reverseEntries = [];
        foreach ($originalJournals as $orig) {
            $reverseEntries[] = [
                'kode_akun' => $orig->kode_akun,
                'keterangan' => "PEMBALIK VOID [{$alasan}]: " . $orig->keterangan,
                'debit' => (string) $orig->kredit, // Posisi dibalik
                'kredit' => (string) $orig->debit,
            ];
        }

        $this->recordBalancedJournal($idUmkm, $nomorBuktiVoid, Carbon::now()->toDateString(), $reverseEntries);
    }
}
