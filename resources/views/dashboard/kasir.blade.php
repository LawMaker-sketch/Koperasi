@extends('layouts.app')

@section('title', 'Dashboard Kasir - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">
    
    <!-- HEADER SAPAAN KASIR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200/60">
                    Kasir Operasional
                </span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">SMK Kosgoro Bogor</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Selamat Bertugas, {{ Auth::user()->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }} • Sistem siap melayani pembelian tunai & kasbon.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.location.reload()" class="h-9 px-3.5 bg-slate-50 hover:bg-slate-100 text-slate-700 rounded-xl border border-slate-200 text-xs font-semibold flex items-center gap-1.5 transition active:scale-95 cursor-pointer">
                <span class="material-symbols-outlined text-[16px] text-emerald-600">sync</span>
                <span>Segarkan Data</span>
            </button>
        </div>
    </div>

    <!-- DUA TOMBOL AKSI CEPAT UTAMA KASIR -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Tombol Mulai Penjualan Baru POS -->
        <a href="{{ route('kasir.index') }}" class="group flex items-center justify-between p-5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-2xl shadow-sm hover:shadow-md transition-all active:scale-[0.99] cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-2xl text-white">shopping_cart_checkout</span>
                </div>
                <div>
                    <span class="text-base sm:text-lg font-bold block leading-tight">Mulai Penjualan Baru (POS)</span>
                    <span class="text-xs text-emerald-100 block mt-1">Buka layar kasir untuk melayani siswa & guru</span>
                </div>
            </div>
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0 group-hover:translate-x-1 transition-transform">
                <span class="material-symbols-outlined text-lg text-white">arrow_forward</span>
            </div>
        </a>

        <!-- Tombol Catat Pengeluaran Toko -->
        <a href="{{ route('keuangan.index') }}" class="group flex items-center justify-between p-5 bg-gradient-to-r from-slate-800 to-slate-900 text-white rounded-2xl shadow-sm hover:shadow-md transition-all active:scale-[0.99] cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-2xl text-rose-300">payments</span>
                </div>
                <div>
                    <span class="text-base sm:text-lg font-bold block leading-tight">Catat Pengeluaran Toko</span>
                    <span class="text-xs text-slate-300 block mt-1">Belanja operasional kasir, kulakan ATK, atau plastik</span>
                </div>
            </div>
            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center shrink-0 group-hover:translate-x-1 transition-transform">
                <span class="material-symbols-outlined text-lg text-white">arrow_forward</span>
            </div>
        </a>
    </div>

    <!-- 4 KARTU STATISTIK KASIR HARI INI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Kartu 1: Omzet Masuk Hari Ini -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Uang Masuk Hari Ini</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">payments</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xl sm:text-2xl font-black text-emerald-600 tracking-tight block">
                    Rp {{ number_format($totalOmzetHariIni, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Penjualan kasir tunai</span>
            </div>
        </div>

        <!-- Kartu 2: Nota / Transaksi -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Transaksi Dilayani</span>
                <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                    {{ $jumlahTransaksiHariIni }} Nota
                </span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Total nota kasir hari ini</span>
            </div>
        </div>

        <!-- Kartu 3: Barang Fisik Terjual -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Barang Terjual</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight block">
                    {{ $totalItemTerjualHariIni }} Buah
                </span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Total kuantitas barang</span>
            </div>
        </div>

        <!-- Kartu 4: Pengeluaran Toko -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Pengeluaran Hari Ini</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">money_off</span>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xl sm:text-2xl font-black text-rose-600 tracking-tight block">
                    Rp {{ number_format($pengeluaranHariIni, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Biaya operasional kasir</span>
            </div>
        </div>
    </div>

    <!-- PINTASAN MENU CEPAT -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="{{ route('barang.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-300 hover:shadow-sm transition-all flex items-center justify-between group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl">search</span>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition">Cek Stok & Harga Barang</h4>
                    <p class="text-xs text-slate-500">Lihat katalog inventaris, foto, dan harga barang</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-slate-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all">arrow_forward</span>
        </a>

        <a href="{{ route('anggota.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-300 hover:shadow-sm transition-all flex items-center justify-between group">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-xl">badge</span>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-teal-700 transition">Data Anggota & Kasbon</h4>
                    <p class="text-xs text-slate-500">Periksa daftar nama siswa/guru dan riwayat kasbon</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-slate-400 group-hover:text-teal-600 group-hover:translate-x-1 transition-all">arrow_forward</span>
        </a>
    </div>

    <!-- TABEL TRANSAKSI KASIR TERAKHIR -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex justify-between items-center gap-3 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Transaksi Kasir Terakhir</h2>
                <p class="text-xs text-slate-500 mt-0.5">Nota penjualan yang baru saja diselesaikan di meja kasir</p>
            </div>
            <div>
                <a href="{{ route('transaksi.index') }}" class="h-8 px-3 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-xs flex items-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Lihat Semua Nota</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto mt-2">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                        <th class="py-3 px-3">NO. NOTA & WAKTU</th>
                        <th class="py-3 px-3">PEMBELI</th>
                        <th class="py-3 px-3">RINCIAN BARANG</th>
                        <th class="py-3 px-3 text-right">TOTAL BELANJA</th>
                        <th class="py-3 px-3 text-right">KEMBALIAN</th>
                        <th class="py-3 px-3 text-center">METODE</th>
                        <th class="py-3 px-3 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentTransactions as $trx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3 whitespace-nowrap">
                                <span class="font-bold text-slate-900 font-mono text-xs block">{{ $trx->nomor_nota }}</span>
                                <span class="text-[11px] text-slate-400">{{ $trx->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">
                                {{ $trx->nama_pembeli }}
                            </td>
                            <td class="py-3 px-3 text-slate-500 max-w-xs truncate text-[11px]">
                                {{ $trx->details->map(fn($d) => "{$d->jumlah}x {$d->nama_barang}")->join(', ') ?: '-' }}
                            </td>
                            <td class="py-3 px-3 text-right font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($trx->total_belanja, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3 text-right font-medium text-emerald-600 whitespace-nowrap">
                                {{ $trx->kembalian > 0 ? 'Rp ' . number_format($trx->kembalian, 0, ',', '.') : ($trx->metode_pembayaran === 'kasbon' ? '-' : 'Uang Pas') }}
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $trx->metode_pembayaran === 'kasbon' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }} text-[11px] font-semibold">
                                    {{ $trx->metode_pembayaran === 'kasbon' ? 'Kasbon' : 'Tunai' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <a href="{{ route('transaksi.cetak', $trx->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                    <span class="material-symbols-outlined text-[14px]">print</span>
                                    <span>Cetak</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                        <span class="material-symbols-outlined text-2xl">point_of_sale</span>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800">Belum Ada Transaksi</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        Data kasir masih bersih dan siap digunakan untuk melayani transaksi pertama.
                                    </p>
                                    <div class="pt-2">
                                        <a href="{{ route('kasir.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold text-xs shadow-xs transition">
                                            <span class="material-symbols-outlined text-base">add</span>
                                            <span>Mulai Transaksi Pertama</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
