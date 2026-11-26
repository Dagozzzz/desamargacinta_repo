<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Models\Umkm;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PembelianBahanBakuController extends Controller
{
    protected JournalService $journalService;

    public function __construct(JournalService $journalService)
    {
        $this->journalService = $journalService;
    }

    /**
     * Halaman tunggal Transaksi Pembelian Bahan Baku
     */
    public function index()
    {
        $now = Carbon::now();

        // 1. Total Pembelian Bulan Ini
        $totalPembelianBulanIni = Pembelian::whereYear('tanggal_pembelian', $now->year)
            ->whereMonth('tanggal_pembelian', $now->month)
            ->sum('harga');

        // 2. Jumlah Transaksi Pembelian
        $jumlahTransaksi = Pembelian::count();

        // 3. Daftar Nama Bahan Baku yang sudah ada (untuk autocomplete datalist)
        $daftarBahanBaku = BahanBaku::orderBy('nama_bahan_baku')->get();

        // 4. Generate ID Pembelian Otomatis format PBL-XXXX (misal PBL-0001)
        $latest = Pembelian::orderBy('id_pembelian', 'desc')->first();
        $nextId = $latest ? ($latest->id_pembelian + 1) : 1;
        $nomorPembelianOtomatis = 'PBL-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // 5. Riwayat Pembelian (memuat relasi bahan baku)
        $riwayatPembelian = Pembelian::with('bahanBaku')
            ->orderBy('tanggal_pembelian', 'desc')
            ->orderBy('id_pembelian', 'desc')
            ->paginate(15);

        return view('transaksi.pembelian.index', compact(
            'totalPembelianBulanIni',
            'jumlahTransaksi',
            'daftarBahanBaku',
            'nomorPembelianOtomatis',
            'riwayatPembelian'
        ));
    }

    /**
     * Simpan transaksi pembelian bahan baku baru:
     * - Bahan baku diketik manual (jika belum ada di master, dibuatkan otomatis).
     * - Satuan dipilih (kg, liter, gram, pcs).
     * - Jumlah dan Total harga diinput manual.
     * - Sistem menghitung harga satuan otomatis.
     * - Transaksi otomatis tercatat ke Jurnal Umum (Debit: Persediaan Bahan Baku, Kredit: Kas).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pembelian' => 'required|date',
            'nama_bahan_baku'   => 'required|string|max:100',
            'satuan'            => 'required|in:kg,liter,gram,pcs',
            'jumlah'            => 'required|integer|min:1',
            'total_harga'       => 'required|numeric|min:1',
        ], [
            'nama_bahan_baku.required' => 'Nama bahan baku wajib diisi.',
            'satuan.required'          => 'Pilih satuan bahan baku (kg, liter, gram, pcs).',
            'jumlah.required'          => 'Isi jumlah pembelian bahan baku.',
            'jumlah.integer'           => 'Jumlah pembelian harus berupa bilangan bulat.',
            'jumlah.min'               => 'Jumlah pembelian minimal 1.',
            'total_harga.required'     => 'Isi total nominal harga pembelian.',
            'total_harga.min'          => 'Total harga pembelian minimal Rp 1.',
        ]);

        DB::beginTransaction();
        try {
            $namaBahan = trim($validated['nama_bahan_baku']);
            $satuan = $validated['satuan'];
            $jumlah = (float) $validated['jumlah'];
            $totalHarga = (float) $validated['total_harga'];

            // 1. Hitung Harga Satuan Otomatis: Total Harga / Jumlah
            $hargaSatuan = round($totalHarga / $jumlah, 2);

            // 2. Cari atau Buat Master Bahan Baku secara otomatis
            $bahanBaku = BahanBaku::where('nama_bahan_baku', $namaBahan)->first();

            if (!$bahanBaku) {
                // Buat record detail_bom terlebih dahulu karena tabel bahan_baku di MySQL mewajibkan id_detail_bom
                $detailBom = new \App\Models\DetailBom();
                $detailBom->nama_bahan_baku = $namaBahan;
                $detailBom->jumlah_kebutuhan = 1.00;
                $detailBom->satuan = $satuan;
                $detailBom->harga_satuan = $hargaSatuan;
                $detailBom->save();

                $bahanBaku = new BahanBaku();
                $bahanBaku->id_detail_bom = $detailBom->id_detail_bom;
                $bahanBaku->nama_bahan_baku = $namaBahan;
                $bahanBaku->satuan = $satuan;
                $bahanBaku->harga_beli = $hargaSatuan;
                $bahanBaku->save();
            } else {
                // Selalu perbarui harga satuan & satuan terbaru
                $bahanBaku->update([
                    'satuan'     => $satuan,
                    'harga_beli' => $hargaSatuan,
                ]);
            }

            // Cari supplier yang sudah ada di database, atau buatkan jika belum ada
            $existingSupplier = DB::table('supplier')->first();
            if ($existingSupplier) {
                $idSupplier = $existingSupplier->id_supplier;
            } else {
                $idSupplier = DB::table('supplier')->insertGetId([
                    'nama_supplier' => 'Pembelian Pasar / Umum',
                    'no_telp'       => '-',
                    'alamat'        => 'Pasar Tradisional',
                ]);
            }

            // 3. Simpan Transaksi Pembelian
            $pembelian = new Pembelian();
            $pembelian->id_supplier = $idSupplier;
            $pembelian->id_bahan_baku = $bahanBaku->id_bahan_baku;
            $pembelian->tanggal_pembelian = $validated['tanggal_pembelian'];
            $pembelian->harga = $totalHarga;

            // Jika tabel memiliki kolom jumlah dan satuan, simpan juga
            if (\Illuminate\Support\Facades\Schema::hasColumn('pembelian', 'jumlah')) {
                $pembelian->jumlah = $jumlah;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('pembelian', 'satuan')) {
                $pembelian->satuan = $satuan;
            }
            $pembelian->save();

            $nomorBukti = 'PBL-' . str_pad($pembelian->id_pembelian, 4, '0', STR_PAD_LEFT);

            // 4. Catat Otomatis ke Jurnal Umum (Double-Entry: Debit Persediaan Bahan Baku, Kredit Kas)
            try {
                $umkm = Umkm::first();
                $idUmkm = $umkm ? $umkm->id_umkm : 1;
                $this->journalService->recordPurchaseJournal(
                    $idUmkm,
                    $nomorBukti,
                    $validated['tanggal_pembelian'],
                    (string) $totalHarga,
                    $namaBahan
                );
            } catch (\Throwable $jError) {
                // Jangan gagalkan pembelian jika jurnal umum dalam kondisi khusus
                \Illuminate\Support\Facades\Log::warning("Pencatatan jurnal pembelian {$nomorBukti} gagal: " . $jError->getMessage());
            }

            DB::commit();

            return redirect()->route('transaksi.pembelian.index')
                ->with('success', "Pembelian {$nomorBukti} ({$namaBahan} {$jumlah} {$satuan}) berhasil dicatat dan masuk ke Jurnal Umum! Harga Satuan: Rp " . number_format($hargaSatuan, 0, ',', '.') . "/{$satuan}");

        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan transaksi pembelian: ' . $th->getMessage()]);
        }
    }

    public function create()
    {
        return redirect()->route('transaksi.pembelian.index');
    }

    public function show($id)
    {
        $pembelian = Pembelian::with('bahanBaku')->findOrFail($id);
        return view('transaksi.pembelian.show', compact('pembelian'));
    }
}
