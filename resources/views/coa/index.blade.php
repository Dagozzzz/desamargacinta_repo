@extends('layouts.app')

@section('title', 'Bagan Akun (COA)')
@section('page_title', 'Akuntansi / Bagan Akun (COA)')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Akuntansi</p>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Bagan Akun Standar (COA)</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar kode akun yang digunakan pada Jurnal Umum dan Buku Besar.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('akuntansi.jurnal.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Jurnal Umum
            </a>
            <a href="{{ route('akuntansi.buku-besar.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Buku Besar
            </a>
            <a href="{{ route('akuntansi.coa.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-900 text-white shadow-sm">
                Bagan Akun (COA)
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Tambah Akun COA -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Akun Baru</h2>
            <form action="{{ route('akuntansi.coa.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kode Akun</label>
                    <input type="text" name="kode_akun" placeholder="Contoh: 1106" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Akun</label>
                    <input type="text" name="nama_akun" placeholder="Contoh: Perlengkapan Toko" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Akun</label>
                    <select name="jenis_akun" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="Aset">Aset</option>
                        <option value="Kewajiban">Kewajiban</option>
                        <option value="Modal">Modal</option>
                        <option value="Pendapatan">Pendapatan</option>
                        <option value="Beban">Beban</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                    Simpan Akun COA
                </button>
            </form>
        </div>

        <!-- Tabel Daftar COA -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                        <tr>
                            <th class="py-4 px-4">Kode Akun</th>
                            <th class="py-4 px-4">Nama Akun</th>
                            <th class="py-4 px-4 text-center">Jenis Akun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($coas as $coa)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $coa->kode_akun }}</td>
                                <td class="py-3 px-4 font-medium text-slate-800">{{ $coa->nama_akun }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $coa->jenis_akun }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
