<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\DetailPembelian;
use App\Models\JurnalUmum;
use App\Models\Pembelian;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    /**
     * Generate nomor pembelian otomatis format PBL-0001.
     */
    private function generateNomorPembelian(): string
    {
        $last = Pembelian::orderBy('id_pembelian', 'desc')->first();
        $nextNumber = $last ? ($last->id_pembelian + 1) : 1;
        return 'PBL-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Halaman utama Transaksi Pembelian Bahan Baku (tanpa supplier, multi-item, auto jurnal).
     */
    public function index()
    {
        $nextNomor = $this->generateNomorPembelian();

        $pembelians = Pembelian::with('detailPembelian')
            ->orderBy('id_pembelian', 'desc')
            ->paginate(15);

        $totalPembelianBulanIni = Pembelian::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->sum('total_biaya');

        $jumlahTransaksi = Pembelian::count();

        return view('pembelian.index', compact(
            'nextNomor',
            'pembelians',
            'totalPembelianBulanIni',
            'jumlahTransaksi'
        ));
    }

    /**
     * Simpan transaksi pembelian multi-item & catat otomatis ke Jurnal Umum.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'                  => 'required|date',
            'items'                    => 'required|array|min:1',
            'items.*.nama_bahan_baku'  => 'required|string|max:150',
            'items.*.jumlah'           => 'required|numeric|min:0.01',
            'items.*.satuan'           => 'required|in:kg,liter,gram,pcs',
            'items.*.total_harga'      => 'required|numeric|min:0',
        ], [
            'items.required'                   => 'Minimal harus ada 1 bahan baku yang diinput.',
            'items.*.nama_bahan_baku.required' => 'Nama bahan baku wajib diisi.',
            'items.*.jumlah.required'          => 'Jumlah pembelian wajib diisi.',
            'items.*.satuan.required'          => 'Satuan wajib dipilih.',
            'items.*.total_harga.required'     => 'Total harga wajib diisi.',
        ]);

        $pembelian = DB::transaction(function () use ($validated) {
            $idUmkm = Umkm::defaultId();
            $nomorPembelian = $this->generateNomorPembelian();
            $totalBiaya = collect($validated['items'])->sum(fn ($item) => (float) $item['total_harga']);

            $pembelian = Pembelian::create([
                'id_umkm'         => $idUmkm,
                'id_supplier'     => null, // Beli langsung di pasar tanpa supplier
                'nomor_pembelian' => $nomorPembelian,
                'tanggal'         => $validated['tanggal'],
                'total_biaya'     => $totalBiaya,
                'keterangan'      => 'Pembelian bahan baku pasar (manual)',
            ]);

            foreach ($validated['items'] as $item) {
                $jumlah = (float) $item['jumlah'];
                $subtotal = (float) $item['total_harga'];
                $hargaSatuan = $jumlah > 0 ? round($subtotal / $jumlah, 2) : 0;

                DetailPembelian::create([
                    'id_pembelian'    => $pembelian->id_pembelian,
                    'id_bahan_baku'   => null,
                    'nama_bahan_baku' => $item['nama_bahan_baku'],
                    'satuan'          => $item['satuan'],
                    'jumlah'          => $jumlah,
                    'harga_beli'      => $hargaSatuan,
                    'subtotal'        => $subtotal,
                ]);
            }

            // Otomatis catat ke Jurnal Umum (Debit 1105 Persediaan Bahan Baku, Kredit 1101 Kas Toko / Tunai)
            if ($totalBiaya > 0) {
                Coa::firstOrCreate(['kode_akun' => '1105'], ['nama_akun' => 'Persediaan Bahan Baku', 'jenis_akun' => 'Aset']);
                Coa::firstOrCreate(['kode_akun' => '1101'], ['nama_akun' => 'Kas Toko / Tunai', 'jenis_akun' => 'Aset']);

                JurnalUmum::create([
                    'id_umkm'     => $idUmkm,
                    'tanggal'     => $validated['tanggal'],
                    'nomor_bukti' => $nomorPembelian,
                    'kode_akun'   => '1105',
                    'keterangan'  => 'Pembelian Bahan Baku ' . $nomorPembelian,
                    'debit'       => $totalBiaya,
                    'kredit'      => 0.00,
                ]);

                JurnalUmum::create([
                    'id_umkm'     => $idUmkm,
                    'tanggal'     => $validated['tanggal'],
                    'nomor_bukti' => $nomorPembelian,
                    'kode_akun'   => '1101',
                    'keterangan'  => 'Pembayaran Kas Pembelian ' . $nomorPembelian,
                    'debit'       => 0.00,
                    'kredit'      => $totalBiaya,
                ]);
            }

            return $pembelian;
        });

        return redirect()->route('transaksi.pembelian.index')
            ->with('success', "Pembelian {$pembelian->nomor_pembelian} berhasil disimpan dan otomatis tercatat ke Jurnal Umum.");
    }
}
