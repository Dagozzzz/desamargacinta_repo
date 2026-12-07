@extends('layouts.app')

@section('title', 'Edit Biaya Overhead - #' . $item->id_bop)
@section('page_title', 'Master Data / 5. Biaya Overhead Pabrik (BOP) / Edit')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bop.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BOP
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Biaya Overhead #{{ $item->id_bop }}</h1>
        <p class="text-sm text-slate-500 mt-1">Hubungkan dengan formula BOM dan perbarui komponen serta estimasi biaya overhead pabrik.</p>
    </div>

    <form action="{{ route('master.bop.update', $item->id_bop) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        @include('partials.bom-selector', [
            'boms' => $boms,
            'selectedBomId' => old('bill_of_material_id', $item->bill_of_material_id ?? ''),
            'accent' => 'rose',
            'targetType' => 'bop',
        ])

        <div class="space-y-4">
            <div>
                <label for="komponen_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Komponen Biaya Overhead <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="komponen_biaya" 
                       id="komponen_biaya" 
                       value="{{ old('komponen_biaya', $item->komponen_biaya) }}" 
                       maxlength="20"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').slice(0, 20)"
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jenis_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Biaya Overhead
                    </label>
                    <select name="jenis_biaya" id="jenis_biaya" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
                        <option value="variabel" {{ old('jenis_biaya', $item->jenis_biaya ?? 'variabel') === 'variabel' ? 'selected' : '' }}>Biaya Variabel (per Batch / Produksi)</option>
                        <option value="tetap" {{ old('jenis_biaya', $item->jenis_biaya) === 'tetap' ? 'selected' : '' }}>Biaya Tetap (Penyusutan / Sewa)</option>
                    </select>
                </div>

                <div>
                    <label for="total_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Total Estimasi Biaya (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               step="1" 
                               min="0" 
                               onkeydown="if(['-','+','e','E','.',','].includes(event.key)) event.preventDefault()"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                               name="total_biaya" 
                               id="total_biaya" 
                               value="{{ old('total_biaya', $item->total_biaya) }}" 
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.bop.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>

</div>
@endsection
