<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;
use App\Models\BillOfMaterial;
use App\Repositories\Contracts\ProdukRepositoryInterface;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    protected ProdukRepositoryInterface $repo;

    public function __construct(ProdukRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $produks = $this->repo->getPaginated(10, $search);

        return view('produk.index', compact('produks', 'search'));
    }

    public function create()
    {
        // Mengambil data BOM untuk dropdown produk jadi
        $daftarBom = BillOfMaterial::orderBy('nama_bom', 'asc')->get();

        return view('produk.create', compact('daftarBom'));
    }

    public function store(StoreProdukRequest $request)
    {
        $item = $this->repo->create($request->validated());

        return redirect()->route('master.produk.index')
            ->with('success', "Produk '{$item->nama_produk}' berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = $this->repo->findById($id);

        return view('produk.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->repo->findById($id);

        // Mengambil data BOM untuk dropdown edit
        $daftarBom = BillOfMaterial::orderBy('nama_item', 'asc')->get();

        return view('produk.edit', compact('item', 'daftarBom'));
    }

    public function update(UpdateProdukRequest $request, $id)
    {
        $item = $this->repo->update($id, $request->validated());

        return redirect()->route('master.produk.index')
            ->with('success', "Produk '{$item->nama_produk}' berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->repo->delete($id);

        return redirect()->route('master.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
