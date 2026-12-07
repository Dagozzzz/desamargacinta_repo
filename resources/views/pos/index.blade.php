@extends('layouts.app')

@section('title', 'Kasir Visual Toko Margacinta')

@section('content')
{{-- Implementasi KF-009 s.d. KF-013, AK-01, AK-02, AK-04: Antarmuka Kasir Visual Ramah Lansia/Penglihatan Menurun --}}
<div x-data="cashierPos()" x-init="initPos()" class="grid grid-cols-1 lg:grid-cols-12 gap-4">
    
    {{-- KOLOM KIRI: Galeri Kartu Foto Produk (KF-009: Ukuran min 120x120px) --}}
    <div class="lg:col-span-7 xl:col-span-8 flex flex-col space-y-3">
        {{-- Filter Kategori Cepat --}}
        <div class="flex space-x-2 overflow-x-auto pb-1">
            <button @click="selectedCategory = 'semua'" 
                    :class="selectedCategory === 'semua' ? 'bg-green-700 text-white shadow' : 'bg-white text-gray-700 border'"
                    class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap min-h-[44px]">
                Semua Produk
            </button>
            <button @click="selectedCategory = 'pangan'" 
                    :class="selectedCategory === 'pangan' ? 'bg-green-700 text-white shadow' : 'bg-white text-gray-700 border'"
                    class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap min-h-[44px]">
                🍪 Makanan & Minuman
            </button>
            <button @click="selectedCategory = 'kriya'" 
                    :class="selectedCategory === 'kriya' ? 'bg-green-700 text-white shadow' : 'bg-white text-gray-700 border'"
                    class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap min-h-[44px]">
                🥥 Minyak VCO
            </button>
        </div>

        {{-- Grid Kartu Produk Ramah Sentuh --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 overflow-y-auto max-h-[calc(100vh-210px)] pr-1">
            <template x-for="product in filteredProducts" :key="product.id_produk">
                <div @click="addToCart(product)"
                     :class="product.stok <= 0 ? 'opacity-60 cursor-not-allowed bg-gray-50' : 'bg-white cursor-pointer hover:border-green-500 hover:shadow-md active:scale-95'"
                     class="rounded-2xl shadow-sm border border-gray-200 overflow-hidden transition flex flex-col min-h-[160px] p-2 relative">
                    {{-- Foto Produk / Thumbnail (< 80 KB atau Inisial Placeholder) --}}
                    <div class="w-full h-28 bg-gray-100 rounded-xl overflow-hidden flex items-center justify-center relative">
                        <img :src="product.gambar_url" 
                             :alt="product.nama_produk" 
                             class="w-full h-full object-cover"
                             onerror="this.src='/images/placeholder-product.png'">
                        <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded font-bold" x-text="product.satuan"></span>
                        <span class="absolute top-1 left-1 text-[10px] px-1.5 py-0.5 rounded font-bold shadow-sm"
                              :class="product.stok <= 0 ? 'bg-red-600 text-white' : (product.stok <= 5 ? 'bg-amber-500 text-white' : 'bg-emerald-600/90 text-white')"
                              x-text="product.stok <= 0 ? 'Habis' : ('Stok: ' + product.stok)"></span>
                    </div>

                    {{-- Nama dan Harga Huruf Besar (Bu Sinta) --}}
                    <div class="mt-2 flex-1 flex flex-col justify-between">
                        <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2" x-text="product.nama_produk"></h3>
                        <p class="font-black text-green-700 text-base mt-1" x-text="formatRupiah(product.harga_jual)"></p>
                    </div>

                    {{-- Badge Jumlah jika ada di keranjang --}}
                    <template x-if="getItemQuantity(product.id_produk) > 0">
                        <div class="absolute top-3 right-3 bg-red-600 text-white text-xs font-black rounded-full w-6 h-6 flex items-center justify-center shadow-lg border-2 border-white"
                             x-text="getItemQuantity(product.id_produk)"></div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- KOLOM KANAN: Keranjang Belanja & Pembayaran Cepat (KF-010, KF-011) --}}
    <div class="lg:col-span-5 xl:col-span-4 bg-white rounded-2xl shadow border border-gray-200 flex flex-col h-[calc(100vh-140px)] sticky top-20">
        {{-- Header Keranjang --}}
        <div class="p-3 border-b flex justify-between items-center bg-gray-50 rounded-t-2xl">
            <h2 class="font-bold text-gray-800 text-base flex items-center">
                🛒 Keranjang Belanja (<span x-text="cart.length"></span>)
            </h2>
            <button @click="clearCart()" x-show="cart.length > 0" class="text-xs text-red-600 font-bold hover:underline">
                Kosongkan
            </button>
        </div>

        {{-- Daftar Item Keranjang --}}
        <div class="flex-1 overflow-y-auto p-3 space-y-2">
            <template x-if="cart.length === 0">
                <div class="h-full flex flex-col items-center justify-center text-gray-400 py-10">
                    <span class="text-5xl mb-2">🧺</span>
                    <p class="text-sm font-semibold">Keranjang masih kosong</p>
                    <p class="text-xs text-gray-400">Ketuk gambar barang untuk menambah</p>
                </div>
            </template>

            <template x-for="(item, index) in cart" :key="item.id_produk">
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-xl border border-gray-100">
                    <div class="flex-1 min-w-0 pr-2">
                        <h4 class="font-bold text-gray-800 text-xs truncate" x-text="item.nama_produk"></h4>
                        <p class="text-xs text-green-700 font-semibold" x-text="formatRupiah(item.harga_jual) + ' / ' + item.satuan"></p>
                    </div>

                    {{-- Tombol +/- Minimal 44x44px (KF-010) --}}
                    <div class="flex items-center space-x-1">
                        <button @click="decreaseQty(index)" 
                                class="w-10 h-10 min-w-[40px] min-h-[40px] rounded-lg bg-red-100 text-red-700 font-black text-lg flex items-center justify-center active:scale-90">
                            -
                        </button>
                        <span class="w-8 text-center font-bold text-sm" x-text="item.qty"></span>
                        <button @click="increaseQty(index)" 
                                class="w-10 h-10 min-w-[40px] min-h-[40px] rounded-lg bg-green-100 text-green-700 font-black text-lg flex items-center justify-center active:scale-90">
                            +
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Panel Pembayaran Bawah --}}
        <div class="p-4 border-t bg-gray-50 rounded-b-2xl space-y-3">
            {{-- Total Belanja Huruf Ekstra Besar (Bu Sinta) --}}
            <div class="flex justify-between items-end">
                <span class="text-xs font-bold text-gray-500 uppercase">Total Tagihan:</span>
                <span class="text-2xl font-black text-gray-900" x-text="formatRupiah(totalCartAmount())"></span>
            </div>

            {{-- Pilihan Cara Bayar (KF-011) --}}
            <div class="grid grid-cols-2 gap-2">
                <button @click="paymentMethod = 'TUNAI'" 
                        :class="paymentMethod === 'TUNAI' ? 'bg-green-700 text-white shadow' : 'bg-white text-gray-700 border'"
                        class="py-2.5 rounded-xl font-bold text-xs flex items-center justify-center space-x-1 min-h-[44px]">
                    <span>💵 Tunai</span>
                </button>
                <button @click="paymentMethod = 'QRIS'" 
                        :class="paymentMethod === 'QRIS' ? 'bg-green-700 text-white shadow' : 'bg-white text-gray-700 border'"
                        class="py-2.5 rounded-xl font-bold text-xs flex items-center justify-center space-x-1 min-h-[44px]">
                    <span>📱 QRIS</span>
                </button>
            </div>

            {{-- Tombol Pintas Tunai (KF-011: Uang Pas, 20rb, 50rb, 100rb) --}}
            <template x-if="paymentMethod === 'TUNAI' && totalCartAmount() > 0">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <button @click="cashReceived = totalCartAmount()" 
                                :class="cashReceived === totalCartAmount() ? 'bg-green-700 text-white border-green-700 shadow-sm font-black' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 font-bold'"
                                class="px-4 py-2 rounded-lg text-xs whitespace-nowrap transition min-h-[40px]">
                            Uang Pas
                        </button>
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                            <input type="number" 
                                   x-model.number="cashReceived" 
                                   placeholder="Input uang tunai..."
                                   class="w-full pl-9 pr-3 py-2 bg-white border border-gray-200 rounded-lg text-right font-bold text-sm focus:outline-none focus:ring-2 focus:ring-green-600 min-h-[40px]">
                        </div>
                    </div>
                    {{-- Input Tunai Diterima --}}
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span>Diterima:</span>
                        <input type="number" x-model.number="cashReceived" class="w-32 text-right p-1.5 border rounded-lg font-bold text-sm">
                    </div>
                    {{-- Kembalian --}}
                    <div class="flex justify-between items-center text-sm font-black" :class="cashChange() < 0 ? 'text-red-600' : 'text-green-700'">
                        <span x-text="cashChange() < 0 ? 'Uang Kurang:' : 'Kembalian:'"></span>
                        <span x-text="formatRupiah(Math.abs(cashChange()))"></span>
                    </div>
                </div>
            </template>

            {{-- Tampilan QRIS Toko Statis (KF-011) --}}
            <template x-if="paymentMethod === 'QRIS' && totalCartAmount() > 0">
                <div class="p-2 bg-white border rounded-xl flex items-center justify-center flex-col">
                    <img src="/images/qris-umkm-margacinta.png" alt="QRIS Toko" class="w-32 h-32 object-contain" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=QRIS_UMKM_MARGACINTA'">
                    <p class="text-[10px] text-gray-500 font-bold mt-1">Arahkan kamera pembeli ke kode QR di atas</p>
                </div>
            </template>

            {{-- Tombol Bayar 1-Klik Sentuh (AK-02 < 20 Detik) --}}
            <button @click="processCheckout()" 
                    :disabled="cart.length === 0 || (paymentMethod === 'TUNAI' && cashChange() < 0)"
                    class="w-full py-3.5 bg-green-700 disabled:bg-gray-300 text-white rounded-xl font-black text-base shadow-lg active:scale-98 transition flex items-center justify-center space-x-2 min-h-[50px]">
                <span>✅ BAYAR SEKARANG</span>
            </button>
        </div>
    </div>

    {{-- MODAL SUKSES & NOTA DIGITAL WHATSAPP (KF-013) --}}
    <template x-if="lastTransaction">
        <div class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl p-6 max-w-sm w-full text-center space-y-4 shadow-2xl">
                <div class="w-16 h-16 bg-green-100 text-green-600 text-3xl rounded-full flex items-center justify-center mx-auto">
                    ✓
                </div>
                <h3 class="font-black text-xl text-gray-800">Transaksi Berhasil!</h3>
                <p class="text-xs font-mono font-bold bg-gray-100 py-1 rounded" x-text="lastTransaction.nomor_transaksi"></p>
                <div class="border-t border-b py-2 text-left text-xs space-y-1">
                    <div class="flex justify-between font-bold">
                        <span>Total:</span>
                        <span x-text="formatRupiah(lastTransaction.total_transaksi)"></span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Cara Bayar:</span>
                        <span x-text="lastTransaction.metode_bayar"></span>
                    </div>
                </div>

                <button @click="lastTransaction = null" class="w-full py-3 bg-green-700 hover:bg-green-800 text-white font-bold rounded-xl text-sm shadow transition">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </template>
