<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#16a34a">
    <title>@yield('title', 'SI-UMKM Margacinta')</title>
    <link rel="manifest" href="/manifest.json">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    <script src="/js/pos-offline/db.js"></script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        .touch-action-manipulation { touch-action: manipulation; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col antialiased select-none">
    {{-- Header Utama --}}
    <header class="bg-green-700 text-white shadow-md sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🏪</span>
                <div>
                    <h1 class="font-bold text-lg leading-tight">SI-UMKM Margacinta</h1>
                    <p class="text-xs text-green-100">Desa Wisata Margacinta</p>
                </div>
            </div>

            {{-- Indikator Koneksi Offline / Online (AK-04) --}}
            <div x-data="{ online: navigator.onLine, pendingCount: 0 }" 
                 x-init="
                    window.addEventListener('online', () => { online = true; syncQueue(); });
                    window.addEventListener('offline', () => { online = false; });
                    setInterval(async () => {
                        if (window.posOfflineDb) {
                            const q = await window.posOfflineDb.getPendingQueue();
                            pendingCount = q.length;
                        }
                    }, 3000);
                 " 
                 class="flex items-center space-x-2">
                <template x-if="online">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-500 text-white shadow-sm">
                        <span class="w-2 h-2 mr-1.5 bg-white rounded-full animate-pulse"></span> Online
                    </span>
                </template>
                <template x-if="!online">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500 text-white shadow-sm">
                        <span class="w-2 h-2 mr-1.5 bg-red-200 rounded-full"></span> Offline
                    </span>
                </template>
                <template x-if="pendingCount > 0">
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full font-bold" x-text="pendingCount + ' antrean'"></span>
                </template>
            </div>
        </div>

        {{-- Navigasi Cepat Mobile --}}
        <nav class="bg-green-800 px-4 py-1.5 flex justify-around text-xs font-medium">
            <a href="/pos" class="px-3 py-1 rounded {{ request()->is('pos') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">🛍️ Kasir Visual</a>
            <a href="/beban" class="px-3 py-1 rounded {{ request()->is('beban*') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">🎙️ Catat Beban</a>
            @if(auth()->check() && auth()->user()->isPemilik())
                <a href="/bom-builder" class="px-3 py-1 rounded {{ request()->is('bom*') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">📋 Resep & HPP</a>
                <a href="/simulator-margin" class="px-3 py-1 rounded {{ request()->is('simulator*') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">🎯 Jaga Harga</a>
                <a href="/ai-pricing" class="px-3 py-1 rounded {{ request()->is('ai-pricing*') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">✨ AI Harga</a>
                <a href="/laporan" class="px-3 py-1 rounded {{ request()->is('laporan*') ? 'bg-green-950 text-white' : 'text-green-100 hover:text-white' }}">📊 Laba Rugi</a>
            @endif
        </nav>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1 max-w-7xl w-full mx-auto p-3 sm:p-4 pb-20">
        @yield('content')
    </main>

    {{-- Registrasi PWA Service Worker --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(err => console.log('SW registration failed:', err));
            });
        }
    </script>
</body>
</html>
