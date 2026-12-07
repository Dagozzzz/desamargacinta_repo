<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBiayaOverheadPabrikRequest;
use App\Http\Requests\UpdateBiayaOverheadPabrikRequest;
use App\Models\BillOfMaterial;
use App\Repositories\Contracts\BiayaOverheadPabrikRepositoryInterface;
use Illuminate\Http\Request;

class BiayaOverheadPabrikController extends Controller
{
    protected BiayaOverheadPabrikRepositoryInterface $repo;

    public function __construct(BiayaOverheadPabrikRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $bomId = $request->filled('bom_id') ? (int) $request->input('bom_id') : null;
        $bopList = $this->repo->getPaginated(10, $search, $bomId);
        $boms = BillOfMaterial::orderBy('id', 'desc')->get();
        return view('bop.index', compact('bopList', 'search', 'bomId', 'boms'));
    }

    public function create(Request $request)
    {
        $boms = BillOfMaterial::with(['details', 'produk'])->orderBy('id', 'desc')->get();
        $selectedBomId = $request->query('bom_id');
        return view('bop.create', compact('boms', 'selectedBomId'));
    }

    public function store(StoreBiayaOverheadPabrikRequest $request)
    {
        $item = $this->repo->create($request->validated());

        if ($request->input('redirect_to') === 'biaya_produksi' && $item->bill_of_material_id) {
            return redirect()->route('transaksi.biaya-produksi.index', ['bom_id' => $item->bill_of_material_id])
                             ->with('success', "Komponen BOP '{$item->komponen_biaya}' berhasil ditambahkan ke BOM.");
        }

        return redirect()->route('master.bop.index')
                         ->with('success', "Komponen BOP '{$item->komponen_biaya}' berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = $this->repo->findById($id);
        return view('bop.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->repo->findById($id);
        $boms = BillOfMaterial::with(['details', 'produk'])->orderBy('id', 'desc')->get();
        return view('bop.edit', compact('item', 'boms'));
    }

    public function update(UpdateBiayaOverheadPabrikRequest $request, $id)
    {
        $item = $this->repo->update($id, $request->validated());
        return redirect()->route('master.bop.index')
                         ->with('success', "Komponen BOP '{$item->komponen_biaya}' berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->repo->delete($id);
        return redirect()->route('master.bop.index')
                         ->with('success', 'Komponen BOP berhasil dihapus.');
    }
}
