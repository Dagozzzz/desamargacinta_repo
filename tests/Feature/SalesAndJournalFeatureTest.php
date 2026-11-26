<?php

namespace Tests\Feature;

use App\Models\JurnalUmum;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Services\JournalService;
use App\Services\SalesService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// TC-POS, TC-ACC, AK-04, AB-04, AB-05: Pengujian Transaksi Penjualan, Idempotensi Offline & Penjurnalan
class SalesAndJournalFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected SalesService $salesService;
    protected JournalService $journalService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->journalService = new JournalService();
        $this->salesService = new SalesService($this->journalService);
    }

    /**
     * TC-POS-01: Penjualan Berhasil, Penomoran TRX Aman Balapan & Jurnal Terbit Berimbang (KF-012, KF-019, AB-05)
     */
    public function test_create_sale_records_transaction_and_balanced_journals(): void
    {
        $kasir = User::where('email', 'bu_sinta@gmail.com')->first();
        $jus = Produk::where('nama_produk', 'Jus Honje 250ml')->first();

        $sale = $this->salesService->createSale([
            'id_umkm' => 1,
            'id_user' => $kasir->id_user,
            'client_uuid' => '550e8400-e29b-41d4-a716-446655440000',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => '10000.00',
            'items' => [
                ['id_produk' => $jus->id_produk, 'jumlah_produk' => 2, 'harga_satuan' => '5000.00']
            ],
        ]);

        $this->assertNotNull($sale);
        $this->assertEquals('10000.00', (string) $sale->total_transaksi);
        $this->assertEquals('0.00', (string) $sale->kembalian);
        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{4}$/', $sale->nomor_transaksi);

        // Verifikasi Jurnal Umum Penjualan & HPP Terbit Berimbang (AB-05)
        $journals = JurnalUmum::where('nomor_bukti', $sale->nomor_transaksi)->get();
        $this->assertCount(4, $journals); // Debit Kas, Kredit Pendapatan, Debit HPP, Kredit Persediaan

        $totalDebit = $journals->sum('debit');
        $totalKredit = $journals->sum('kredit');
        $this->assertEquals($totalDebit, $totalKredit);
    }

    /**
     * TC-POS-02: Idempotensi Sinkronisasi Offline (AK-04, ERR-OFF-02)
     * Mengirim ulang dengan client_uuid yang sama TIDAK BOLEH membuat duplikasi nomor struk
     */
    public function test_offline_sync_idempotency_with_client_uuid(): void
    {
        $kasir = User::where('email', 'bu_sinta@gmail.com')->first();
        $jus = Produk::where('nama_produk', 'Jus Honje 250ml')->first();
        $uuid = 'offline-uuid-v4-test-1234';

        // Panggilan pertama
        $sale1 = $this->salesService->createSale([
            'id_umkm' => 1,
            'id_user' => $kasir->id_user,
            'client_uuid' => $uuid,
            'metode_bayar' => 'TUNAI',
            'items' => [
                ['id_produk' => $jus->id_produk, 'jumlah_produk' => 1, 'harga_satuan' => '5000.00']
            ],
        ]);

        // Panggilan kedua dengan UUID yang sama (koneksi retry / klik ganda)
        $sale2 = $this->salesService->createSale([
            'id_umkm' => 1,
            'id_user' => $kasir->id_user,
            'client_uuid' => $uuid,
            'metode_bayar' => 'TUNAI',
            'items' => [
                ['id_produk' => $jus->id_produk, 'jumlah_produk' => 1, 'harga_satuan' => '5000.00']
            ],
        ]);

        $this->assertEquals($sale1->id_penjualan, $sale2->id_penjualan);
        $this->assertEquals($sale1->nomor_transaksi, $sale2->nomor_transaksi);
        $this->assertEquals(1, Penjualan::where('client_uuid', $uuid)->count());
    }

    /**
     * TC-POS-03: Pembatalan Transaksi (Void) Menerbitkan Jurnal Pembalik (AB-04, AB-05, AK-06)
     */
    public function test_void_sale_reverses_journal_and_records_audit(): void
    {
        $pemilik = User::where('email', 'bu_ani@gmail.com')->first();
        $jus = Produk::where('nama_produk', 'Jus Honje 250ml')->first();

        $sale = $this->salesService->createSale([
            'id_umkm' => 1,
            'id_user' => $pemilik->id_user,
            'client_uuid' => 'void-uuid-test-5678',
            'metode_bayar' => 'TUNAI',
            'items' => [
                ['id_produk' => $jus->id_produk, 'jumlah_produk' => 1, 'harga_satuan' => '5000.00']
            ],
        ]);

        $void = $this->salesService->voidSale($sale->id_penjualan, 'Salah input item pesanan oleh pembeli', $pemilik);

        $this->assertNotNull($void);
        $this->assertEquals('void', $sale->fresh()->status);

        // Verifikasi Jurnal Pembalik Diterbitkan
        $reverseJournals = JurnalUmum::where('nomor_bukti', "VOID-{$sale->nomor_transaksi}")->get();
        $this->assertNotEmpty($reverseJournals);
        $this->assertEquals($reverseJournals->sum('debit'), $reverseJournals->sum('kredit'));
    }
}
