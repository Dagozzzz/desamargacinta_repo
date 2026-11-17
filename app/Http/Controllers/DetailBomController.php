<?php

namespace App\Http\Controllers;

use App\Models\DetailBom;
use App\Models\BahanBaku;
use App\Models\Bom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailBomController extends Controller
{
    /**
     * Menampilkan daftar Master Detail BOM
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DetailBom::with(['bom', 'bahanBaku']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan_baku', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        $detailBoms = $query->orderBy('id_detail_bom', 'desc')->paginate(10)->withQueryString();

        $totalDetailBom = DetailBom::count();
        $totalBiayaKeseluruhan = DetailBom::all()->sum('total_biaya_bahan');

        return view('detail_bom.index', compact('detailBoms', 'search', 'totalDetailBom', 'totalBiayaKeseluruhan'));
    }

    /**
     * Form tambah Detail BOM
     */
    public function create()
    {
        $daftarBahanBaku = BahanBaku::all();
        return view('detail_bom.create', compact('daftarBahanBaku'));
    }

    /**
     * Simpan Detail BOM baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan_baku'  => 'required|string|max:100',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
            'satuan'           => 'required|string|max:30',
            'harga_satuan'     => 'required|numeric|min:0',
        ]);

        DetailBom::create($validated);

        return redirect()->route('detail-bom.index')->with('success', "Detail BOM '{$validated['nama_bahan_baku']}' berhasil ditambahkan.");
    }

    /**
     * Form edit Detail BOM
     */
    public function edit($id)
    {
        $detailBom = DetailBom::findOrFail($id);
        return view('detail_bom.edit', compact('detailBom'));
    }

    /**
     * Update Detail BOM
     */
    public function update(Request $request, $id)
    {
        $detailBom = DetailBom::findOrFail($id);

        $validated = $request->validate([
            'nama_bahan_baku'  => 'required|string|max:100',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
            'satuan'           => 'required|string|max:30',
            'harga_satuan'     => 'required|numeric|min:0',
        ]);

        $detailBom->update($validated);

        return redirect()->route('detail-bom.index')->with('success', "Detail BOM '{$detailBom->nama_bahan_baku}' berhasil diperbarui.");
    }

    /**
     * Hapus Detail BOM
     */
    public function destroy($id)
    {
        $detailBom = DetailBom::with(['bom', 'bahanBaku'])->findOrFail($id);

        if ($detailBom->bom->count() > 0) {
            $namaBom = $detailBom->bom->pluck('nama_item')->implode(', ');
            return redirect()->route('detail-bom.index')->with('error', "Detail BOM tidak dapat dihapus karena masih digunakan oleh BOM: {$namaBom}.");
        }

        if ($detailBom->bahanBaku->count() > 0) {
            return redirect()->route('detail-bom.index')->with('error', "Detail BOM tidak dapat dihapus karena masih terhubung dengan master Bahan Baku.");
        }

        $nama = $detailBom->nama_bahan_baku;
        $detailBom->delete();

        return redirect()->route('detail-bom.index')->with('success', "Detail BOM '{$nama}' berhasil dihapus.");
    }
}
