<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillOfMaterialRequest;
use App\Http\Requests\UpdateBillOfMaterialRequest;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Repositories\Contracts\BillOfMaterialRepositoryInterface;
use Illuminate\Http\Request;

class BillOfMaterialController extends Controller
{
    protected BillOfMaterialRepositoryInterface $bomRepository;

    public function __construct(BillOfMaterialRepositoryInterface $bomRepository)
    {
        $this->bomRepository = $bomRepository;
    }

    /**
     * Tampilkan daftar Master Data BOM
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $boms = $this->bomRepository->getPaginated(10, $search);

        $totalBom = $this->bomRepository->getAll()->count();

        return view('bill_of_material.index', compact('boms', 'search', 'totalBom'));
    }

    /**
     * Tampilkan form pembuatan BOM baru
     */
    public function create()
    {
        $kodeBom = $this->bomRepository->generateKodeBOM();
        $daftarProduk = Produk::all();
        $daftarBahanBaku = BahanBaku::all();

        return view('bill_of_material.create', compact('kodeBom', 'daftarProduk', 'daftarBahanBaku'));
    }

    /**
     * Simpan BOM baru menggunakan Repository
     */
    public function store(StoreBillOfMaterialRequest $request)
    {
        try {
            $bom = $this->bomRepository->create($request->validated());

            return redirect()->route('master.bill-of-material.index')
                             ->with('success', "Master BOM '{$bom->nama_bom}' ({$bom->kode_bom}) berhasil ditambahkan.");
        } catch (\Throwable $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan BOM: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail BOM
     */
    public function show($id)
    {
        $bom = $this->bomRepository->findById($id);

        return view('bill_of_material.show', compact('bom'));
    }

    /**
     * Tampilkan form edit BOM
     */
    public function edit($id)
    {
        $bom = $this->bomRepository->findById($id);
        $daftarProduk = Produk::all();
        $daftarBahanBaku = BahanBaku::all();

        return view('bill_of_material.edit', compact('bom', 'daftarProduk', 'daftarBahanBaku'));
    }

    /**
     * Perbarui data BOM menggunakan Repository
     */
    public function update(UpdateBillOfMaterialRequest $request, $id)
    {
        try {
            $bom = $this->bomRepository->update($id, $request->validated());

            return redirect()->route('master.bill-of-material.index')
                             ->with('success', "Master BOM '{$bom->nama_bom}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal memperbarui BOM: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data BOM
     */
    public function destroy($id)
    {
        try {
            $bom = $this->bomRepository->findById($id);
            $nama = $bom->nama_bom;

            $this->bomRepository->delete($id);

            return redirect()->route('master.bill-of-material.index')
                             ->with('success', "Master BOM '{$nama}' berhasil dihapus.");
        } catch (\Throwable $e) {
            return redirect()->route('master.bill-of-material.index')
                             ->with('error', 'Gagal menghapus BOM: ' . $e->getMessage());
        }
    }
}
