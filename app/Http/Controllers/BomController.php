<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\DetailBom;
use App\Models\BahanBaku;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    /**
     * Menampilkan daftar Master Data Bill of Material (BOM)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Bom::with(['detailBom', 'produk']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_item', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhereHas('detailBom', function ($sub) use ($search) {
                      $sub->where('nama_bahan_baku', 'like', "%{$search}%")
                          ->orWhere('satuan', 'like', "%{$search}%");
                  })
                  ->orWhereHas('produk', function ($sub) use ($search) {
                      $sub->where('nama_produk', 'like', "%{$search}%");
                  });
            });
        }

        $boms = $query->orderBy('id_bom', 'desc')->paginate(10)->withQueryString();

        // Ringkasan statistik untuk dashboard card
        $totalBom = Bom::count();
        $totalDetailBom = DetailBom::count();
        $totalProdukTerhubung = Produk::whereNotNull('id_bom')->count();

        return view('bom.index', compact('boms', 'search', 'totalBom', 'totalDetailBom', 'totalProdukTerhubung'));
    }

    /**
     * Menampilkan form untuk membuat BOM baru
     */
    public function create()
    {
        // Ambil daftar bahan baku dan detail bom yang sudah ada sebagai referensi input
        $daftarBahanBaku = BahanBaku::all();
        $daftarDetailBom = DetailBom::orderBy('id_detail_bom', 'desc')->get();

        return view('bom.create', compact('daftarBahanBaku', 'daftarDetailBom'));
    }

    /**
     * Menyimpan BOM baru beserta Detail BOM ke database
     */
    public function store(Request $request)
    {
        $mode = $request->input('detail_mode', 'new');

        $rules = [
            'nama_item' => 'required|string|max:100',
            'kuantitas' => 'required|numeric|min:0.01',
            'satuan'    => 'required|string|max:30',
        ];

        if ($mode === 'existing') {
            $rules['id_detail_bom'] = 'required|exists:detail_bom,id_detail_bom';
        } else {
            $rules['nama_bahan_baku']  = 'required|string|max:100';
            $rules['jumlah_kebutuhan'] = 'required|numeric|min:0.01';
            $rules['satuan_bahan']     = 'required|string|max:30';
            $rules['harga_satuan']     = 'required|numeric|min:0';
        }

        // Validasi opsional produk terkait
        if ($request->filled('nama_produk')) {
            $rules['nama_produk']   = 'string|max:100';
            $rules['jumlah_produk'] = 'nullable|integer|min:0';
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            // 1. Tentukan id_detail_bom
            if ($mode === 'existing') {
                $detailBomId = $validated['id_detail_bom'];
            } else {
                $detailBom = DetailBom::create([
                    'nama_bahan_baku'  => $validated['nama_bahan_baku'],
                    'jumlah_kebutuhan' => $validated['jumlah_kebutuhan'],
                    'satuan'           => $validated['satuan_bahan'],
                    'harga_satuan'     => $validated['harga_satuan'],
                ]);
                $detailBomId = $detailBom->id_detail_bom;
            }

            // 2. Simpan Master BOM
            $bom = Bom::create([
                'id_detail_bom' => $detailBomId,
                'nama_item'     => $validated['nama_item'],
                'kuantitas'     => $validated['kuantitas'],
                'satuan'        => $validated['satuan'],
            ]);

            // 3. Simpan Produk jika diisi
            if ($request->filled('nama_produk')) {
                Produk::create([
                    'id_bom'        => $bom->id_bom,
                    'nama_produk'   => $request->input('nama_produk'),
                    'jumlah_produk' => (int) $request->input('jumlah_produk', 0),
                ]);
            }

            DB::commit();

            return redirect()->route('bom.index')->with('success', "Master BOM '{$bom->nama_item}' berhasil ditambahkan.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan BOM: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan rincian BOM
     */
    public function show($id)
    {
        $bom = Bom::with(['detailBom', 'produk'])->findOrFail($id);

        return view('bom.show', compact('bom'));
    }

    /**
     * Menampilkan form edit BOM
     */
    public function edit($id)
    {
        $bom = Bom::with('detailBom')->findOrFail($id);
        $daftarBahanBaku = BahanBaku::all();
        $daftarDetailBom = DetailBom::orderBy('id_detail_bom', 'desc')->get();

        return view('bom.edit', compact('bom', 'daftarBahanBaku', 'daftarDetailBom'));
    }

    /**
     * Memperbarui data BOM dan Detail BOM
     */
    public function update(Request $request, $id)
    {
        $bom = Bom::findOrFail($id);

        $rules = [
            'nama_item' => 'required|string|max:100',
            'kuantitas' => 'required|numeric|min:0.01',
            'satuan'    => 'required|string|max:30',

            // Rincian Detail BOM
            'nama_bahan_baku'  => 'required|string|max:100',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
            'satuan_bahan'     => 'required|string|max:30',
            'harga_satuan'     => 'required|numeric|min:0',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            // 1. Update Detail BOM terkait
            if ($bom->detailBom) {
                $bom->detailBom->update([
                    'nama_bahan_baku'  => $validated['nama_bahan_baku'],
                    'jumlah_kebutuhan' => $validated['jumlah_kebutuhan'],
                    'satuan'           => $validated['satuan_bahan'],
                    'harga_satuan'     => $validated['harga_satuan'],
                ]);
            } else {
                $newDetail = DetailBom::create([
                    'nama_bahan_baku'  => $validated['nama_bahan_baku'],
                    'jumlah_kebutuhan' => $validated['jumlah_kebutuhan'],
                    'satuan'           => $validated['satuan_bahan'],
                    'harga_satuan'     => $validated['harga_satuan'],
                ]);
                $bom->id_detail_bom = $newDetail->id_detail_bom;
            }

            // 2. Update Master BOM
            $bom->update([
                'nama_item' => $validated['nama_item'],
                'kuantitas' => $validated['kuantitas'],
                'satuan'    => $validated['satuan'],
            ]);

            DB::commit();

            return redirect()->route('bom.index')->with('success', "Master BOM '{$bom->nama_item}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui BOM: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus Master BOM
     */
    public function destroy($id)
    {
        $bom = Bom::with('produk')->findOrFail($id);

        // Periksa apakah BOM sedang digunakan oleh tabel Produk (Foreign Key Check)
        if ($bom->produk->count() > 0) {
            $namaProduk = $bom->produk->pluck('nama_produk')->implode(', ');
            return redirect()->route('bom.index')->with('error', "BOM tidak dapat dihapus karena masih digunakan oleh Produk: {$namaProduk}. Hapus atau ubah relasi produk terlebih dahulu.");
        }

        try {
            DB::beginTransaction();

            $namaItem = $bom->nama_item;
            $detailBomId = $bom->id_detail_bom;

            // Hapus record BOM
            $bom->delete();

            // Cek apakah detail_bom ini masih dipakai oleh BOM lain atau Bahan Baku
            $dipakaiBomLain = Bom::where('id_detail_bom', $detailBomId)->exists();
            $dipakaiBahanBaku = BahanBaku::where('id_detail_bom', $detailBomId)->exists();

            if (!$dipakaiBomLain && !$dipakaiBahanBaku) {
                DetailBom::where('id_detail_bom', $detailBomId)->delete();
            }

            DB::commit();

            return redirect()->route('bom.index')->with('success', "Master BOM '{$namaItem}' berhasil dihapus.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('bom.index')->with('error', 'Gagal menghapus BOM: ' . $e->getMessage());
        }
    }
}
