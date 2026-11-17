@extends('layouts.app')

@section('title', 'Edit Master BOM - ' . $bom->nama_item)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <nav class="flex text-xs text-slate-500 space-x-2" aria-label="Breadcrumb">
            <a href="{{ route('bom.index') }}" class="hover:text-brand-600 transition">Master BOM</a>
            <span>/</span>
            <a href="{{ route('bom.show', $bom->id_bom) }}" class="hover:text-brand-600 transition">{{ $bom->nama_item }}</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Edit</span>
        </nav>
        <a href="{{ route('bom.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Master Data Bill of Material (BOM)</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui formula BOM #{{ $bom->id_bom }} dan rincian kebutuhan bahan baku terkait.</p>
    </div>

    <!-- Form Container -->
    <form action="{{ route('bom.update', $bom->id_bom) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Card 1: Informasi Item BOM -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Header Bill of Material (BOM)</h2>
                    <p class="text-xs text-slate-500">ID BOM: #{{ $bom->id_bom }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Nama Item -->
                <div class="md:col-span-3">
                    <label for="nama_item" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Item BOM <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_item" 
                           id="nama_item" 
                           value="{{ old('nama_item', $bom->nama_item) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('nama_item') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('nama_item')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kuantitas -->
                <div>
                    <label for="kuantitas" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kuantitas Output <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="0.01" 
                           min="0.01" 
                           name="kuantitas" 
                           id="kuantitas" 
                           value="{{ old('kuantitas', $bom->kuantitas) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('kuantitas') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('kuantitas')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan -->
                <div class="md:col-span-2">
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan Output <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="satuan" 
                           id="satuan" 
                           value="{{ old('satuan', $bom->satuan) }}" 
                           list="daftar_satuan"
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('satuan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    <datalist id="daftar_satuan">
                        <option value="Unit">
                        <option value="Pcs">
                        <option value="Set">
                        <option value="Box">
                        <option value="Kg">
                        <option value="Meter">
                    </datalist>
                    @error('satuan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Card 2: Rincian Bahan Baku (Detail BOM) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                    2
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Rincian Komponen Bahan Baku (Detail BOM)</h2>
                    <p class="text-xs text-slate-500">ID Detail BOM: #{{ $bom->id_detail_bom }}</p>
                </div>
            </div>

            <!-- Quick Auto-Fill jika ada bahan baku -->
            @if($daftarBahanBaku->count() > 0)
                <div class="p-3.5 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-600">
                        <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Ganti isi dengan memilih dari Master Bahan Baku:
                    </div>
                    <select onchange="autoFillBahanBaku(this)" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Nama Bahan Baku -->
                <div class="md:col-span-2">
                    <label for="nama_bahan_baku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Bahan Baku <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_bahan_baku" 
                           id="nama_bahan_baku" 
                           value="{{ old('nama_bahan_baku', $bom->detailBom ? $bom->detailBom->nama_bahan_baku : '') }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('nama_bahan_baku') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('nama_bahan_baku')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                           value="{{ old('jumlah_kebutuhan', $bom->detailBom ? $bom->detailBom->jumlah_kebutuhan : '1.00') }}" 
                           oninput="hitungTotalBiaya()" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('jumlah_kebutuhan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('jumlah_kebutuhan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan Bahan -->
                <div>
                    <label for="satuan_bahan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan Bahan Baku <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="satuan_bahan" 
                           id="satuan_bahan" 
                           value="{{ old('satuan_bahan', $bom->detailBom ? $bom->detailBom->satuan : '') }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border @error('satuan_bahan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    @error('satuan_bahan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Satuan -->
                <div>
                    <label for="harga_satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Harga Satuan Bahan (Rp) <span class="text-rose-500">*</span>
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
                               value="{{ old('harga_satuan', $bom->detailBom ? $bom->detailBom->harga_satuan : '0') }}" 
                               oninput="hitungTotalBiaya()" 
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('harga_satuan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    </div>
                    @error('harga_satuan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kalkulasi Total Biaya Bahan (Derived Attribute in ERD) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                        Total Biaya Bahan Baku (Kalkulasi ERD)
                    </label>
                    <div class="flex items-center h-[42px] px-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-mono font-bold text-base">
                        <span id="display_total_biaya">Rp 0</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Formula: Jumlah Kebutuhan &times; Harga Satuan</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-2">
            <a href="{{ route('bom.show', $bom->id_bom) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function autoFillBahanBaku(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;

        const nama = opt.getAttribute('data-nama');
        const satuan = opt.getAttribute('data-satuan');
        const harga = opt.getAttribute('data-harga');

        if (nama) document.getElementById('nama_bahan_baku').value = nama;
        if (satuan) document.getElementById('satuan_bahan').value = satuan;
        if (harga) document.getElementById('harga_satuan').value = harga;

        hitungTotalBiaya();
    }

    function hitungTotalBiaya() {
        const qty = parseFloat(document.getElementById('jumlah_kebutuhan').value) || 0;
        const harga = parseFloat(document.getElementById('harga_satuan').value) || 0;
        const total = qty * harga;

        document.getElementById('display_total_biaya').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function() {
        hitungTotalBiaya();
    });
</script>
@endpush
@endsection
