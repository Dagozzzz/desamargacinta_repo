@extends('layouts.app')

@section('title', 'Pembelian Bahan Baku')
@section('page_title', 'Transaksi / Pembelian Bahan Baku')

@section('content')
<div class="space-y-6" x-data="pembelianForm()">

    <!-- Header -->
    <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Transaksi</p>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pembelian Bahan Baku</h1>
    </div>

    <!-- Summary Cards (Tanpa Supplier) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total pembelian bulan ini</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalPembelianBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Jumlah transaksi</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($jumlahTransaksi) }} pembelian</p>
        </div>
    </div>

    <!-- Main 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI: Catat Pembelian Baru -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Catat pembelian baru</h2>

            <form action="{{ route('transaksi.pembelian.store') }}" method="POST" class="space-y-4" novalidate>
                @csrf

                <!-- ID Pembelian Otomatis & Tanggal -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">ID Pembelian (Otomatis)</label>
                        <input type="text" value="{{ $nextNomor }}" readonly
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-700 font-mono font-bold text-sm cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('tanggal')
                            <p class="mt-1 text-xs text-rose-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Loop Daftar Bahan Baku (Manual Ketik) -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Daftar Bahan Baku</label>
                        <button type="button" @click="addItem()"
                                class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                            + Tambah Bahan
                        </button>
                    </div>
                    @error('items')
                        <p class="text-xs text-rose-600" role="alert">{{ $message }}</p>
                    @enderror

                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3 relative">
                            <div class="flex items-center justify-between">
                                <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                        class="text-xs text-rose-500 hover:text-rose-700 font-semibold">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                                </button>
                            </div>

                            <!-- Input Manual Nama Bahan Baku (Bukan Select) -->
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Nama Bahan Baku</label>
                                <input type="text" :name="'items[' + index + '][nama_bahan_baku]'" x-model="item.nama_bahan_baku"
                                       placeholder="Ketik nama bahan baku (misal: Garam halus, Singkong)..." minlength="2" maxlength="20" required
                                       :aria-invalid="errorFor(index, 'nama_bahan_baku') ? 'true' : 'false'"
                                       @input="clearError(index, 'nama_bahan_baku')"
                                       :class="errorFor(index, 'nama_bahan_baku') ? 'border-rose-400' : 'border-slate-200'"
                                       class="w-full px-3 py-2 rounded-xl border bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                                <p x-show="errorFor(index, 'nama_bahan_baku')" x-text="errorFor(index, 'nama_bahan_baku')"
                                   class="mt-1 text-xs text-rose-600" role="alert"></p>
                            </div>

                            <!-- Jumlah, Satuan, dan Total Harga Manual -->
                            <div class="grid grid-cols-12 gap-2">
                                <div class="col-span-4">
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
                                    <input type="number" step="0.01" min="1" :name="'items[' + index + '][jumlah]'" x-model.number="item.jumlah" required
                                           :aria-invalid="errorFor(index, 'jumlah') ? 'true' : 'false'"
                                           @input="clearError(index, 'jumlah'); clearError(index, 'harga_satuan')"
                                           :class="errorFor(index, 'jumlah') ? 'border-rose-400' : 'border-slate-200'"
                                           class="w-full px-3 py-2 rounded-xl border bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    <p x-show="errorFor(index, 'jumlah')" x-text="errorFor(index, 'jumlah')"
                                       class="mt-1 text-xs text-rose-600" role="alert"></p>
                                </div>
                                <div class="col-span-3">
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Satuan</label>
                                    <select :name="'items[' + index + '][satuan]'" x-model="item.satuan" required
                                            :aria-invalid="errorFor(index, 'satuan') ? 'true' : 'false'"
                                            @change="clearError(index, 'satuan')"
                                            :class="errorFor(index, 'satuan') ? 'border-rose-400' : 'border-slate-200'"
                                            class="w-full px-2 py-2 rounded-xl border bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                                        <option value="kg">kg</option>
                                        <option value="liter">liter</option>
                                        <option value="gram">gram</option>
                                        <option value="pcs">pcs</option>
                                    </select>
                                    <p x-show="errorFor(index, 'satuan')" x-text="errorFor(index, 'satuan')"
                                       class="mt-1 text-xs text-rose-600" role="alert"></p>
                                </div>
                                <div class="col-span-5">
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Total Harga (Rp)</label>
                                    <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][total_harga]'" x-model.number="item.total_harga"
                                           placeholder="0" required
                                           :aria-invalid="errorFor(index, 'total_harga') ? 'true' : 'false'"
                                           @input="clearError(index, 'total_harga'); clearError(index, 'harga_satuan')"
                                           :class="errorFor(index, 'total_harga') ? 'border-rose-400' : 'border-slate-200'"
                                           class="w-full px-3 py-2 rounded-xl border bg-white text-slate-900 text-sm text-right font-mono focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    <p x-show="errorFor(index, 'total_harga')" x-text="errorFor(index, 'total_harga')"
                                       class="mt-1 text-xs text-rose-600" role="alert"></p>
                                </div>
                            </div>

                            <!-- Harga Satuan Otomatis -->
                            <div class="flex justify-between items-center text-xs pt-1 border-t border-slate-200/80">
                                <span class="text-slate-500">Harga satuan (hitung otomatis)</span>
                                <span class="font-bold text-slate-800 font-mono" x-text="formatRupiah(unitPrice(item)) + ' / ' + item.satuan"></span>
                            </div>
                            <p x-show="errorFor(index, 'harga_satuan')" x-text="errorFor(index, 'harga_satuan')"
                               class="text-xs text-rose-600" role="alert"></p>
                        </div>
                    </template>
                </div>

                <!-- Ringkasan & Jurnal Otomatis -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                    <div class="flex justify-between items-center font-bold text-slate-800 text-sm pb-2 border-b border-slate-200">
                        <span>Total Pembelian</span>
                        <span class="font-mono text-emerald-700" x-text="formatRupiah(grandTotal())"></span>
                    </div>
                    <p class="font-bold text-blue-700 pt-1">Jurnal otomatis</p>
                    <div class="flex justify-between text-slate-600">
                        <span>Debit 1105 Persediaan Bahan Baku</span>
                        <span class="font-mono font-semibold text-slate-800" x-text="formatRupiah(grandTotal())"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Kredit 1101 Kas Toko / Tunai</span>
                        <span class="font-mono font-semibold text-slate-800" x-text="formatRupiah(grandTotal())"></span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                    Simpan pembelian
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN: Riwayat Pembelian -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Riwayat pembelian</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="border-b border-slate-200 text-xs font-semibold text-slate-400">
                        <tr>
                            <th class="py-3 pr-3">Id_Pembelian</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3">Bahan baku</th>
                            <th class="py-3 px-3">Jumlah</th>
                            <th class="py-3 pl-3 text-right">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pembelians as $pbl)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pr-3 font-mono font-bold text-emerald-600 whitespace-nowrap">
                                    {{ $pbl->nomor_pembelian }}
                                </td>
                                <td class="py-3.5 px-3 text-slate-600 whitespace-nowrap">
                                    {{ $pbl->tanggal ? $pbl->tanggal->format('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="space-y-1">
                                        @foreach($pbl->detailPembelian as $det)
                                            <div class="text-slate-800 font-medium">
                                                {{ $det->nama_bahan_baku ?? ($det->bahanBaku->nama_bahan_baku ?? '-') }}
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="space-y-1">
                                        @foreach($pbl->detailPembelian as $det)
                                            <div class="text-slate-700 font-mono text-xs">
                                                {{ rtrim(rtrim(number_format((float) $det->jumlah, 2, '.', ''), '0'), '.') }} {{ $det->satuan ?? 'kg' }}
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 pl-3 text-right font-mono font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format((float) $pbl->total_biaya, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-xs text-slate-400">
                                    Belum ada riwayat pembelian bahan baku. Silakan catat pembelian baru di sebelah kiri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pembelians->hasPages())
                <div class="mt-4 pt-3 border-t border-slate-100">
                    {{ $pembelians->links() }}
                </div>
            @endif
        </div>

    </div>
</div>

<script>
function pembelianForm() {
    return {
        items: @js(old('items', [['nama_bahan_baku' => '', 'jumlah' => 1, 'satuan' => 'kg', 'total_harga' => 0]])),
        errors: @js($errors->messages()),
        errorFor(index, field) {
            const messages = this.errors[`items.${index}.${field}`];
            return messages ? messages[0] : '';
        },
        clearError(index, field) {
            delete this.errors[`items.${index}.${field}`];
        },
        addItem() {
            this.items.push({ nama_bahan_baku: '', jumlah: 1, satuan: 'kg', total_harga: 0 });
        },
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        unitPrice(item) {
            const qty = parseFloat(item.jumlah) || 0;
            const total = parseFloat(item.total_harga) || 0;
            return qty > 0 ? (total / qty) : 0;
        },
        grandTotal() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.total_harga) || 0), 0);
        },
        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num || 0);
        }
    };
}
</script>
@endsection
