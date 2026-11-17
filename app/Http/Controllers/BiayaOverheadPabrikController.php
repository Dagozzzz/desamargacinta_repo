<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBiayaOverheadPabrikRequest;
use App\Http\Requests\UpdateBiayaOverheadPabrikRequest;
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
        $bopList = $this->repo->getPaginated(10, $search);
        return view('bop.index', compact('bopList', 'search'));
    }

    public function create()
    {
        return view('bop.create');
    }

    public function store(StoreBiayaOverheadPabrikRequest $request)
    {
        $item = $this->repo->create($request->validated());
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
        return view('bop.edit', compact('item'));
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
