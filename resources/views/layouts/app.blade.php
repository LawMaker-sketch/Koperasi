<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koperasi Sekolah - SMK Kosgoro Bogor')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <!-- Google Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        kasbon: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            500: '#f43f5e',
                            600: '#e11d48',
                            700: '#be123c',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-block;
            line-height: 1;
        }

        .material-symbols-outlined.fill-icon {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }

        /* Modern subtle scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col text-sm selection:bg-emerald-100 selection:text-emerald-900">

    <!-- TOP HEADER BAR -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-[1920px] mx-auto px-4 lg:px-6 py-2.5 flex justify-between items-center gap-3">
            <!-- Left: Menu Toggle (Hamburger) + School Branding -->
            <div class="flex items-center gap-3">
                <button id="toggle-sidebar-btn" type="button" onclick="toggleSidebar()" aria-label="Buka menu" title="Buka / Tutup Menu" class="h-9 w-9 bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 rounded-lg flex items-center justify-center transition cursor-pointer border border-slate-200/80 active:scale-95 shadow-2xs">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-sm shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[20px]">storefront</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm sm:text-base font-bold text-slate-900 leading-tight">Koperasi Sekolah</span>
                            <span class="hidden md:inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-200/60">
                                SMK KOSGORO
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium">Sistem Penjualan & Kasir Toko</p>
                    </div>
                </a>
            </div>

            <!-- Center: Status Kasir & Tanggal -->
            <div class="hidden xl:flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-100/80 border border-slate-200 text-slate-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-semibold text-slate-800">Kasir Siap Melayani</span>
                <span class="text-slate-300">•</span>
                <span class="text-xs font-medium text-slate-500" id="header-live-clock">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>
            </div>

            <!-- Right: Bantuan Modal + Operator Profile -->
            <div class="flex items-center gap-3">
                <!-- Help Button Header (Hanya di sini, pojok kanan bawah sudah dihapus) -->
                <button type="button" onclick="openHelpModal()" class="h-9 px-3 rounded-lg bg-slate-100 hover:bg-slate-200/80 text-slate-700 border border-slate-200/80 flex items-center gap-1.5 text-xs font-semibold transition cursor-pointer">
                    <span class="material-symbols-outlined text-[18px] text-emerald-600">help</span>
                    <span class="hidden sm:inline">Bantuan</span>
                </button>

                @auth
                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left hidden lg:block leading-tight">
                            <span class="text-xs font-bold text-slate-800 block">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-slate-500 block">Petugas Kasir</span>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- MAIN BODY: WORKSPACE -->
    <div class="flex flex-1 w-full relative">
        <!-- BACKDROP OVERLAY FOR SIDEBAR (DRAWER) -->
        <div id="sidebar-backdrop" onclick="closeSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 hidden transition-opacity duration-300 opacity-0 cursor-pointer"></div>

        <!-- SIDEBAR NAVIGATION DRAWER (OFF-CANVAS: BUKA/TUTUP DENGAN TOMBOL HAMBURGER AGAR TIDAK MEMAKAN TEMPAT) -->
        <aside id="sidebar-nav" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-white shadow-2xl flex flex-col justify-between p-4 transition-transform duration-300 ease-in-out -translate-x-full border-r border-slate-200 overflow-y-auto">
            <div class="space-y-4">
                <!-- Sidebar Drawer Header with Close Button -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg">menu_open</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-900 block leading-tight">Menu Kasir Koperasi</span>
                            <span class="text-[10px] text-slate-500">SMK Kosgoro Kota Bogor</span>
                        </div>
                    </div>
                    <button type="button" onclick="closeSidebar()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition cursor-pointer" title="Tutup Menu">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <nav class="space-y-1.5">
                    <!-- 1. Dashboard Kasir -->
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/60' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('dashboard') ? 'fill-icon text-emerald-600' : 'text-slate-400' }}">dashboard</span>
                            <span>Dashboard Kasir</span>
                        </div>
                        @if(request()->routeIs('dashboard'))
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        @endif
                    </a>

                    <!-- 2. Kasir Penjualan POS -->
                    <a href="{{ route('kasir.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('kasir.*') ? 'bg-emerald-600 text-white font-bold shadow-sm shadow-emerald-600/30' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('kasir.*') ? 'text-white' : 'text-slate-400' }}">point_of_sale</span>
                            <span>Kasir Penjualan (POS)</span>
                        </div>
                        @if(request()->routeIs('kasir.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        @endif
                    </a>

                    <!-- 3. Cek Stok & Harga -->
                    <a href="{{ route('barang.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('barang.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/60' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('barang.*') ? 'fill-icon text-emerald-600' : 'text-slate-400' }}">inventory_2</span>
                            <span>Cek Stok & Harga</span>
                        </div>
                        @if(request()->routeIs('barang.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        @endif
                    </a>

                    <!-- 4. Data Anggota / Kasbon -->
                    <a href="{{ route('anggota.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('anggota.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/60' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('anggota.*') ? 'fill-icon text-emerald-600' : 'text-slate-400' }}">group</span>
                            <span>Data Anggota / Kasbon</span>
                        </div>
                        @if(request()->routeIs('anggota.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        @endif
                    </a>

                    <!-- 5. Riwayat Nota Kasir -->
                    <a href="{{ route('transaksi.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('transaksi.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/60' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('transaksi.*') ? 'fill-icon text-emerald-600' : 'text-slate-400' }}">receipt_long</span>
                            <span>Riwayat Nota Kasir</span>
                        </div>
                        @if(request()->routeIs('transaksi.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        @endif
                    </a>

                    <!-- 6. Pengeluaran Toko -->
                    <a href="{{ route('keuangan.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('keuangan.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/60' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('keuangan.*') ? 'fill-icon text-emerald-600' : 'text-slate-400' }}">account_balance_wallet</span>
                            <span>Pengeluaran Toko</span>
                        </div>
                        @if(request()->routeIs('keuangan.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- Bottom: Logout Action -->
            <div class="pt-3 border-t border-slate-200/80">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 h-9 rounded-xl border border-rose-200 bg-rose-50/50 text-rose-600 hover:bg-rose-100/70 font-semibold text-xs transition active:scale-95 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN VIEW WORKSPACE -->
        <main class="flex-1 min-w-0 flex flex-col {{ request()->routeIs('kasir.*') ? 'h-[calc(100vh-57px)] overflow-hidden' : 'overflow-y-auto' }}">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="mx-4 sm:mx-6 mt-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl flex items-center justify-between gap-3 shadow-xs" role="alert">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-xl text-emerald-600 fill-icon">check_circle</span>
                        <span class="text-xs font-bold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 p-0.5">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div class="mx-4 sm:mx-6 mt-4 p-3.5 bg-sky-50 border border-sky-200 text-sky-900 rounded-xl flex items-center justify-between gap-3 shadow-xs" role="alert">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-xl text-sky-600">info</span>
                        <span class="text-xs font-semibold">{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-sky-700 hover:text-sky-950 p-0.5">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mx-4 sm:mx-6 mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl flex items-start justify-between gap-3 shadow-xs" role="alert">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-xl text-rose-600 mt-0.5">error</span>
                        <div>
                            <span class="text-xs font-bold block mb-0.5">Perhatian: Ada kesalahan data</span>
                            <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 font-medium">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950 p-0.5">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
            @endif

            <!-- Content Slot -->
            @yield('content')
        </main>
    </div>

    <!-- SHARED FOOTER (Disembunyikan saat di layar kasir POS agar tidak mengganggu layout workstation) -->
    @if(!request()->routeIs('kasir.*'))
    <footer class="bg-white border-t border-slate-200/80 text-center w-full z-20">
        <div class="max-w-[1920px] mx-auto flex flex-col sm:flex-row justify-between items-center px-4 lg:px-6 py-2.5 text-xs text-slate-500 gap-2">
            <div>
                © 2026 <strong>Koperasi Sekolah • SMK Kosgoro Kota Bogor</strong>.
            </div>
            <div class="flex items-center gap-2 font-medium text-emerald-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span>
                <span>Sistem Operasional Kasir</span>
            </div>
        </div>
    </footer>
    @endif

    <!-- HELP MODAL DIALOG (Dari tombol bantuan di atas) -->
    <div id="help-modal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-sm shadow-xl p-5 space-y-4 text-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">support_agent</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Pusat Bantuan Kasir</h3>
                        <p class="text-[11px] text-slate-500">Koperasi SMK Kosgoro</p>
                    </div>
                </div>
                <button type="button" onclick="closeHelpModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                    <span class="material-symbols-outlined text-base text-slate-600">close</span>
                </button>
            </div>

            <div class="space-y-2.5">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/70">
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Ruang Tata Usaha (TU):</span>
                    <span class="text-xs font-bold text-emerald-700 block mt-0.5">Ext. 102 (Telepon Internal)</span>
                    <span class="text-[11px] text-slate-500">Kendala teknis jaringan atau komputer kasir.</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/70">
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Pengurus Koperasi (Bu Widya):</span>
                    <span class="text-xs font-bold text-emerald-700 block mt-0.5">0812-3456-7890 (WhatsApp / Telp)</span>
                    <span class="text-[11px] text-slate-500">Pertanyaan seputar inventaris & stok barang fisik.</span>
                </div>
            </div>

            <button type="button" onclick="closeHelpModal()" class="w-full h-9 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold text-xs transition cursor-pointer">
                Tutup Bantuan
            </button>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script>
        function openSidebar() {
            const sidebar = document.getElementById('sidebar-nav');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar && backdrop) {
                backdrop.classList.remove('hidden');
                requestAnimationFrame(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                });
            }
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar-nav');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar && backdrop) {
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                setTimeout(() => {
                    if (backdrop.classList.contains('opacity-0')) {
                        backdrop.classList.add('hidden');
                    }
                }, 300);
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar-nav');
            if (sidebar && sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        function openHelpModal() {
            document.getElementById('help-modal').classList.remove('hidden');
        }

        function closeHelpModal() {
            document.getElementById('help-modal').classList.add('hidden');
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeHelpModal();
                closeSidebar();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
