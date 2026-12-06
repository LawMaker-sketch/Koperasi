@extends('layouts.app')

@section('title', 'Riwayat Nota Kasir - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

    <!-- HEADER & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200/60">
                    Arsip Nota Penjualan
                </span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">{{ $totalTransaksi }} Transaksi Tercatat</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Nota Kasir</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                Rekaman semua struk dan nota penjualan tunai serta kasbon koperasi sekolah.
            </p>
        </div>

        <a href="{{ route('kasir.index') }}" class="h-10 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm shadow-emerald-600/20 active:scale-95 transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
            <span>Kasir Penjualan Baru</span>
        </a>
    </div>

    <!-- FILTER BAR -->
    <section class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form action="{{ route('transaksi.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Search Nota / Pembeli -->
            <div class="sm:col-span-5 relative">
                <span class="material-symbols-outlined absolute left-3.5 text-slate-400 pointer-events-none text-xl top-2.5">search</span>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search }}" 
                    placeholder="Cari nomor nota atau nama pembeli..." 
                    class="w-full h-10 pl-11 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600"
                >
            </div>

            <!-- Tanggal -->
            <div class="sm:col-span-3">
                <input 
                    type="date" 
                    name="tanggal" 
                    value="{{ $tanggal }}" 
                    class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600 cursor-pointer"
                >
            </div>

            <!-- Status Pembayaran -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Tunai Lunas</option>
                    <option value="kasbon" {{ $status === 'kasbon' ? 'selected' : '' }}>Kasbon</option>
                </select>
            </div>

            <!-- Tombol Filter & Reset -->
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 h-10 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs transition active:scale-95 cursor-pointer">
                    Filter
                </button>
                @if($search || $tanggal || $status)
                    <a href="{{ route('transaksi.index') }}" class="h-10 px-3 bg-slate-100 hover:bg-slate-200 rounded-xl font-semibold text-xs flex items-center justify-center text-slate-700 transition" title="Reset Filter">
                        <span class="material-symbols-outlined text-base">refresh</span>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- TABEL RIWAYAT NOTA -->
    <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold">
                        <th class="py-3 px-3.5">NO. NOTA & WAKTU</th>
                        <th class="py-3 px-3.5">PEMBELI</th>
                        <th class="py-3 px-3.5">RINCIAN BARANG</th>
                        <th class="py-3 px-3.5 text-right">TOTAL BELANJA</th>
                        <th class="py-3 px-3.5 text-right">UANG TUNAI</th>
                        <th class="py-3 px-3.5 text-right">KEMBALIAN</th>
                        <th class="py-3 px-3.5 text-center">METODE</th>
                        <th class="py-3 px-3.5 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse($transaksis as $trx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3.5 whitespace-nowrap">
                                <span class="font-bold text-slate-900 font-mono text-xs block">{{ $trx->nomor_nota }}</span>
                                <span class="text-[11px] text-slate-400">{{ $trx->created_at->format('d/m/Y H:i') }} WIB</span>
                            </td>
                            <td class="py-3 px-3.5 font-bold text-slate-900">
                                {{ $trx->nama_pembeli }}
                            </td>
                            <td class="py-3 px-3.5 text-slate-500 max-w-xs truncate text-[11px]">
                                {{ $trx->details->map(fn($d) => "{$d->jumlah}x {$d->nama_barang}")->join(', ') ?: '-' }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($trx->total_belanja, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                                {{ $trx->metode_pembayaran === 'kasbon' ? '-' : 'Rp ' . number_format($trx->uang_diterima, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-medium text-emerald-600 whitespace-nowrap">
                                {{ $trx->kembalian > 0 ? 'Rp ' . number_format($trx->kembalian, 0, ',', '.') : ($trx->metode_pembayaran === 'kasbon' ? '-' : 'Pas') }}
                            </td>
                            <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $trx->metode_pembayaran === 'kasbon' ? 'bg-pink-50 text-pink-700 border border-pink-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }} text-[10px] font-bold">
                                    {{ $trx->metode_pembayaran === 'kasbon' ? 'Kasbon' : 'Tunai' }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                <a href="{{ route('transaksi.cetak', $trx->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                    <span class="material-symbols-outlined text-[14px]">print</span>
                                    <span>Cetak</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 text-center text-slate-400">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <span class="material-symbols-outlined text-4xl text-slate-300">receipt_long</span>
                                    <h4 class="text-xs font-bold text-slate-700">Belum Ada Riwayat Transaksi</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">
                                        Data transaksi baru akan tercatat di sini setelah transaksi kasir diselesaikan.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-slate-50/80 border-t border-slate-200 flex justify-between items-center text-xs text-slate-500">
            <span>Total Nota: <strong>{{ $transaksis->total() }}</strong></span>
            <div>
                {{ $transaksis->links() }}
            </div>
        </div>
    </section>

</div>
@endsection
