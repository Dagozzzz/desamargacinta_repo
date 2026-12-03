<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBiayaTenagaKerjaRequest;
use App\Http\Requests\UpdateBiayaTenagaKerjaRequest;
use App\Models\BillOfMaterial;
use App\Repositories\Contracts\BiayaTenagaKerjaRepositoryInterface;
use Illuminate\Http\Request;

class BiayaTenagaKerjaController extends Controller
{
    protected BiayaTenagaKerjaRepositoryInterface $repo;

    public function __construct(BiayaTenagaKerjaRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $bomId = $request->filled('bom_id') ? (int) $request->input('bom_id') : null;
        $btkList = $this->repo->getPaginated(10, $search, $bomId);
        $boms = BillOfMaterial::orderBy('id', 'desc')->get();
        return view('btkl.index', compact('btkList', 'search', 'bomId', 'boms'));
    }

    public function create(Request $request)
    {
        $boms = BillOfMaterial::with(['details', 'produk'])->orderBy('id', 'desc')->get();
        $selectedBomId = $request->query('bom_id');
        return view('btkl.create', compact('boms', 'selectedBomId'));
    }

    public function store(StoreBiayaTenagaKerjaRequest $request)
    {
        $item = $this->repo->create($request->validated());

        if ($request->input('redirect_to') === 'biaya_produksi' && $item->bill_of_material_id) {
            return redirect()->route('transaksi.biaya-produksi.index', ['bom_id' => $item->bill_of_material_id])
                             ->with('success', "Data Tenaga Kerja '{$item->pekerja}' berhasil ditambahkan ke BOM.");
        }

        return redirect()->route('master.btkl.index')
                         ->with('success', "Data Tenaga Kerja '{$item->pekerja}' berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = $this->repo->findById($id);
        return view('btkl.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->repo->findById($id);
        $boms = BillOfMaterial::with(['details', 'produk'])->orderBy('id', 'desc')->get();
        return view('btkl.edit', compact('item', 'boms'));
    }

    public function update(UpdateBiayaTenagaKerjaRequest $request, $id)
    {
        $item = $this->repo->update($id, $request->validated());
        return redirect()->route('master.btkl.index')
                         ->with('success', "Data Tenaga Kerja '{$item->pekerja}' berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->repo->delete($id);
        return redirect()->route('master.btkl.index')
                         ->with('success', 'Data Tenaga Kerja berhasil dihapus.');
    }
}
