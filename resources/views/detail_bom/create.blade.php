@extends('layouts.app')

@section('title', 'Tambah Detail BOM Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <nav class="flex text-xs text-slate-500 space-x-2" aria-label="Breadcrumb">
            <a href="{{ route('detail-bom.index') }}" class="hover:text-brand-600 transition">Master Detail BOM</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Tambah Baru</span>
        </nav>
        <a href="{{ route('detail-bom.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Master Detail BOM</h1>
        <p class="text-sm text-slate-500 mt-1">Definisikan komponen bahan baku yang dapat dipakai oleh formula BOM.</p>
    </div>

    <!-- Form Container -->
    <form action="{{ route('detail-bom.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf

        <!-- Quick Pick Bahan Baku -->
        @if($daftarBahanBaku->count() > 0)
            <div class="p-3.5 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-slate-600">
                    <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Pilih dari Master Bahan Baku:
                </div>
                <select onchange="autoFillBahan(this)" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">-- Pilih Master Bahan Baku --</option>
                    @foreach($daftarBahanBaku as $bb)
                        <option value="{{ $bb->id_bahan_baku }}" 
                                data-nama="{{ $bb->nama_bahan_baku }}" 
                                data-satuan="{{ $bb->satuan }}" 
                                data-harga="{{ $bb->harga_beli }}">
                            {{ $bb->nama_bahan_baku }} ({{ $bb->satuan }}) - Rp {{ number_format($bb->harga_beli, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="space-y-4">
            <!-- Nama Bahan Baku -->
            <div>
                <label for="nama_bahan_baku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Bahan Baku <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama_bahan_baku" 
                       id="nama_bahan_baku" 
                       value="{{ old('nama_bahan_baku') }}" 
                       required 
                       placeholder="Contoh: Kayu Mahoni Solid, Busa High-Density, Cat Duco" 
                       class="w-full px-4 py-2.5 rounded-xl border @error('nama_bahan_baku') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                @error('nama_bahan_baku')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Jumlah Kebutuhan -->
                <div>
                    <label for="jumlah_kebutuhan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jumlah Kebutuhan <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="0.01" 
                           min="0.01" 
                           name="jumlah_kebutuhan" 
                           id="jumlah_kebutuhan" 
                           value="{{ old('jumlah_kebutuhan', '1.00') }}" 
                           oninput="hitungTotal()" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('jumlah_kebutuhan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('jumlah_kebutuhan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan -->
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="satuan" 
                           id="satuan" 
                           value="{{ old('satuan', 'Kg') }}" 
                           list="daftar_satuan"
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('satuan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    <datalist id="daftar_satuan">
                        <option value="Kg">
                        <option value="M3">
                        <option value="Meter">
                        <option value="Lembar">
                        <option value="Liter">
                        <option value="Pcs">
                    </datalist>
                    @error('satuan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Harga Satuan -->
            <div>
                <label for="harga_satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Harga Satuan (Rp) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                        Rp
                    </div>
                    <input type="number" 
                           step="0.01" 
                           min="0" 
                           name="harga_satuan" 
                           id="harga_satuan" 
                           value="{{ old('harga_satuan', '0') }}" 
                           oninput="hitungTotal()" 
                           required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('harga_satuan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                </div>
                @error('harga_satuan')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Live Calculated Total Biaya Bahan -->
            <div>
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                    Total Biaya Bahan Baku (Derived Attribute in ERD)
                </label>
                <div class="flex items-center h-[42px] px-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-mono font-bold text-base">
                    <span id="display_total">Rp 0</span>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('detail-bom.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Detail BOM
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function autoFillBahan(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;

        const nama = opt.getAttribute('data-nama');
        const satuan = opt.getAttribute('data-satuan');
        const harga = opt.getAttribute('data-harga');

        if (nama) document.getElementById('nama_bahan_baku').value = nama;
        if (satuan) document.getElementById('satuan').value = satuan;
        if (harga) document.getElementById('harga_satuan').value = harga;

        hitungTotal();
    }

    function hitungTotal() {
        const qty = parseFloat(document.getElementById('jumlah_kebutuhan').value) || 0;
        const harga = parseFloat(document.getElementById('harga_satuan').value) || 0;
        const total = qty * harga;

        document.getElementById('display_total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endpush
@endsection
