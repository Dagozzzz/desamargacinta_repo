<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\BillOfMaterial;
use App\Http\Requests\StoreBahanBakuRequest;
use App\Http\Requests\UpdateBahanBakuRequest;
use App\Repositories\Contracts\BahanBakuRepositoryInterface;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    protected BahanBakuRepositoryInterface $repo;

    public function __construct(BahanBakuRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Menampilkan daftar master bahan baku.
     */
    



public function index(Request $request)
{
    $search = $request->input('search');

    $query = BillOfMaterial::with(['produk', 'details']);

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('kode_bom', 'like', '%' . $search . '%')
              ->orWhere('nama_bom', 'like', '%' . $search . '%')
              ->orWhereHas('details', function ($detailQuery) use ($search) {
                  $detailQuery->where(
                      'nama_bahan_baku',
                      'like',
                      '%' . $search . '%'
                  );
              });
        });
    }

    $daftarBOM = $query
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('bahan_baku.index', compact(
        'daftarBOM',
        'search'
    ));
}


    /**
     * Form tambah bahan baku.
     * Dropdown mengambil nama BOM dari tabel bills_of_material.
     */
    public function create()
    {
        $daftarBahanBaku = BillOfMaterial::orderBy('nama_bom', 'asc')
            ->get(['id', 'nama_bom']);

        return view('bahan_baku.create', compact('daftarBahanBaku'));
    }

    /**
     * Menyimpan bahan baku.
     */
    public function store(StoreBahanBakuRequest $request)
    {
        $item = $this->repo->create($request->validated());

        return redirect()->route('master.bahan-baku.index')
            ->with('success', "Bahan Baku '{$item->nama_bahan_baku}' berhasil ditambahkan.");
    }

    public function show($id)
    {
        $item = $this->repo->findById($id);

        return view('bahan_baku.show', compact('item'));
    }

    public function edit($id)
    {
        $item = $this->repo->findById($id);

        return view('bahan_baku.edit', compact('item'));
    }

    public function update(UpdateBahanBakuRequest $request, $id)
    {
        $item = $this->repo->update($id, $request->validated());

        return redirect()->route('master.bahan-baku.index')
            ->with('success', "Bahan Baku '{$item->nama_bahan_baku}' berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->repo->delete($id);

        return redirect()->route('master.bahan-baku.index')
            ->with('success', 'Bahan Baku berhasil dihapus.');
    }
}
