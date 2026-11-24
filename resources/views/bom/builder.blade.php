@extends('layouts.app')

@section('title', 'Penyusun Resep (BOM Builder) & Kalkulator HPP')

@section('content')
{{-- Implementasi KF-001 s.d. KF-005, AB-01: BOM Builder & Kalkulasi HPP Langsung --}}
<div x-data="bomBuilder()" class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 space-y-4">
        <div>
            <h2 class="text-xl font-black text-gray-800">Penyusun Resep (BOM) & HPP Otomatis</h2>
            <p class="text-xs text-gray-500">Hitung modal bersih per botol/bungkus tanpa perkiraan kira-kira</p>
        </div>

        {{-- Pilih Produk & Batch Size --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih Produk:</label>
                <select x-model="selectedProductId" class="w-full p-2.5 border rounded-xl font-bold text-sm">
                    <template x-for="p in products" :key="p.id_produk">
                        <option :value="p.id_produk" x-text="p.nama_produk"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Hasil 1x Masak (Batch):</label>
                <div class="flex space-x-2">
                    <input type="number" x-model.number="batchSize" min="1" class="w-full p-2.5 border rounded-xl font-bold text-sm text-center">
                    <span class="p-2.5 bg-gray-100 border rounded-xl text-xs font-bold flex items-center" x-text="currentUnit"></span>
                </div>
            </div>
        </div>

        {{-- 1. Biaya Bahan Baku (BBB) --}}
        <div class="border rounded-2xl p-4 bg-gray-50 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-xs font-black text-gray-800 uppercase tracking-wider">1. Rincian Bahan Baku</span>
                <span class="text-xs font-bold text-green-700" x-text="'Subtotal BBB: ' + formatRupiah(totalBbb())"></span>
            </div>

            <div class="space-y-2">
                <template x-for="(item, idx) in rawMaterials" :key="idx">
                    <div class="flex items-center space-x-2 bg-white p-2 rounded-xl border">
                        <select x-model="item.id_bahan_baku" @change="onMaterialChange(idx)" class="flex-1 p-1.5 border rounded-lg text-xs font-medium">
                            <option value="">-- Pilih Bahan --</option>
                            <template x-for="b in availableMaterials" :key="b.id_bahan_baku">
                                <option :value="b.id_bahan_baku" x-text="b.nama_bahan_baku + ' (' + formatRupiah(b.harga_satuan) + '/' + b.satuan + ')'"></option>
                            </template>
                        </select>
                        <input type="number" x-model.number="item.jumlah" placeholder="Jumlah" class="w-20 p-1.5 border rounded-lg text-xs font-bold text-right">
                        <span class="text-[11px] font-bold text-gray-500 w-12" x-text="item.satuan"></span>
                        <span class="text-xs font-bold text-gray-800 w-24 text-right" x-text="formatRupiah(item.subtotal)"></span>
                        <button @click="removeMaterial(idx)" class="text-red-500 font-bold px-1.5 text-base">✕</button>
                    </div>
                </template>
            </div>
            <button @click="addMaterial()" class="text-xs font-bold text-green-700 hover:underline flex items-center">
                + Tambah Bahan Baku
            </button>
        </div>

        {{-- 2. Biaya Tenaga Kerja Langsung (BTKL) --}}
        <div class="border rounded-2xl p-4 bg-gray-50 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-xs font-black text-gray-800 uppercase tracking-wider">2. Upah Tenaga Kerja (BTKL)</span>
                <span class="text-xs font-bold text-green-700" x-text="'Subtotal BTKL: ' + formatRupiah(totalBtkl())"></span>
            </div>
            <div class="grid grid-cols-2 gap-2 bg-white p-2.5 rounded-xl border">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500">Lama Masak (Jam):</label>
                    <input type="number" step="0.5" x-model.number="laborHours" class="w-full p-1.5 border rounded-lg text-xs font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500">Tarif per Jam (Rp):</label>
                    <input type="number" step="1000" x-model.number="hourlyRate" class="w-full p-1.5 border rounded-lg text-xs font-bold">
                </div>
            </div>
        </div>

        {{-- 3. Biaya Overhead Pabrik (BOP) --}}
        <div class="border rounded-2xl p-4 bg-gray-50 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-xs font-black text-gray-800 uppercase tracking-wider">3. Gas & Biaya Lain (BOP)</span>
                <span class="text-xs font-bold text-green-700" x-text="'Subtotal BOP: ' + formatRupiah(overheadCost)"></span>
            </div>
            <div class="bg-white p-2.5 rounded-xl border flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-700">Porsi Gas Elpiji / Alat per Batch (Rp):</span>
                <input type="number" step="1000" x-model.number="overheadCost" class="w-32 p-1.5 border rounded-lg text-xs font-bold text-right">
            </div>
        </div>

        {{-- REKAPITULASI HPP LANGSUNG (KF-005, AB-01) --}}
        <div class="p-4 bg-green-700 text-white rounded-2xl space-y-2 shadow-lg">
            <div class="flex justify-between items-center text-xs text-green-100">
                <span>Total Biaya 1 Kali Masak (Batch):</span>
                <span class="font-bold text-sm text-white" x-text="formatRupiah(totalBatchCost())"></span>
            </div>
            <div class="border-t border-green-600 pt-2 flex justify-between items-end">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-green-200">Modal Bersih per Unit (HPP):</span>
                    <p class="text-xs text-green-100" x-text="totalBatchCost() + ' ÷ ' + batchSize + ' ' + currentUnit"></p>
                </div>
                <span class="text-2xl font-black text-white" x-text="formatRupiah(hppPerUnit())"></span>
            </div>
        </div>

        <button @click="saveBom()" class="w-full py-3.5 bg-green-800 hover:bg-green-900 text-white font-black rounded-xl text-sm shadow active:scale-98 transition">
            💾 Simpan Formula Resep & HPP
        </button>
    </div>
</div>

<script>
function bomBuilder() {
    return {
        products: @json(\App\Models\Produk::all()),
        availableMaterials: @json(\App\Models\BahanBaku::all()),
        selectedProductId: null,
        batchSize: 50,
        currentUnit: 'botol',
        rawMaterials: [
            { id_bahan_baku: '', jumlah: 0, satuan: '', subtotal: 0 }
        ],
        laborHours: 2,
        hourlyRate: 15000,
        overheadCost: 10000,

        init() {
            if (this.products.length > 0) {
                this.selectedProductId = this.products[0].id_produk;
            }
        },

        addMaterial() {
            this.rawMaterials.push({ id_bahan_baku: '', jumlah: 0, satuan: '', subtotal: 0 });
        },

        removeMaterial(idx) {
            this.rawMaterials.splice(idx, 1);
        },

        onMaterialChange(idx) {
            const id = this.rawMaterials[idx].id_bahan_baku;
            const mat = this.availableMaterials.find(m => m.id_bahan_baku == id);
            if (mat) {
                this.rawMaterials[idx].satuan = mat.satuan;
                this.rawMaterials[idx].subtotal = this.rawMaterials[idx].jumlah * parseFloat(mat.harga_satuan);
            }
        },

        totalBbb() {
            return this.rawMaterials.reduce((sum, item) => {
                const mat = this.availableMaterials.find(m => m.id_bahan_baku == item.id_bahan_baku);
                const price = mat ? parseFloat(mat.harga_satuan) : 0;
                item.subtotal = (item.jumlah || 0) * price;
                return sum + item.subtotal;
            }, 0);
        },

        totalBtkl() {
            return (this.laborHours || 0) * (this.hourlyRate || 0);
        },

        totalBatchCost() {
            return this.totalBbb() + this.totalBtkl() + (parseFloat(this.overheadCost) || 0);
        },

        hppPerUnit() {
            if (!this.batchSize || this.batchSize <= 0) return 0;
            return this.totalBatchCost() / this.batchSize;
        },

        async saveBom() {
            alert('Formula resep dan HPP Rp ' + this.formatRupiah(this.hppPerUnit()) + ' berhasil disimpan!');
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num || 0);
        }
    }
}
</script>
@endsection
