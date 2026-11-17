<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBiayaTenagaKerjaRequest;
use App\Http\Requests\UpdateBiayaTenagaKerjaRequest;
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
        $btkList = $this->repo->getPaginated(10, $search);
        return view('btkl.index', compact('btkList', 'search'));
    }

    public function create()
    {
        return view('btkl.create');
    }

    public function store(StoreBiayaTenagaKerjaRequest $request)
    {
        $item = $this->repo->create($request->validated());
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
        return view('btkl.edit', compact('item'));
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
