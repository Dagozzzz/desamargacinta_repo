@extends('layouts.app')

@php $btklId = $item->id_btkl ?? $item->id_btk; @endphp

@section('title', 'Edit Tenaga Kerja - #' . $btklId)
@section('page_title', 'Master Data / 4. Biaya Tenaga Kerja Langsung (BTKL) / Edit')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.btkl.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BTKL
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Tarif Tenaga Kerja #{{ $btklId }}</h1>
        <p class="text-sm text-slate-500 mt-1">Hubungkan dengan formula BOM dan perbarui alokasi jam kerja serta tarif upah.</p>
    </div>

    <form action="{{ route('master.btkl.update', $btklId) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        @include('partials.bom-selector', [
            'boms' => $boms,
            'selectedBomId' => old('bill_of_material_id', $item->bill_of_material_id ?? ''),
            'accent' => 'purple',
            'targetType' => 'btkl',
        ])

        <div class="space-y-4">
            <div>
                <label for="pekerja" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Pekerjaan / Posisi Pekerja <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="pekerja" 
                       id="pekerja" 
                       value="{{ old('pekerja', $item->pekerja) }}" 
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jam_kerja" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alokasi Jam Kerja (Jam) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="1" 
                           min="1" 
                           name="jam_kerja" 
                           id="jam_kerja" 
                           value="{{ old('jam_kerja', (int) ($item->jam_kerja ?: 1)) }}" 
                           oninput="hitungEstimasiBtklEdit()"
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                </div>

                <div>
                    <label for="tarif_per_jam" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tarif Upah Per Jam Kerja (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               step="1" 
                               min="1" 
                               name="tarif_per_jam" 
                               id="tarif_per_jam" 
                               value="{{ old('tarif_per_jam', (int) ($item->tarif_per_jam ?: 1)) }}" 
                               oninput="hitungEstimasiBtklEdit()"
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-between">
                <span class="text-xs font-semibold text-purple-800">Total BTKL Per Batch BOM (Jam &times; Tarif):</span>
                <span id="total_btkl_edit_preview" class="text-base font-extrabold font-mono text-purple-900">
                    Rp {{ number_format((float) $item->total_btkl, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.btkl.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function hitungEstimasiBtklEdit() {
        const jam = parseFloat(document.getElementById('jam_kerja')?.value) || 0;
        const tarif = parseFloat(document.getElementById('tarif_per_jam')?.value) || 0;
        const total = jam * tarif;
        const preview = document.getElementById('total_btkl_edit_preview');
        if (preview) {
            preview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
    document.addEventListener('DOMContentLoaded', hitungEstimasiBtklEdit);
</script>
@endpush
@endsection
