<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use Illuminate\Http\Request;

class CoaController extends Controller
{
    public function index()
    {
        $coas = Coa::orderBy('kode_akun', 'asc')->get();
        return view('coa.index', compact('coas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_akun'  => 'required|string|max:10|unique:coa,kode_akun',
            'nama_akun'  => 'required|string|max:100',
            'jenis_akun' => 'required|in:Aset,Kewajiban,Modal,Pendapatan,Beban',
        ]);

        Coa::create($validated);

        return redirect()->route('akuntansi.coa.index')
            ->with('success', "Akun {$validated['kode_akun']} - {$validated['nama_akun']} berhasil ditambahkan.");
    }
}
