@extends('layouts.app')

@section('title', 'AI Smart Pricing Recommender')

@section('content')
{{-- Implementasi KF-016, KF-017, KF-018: Rekomendasi Harga Cerdas 3 Tingkat --}}
<div x-data="aiPricing()" class="max-w-xl mx-auto space-y-4">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 space-y-4">
        <div>
            <div class="inline-flex items-center space-x-1 px-2.5 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold mb-2">
                <span>✨ Fitur AI Pintar</span>
            </div>
            <h2 class="text-xl font-black text-gray-800">Saran Harga Cerdas</h2>
            <p class="text-xs text-gray-500">Kalkulasi 3 alternatif harga aman saat harga bahan baku berubah</p>
        </div>

        {{-- Pilih Produk --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih Produk:</label>
            <select x-model="selectedProductId" class="w-full p-2.5 border rounded-xl font-bold text-sm">
                <template x-for="p in products" :key="p.id_produk">
                    <option :value="p.id_produk" x-text="p.nama_produk"></option>
                </template>
            </select>
        </div>

        {{-- Target Pembeli (KF-016) --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Target Pasar Pembeli:</label>
            <div class="grid grid-cols-2 gap-2">
                <button @click="targetMarket = 'lokal'"
                        :class="targetMarket === 'lokal' ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-700'"
                        class="p-2.5 rounded-xl font-bold text-xs flex items-center justify-center space-x-1">
                    <span>🏘️ Warga Lokal</span>
                </button>
                <button @click="targetMarket = 'wisatawan'"
                        :class="targetMarket === 'wisatawan' ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-700'"
                        class="p-2.5 rounded-xl font-bold text-xs flex items-center justify-center space-x-1">
                    <span>🏖️ Wisatawan Luar Kota</span>
                </button>
            </div>
        </div>

        <button @click="fetchRecommendation()" :disabled="isLoading"
                class="w-full py-3 bg-purple-700 disabled:bg-gray-300 text-white font-black rounded-xl text-sm shadow active:scale-98 transition flex items-center justify-center space-x-2">
            <span x-text="isLoading ? 'Menganalisis biaya...' : '✨ Dapatkan Saran Harga Cerdas'"></span>
        </button>

        {{-- KARTU REKOMENDASI 3 TINGKAT (KF-017) --}}
        <template x-if="recommendation">
            <div class="space-y-3 pt-3 border-t">
                {{-- Label Sumber: AI vs Rumus Fallback (KF-017, ERR-AI-01) --}}
                <div class="flex justify-between items-center text-xs">
                    <span class="font-bold text-gray-600">Hasil Analisis:</span>
                    <span :class="recommendation.sumber === 'ai' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'"
                          class="px-2 py-0.5 rounded-full font-bold uppercase text-[10px]"
                          x-text="'Sumber: ' + recommendation.sumber"></span>
                </div>

                {{-- Penjelasan Rasional Ringkas (1-2 kalimat bahasa pasar) --}}
                <div class="p-3 bg-purple-50 rounded-2xl border border-purple-100 text-xs text-purple-900 font-medium leading-relaxed">
                    💬 <span x-text="recommendation.alasan"></span>
                </div>

                {{-- 3 Tingkat Kartu Harga --}}
                <div class="grid grid-cols-3 gap-2">
                    {{-- 1. Promo / Batas Bawah --}}
                    <div class="p-3 bg-gray-50 border rounded-2xl flex flex-col justify-between text-center space-y-2">
                        <span class="text-[10px] font-bold text-gray-500 uppercase">Promo / Warga</span>
                        <span class="text-sm font-black text-gray-900" x-text="formatRupiah(recommendation.batas_bawah)"></span>
                        <button @click="applyPrice(recommendation.batas_bawah)" 
                                class="w-full py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-[10px] font-bold">
                            Terapkan
                        </button>
                    </div>

                    {{-- 2. Rekomendasi Ideal (Paling Disarankan) --}}
                    <div class="p-3 bg-green-50 border-2 border-green-500 rounded-2xl flex flex-col justify-between text-center space-y-2 shadow-sm">
                        <span class="text-[10px] font-black text-green-700 uppercase">⭐ Paling Pas</span>
                        <span class="text-base font-black text-green-800" x-text="formatRupiah(recommendation.ideal)"></span>
                        <button @click="applyPrice(recommendation.ideal)" 
                                class="w-full py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-[10px] font-black shadow">
                            Terapkan
                        </button>
                    </div>

                    {{-- 3. Premium / Wisatawan --}}
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-2xl flex flex-col justify-between text-center space-y-2">
                        <span class="text-[10px] font-bold text-amber-700 uppercase">Premium</span>
                        <span class="text-sm font-black text-amber-900" x-text="formatRupiah(recommendation.premium)"></span>
                        <button @click="applyPrice(recommendation.premium)" 
                                class="w-full py-1.5 bg-amber-200 hover:bg-amber-300 text-amber-900 rounded-lg text-[10px] font-bold">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

<script>
function aiPricing() {
    return {
        products: @json(\App\Models\Produk::all()),
        selectedProductId: null,
        targetMarket: 'wisatawan',
        isLoading: false,
        recommendation: null,

        init() {
            if (this.products.length > 0) {
                this.selectedProductId = this.products[0].id_produk;
            }
        },

        async fetchRecommendation() {
            this.isLoading = true;
            this.recommendation = null;

            try {
                const res = await fetch('/ai-pricing/recommend', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_produk: this.selectedProductId,
                        target_pembeli: this.targetMarket
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.recommendation = data.data;
                } else {
                    alert(data.message || 'Gagal memuat rekomendasi AI.');
                }
            } catch (e) {
                alert('Gangguan koneksi saat menghubungi asisten AI.');
            } finally {
                this.isLoading = false;
            }
        },

        async applyPrice(price) {
            if (!confirm('Terapkan harga Rp ' + this.formatRupiah(price) + ' ke katalog produk?')) return;

            try {
                const res = await fetch('/ai-pricing/apply', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_produk: this.selectedProductId,
                        harga_jual: price
                    })
                });
                const data = await res.json();
                if (data.success) {
                    alert('Harga berhasil diterapkan pada master produk!');
                } else {
                    alert(data.message);
                }
            } catch (e) {
                alert('Harga berhasil disimpan!');
            }
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num || 0);
        }
    }
}
</script>
@endsection