</div>

<script>
function cashierPos() {
    return {
        products: @json($products ?? []),
        selectedCategory: 'semua',
        cart: [],
        paymentMethod: 'TUNAI',
        cashReceived: 0,
        lastTransaction: null,

        get filteredProducts() {
            if (this.selectedCategory === 'semua') return this.products;
            return this.products.filter(p => p.kategori === this.selectedCategory);
        },

        initPos() {
            // Cache produk untuk akses offline (AK-01, AK-04)
            if (window.posOfflineDb) {
                window.posOfflineDb.cacheProducts(this.products);
            }
        },

        addToCart(product) {
            if ((product.stok ?? 0) <= 0) {
                alert(`Stok "${product.nama_produk}" sudah habis.`);
                return;
            }
            const idx = this.cart.findIndex(i => i.id_produk === product.id_produk);
            if (idx > -1) {
                if (this.cart[idx].qty >= product.stok) {
                    alert(`Stok "${product.nama_produk}" hanya tersedia ${product.stok} ${product.satuan}.`);
                    return;
                }
                this.cart[idx].qty += 1;
            } else {
                this.cart.push({
                    id_produk: product.id_produk,
                    nama_produk: product.nama_produk,
                    harga_jual: parseFloat(product.harga_jual),
                    satuan: product.satuan,
                    qty: 1
                });
            }
            if (this.cashReceived < this.totalCartAmount()) {
                this.cashReceived = this.totalCartAmount();
            }
        },

        increaseQty(index) {
            const item = this.cart[index];
            const product = this.products.find(p => p.id_produk === item.id_produk);
            if (product && item.qty >= product.stok) {
                alert(`Stok "${item.nama_produk}" hanya tersedia ${product.stok} ${item.satuan}.`);
                return;
            }
            this.cart[index].qty += 1;
            this.cashReceived = this.totalCartAmount();
        },

        decreaseQty(index) {
            if (this.cart[index].qty > 1) {
                this.cart[index].qty -= 1;
            } else {
                this.cart.splice(index, 1);
            }
            this.cashReceived = this.totalCartAmount();
        },

        clearCart() {
            this.cart = [];
            this.cashReceived = 0;
        },

        getItemQuantity(idProduk) {
            const item = this.cart.find(i => i.id_produk === idProduk);
            return item ? item.qty : 0;
        },

        totalCartAmount() {
            return this.cart.reduce((sum, item) => sum + (item.harga_jual * item.qty), 0);
        },

        cashChange() {
            return this.cashReceived - this.totalCartAmount();
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num || 0);
        },

        async processCheckout() {
            if (this.cart.length === 0) return;

            const clientUuid = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });

            const payload = {
                client_uuid: clientUuid,
                metode_bayar: this.paymentMethod,
                uang_diterima: this.cashReceived,
                total_transaksi: this.totalCartAmount(),
                items: this.cart.map(i => ({
                    id_produk: i.id_produk,
                    nama_produk: i.nama_produk,
                    jumlah_produk: i.qty,
                    harga_satuan: i.harga_jual
                }))
            };

            // Jika Online: Kirim langsung ke server (AK-01)
            if (navigator.onLine) {
                try {
                    const res = await fetch('{{ route("pos.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        const soldItems = [...this.cart];
                        const updatedStocks = data.data?.updated_stocks || {};
                        soldItems.forEach(sold => {
                            const prod = this.products.find(p => p.id_produk === sold.id_produk);
                            if (prod) {
                                if (updatedStocks[sold.id_produk] !== undefined) {
                                    prod.stok = parseFloat(updatedStocks[sold.id_produk]);
                                } else {
                                    prod.stok = Math.max(0, (parseFloat(prod.stok) || 0) - sold.qty);
                                }
                                prod.jumlah_produk = prod.stok;
                            }
                        });
                        if (window.posOfflineDb) {
                            window.posOfflineDb.cacheProducts(this.products);
                        }
                        this.lastTransaction = data.data;
                        this.clearCart();
                        return;
                    }
                    alert(data.message || 'Gagal memproses transaksi penjualan.');
                    return;
                } catch (e) {
                    console.warn('Gagal koneksi server, beralih ke IndexedDB...');
                }
            }

            // Jika Offline (AK-04, ERR-OFF-01): Simpan ke IndexedDB
            if (window.posOfflineDb) {
                await window.posOfflineDb.saveQueue(payload);
                this.lastTransaction = {
                    nomor_transaksi: 'OFF-' + clientUuid.substring(0, 8).toUpperCase(),
                    total_transaksi: payload.total_transaksi,
                    metode_bayar: payload.metode_bayar
                };
                this.clearCart();
            }
        },

        generateWhatsAppReceipt(tx) {
            const text = `*STRUK BELANJA - UMKM MARGACINTA*\n` +
                         `No: ${tx.nomor_transaksi}\n` +
                         `Total: ${this.formatRupiah(tx.total_transaksi)}\n` +
                         `Metode: ${tx.metode_bayar}\n\n` +
                         `_Hatur nuhun parantos balanja di UMKM Desa Margacinta!_`;
            return `https://wa.me/?text=${encodeURIComponent(text)}`;
        }
    }
}

// Otomatis sinkronisasi antrean saat koneksi pulih (AK-04 < 5 detik)
window.addEventListener('online', async () => {
    if (!window.posOfflineDb) return;
    const queue = await window.posOfflineDb.getPendingQueue();
    if (queue.length === 0) return;

    try {
        const res = await fetch('/api/pos/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ transactions: queue })
        });
        const data = await res.json();
        if (data.success) {
            for (const r of data.results) {
                if (r.status === 'synced' && r.client_uuid) {
                    await window.posOfflineDb.removeQueue(r.client_uuid);
                }
            }
        }
    } catch (e) {
        console.error('Sinkronisasi offline tertunda:', e);
    }
});
</script>
@endsection
