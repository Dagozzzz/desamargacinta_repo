@extends('layouts.app')

@section('title', 'Tambah Master BOM Baru')
@section('page_title', 'Master Data / Bill of Material (BOM) / Tambah Baru')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Bar Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('master.bill-of-material.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BOM
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Master Data Bill of Material (BOM)</h1>
        <p class="text-sm text-slate-500 mt-1">Definisikan spesifikasi header produk dan daftar komponen bahan baku yang dibutuhkan secara dinamis.</p>
    </div>

    <form action="{{ route('master.bill-of-material.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- SECTION 1: HEADER BOM -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-sm">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Header Bill of Material</h2>
                    <p class="text-xs text-slate-500">Informasi utama formula BOM dan produk jadi terkait.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Kode BOM -->
                <div>
                    <label for="kode_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode BOM <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="kode_bom" 
                           id="kode_bom" 
                           value="{{ old('kode_bom', $kodeBom) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Nama Formula BOM -->
                <div class="md:col-span-2">
                    <label for="nama_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_bom" 
                           id="nama_bom" 
                           value="{{ old('nama_bom') }}" 
                           placeholder="Contoh: Coconut Oil, Jus Honje" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Relasi Produk Jadi -->
                <!-- <div>
                    <label for="id_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Produk Jadi Terkait
                    </label>
                    <select name="id_produk" id="id_produk" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">-- Pilih Produk Jadi (Opsional) --</option>
                        @foreach($daftarProduk as $prod)
                            <option value="{{ $prod->id_produk }}" {{ old('id_produk') == $prod->id_produk ? 'selected' : '' }}>
                                {{ $prod->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div> -->

                <!-- Kuantitas Output -->
                <div>
                    <label for="kuantitas" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kuantitas Standar Output <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="1" 
                           min="" 
                           name="kuantitas" 
                           id="kuantitas" 
                           value="{{ old('kuantitas', '') }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Satuan Output -->
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan Output <span class="text-rose-500">*</span>
                    </label>
                    <select
                    name="satuan"
                    id="satuan"
                    required
                    class="w-full p-2.5 border rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="">-- Pilih Satuan --</option>
                    <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                    <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kg</option>
                    <option value="Box" {{ old('satuan') == 'Box' ? 'selected' : '' }}>Box</option>
                </select>
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-3">
                    <label for="keterangan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Keterangan Tambahan
                    </label>
                    <textarea name="keterangan" id="keterangan" rows="2" placeholder="Catatan teknis formula atau spesifikasi produksi..." class="w-full px-4 py-2 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">{{ old('keterangan') }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 2: DETAIL KOMPONEN BAHAN BAKU (DINAMIS) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">
                        2
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Rincian Komponen Bahan Baku (Detail BOM)</h2>
                        <p class="text-xs text-slate-500">Kelola daftar kebutuhan komponen material secara dinamis.</p>
                    </div>
                </div>

                <button type="button" 
                        onclick="tambahBarisKomponen()" 
                        class="inline-flex items-center px-3.5 py-2 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold transition">
                    <i class="fa-solid fa-plus mr-1.5"></i> Tambah Komponen
                </button>
            </div>

            <!-- Table Komponen Dinamis -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600" id="tabel_komponen">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                        <tr>
                            <th class="py-3 px-3 w-10 text-center">#</th>
                            <th class="py-3 px-3 min-w-[220px]">Bahan Baku / Komponen</th>
                            <th class="py-3 px-3 w-28 text-center">Kebutuhan</th>
                            <th class="py-3 px-3 w-24 text-center">Satuan</th>
                            <th class="py-3 px-3 w-36 text-right">Harga Satuan (Rp)</th>
                            <th class="py-3 px-3 w-36 text-right">Subtotal (Rp)</th>
                            <th class="py-3 px-3 w-12 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="komponen_container" class="divide-y divide-slate-100">
                        <!-- Default 1 Row jika belum ada -->
                        <tr class="komponen-row" data-index="0">
                            <td class="py-3 px-3 text-center font-medium text-slate-400 row-number">
                                1
                            </td>
                            <td class="py-3 px-3">
                                <div class="space-y-1.5">
                                    @if($daftarBahanBaku->count() > 0)
                                        <!-- <select onchange="pilihMasterBahan(this, 0)" class="w-full px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 mb-1">
                                            <option value="">-- Pilih dari Master Bahan Baku --</option>
                                            @foreach($daftarBahanBaku as $bb)
                                                <option value="{{ $bb->id_bahan_baku }}" 
                                                        data-nama="{{ $bb->nama_bahan_baku }}" 
                                                        data-satuan="{{ $bb->satuan }}" 
                                                        data-harga="{{ $bb->harga_beli }}">
                                                    {{ $bb->nama_bahan_baku }} ({{ $bb->satuan }}) - Rp {{ number_format($bb->harga_beli, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select> -->
                                    @endif
                                    <input type="hidden" name="components[0][id_bahan_baku]" id="id_bahan_0" value="">
                                    <input type="text" 
                                           name="components[0][nama_bahan_baku]" 
                                           id="nama_bahan_0" 
                                           placeholder="Nama komponen bahan..." 
                                           required 
                                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-brand-500">
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <input type="number" 
                                       step="1" 
                                       min="1" 
                                       name="components[0][jumlah_kebutuhan]" 
                                       id="qty_0" 
                                       value="1" 
                                       oninput="hitungBaris(0)" 
                                       required 
                                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-brand-500">
                            </td>
                            <td class="py-3 px-3 text-center">
                                <select
                                       name="components[0][satuan]" 
                                       id="satuan_0" 
                                       required 
                                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs focus:outline-none focus:ring-1 focus:ring-brand-500">
                                        <option value="">-- Pilih Satuan --</option>
                                        <option value="Gr" {{ old('components.0.satuan') == 'Gr' ? 'selected' : '' }}>Gr</option>
                                        <option value="Kg" {{ old('components.0.satuan') == 'Kg' ? 'selected' : '' }}>Kg</option>
                                        <option value="Pack" {{ old('components.0.satuan') == 'Pack' ? 'selected' : '' }}>Pack</option>
                                        <option value="L" {{ old('components.0.satuan') == 'L' ? 'selected' : '' }}>L</option>
                                        <option value="Pcs" {{ old('components.0.satuan') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                </select>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="components[0][harga_satuan]" 
                                       id="harga_0" 
                                       value="0" 
                                       oninput="hitungBaris(0)" 
                                       required 
                                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-right text-xs font-mono focus:outline-none focus:ring-1 focus:ring-brand-500">
                            </td>
                            <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700 subtotal-display" id="subtotal_0">
                                Rp 0
                            </td>
                            <td class="py-3 px-3 text-center">
                                <button type="button" 
                                        onclick="hapusBaris(this)" 
                                        class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 inline-flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Grand Total Biaya Bahan Section -->
            <div class="flex flex-col sm:flex-row items-center justify-between p-4 rounded-xl bg-emerald-50 border border-emerald-200 gap-3">
                <div class="text-xs text-emerald-800">
                    <p class="font-bold uppercase tracking-wider">Total Akumulasi Biaya Bahan Baku (ERD)</p>
                    <p class="text-[11px] text-emerald-600">Dihitung otomatis dari penjumlahan subtotal seluruh baris komponen.</p>
                </div>
                <div class="text-xl sm:text-2xl font-extrabold font-mono text-emerald-800" id="grand_total_display">
                    Rp 0
                </div>
            </div>
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="flex items-center justify-end space-x-3 pt-2">
            <a href="{{ route('master.bill-of-material.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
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
    let rowIndex = 1;

    const masterBahanOptions = `
        <option value="">-- Pilih dari Master Bahan Baku --</option>
        @foreach($daftarBahanBaku as $bb)
            <option value="{{ $bb->id_bahan_baku }}" 
                    data-nama="{{ $bb->nama_bahan_baku }}" 
                    data-satuan="{{ $bb->satuan }}" 
                    data-harga="{{ $bb->harga_beli }}">
                {{ $bb->nama_bahan_baku }} ({{ $bb->satuan }}) - Rp {{ number_format($bb->harga_beli, 0, ',', '.') }}
            </option>
        @endforeach
    `;

    function tambahBarisKomponen() {
        const container = document.getElementById('komponen_container');
        const idx = rowIndex++;

        const tr = document.createElement('tr');
        tr.className = 'komponen-row';
        tr.setAttribute('data-index', idx);

        tr.innerHTML = `
            <td class="py-3 px-3 text-center font-medium text-slate-400 row-number"></td>
            <td class="py-3 px-3">
                <div class="space-y-1.5">
                    <input type="hidden" name="components[${idx}][id_bahan_baku]" id="id_bahan_${idx}" value="">
                    <input type="text" 
                           name="components[${idx}][nama_bahan_baku]" 
                           id="nama_bahan_${idx}" 
                           placeholder="Nama komponen bahan..." 
                           required 
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-brand-500">
                </div>
            </td>
            <td class="py-3 px-3 text-center">
                <input type="number" 
                       step="1" 
                       min="1" 
                       name="components[${idx}][jumlah_kebutuhan]" 
                       id="qty_${idx}" 
                       value="1" 
                       oninput="hitungBaris(${idx})" 
                       required 
                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-brand-500">
            </td>
                <td class="py-3 px-3 text-center">
                    <select
                        name="components[${idx}][satuan]" 
                        id="satuan_0" 
                        value="Pcs" 
                        required 
                        class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs focus:outline-none focus:ring-1 focus:ring-brand-500">

                        <option value="">-- Pilih Satuan --</option>
                        <option value="Gr" {{ old('satuan') == 'Gr' ? 'selected' : '' }}>Gr</option>
                        <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kg</option>
                        <option value="Pack" {{ old('satuan') == 'Pack' ? 'selected' : '' }}>Pack</option>
                        <option value="L" {{ old('satuan') == 'L' ? 'selected' : '' }}>L</option>
                </td>
            <td class="py-3 px-3 text-right">
                <input type="number" 
                       step="0.01" 
                       min="0" 
                       name="components[${idx}][harga_satuan]" 
                       id="harga_${idx}" 
                       value="0" 
                       oninput="hitungBaris(${idx})" 
                       required 
                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-right text-xs font-mono focus:outline-none focus:ring-1 focus:ring-brand-500">
            </td>
            <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700 subtotal-display" id="subtotal_${idx}">
                Rp 0
            </td>
            <td class="py-3 px-3 text-center">
                <button type="button" 
                        onclick="hapusBaris(this)" 
                        class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 inline-flex items-center justify-center transition">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
            </td>
        `;

        container.appendChild(tr);
        perbaruiNomorUrut();
    }

    function hapusBaris(btn) {
        const rows = document.querySelectorAll('.komponen-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 baris komponen bahan baku.');
            return;
        }
        btn.closest('tr').remove();
        perbaruiNomorUrut();
        hitungGrandTotal();
    }

    function perbaruiNomorUrut() {
        document.querySelectorAll('.komponen-row').forEach((row, i) => {
            row.querySelector('.row-number').textContent = i + 1;
        });
    }

    function pilihMasterBahan(select, idx) {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;

        const id = opt.value;
        const nama = opt.getAttribute('data-nama');
        const satuan = opt.getAttribute('data-satuan');
        const harga = opt.getAttribute('data-harga');

        document.getElementById(`id_bahan_${idx}`).value = id;
        document.getElementById(`nama_bahan_${idx}`).value = nama;
        document.getElementById(`satuan_${idx}`).value = satuan;
        document.getElementById(`harga_${idx}`).value = harga;

        hitungBaris(idx);
    }

    function hitungBaris(idx) {
        const qty = parseFloat(document.getElementById(`qty_${idx}`).value) || 0;
        const harga = parseFloat(document.getElementById(`harga_${idx}`).value) || 0;
        const subtotal = qty * harga;

        document.getElementById(`subtotal_${idx}`).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let total = 0;
        document.querySelectorAll('.komponen-row').forEach(row => {
            const idx = row.getAttribute('data-index');
            const qty = parseFloat(document.getElementById(`qty_${idx}`)?.value) || 0;
            const harga = parseFloat(document.getElementById(`harga_${idx}`)?.value) || 0;
            total += (qty * harga);
        });

        document.getElementById('grand_total_display').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        perbaruiNomorUrut();
        hitungBaris(0);
    });
</script>
@endpush
@endsection
