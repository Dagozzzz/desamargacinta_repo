<?php

namespace App\Services;

use App\Exceptions\SalesTransactionException;
use App\Models\AuditLog;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\PenomoranTransaksiHarian;
use App\Models\Produk;
use App\Models\User;
use App\Models\VoidTransaksi;
use App\Support\Rupiah;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// Implementasi KF-010, KF-011, KF-012, AK-04, AB-04 & ERR-POS, ERR-OFF: Layanan Penjualan POS Kasir
class SalesService
{
    protected JournalService $journalService;

    public function __construct(JournalService $journalService)
    {
        $this->journalService = $journalService;
    }

    /**
     * Terbitkan Nomor Struk Format TRX-YYYYMMDD-NNNN secara aman dari race condition (KF-012, ERR-POS-09)
     */
    public function generateTransactionNumber(int $idUmkm, ?string $tanggal = null): string
    {
        $tgl = $tanggal ? Carbon::parse($tanggal)->toDateString() : Carbon::now()->toDateString();
        $dateCode = Carbon::parse($tgl)->format('Ymd');

        return DB::transaction(function () use ($idUmkm, $tgl, $dateCode) {
            $record = PenomoranTransaksiHarian::where('id_umkm', $idUmkm)
                ->where('tanggal', $tgl)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                $record = PenomoranTransaksiHarian::create([
                    'id_umkm' => $idUmkm,
                    'tanggal' => $tgl,
                    'nomor_terakhir' => 1,
                ]);
                $nextNum = 1;
            } else {
                $nextNum = $record->nomor_terakhir + 1;
                $record->update(['nomor_terakhir' => $nextNum]);
            }

            $padded = str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
            return "INV-{$dateCode}-{$padded}";
        }, 3);
    }

    /**
     * Simpan Transaksi Penjualan Lengkap (Idempoten via client_uuid untuk kasir offline)
     * @param array $data [id_umkm, client_uuid, items, metode_bayar, uang_diterima, id_pelanggan, id_user, tanggal]
     */
    public function createSale(array $data): Penjualan
    {
        $clientUuid = $data['client_uuid'] ?? null;

        // Idempotensi Kasir Offline (AK-04, ERR-OFF-02): Jika client_uuid sudah ada, kembalikan transaksi lama
        if ($clientUuid) {
            $existing = Penjualan::where('client_uuid', $clientUuid)->with('detailPenjualan.produk')->first();
            if ($existing) {
                return $existing;
            }
        }

        $items = $data['items'] ?? [];
        if (empty($items)) {
            throw new SalesTransactionException('Pilih barang dulu dengan mengetuk foto produk.', 'ERR-POS-01', 422);
        }

        $idUmkm = (int) $data['id_umkm'];
        $idUser = (int) $data['id_user'];
        $metodeBayar = strtoupper($data['metode_bayar'] ?? 'TUNAI');
        $tanggal = $data['tanggal'] ?? Carbon::now()->toDateString();

        return DB::transaction(function () use ($idUmkm, $idUser, $metodeBayar, $tanggal, $clientUuid, $items, $data) {
            $nomorTransaksi = $this->generateTransactionNumber($idUmkm, $tanggal);

            $totalTransaksi = '0.00';
            $totalHpp = '0.00';
            $processedItems = [];

            foreach ($items as $item) {
                $produk = Produk::where('id_produk', $item['id_produk'] ?? null)->lockForUpdate()->first();
                if (!$produk || $produk->status_aktif === false) {
                    throw new SalesTransactionException(
                        'Produk ' . ($produk->nama_produk ?? 'Pilihan') . ' sudah tidak aktif dijual.',
                        'ERR-POS-03',
                        422
                    );
                }

                $qty = Rupiah::parse($item['jumlah_produk'] ?? 1);
                $stokTersedia = (float) ($produk->stok ?? $produk->jumlah_produk ?? 0);
                if ($stokTersedia < (float) $qty) {
                    throw new SalesTransactionException(
                        "Stok produk '{$produk->nama_produk}' tidak mencukupi (tersedia: " . rtrim(rtrim(number_format($stokTersedia, 2, ',', '.'), '0'), ',') . ').',
                        'ERR-POS-04',
                        422
                    );
                }

                // Otomatis ambil harga jual dari Master Produk Jadi
                $hargaMaster = (float) ($produk->harga_jual ?? 0);
                $hargaSatuan = $hargaMaster > 0
                    ? Rupiah::parse($hargaMaster)
                    : Rupiah::parse($item['harga_satuan'] ?? 0);

                $rawHpp = $produk->hpp_terakhir
                    ?? \App\Models\BiayaProduksi::where('id_produk', $produk->id_produk)->orderByDesc('id_biaya_produksi')->value('hpp_per_unit')
                    ?? 0;
                $hppSatuan = Rupiah::parse($rawHpp); // A-10 snapshot

                $subtotal = Rupiah::mul($qty, $hargaSatuan, 2);
                $subtotalHpp = Rupiah::mul($qty, $hppSatuan, 2);

                $totalTransaksi = Rupiah::add($totalTransaksi, $subtotal, 2);
                $totalHpp = Rupiah::add($totalHpp, $subtotalHpp, 2);

                // Pengurangan stok & jumlah_produk pada Master Produk Jadi secara otomatis (A-06)
                $stokBaru = max(0, $stokTersedia - (float) $qty);
                $produk->update([
                    'stok'          => $stokBaru,
                    'jumlah_produk' => (int) round($stokBaru),
                ]);

                $processedItems[] = [
                    'id_produk' => $produk->id_produk,
                    'jumlah_produk' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'hpp_satuan' => $hppSatuan,
                    'subtotal' => $subtotal,
                ];
            }

            // Validasi Uang Tunai (ERR-POS-02)
            $uangDiterima = isset($data['uang_diterima']) ? Rupiah::parse($data['uang_diterima']) : $totalTransaksi;
            $kembalian = '0.00';

            if ($metodeBayar === 'TUNAI') {
                if (Rupiah::compare($uangDiterima, $totalTransaksi, 2) < 0) {
                    $selisih = Rupiah::sub($totalTransaksi, $uangDiterima, 2);
                    throw new SalesTransactionException(
                        'Uang kurang Rp' . Rupiah::format($selisih, false),
                        'ERR-POS-02',
                        422
                    );
                }
                $kembalian = Rupiah::sub($uangDiterima, $totalTransaksi, 2);
            }

            $penjualan = Penjualan::create([
                'id_umkm' => $idUmkm,
                'nomor_transaksi' => $nomorTransaksi,
                'client_uuid' => $clientUuid,
                'tanggal' => $tanggal,
                'total_transaksi' => $totalTransaksi,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'metode_bayar' => $metodeBayar,
                'status' => 'lunas',
                'id_pelanggan' => $data['id_pelanggan'] ?? null,
                'id_user' => $idUser,
            ]);

            foreach ($processedItems as $pi) {
                DetailPenjualan::create(array_merge($pi, ['id_penjualan' => $penjualan->id_penjualan]));
            }

            // Otomatisasi Penjurnalan Akuntansi Double-Entry (KF-019, AB-05)
            $this->journalService->recordSalesJournal(
                $idUmkm,
                $penjualan->nomor_transaksi,
                $tanggal,
                $totalTransaksi,
                $totalHpp,
                $metodeBayar
            );

            return $penjualan->load('detailPenjualan.produk');
        }, 3);
    }

    /**
     * Pembatalan Transaksi Penjualan (Retur / Void) (AB-04, AK-06, G-02, ERR-POS-08)
     */
    public function voidSale(int $idPenjualan, string $alasanVoid, User $user): VoidTransaksi
    {
        $alasan = trim($alasanVoid);
        if (empty($alasan)) {
            throw new SalesTransactionException('Tulis alasan pembatalan.', 'ERR-POS-08', 422);
        }

        return DB::transaction(function () use ($idPenjualan, $alasan, $user) {
            $penjualan = Penjualan::where('id_penjualan', $idPenjualan)->lockForUpdate()->first();
            if (!$penjualan) {
                throw new SalesTransactionException('Transaksi tidak ditemukan.', 'ERR-POS-08', 404);
            }

            if ($penjualan->status === 'void') {
                throw new SalesTransactionException('Transaksi ini sudah dibatalkan sebelumnya.', 'ERR-POS-08', 422);
            }

            // Tandai status penjualan menjadi void (AB-04)
            $penjualan->update(['status' => 'void']);

            // Kembalikan stok produk (A-06)
            foreach ($penjualan->detailPenjualan as $detail) {
                $detail->produk()->increment('stok', (float) $detail->jumlah_produk);
            }

            // Catat ke tabel audit void (AK-06)
            $void = VoidTransaksi::create([
                'id_penjualan' => $penjualan->id_penjualan,
                'nomor_transaksi_rujukan' => $penjualan->nomor_transaksi,
                'alasan_void' => $alasan,
                'waktu_void' => now(),
                'id_user' => $user->id_user,
            ]);

            // Buat Jurnal Pembalik otomatis (AB-05)
            $this->journalService->reverseJournalForVoid(
                $penjualan->id_umkm,
                $penjualan->nomor_transaksi,
                "VOID-{$penjualan->nomor_transaksi}",
                $alasan
            );

            // Audit log keamanan
            AuditLog::create([
                'id_umkm' => $penjualan->id_umkm,
                'id_user' => $user->id_user,
                'aksi' => 'VOID_TRANSAKSI',
                'rincian' => [
                    'nomor_transaksi' => $penjualan->nomor_transaksi,
                    'total_transaksi' => (string) $penjualan->total_transaksi,
                    'alasan' => $alasan,
                ],
                'ip_address' => request()->ip() ?? '127.0.0.1',
            ]);

            return $void;
        }, 3);
    }
}
