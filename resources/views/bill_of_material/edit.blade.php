@extends('layouts.app')

@section('title', 'Edit Master BOM - ' . $bom->kode_bom)
@section('page_title', 'Master Data / Bill of Material (BOM) / Edit')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Bar Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('master.bill-of-material.show', $bom->id) }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Detail BOM
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Master Data Bill of Material (BOM)</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui formula {{ $bom->kode_bom }} dan daftar kebutuhan bahan baku.</p>
    </div>

    <form action="{{ route('master.bill-of-material.update', $bom->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SECTION 1: HEADER BOM -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-sm">
                    1
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Header Bill of Material</h2>
                    <p class="text-xs text-slate-500">Kode BOM: {{ $bom->kode_bom }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Kode BOM -->
                <div>
                    <label for="kode_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kode BOM
                    </label>
                    <input type="text" 
                           name="kode_bom" 
                           id="kode_bom" 
                           value="{{ old('kode_bom', $bom->kode_bom) }}" 
                           readonly 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 font-mono font-bold text-slate-600 text-sm cursor-not-allowed">
                </div>

                <!-- Nama Formula BOM -->
                <div class="md:col-span-2">
                    <label for="nama_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Formula BOM <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_bom" 
                           id="nama_bom" 
                           value="{{ old('nama_bom', $bom->nama_bom) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Relasi Produk Jadi -->
                <div>
                    <label for="id_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Produk Jadi Terkait
                    </label>
                    <select name="id_produk" id="id_produk" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">-- Pilih Produk Jadi (Opsional) --</option>
                        @foreach($daftarProduk as $prod)
                            <option value="{{ $prod->id_produk }}" {{ old('id_produk', $bom->id_produk) == $prod->id_produk ? 'selected' : '' }}>
                                {{ $prod->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kuantitas Output -->
                <div>
                    <label for="kuantitas" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kuantitas Standar Output <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="0.01" 
                           min="0.01" 
                           name="kuantitas" 
                           id="kuantitas" 
                           value="{{ old('kuantitas', $bom->kuantitas) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Satuan Output -->
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan Output <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="satuan" 
                           id="satuan" 
                           list="daftar_satuan"
                           value="{{ old('satuan', $bom->satuan) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <datalist id="daftar_satuan">
                        <option value="Unit">
                        <option value="Pcs">
                        <option value="Set">
                        <option value="Box">
                    </datalist>
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-3">
                    <label for="keterangan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Keterangan Tambahan
                    </label>
                    <textarea name="keterangan" id="keterangan" rows="2" class="w-full px-4 py-2 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">{{ old('keterangan', $bom->keterangan) }}</textarea>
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
                        <p class="text-xs text-slate-500">Daftar kebutuhan material per unit formula.</p>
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
                        @foreach($bom->details as $idx => $detail)
                            <tr class="komponen-row" data-index="{{ $idx }}">
                                <td class="py-3 px-3 text-center font-medium text-slate-400 row-number">
                                    {{ $idx + 1 }}
                                </td>
                                <td class="py-3 px-3">
                                    <div class="space-y-1.5">
                                        @if($daftarBahanBaku->count() > 0)
                                            <select onchange="pilihMasterBahan(this, {{ $idx }})" class="w-full px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 mb-1">
                                                <option value="">-- Pilih dari Master Bahan Baku --</option>
                                                @foreach($daftarBahanBaku as $bb)
                                                    <option value="{{ $bb->id_bahan_baku }}" 
                                                            data-nama="{{ $bb->nama_bahan_baku }}" 
                                                            data-satuan="{{ $bb->satuan }}" 
                                                            data-harga="{{ $bb->harga_beli }}"
                                                            {{ $detail->id_bahan_baku == $bb->id_bahan_baku ? 'selected' : '' }}>
                                                        {{ $bb->nama_bahan_baku }} ({{ $bb->satuan }}) - Rp {{ number_format($bb->harga_beli, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
                                        <input type="hidden" name="components[{{ $idx }}][id_bahan_baku]" id="id_bahan_{{ $idx }}" value="{{ $detail->id_bahan_baku }}">
                                        <input type="text" 
                                               name="components[{{ $idx }}][nama_bahan_baku]" 
                                               id="nama_bahan_{{ $idx }}" 
                                               value="{{ $detail->nama_bahan_baku }}" 
                                               required 
                                               class="w-full px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-brand-500">
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <input type="number" 
                                           step="0.01" 
                                           min="0.01" 
                                           name="components[{{ $idx }}][jumlah_kebutuhan]" 
                                           id="qty_{{ $idx }}" 
                                           value="{{ $detail->jumlah_kebutuhan }}" 
                                           oninput="hitungBaris({{ $idx }})" 
                                           required 
                                           class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-brand-500">
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <input type="text" 
                                           name="components[{{ $idx }}][satuan]" 
                                           id="satuan_{{ $idx }}" 
                                           value="{{ $detail->satuan }}" 
                                           required 
                                           class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs focus:outline-none focus:ring-1 focus:ring-brand-500">
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <input type="number" 
                                           step="0.01" 
                                           min="0" 
                                           name="components[{{ $idx }}][harga_satuan]" 
                                           id="harga_{{ $idx }}" 
                                           value="{{ $detail->harga_satuan }}" 
                                           oninput="hitungBaris({{ $idx }})" 
                                           required 
                                           class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-right text-xs font-mono focus:outline-none focus:ring-1 focus:ring-brand-500">
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700 subtotal-display" id="subtotal_{{ $idx }}">
                                    Rp {{ number_format($detail->subtotal_biaya, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <button type="button" 
                                            onclick="hapusBaris(this)" 
                                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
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
                    Rp {{ number_format($bom->total_biaya, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="flex items-center justify-end space-x-3 pt-2">
            <a href="{{ route('master.bill-of-material.show', $bom->id) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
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
    let rowIndex = {{ $bom->details->count() }};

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
                    <select onchange="pilihMasterBahan(this, ${idx})" class="w-full px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 mb-1">
                        ${masterBahanOptions}
                    </select>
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
                       step="0.01" 
                       min="0.01" 
                       name="components[${idx}][jumlah_kebutuhan]" 
                       id="qty_${idx}" 
                       value="1.00" 
                       oninput="hitungBaris(${idx})" 
                       required 
                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-brand-500">
            </td>
            <td class="py-3 px-3 text-center">
                <input type="text" 
                       name="components[${idx}][satuan]" 
                       id="satuan_${idx}" 
                       value="Pcs" 
                       required 
                       class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center text-xs focus:outline-none focus:ring-1 focus:ring-brand-500">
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
    });
</script>
@endpush
@endsection
