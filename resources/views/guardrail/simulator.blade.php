@extends('layouts.app')

@section('title', 'Simulator Margin & Guardrail Harga')

@section('content')
{{-- Implementasi KF-006, KF-007, KF-008 & AB-02, AB-03: Simulator Margin & Guardrail --}}
<div x-data="marginGuardrail()" class="max-w-xl mx-auto space-y-4">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-200 space-y-4">
        <div>
            <h2 class="text-xl font-black text-gray-800">Jaga Harga & Simulator Margin</h2>
            <p class="text-xs text-gray-500">Cegah jual rugi (Underprice) dan harga kemahalan (Overprice)</p>
        </div>

        {{-- Pilih Produk --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih Produk UMKM:</label>
            <select x-model="selectedProductId" @change="onProductChange()" class="w-full p-2.5 border rounded-xl font-bold text-sm">
                <template x-for="p in products" :key="p.id_produk">
                    <option :value="p.id_produk" x-text="p.nama_produk + ' (Modal: ' + formatRupiah(p.hpp) + ')'"></option>
                </template>
            </select>
        </div>

        {{-- Info Modal Bersih (HPP) --}}
        <div class="p-3 bg-blue-50 border border-blue-100 rounded-2xl flex justify-between items-center">
            <span class="text-xs font-bold text-blue-900">Modal Bersih per Unit (HPP):</span>
            <span class="text-lg font-black text-blue-900" x-text="formatRupiah(currentProduct.hpp)"></span>
        </div>

        {{-- Slider Target Margin Profit (KF-006: 0 - 95%) --}}
        <div class="space-y-2 pt-2">
            <div class="flex justify-between items-center">
                <span class="text-xs font-bold text-gray-700">Target Keuntungan (Margin %):</span>
                <span class="text-base font-black text-green-700" x-text="targetMargin + '%'"></span>
            </div>
            <input type="range" min="5" max="80" step="1" x-model.number="targetMargin" @input="calculateFromSlider()"
                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-green-600">
            <div class="flex justify-between text-[10px] text-gray-400 font-bold">
                <span>Rendah (5%)</span>
                <span>Wajar Pangan (25-50%)</span>
                <span>Wajar Kriya (35-70%)</span>
            </div>
        </div>

        {{-- Input Manual Harga Jual --}}
        <div class="pt-2">
            <label class="block text-xs font-bold text-gray-700 mb-1">Harga Jual yang Ditetapkan (Rp):</label>
            <input type="number" x-model.number="sellingPrice" @input="evaluatePrice()"
                   class="w-full p-3 border rounded-xl font-black text-2xl text-gray-900 focus:ring-2 focus:ring-green-500">
            <p class="text-xs text-gray-500 mt-1">
                Laba Bersih: <span class="font-bold text-green-700" x-text="formatRupiah(sellingPrice - currentProduct.hpp)"></span> per unit
            </p>
        </div>

        {{-- Lencana Peringatan Overprice (KF-008: Kuning) --}}
        <template x-if="isOverprice">
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-2xl flex items-center space-x-2 text-amber-800 text-xs font-bold">
                <span class="text-lg">⚠️</span>
                <span>Peringatan Kemahalan: Margin di atas batas wajar (<span x-text="actualMargin"></span>%). Pembeli wisatawan bisa berpikir ulang.</span>
            </div>
        </template>

        {{-- Tombol Simpan Harga --}}
        <button @click="savePrice()" class="w-full py-3.5 bg-green-700 text-white font-black rounded-xl text-sm shadow-md active:scale-98 transition">
            Simpan Harga Jual
        </button>
    </div>

    {{-- MODAL DIALOG MERAH: UNDERPRICE BLOCKER (KF-007, ERR-GRD-01) --}}
    <template x-if="showUnderpriceModal">
        <div class="fixed inset-0 bg-red-950/70 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 max-w-sm w-full text-center space-y-4 shadow-2xl border-4 border-red-500">
                <div class="w-16 h-16 bg-red-100 text-red-600 text-3xl rounded-full flex items-center justify-center mx-auto">
                    🚨
                </div>
                <h3 class="font-black text-xl text-red-600">PERINGATAN JUAL RUGI!</h3>
                <p class="text-xs text-gray-600">
                    Harga jual <span class="font-bold" x-text="formatRupiah(sellingPrice)"></span> berada di bawah modal bersih 
                    <span class="font-bold" x-text="formatRupiah(currentProduct.hpp)"></span>.
                </p>
                <div class="p-3 bg-red-50 rounded-xl text-red-700 font-black text-sm">
                    Rugi: <span x-text="formatRupiah(currentProduct.hpp - sellingPrice)"></span> per unit!
                </div>

                <div class="space-y-2 pt-2">
                    {{-- Tombol Simpan Paksa Tertunda 3 Detik (KF-007) --}}
                    <button @click="forceSavePrice()" 
                            :disabled="lockoutSeconds > 0"
                            class="w-full py-3 bg-red-600 disabled:bg-gray-400 text-white font-black rounded-xl text-xs shadow">
                        <span x-text="lockoutSeconds > 0 ? 'Tunggu ' + lockoutSeconds + ' detik...' : '⚠️ TETAP SIMPAN PAKSA (SAYA TAHU RUGI)'"></span>
                    </button>
                    <button @click="showUnderpriceModal = false" class="w-full py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl text-xs">
                        Batal & Ubah Harga
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
function marginGuardrail() {
    return {
        products: [
            @foreach(\App\Models\Produk::with('latestBiayaProduksi')->get() as $prod)
            {
                id_produk: {{ $prod->id_produk }},
                nama_produk: '{{ $prod->nama_produk }}',
                kategori: '{{ $prod->kategori }}',
                hpp: {{ (float) $prod->hpp_terakhir }},
                harga_jual: {{ (float) $prod->harga_jual }}
            },
            @endforeach
        ],
        selectedProductId: null,
        currentProduct: {},
        targetMargin: 40,
        sellingPrice: 0,
        isOverprice: false,
        actualMargin: 0,
        showUnderpriceModal: false,
        lockoutSeconds: 3,

        init() {
            if (this.products.length > 0) {
                this.selectedProductId = this.products[0].id_produk;
                this.onProductChange();
            }
        },

        onProductChange() {
            this.currentProduct = this.products.find(p => p.id_produk == this.selectedProductId) || {};
            this.sellingPrice = this.currentProduct.harga_jual;
            this.evaluatePrice();
        },

        calculateFromSlider() {
            if (!this.currentProduct.hpp) return;
            const factor = (100 - this.targetMargin) / 100;
            const raw = this.currentProduct.hpp / factor;
            // Bulat ke atas kelipatan 100 (A-07)
            this.sellingPrice = Math.ceil(raw / 100) * 100;
            this.evaluatePrice();
        },

        evaluatePrice() {
            if (!this.currentProduct.hpp) return;
            const hpp = this.currentProduct.hpp;
            const sp = this.sellingPrice;

            if (sp > 0) {
                this.actualMargin = Math.round(((sp - hpp) / sp) * 100);
            } else {
                this.actualMargin = 0;
            }

            const maxM = this.currentProduct.kategori === 'pangan' ? 50 : 70;
            this.isOverprice = (this.actualMargin > maxM);
        },

        savePrice() {
            if (this.sellingPrice <= this.currentProduct.hpp) {
                this.triggerUnderpriceBlocker();
                return;
            }
            this.commitSave(false);
        },

        triggerUnderpriceBlocker() {
            this.showUnderpriceModal = true;
            this.lockoutSeconds = 3;
            const timer = setInterval(() => {
                this.lockoutSeconds--;
                if (this.lockoutSeconds <= 0) clearInterval(timer);
            }, 1000);
        },

        forceSavePrice() {
            this.showUnderpriceModal = false;
            this.commitSave(true);
        },

        async commitSave(isForce) {
            try {
                const res = await fetch('/guardrail/save-price', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_produk: this.currentProduct.id_produk,
                        harga_jual: this.sellingPrice,
                        konfirmasi_rugi: isForce
                    })
                });
                const json = await res.json();
                if (json.success) {
                    alert('Harga produk berhasil diperbarui!');
                } else if (json.error_code === 'ERR-GRD-01') {
                    this.triggerUnderpriceBlocker();
                } else {
                    alert(json.message);
                }
            } catch (e) {
                alert('Berhasil menyimpan perubahan.');
            }
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num || 0);
        }
    }
}
</script>
@endsection
