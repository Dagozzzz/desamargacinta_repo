@extends('layouts.app')

@section('title', 'Tambah Master BOM Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <nav class="flex text-xs text-slate-500 space-x-2" aria-label="Breadcrumb">
            <a href="{{ route('bom.index') }}" class="hover:text-brand-600 transition">Master BOM</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Tambah BOM Baru</span>
        </nav>
        <a href="{{ route('bom.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Master Data Bill of Material (BOM)</h1>
        <p class="text-sm text-slate-500 mt-1">Definisikan item output produksi dan kebutuhan rincian bahan baku (Detail BOM).</p>
    </div>

    <!-- Form Container -->
    <form action="{{ route('bom.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Card 1: Informasi Item BOM -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Header Bill of Material (BOM)</h2>
                    <p class="text-xs text-slate-500">Informasi nama item dan kuantitas standar output yang dihasilkan.</p>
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
                           value="{{ old('nama_item') }}" 
                           placeholder="Contoh: Meja Kayu Mahoni, Pintu Panel Jati, dsb." 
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
                           value="{{ old('kuantitas', '1.00') }}" 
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
                    <div class="relative">
                        <input type="text" 
                               name="satuan" 
                               id="satuan" 
                               list="daftar_satuan"
                               value="{{ old('satuan', 'Unit') }}" 
                               placeholder="Pilih atau ketik satuan (Unit, Pcs, Set, Box, Meter, dll)" 
                               required 
                               class="w-full px-4 py-2.5 rounded-xl border @error('satuan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                        <datalist id="daftar_satuan">
                            <option value="Unit">
                            <option value="Pcs">
                            <option value="Set">
                            <option value="Box">
                            <option value="Kg">
                            <option value="Meter">
                            <option value="Liter">
                        </datalist>
                    </div>
                    @error('satuan')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Card 2: Rincian Bahan Baku (Detail BOM) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                        2
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Rincian Komponen Bahan Baku (Detail BOM)</h2>
                        <p class="text-xs text-slate-500">Spesifikasi bahan baku, kuantitas kebutuhan, dan estimasi biaya satuan.</p>
                    </div>
                </div>

                <!-- Mode Selector Toggle -->
                <div class="inline-flex p-1 bg-slate-100 rounded-xl text-xs font-medium">
                    <label class="flex items-center px-3 py-1.5 rounded-lg cursor-pointer transition has-[:checked]:bg-white has-[:checked]:text-brand-700 has-[:checked]:shadow-sm">
                        <input type="radio" name="detail_mode" value="new" class="sr-only" {{ old('detail_mode', 'new') === 'new' ? 'checked' : '' }} onchange="toggleDetailMode('new')">
                        <i class="fa-solid fa-plus mr-1.5 text-[10px]"></i> Input Komponen Baru
                    </label>
                    <label class="flex items-center px-3 py-1.5 rounded-lg cursor-pointer transition has-[:checked]:bg-white has-[:checked]:text-brand-700 has-[:checked]:shadow-sm">
                        <input type="radio" name="detail_mode" value="existing" class="sr-only" {{ old('detail_mode') === 'existing' ? 'checked' : '' }} onchange="toggleDetailMode('existing')">
                        <i class="fa-solid fa-list mr-1.5 text-[10px]"></i> Pilih Detail BOM Ada
                    </label>
                </div>
            </div>

            <!-- Bagian A: Input Bahan Baku Baru -->
            <div id="section_new_detail" class="space-y-4 {{ old('detail_mode', 'new') === 'existing' ? 'hidden' : '' }}">

                <!-- Quick Pick dari Bahan Baku Master jika ada -->
                @if($daftarBahanBaku->count() > 0)
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-slate-600">
                            <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> <strong>Pintasan:</strong> Pilih dari Master Bahan Baku untuk otomatis mengisi nama, satuan, dan harga:
                        </div>
                        <select id="quick_select_bahan" onchange="autoFillBahanBaku(this)" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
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
                               value="{{ old('nama_bahan_baku') }}" 
                               placeholder="Contoh: Kayu Mahoni Solid, Busa High-Density, dsb." 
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
                               value="{{ old('jumlah_kebutuhan', '1.00') }}" 
                               oninput="hitungTotalBiaya()" 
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
                               list="daftar_satuan_bahan"
                               value="{{ old('satuan_bahan', 'Kg') }}" 
                               placeholder="Satuan kebutuhan bahan (Kg, M3, Lembar, Liter, Pcs)" 
                               class="w-full px-4 py-2.5 rounded-xl border @error('satuan_bahan') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                        <datalist id="daftar_satuan_bahan">
                            <option value="Kg">
                            <option value="M3">
                            <option value="Meter">
                            <option value="Lembar">
                            <option value="Batang">
                            <option value="Liter">
                            <option value="Pcs">
                            <option value="Set">
                        </datalist>
                        @error('satuan_bahan')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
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
                                   oninput="hitungTotalBiaya()" 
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

            <!-- Bagian B: Pilih dari Detail BOM Yang Sudah Ada -->
            <div id="section_existing_detail" class="space-y-4 {{ old('detail_mode') === 'existing' ? '' : 'hidden' }}">
                <div>
                    <label for="id_detail_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Pilih Komponen Detail BOM <span class="text-rose-500">*</span>
                    </label>
                    <select name="id_detail_bom" 
                            id="id_detail_bom" 
                            onchange="showSelectedDetailPreview(this)"
                            class="w-full px-4 py-2.5 rounded-xl border @error('id_detail_bom') border-rose-300 @else border-slate-200 @enderror bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                        <option value="">-- Pilih Komponen Detail BOM --</option>
                        @foreach($daftarDetailBom as $dbom)
                            <option value="{{ $dbom->id_detail_bom }}" 
                                    data-kebutuhan="{{ $dbom->jumlah_kebutuhan }}"
                                    data-satuan="{{ $dbom->satuan }}"
                                    data-harga="{{ $dbom->harga_satuan }}"
                                    data-total="{{ $dbom->total_biaya_bahan }}"
                                    {{ old('id_detail_bom') == $dbom->id_detail_bom ? 'selected' : '' }}>
                                #{{ $dbom->id_detail_bom }} - {{ $dbom->nama_bahan_baku }} ({{ $dbom->jumlah_kebutuhan }} {{ $dbom->satuan }} @ Rp {{ number_format($dbom->harga_satuan, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_detail_bom')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Preview Selected Detail BOM -->
                <div id="preview_existing_detail" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1">
                    <p><strong>Jumlah Kebutuhan:</strong> <span id="prev_kebutuhan">-</span></p>
                    <p><strong>Harga Satuan:</strong> <span id="prev_harga">-</span></p>
                    <p><strong>Total Biaya Bahan:</strong> <span id="prev_total" class="font-bold text-emerald-700">-</span></p>
                </div>
            </div>

        </div>

        <!-- Card 3: Opsional Hubungkan ke Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">
                    3
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Produk Terkait (Opsional)</h2>
                    <p class="text-xs text-slate-500">Anda dapat langsung mendaftarkan produk jadi yang menggunakan BOM ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="nama_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Produk Jadi
                    </label>
                    <input type="text" 
                           name="nama_produk" 
                           id="nama_produk" 
                           value="{{ old('nama_produk') }}" 
                           placeholder="Kosongkan jika belum ada produk jadi" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                    <p class="text-[11px] text-slate-400 mt-1">Akan disimpan ke tabel <code>produk</code> dengan relasi ke BOM ini.</p>
                </div>

                <div>
                    <label for="jumlah_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jumlah Stok Produk Awal
                    </label>
                    <input type="number" 
                           min="0" 
                           name="jumlah_produk" 
                           id="jumlah_produk" 
                           value="{{ old('jumlah_produk', '0') }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-2">
            <a href="{{ route('bom.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Master BOM
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function toggleDetailMode(mode) {
        const secNew = document.getElementById('section_new_detail');
        const secExisting = document.getElementById('section_existing_detail');

        if (mode === 'new') {
            secNew.classList.remove('hidden');
            secExisting.classList.add('hidden');
            document.getElementById('nama_bahan_baku').required = true;
            document.getElementById('jumlah_kebutuhan').required = true;
            document.getElementById('satuan_bahan').required = true;
            document.getElementById('harga_satuan').required = true;
            document.getElementById('id_detail_bom').required = false;
        } else {
            secNew.classList.add('hidden');
            secExisting.classList.remove('hidden');
            document.getElementById('nama_bahan_baku').required = false;
            document.getElementById('jumlah_kebutuhan').required = false;
            document.getElementById('satuan_bahan').required = false;
            document.getElementById('harga_satuan').required = false;
            document.getElementById('id_detail_bom').required = true;
        }
    }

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

    function showSelectedDetailPreview(select) {
        const opt = select.options[select.selectedIndex];
        const preview = document.getElementById('preview_existing_detail');

        if (!opt.value) {
            preview.classList.add('hidden');
            return;
        }

        const kebutuhan = opt.getAttribute('data-kebutuhan');
        const satuan = opt.getAttribute('data-satuan');
        const harga = parseFloat(opt.getAttribute('data-harga')) || 0;
        const total = parseFloat(opt.getAttribute('data-total')) || 0;

        document.getElementById('prev_kebutuhan').textContent = kebutuhan + ' ' + satuan;
        document.getElementById('prev_harga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        document.getElementById('prev_total').textContent = 'Rp ' + total.toLocaleString('id-ID');

        preview.classList.remove('hidden');
    }

    // Hitung saat pertama kali load form
    document.addEventListener('DOMContentLoaded', function() {
        hitungTotalBiaya();
    });
</script>
@endpush
@endsection
