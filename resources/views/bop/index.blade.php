@extends('layouts.app')

@section('title', 'Master Data Biaya Overhead Pabrik (BOP)')
@section('page_title', 'Master Data / 5. Biaya Overhead Pabrik (BOP)')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Biaya Overhead Pabrik (BOP)</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar estimasi komponen biaya tidak langsung manufaktur (listrik, utilitas, pemeliharaan).</p>
        </div>
        <a href="{{ route('master.bop.create') }}" class="inline-flex items-center px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <i class="fa-solid fa-microphone mr-2"></i> Tambah / Voice Input
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('master.bop.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari komponen biaya overhead / kode BOM / nama BOM..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
            </div>
            @isset($boms)
                <select name="bom_id" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
                    <option value="">Semua BOM</option>
                    @foreach($boms as $bom)
                        <option value="{{ $bom->id }}" {{ ($bomId ?? null) == $bom->id ? 'selected' : '' }}>
                            {{ $bom->kode_bom }} — {{ $bom->nama_bom }}
                        </option>
                    @endforeach
                </select>
            @endisset
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-4 px-4 text-center w-20">ID</th>
                        <th class="py-4 px-4">Sumber Formula BOM</th>
                        <th class="py-4 px-4">Nama Komponen Biaya Overhead</th>
                        <th class="py-4 px-4 text-center">Jenis</th>
                        <th class="py-4 px-4 text-right">Total Estimasi Biaya (Rp)</th>
                        <th class="py-4 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bopList as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-700">
                                #{{ $item->id_bop }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($item->billOfMaterial)
                                    <a href="{{ route('master.bill-of-material.show', $item->billOfMaterial->id) }}"
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                                        <i class="fa-solid fa-sitemap mr-1.5 text-[10px]"></i>
                                        {{ $item->billOfMaterial->kode_bom }} — {{ $item->billOfMaterial->nama_bom }}
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        Belum dikaitkan ke BOM
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <i class="fa-solid fa-bolt text-rose-500 mr-2"></i>
                                {{ $item->komponen_biaya }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ ($item->jenis_biaya ?? 'variabel') === 'tetap' ? 'bg-slate-100 text-slate-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($item->jenis_biaya ?? 'variabel') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700">
                                Rp {{ number_format((float) $item->total_biaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <a href="{{ route('master.bop.show', $item->id_bop) }}" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 inline-flex items-center justify-center transition">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('master.bop.edit', $item->id_bop) }}" class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>
                                    <form action="{{ route('master.bop.destroy', $item->id_bop) }}" method="POST" onsubmit="return confirm('Hapus komponen BOP ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                Belum ada data biaya overhead pabrik.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bopList->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $bopList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
