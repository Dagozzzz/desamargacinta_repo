<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GTI ERP') - Sistem ERP Manufaktur</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf0',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Alpine.js untuk komponen interaktif dan Kasir Visual -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    <script src="/js/pos-offline/db.js"></script>

    <style>
        /* Pulse wave animation for Voice Recording */
        @keyframes soundwave {
            0%, 100% { height: 6px; }
            50% { height: 26px; }
        }
        .animate-wave-1 { animation: soundwave 1s ease-in-out infinite; }
        .animate-wave-2 { animation: soundwave 1.2s ease-in-out infinite 0.15s; }
        .animate-wave-3 { animation: soundwave 0.8s ease-in-out infinite 0.3s; }
        .animate-wave-4 { animation: soundwave 1.1s ease-in-out infinite 0.45s; }
        .animate-wave-5 { animation: soundwave 0.9s ease-in-out infinite 0.2s; }

        /* Hilangkan panah atas/bawah bawaan pada semua input angka/harga */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen flex">

    <!-- ==================== SIDEBAR KIRI (LEFT NAVIGATION) ==================== -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col min-h-screen sticky top-0 h-screen z-40 border-r border-slate-800">
        
        <!-- Brand Header -->
        <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800/80 gap-3">
            <img src="/images/logo-gti.png" alt="Logo GTI" class="w-9 h-9 rounded-xl object-cover shadow-md border border-slate-700/60">
            <div>
                <span class="text-white font-bold text-base tracking-tight">GTI</span>
            </div>
        </div>

        <!-- Navigation Menu Links -->
        <nav class="flex-1 px-4 py-5 space-y-6 overflow-y-auto">
            
            <!-- SECTION 1: DASHBOARD -->
            <div>
                <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Utama</p>
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    <i class="fa-solid fa-gauge w-5 text-center mr-3 text-sm {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- SECTION 2: MASTER DATA (BERURUTAN SESUAI SPESIFIKASI) -->
            <div>
                <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Master Data</p>
                <div class="space-y-1">
                    
                    <!-- 1. Bill of Material (BOM) -->
                    <a href="{{ route('master.bill-of-material.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('master.bill-of-material.*') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-sitemap w-5 text-center mr-3 text-sm {{ request()->routeIs('master.bill-of-material.*') ? 'text-white' : 'text-emerald-400' }}"></i>
                        <span class="flex-1">1. Bill of Material (BOM)</span>
                    </a>

                    <!-- 2. Bahan Baku (BBB) -->
                    <a href="{{ route('master.bahan-baku.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('master.bahan-baku.*') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-seedling w-5 text-center mr-3 text-sm {{ request()->routeIs('master.bahan-baku.*') ? 'text-white' : 'text-amber-400' }}"></i>
                        <span class="flex-1">2. Bahan Baku (BBB)</span>
                    </a>

                    <!-- 3. Produk Jadi -->
                    <a href="{{ route('master.produk.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('master.produk.*') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-box-open w-5 text-center mr-3 text-sm {{ request()->routeIs('master.produk.*') ? 'text-white' : 'text-blue-400' }}"></i>
                        <span class="flex-1">3. Produk Jadi</span>
                    </a>

                    <!-- 4. Biaya Tenaga Kerja Langsung (BTKL) -->
                    <a href="{{ route('master.btkl.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('master.btkl.*') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-user-gear w-5 text-center mr-3 text-sm {{ request()->routeIs('master.btkl.*') ? 'text-white' : 'text-purple-400' }}"></i>
                        <span class="flex-1">4. Tenaga Kerja (BTKL)</span>
                    </a>

                    <!-- 5. Biaya Overhead Pabrik (BOP) -->
                    <a href="{{ route('master.bop.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('master.bop.*') ? 'bg-brand-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-bolt w-5 text-center mr-3 text-sm {{ request()->routeIs('master.bop.*') ? 'text-white' : 'text-rose-400' }}"></i>
                        <span class="flex-1">5. Overhead Pabrik (BOP)</span>
                    </a>

                </div>
            </div>

            <!-- SECTION 3: TRANSAKSI (SESUAI FOTO REFERENSI) -->
            <div>
                <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Transaksi</p>
                <div class="space-y-1">
                    
                    <!-- Biaya Produksi & HPP (Menu Utama Hijau Aktif) -->
                    <a href="{{ route('transaksi.biaya-produksi.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('transaksi.biaya-produksi.*') ? 'bg-brand-600 text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                        <i class="fa-solid fa-calculator w-5 text-center mr-3 text-sm {{ request()->routeIs('transaksi.biaya-produksi.*') ? 'text-white' : 'text-emerald-400' }}"></i>
                        <span class="flex-1">Biaya Produksi & HPP</span>
                    </a>

                    <!-- Pembelian Bahan Baku -->
                    <a href="{{ route('transaksi.pembelian.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('transaksi.pembelian.*') ? 'bg-brand-600 text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }} transition-colors">
                        <i class="fa-solid fa-cart-shopping w-5 text-center mr-3 text-sm {{ request()->routeIs('transaksi.pembelian.*') ? 'text-white' : 'text-blue-400' }}"></i>
                        <span class="flex-1">Pembelian Bahan Baku</span>
                    </a>

                    <!-- Penjualan (Kasir) -->
                    <a href="/pos" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('pos*') ? 'bg-brand-600 text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }} transition-colors">
                        <i class="fa-solid fa-cash-register w-5 text-center mr-3 text-sm {{ request()->is('pos*') ? 'text-white' : 'text-emerald-400' }}"></i>
                        <span class="flex-1">Penjualan (Kasir)</span>
                    </a>

                    <!-- Riwayat Transaksi Penjualan -->
                    <a href="{{ route('transaksi.penjualan.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('transaksi.penjualan.*') ? 'bg-brand-600 text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }} transition-colors">
                        <i class="fa-solid fa-receipt w-5 text-center mr-3 text-sm {{ request()->routeIs('transaksi.penjualan.*') ? 'text-white' : 'text-amber-400' }}"></i>
                        <span class="flex-1">Riwayat Penjualan</span>
                    </a>

                </div>
            </div>

            <!-- SECTION 4: AKUNTANSI -->
            <div>
                <p class="px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Akuntansi</p>
                <div class="space-y-1">
                    <a href="{{ route('akuntansi.jurnal.index') }}" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('akuntansi.jurnal.*') ? 'bg-brand-600 text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }} transition-colors">
                        <i class="fa-solid fa-book-journal-whills w-5 text-center mr-3 text-sm {{ request()->routeIs('akuntansi.jurnal.*') ? 'text-white' : 'text-purple-400' }}"></i>
                        <span class="flex-1">Jurnal & Buku Besar</span>
                    </a>
                    <!-- <a href="/laporan" class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 transition-colors">
                        <i class="fa-solid fa-chart-pie w-5 text-center mr-3 text-sm text-slate-500"></i>
                        <span class="flex-1">Laporan Keuangan</span>
                    </a> -->
                </div>
            </div>

        </nav>

        <!-- Sidebar User Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/50 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-brand-700 text-white flex items-center justify-center font-bold text-xs">
                {{ strtoupper(substr(auth()->user()->nama_lengkap ?? 'AD', 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->nama_lengkap ?? 'Administrator' }}</p>
                <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@gti-mfg.com' }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white flex items-center justify-center transition">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>

    </aside>

    <!-- ==================== MAIN CONTENT AREA ==================== -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Top Header / App Bar -->
        <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-30 flex items-center justify-between px-6 shadow-sm">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-semibold text-slate-700">@yield('page_title', 'Master Data Manufaktur')</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Sistem Aktif
                </span>
                <span class="text-xs text-slate-400">|</span>
                <span class="text-xs text-slate-500"><i class="fa-regular fa-calendar mr-1"></i> {{ date('d M Y') }}</span>
            </div>
        </header>

        <!-- Body Content -->
        <main class="flex-1 p-6 md:p-8">

            <!-- Flash Success Message -->
            @if(session('success'))
                <div class="mb-6 flex items-center p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="text-sm font-medium flex-1">
                        {{ session('success') }}
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            <!-- Flash Error Message -->
            @if(session('error'))
                <div class="mb-6 flex items-center p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm animate-fade-in">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="text-sm font-medium flex-1">
                        {{ session('error') }}
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-6 flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-sm text-rose-800">
                            Terdapat kesalahan pada form input Anda:
                        </div>
                        <ul class="list-disc list-inside text-xs text-rose-700 space-y-1 mt-1.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-700 p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-4 px-6 text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div>
                &copy; {{ date('Y') }} <strong>GTI ERP</strong> - Modul Master Data Manufaktur.
            </div>
            <div class="text-slate-400">
                Arsitektur Standar Laravel MVC & Repository Pattern
            </div>
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
