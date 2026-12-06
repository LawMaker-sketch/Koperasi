@extends('layouts.app')

@section('title', 'Pengeluaran Toko & Buku Kas - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

    <!-- HEADER & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200/60">
                    Buku Kas Tunai
                </span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">SMK Kosgoro Bogor</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pengeluaran & Buku Kas Toko</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                Pencatatan arus kas uang keluar kasir (belanja stok barang, plastik, ATK operasional toko).
            </p>
        </div>

        <!-- Tombol Catat Pengeluaran Baru: (+) Satu Saja -->
        <button type="button" onclick="openExpenseModal()" class="h-10 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm shadow-rose-600/20 active:scale-95 transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Catat Pengeluaran Baru</span>
        </button>
    </div>

    <!-- 3 KARTU RINGKASAN ARUS KAS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Pemasukan -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">arrow_downward</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Pemasukan Kasir Tunai</span>
                <span class="text-xl sm:text-2xl font-black text-emerald-600 block mt-0.5">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 font-medium">Dari penjualan kasir POS</span>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">arrow_upward</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Pengeluaran Toko</span>
                <span class="text-xl sm:text-2xl font-black text-rose-600 block mt-0.5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 font-medium">Belanja operasional & stok</span>
            </div>
        </div>

        <!-- Saldo Kas Fisik -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Sisa Saldo Kas Tunai</span>
                <span class="text-xl sm:text-2xl font-black text-slate-900 block mt-0.5">Rp {{ number_format($saldoKasTunai, 0, ',', '.') }}</span>
                <span class="text-[11px] text-teal-600 font-medium">Uang kas bersih saat ini</span>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <section class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form action="{{ route('keuangan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-6 relative">
                <span class="material-symbols-outlined absolute left-3.5 text-slate-400 pointer-events-none text-xl top-2.5">search</span>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search }}" 
                    placeholder="Cari keterangan pengeluaran / kode transaksi..." 
                    class="w-full h-10 pl-11 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600"
                >
            </div>

            <div class="sm:col-span-4">
                <select name="jenis" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                    <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis (Pemasukan & Pengeluaran)</option>
                    <option value="pengeluaran" {{ $jenis === 'pengeluaran' ? 'selected' : '' }}>Khusus Pengeluaran Toko</option>
                    <option value="pemasukan" {{ $jenis === 'pemasukan' ? 'selected' : '' }}>Khusus Pemasukan Kasir</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 h-10 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs transition active:scale-95 cursor-pointer">
                    Filter
                </button>
                @if($search || $jenis)
                    <a href="{{ route('keuangan.index') }}" class="h-10 px-3 bg-slate-100 hover:bg-slate-200 rounded-xl font-semibold text-xs flex items-center justify-center text-slate-700 transition" title="Reset Filter">
                        <span class="material-symbols-outlined text-base">refresh</span>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- TABEL CATATAN ARUS KAS -->
    <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold">
                        <th class="py-3 px-3.5">KODE & TANGGAL</th>
                        <th class="py-3 px-3.5">JENIS</th>
                        <th class="py-3 px-3.5">KATEGORI</th>
                        <th class="py-3 px-3.5">KETERANGAN PENGELUARAN</th>
                        <th class="py-3 px-3.5 text-right">NOMINAL (RP)</th>
                        <th class="py-3 px-3.5 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse($keuangans as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3.5 whitespace-nowrap">
                                <span class="font-bold text-slate-900 font-mono text-xs block">{{ $item->kode_transaksi }}</span>
                                <span class="text-[11px] text-slate-400">{{ $item->tanggal->format('d/m/Y') }}</span>
                            </td>
                            <td class="py-3 px-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $item->jenis === 'pemasukan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }} text-[10px] font-bold">
                                    {{ strtoupper($item->jenis) }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $item->kategori }}
                            </td>
                            <td class="py-3 px-3.5 text-slate-600">
                                {{ $item->keterangan }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-bold whitespace-nowrap {{ $item->jenis === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $item->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                @if(!$item->transaksi_id)
                                    <form action="{{ route('keuangan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan pengeluaran ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition" title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-slate-400 italic">Otomatis POS</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-14 text-center text-slate-400">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <span class="material-symbols-outlined text-4xl text-slate-300">payments</span>
                                    <h4 class="text-xs font-bold text-slate-700">Belum Ada Catatan Keuangan</h4>
                                    <p class="text-[11px] text-slate-400 leading-relaxed">
                                        Klik "Catat Pengeluaran Baru" untuk mencatat uang keluar toko.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-slate-50/80 border-t border-slate-200 flex justify-between items-center text-xs text-slate-500">
            <span>Total Catatan: <strong>{{ $keuangans->total() }}</strong></span>
            <div>
                {{ $keuangans->links() }}
            </div>
        </div>
    </section>

</div>

<!-- MODAL CATAT PENGELUARAN BARU -->
<div id="modal-expense" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md shadow-2xl p-5 sm:p-6 space-y-4 text-xs">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">money_off</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Catat Pengeluaran Kas Toko</h3>
                    <p class="text-[11px] text-slate-500">Catat uang kas yang keluar untuk operasional toko</p>
                </div>
            </div>
            <button type="button" onclick="closeExpenseModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form action="{{ route('keuangan.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <input type="hidden" name="jenis" value="pengeluaran">

            <!-- Nominal Pengeluaran -->
            <div>
                <label for="nominal" class="block font-semibold text-slate-700 mb-1">
                    NOMINAL PENGELUARAN (RP) <span class="text-rose-500">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-xs font-bold text-slate-400">Rp</span>
                    <input 
                        type="number" 
                        id="nominal" 
                        name="nominal" 
                        required 
                        min="1" 
                        placeholder="Contoh: 50000" 
                        class="w-full h-11 pl-10 pr-3.5 font-bold text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-500/20 outline-none"
                    >
                </div>
            </div>

            <!-- Kategori Pengeluaran -->
            <div>
                <label for="kategori" class="block font-semibold text-slate-700 mb-1">
                    KATEGORI PENGELUARAN <span class="text-rose-500">*</span>
                </label>
                <select id="kategori" name="kategori" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-rose-500 cursor-pointer">
                    <option value="Kulakan ATK & Perlengkapan">Kulakan ATK & Perlengkapan</option>
                    <option value="Plastik & Kemasan">Plastik & Kresek Kasir</option>
                    <option value="Konsumsi & Air Minum">Konsumsi Toko & Air Minum</option>
                    <option value="Listrik & Operasional">Listrik / Kuota / Operasional</option>
                    <option value="Kebersihan & Sanitasi">Peralatan Kebersihan Toko</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label for="tanggal" class="block font-semibold text-slate-700 mb-1">
                    TANGGAL PENGELUARAN <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="date" 
                    id="tanggal" 
                    name="tanggal" 
                    value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" 
                    required 
                    class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-rose-500 cursor-pointer"
                >
            </div>

            <!-- Keterangan / Catatan -->
            <div>
                <label for="keterangan" class="block font-semibold text-slate-700 mb-1">
                    KETERANGAN / NOTA PENGELUARAN <span class="text-rose-500">*</span>
                </label>
                <textarea 
                    id="keterangan" 
                    name="keterangan" 
                    rows="2" 
                    required 
                    placeholder="Contoh: Beli 2 pak plastik kresek kecil di pasar" 
                    class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-rose-500"
                ></textarea>
            </div>

            <!-- Action buttons -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeExpenseModal()" class="h-9 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition active:scale-95 cursor-pointer flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    <span>Simpan Pengeluaran</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openExpenseModal() {
        document.getElementById('modal-expense').classList.remove('hidden');
        document.getElementById('nominal').focus();
    }

    function closeExpenseModal() {
        document.getElementById('modal-expense').classList.add('hidden');
    }
</script>
@endpush
