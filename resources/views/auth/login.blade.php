@extends('layouts.guest')

@section('title', 'Masuk Kasir - Koperasi Sekolah SMK Kosgoro')

@section('content')
<main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-auto">
    <div class="w-full max-w-4xl bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        
        <!-- LEFT COLUMN: Identitas Koperasi Sekolah (5 Cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 p-6 sm:p-8 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
            <div class="absolute -left-12 -bottom-12 w-48 h-48 rounded-full bg-emerald-400/20 blur-xl pointer-events-none"></div>

            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-emerald-100 text-xs font-semibold">
                    <span class="material-symbols-outlined text-sm">verified</span>
                    <span>Portal Kasir Operasional</span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Koperasi Sekolah<br>SMK Kosgoro
                    </h1>
                    <p class="text-emerald-100/90 text-xs sm:text-sm mt-2 leading-relaxed">
                        Sistem kasir penjualan tunai, pencatatan kasbon siswa & guru, serta inventaris barang sekolah.
                    </p>
                </div>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-white/15 space-y-3 text-xs">
                <div class="flex items-center gap-3 text-emerald-100">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-base">point_of_sale</span>
                    </div>
                    <span>Transaksi Kasir Cepat & Cetak Nota</span>
                </div>
                <div class="flex items-center gap-3 text-emerald-100">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-base">receipt_long</span>
                    </div>
                    <span>Pencatatan Kasbon Rapi & Terdata</span>
                </div>
                <div class="flex items-center gap-3 text-emerald-100">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-base">inventory_2</span>
                    </div>
                    <span>Kelola Stok & Foto Barang Mudah</span>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Login Form (7 Cols) -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto space-y-5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Silakan masukkan username dan kata sandi untuk mulai bertugas.
                    </p>
                </div>

                @if($errors->any())
                    <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl flex items-center gap-2.5 text-xs font-medium">
                        <span class="material-symbols-outlined text-lg shrink-0 text-rose-500">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4" id="loginForm">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Username / Akun
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">
                                person
                            </span>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                value="{{ old('username', 'kasir') }}" 
                                placeholder="Masukkan username..." 
                                required 
                                autofocus
                                autocomplete="username"
                                class="w-full h-11 pl-10 pr-3.5 text-xs sm:text-sm font-medium text-slate-800 bg-slate-50 rounded-xl border border-slate-200 focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition-all"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">
                                lock
                            </span>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                value="password"
                                placeholder="Masukkan kata sandi..." 
                                required 
                                autocomplete="current-password"
                                class="w-full h-11 pl-10 pr-10 text-xs sm:text-sm font-medium text-slate-800 bg-slate-50 rounded-xl border border-slate-200 focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition-all"
                            >
                            <button 
                                type="button" 
                                id="togglePasswordBtn" 
                                aria-label="Lihat kata sandi" 
                                class="absolute right-2 h-8 w-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 transition"
                            >
                                <span class="material-symbols-outlined text-lg" id="eyeIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                id="rememberMe" 
                                name="rememberMe" 
                                value="1" 
                                checked 
                                class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500/30 cursor-pointer"
                            >
                            <span class="text-xs text-slate-600 font-medium">
                                Ingat sesi login
                            </span>
                        </label>
                    </div>

                    <!-- Quick Login Hint / One-click button -->
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-bold text-slate-700 block">Akun Kasir Cepat:</span>
                            <span class="text-[11px] text-slate-500">Bapak Holidin (kasir)</span>
                        </div>
                        <button type="button" onclick="setLogin('kasir', 'password')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-xs transition active:scale-95 cursor-pointer">
                            Isi Otomatis
                        </button>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-11 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 active:scale-[0.99] transition-all cursor-pointer"
                    >
                        <span>Masuk ke Kasir</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const eyeIcon = document.getElementById('eyeIcon');

        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', () => {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
            });
        }
    });

    function setLogin(u, p) {
        document.getElementById('username').value = u;
        document.getElementById('password').value = p;
    }
</script>
@endpush
