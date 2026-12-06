@extends('layouts.app')

@section('title', 'Transaksi Berhasil - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-4xl mx-auto w-full space-y-5">

    <!-- STATUS HERO BANNER -->
    <div class="w-full bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 shadow-xs border border-emerald-100">
                <span class="material-symbols-outlined text-2xl">check_circle</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                        Transaksi Berhasil!
                    </h1>
                    <span class="px-2.5 py-0.5 {{ $transaksi->metode_pembayaran === 'kasbon' ? 'bg-pink-50 text-pink-700 border-pink-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} font-bold text-[10px] rounded-full border uppercase">
                        {{ strtoupper($transaksi->status) }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $transaksi->metode_pembayaran === 'kasbon' ? 'Kasbon telah dicatat ke data anggota koperasi.' : 'Pembayaran tunai telah dicatat ke buku kas kasir toko.' }}
                </p>
            </div>
        </div>

        <div class="bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-200/80 text-right shrink-0">
            <span class="text-[10px] text-slate-400 font-bold uppercase block">Metode Pembayaran:</span>
            <span class="text-xs font-bold {{ $transaksi->metode_pembayaran === 'kasbon' ? 'text-pink-600' : 'text-emerald-700' }} flex items-center justify-end gap-1 mt-0.5">
                <span class="material-symbols-outlined text-[15px]">{{ $transaksi->metode_pembayaran === 'kasbon' ? 'credit_card' : 'payments' }}</span>
                <span>{{ strtoupper($transaksi->metode_pembayaran) }}</span>
            </span>
        </div>
    </div>

    <!-- STRUK & AKSI PETUGAS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        
        <!-- STRUK DIGITAL -->
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs" id="printReceipt">
            <!-- Header Struk -->
            <div class="text-center pb-4 border-b border-dashed border-slate-200">
                <div class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 mb-1 border border-emerald-100">
                    <span class="material-symbols-outlined text-lg">storefront</span>
                </div>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 leading-tight">
                    {{ $settings['nama_koperasi'] }}
                </h2>
                <p class="text-xs text-emerald-700 font-bold mt-0.5">
                    {{ $settings['nama_sekolah'] }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 font-medium">
                    {{ $settings['alamat'] }} • Telp {{ $settings['telepon'] }}
                </p>
            </div>

            <!-- Meta Data Transaksi -->
            <div class="py-3 bg-slate-50 my-3 px-3.5 rounded-xl border border-slate-200/80 grid grid-cols-2 gap-y-2 gap-x-2 text-xs">
                <div>
                    <span class="text-slate-400 block font-bold text-[10px] uppercase">Nomor Nota:</span>
                    <span class="text-xs sm:text-sm font-extrabold text-emerald-700 font-mono">{{ $transaksi->nomor_nota }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block font-bold text-[10px] uppercase">Waktu:</span>
                    <span class="text-xs font-semibold text-slate-800">
                        {{ $transaksi->created_at->locale('id')->translatedFormat('d M Y • H:i') }} WIB
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 block font-bold text-[10px] uppercase">Petugas Kasir:</span>
                    <span class="text-xs font-semibold text-slate-800">{{ $transaksi->user?->name ?: 'Petugas Kasir' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block font-bold text-[10px] uppercase">Pembeli:</span>
                    <span class="text-xs font-semibold text-slate-800">{{ $transaksi->nama_pembeli }}</span>
                </div>
            </div>

            <!-- Items Table -->
            <div class="border-t border-b border-slate-100 my-3 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-semibold border-b border-slate-100">
                            <th class="py-2.5 px-2">Nama Barang</th>
                            <th class="py-2.5 px-2 text-center">Jml</th>
                            <th class="py-2.5 px-2 text-right">Harga</th>
                            <th class="py-2.5 px-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($transaksi->details as $detail)
                            <tr>
                                <td class="py-2.5 px-2 font-bold text-slate-800">
                                    {{ $detail->nama_barang }}
                                </td>
                                <td class="py-2.5 px-2 text-center font-bold text-slate-700">
                                    {{ $detail->jumlah }}
                                </td>
                                <td class="py-2.5 px-2 text-right text-slate-500 font-mono">
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-2 text-right font-bold text-slate-900 font-mono">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Total Perhitungan -->
            <div class="space-y-1.5 pt-1 text-xs">
                <div class="flex justify-between items-center px-1 font-semibold">
                    <span class="text-slate-500">Total Belanja ({{ $transaksi->details->count() }} item):</span>
                    <span class="text-sm font-extrabold text-slate-900 font-mono">
                        Rp {{ number_format($transaksi->total_belanja, 0, ',', '.') }}
                    </span>
                </div>

                @if($transaksi->metode_pembayaran === 'tunai')
                    <div class="flex justify-between items-center px-1 font-semibold">
                        <span class="text-slate-500">Uang Tunai Diterima:</span>
                        <span class="text-sm font-extrabold text-emerald-700 font-mono">
                            Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-2 p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex justify-between items-center">
                        <span class="text-xs font-bold text-emerald-800">UANG KEMBALIAN:</span>
                        <span class="text-base sm:text-lg font-black text-emerald-700 font-mono">
                            Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}
                        </span>
                    </div>
                @else
                    <div class="mt-2 p-3 bg-pink-50 border border-pink-100 rounded-xl flex justify-between items-center">
                        <span class="text-xs font-bold text-pink-800">METODE PEMBAYARAN:</span>
                        <span class="text-sm font-black text-pink-700">Dicatat Sebagai Kasbon</span>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-dashed border-slate-200 text-center">
                <p class="text-[11px] text-slate-400 font-medium">
                    "{{ $settings['footer_struk'] }}"
                </p>
            </div>
        </section>

        <!-- AKSI PETUGAS KASIR -->
        <section class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                <div class="border-b border-slate-100 pb-2.5">
                    <h3 class="text-sm font-bold text-slate-900">Tindakan Petugas</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Pilih langkah berikutnya setelah transaksi selesai.</p>
                </div>

                <!-- Cetak Struk -->
                <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank" class="w-full h-11 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm shadow-emerald-600/20 text-xs sm:text-sm font-bold">
                    <span class="material-symbols-outlined text-lg">print</span>
                    <span>Cetak Struk Nota (Printer Kasir)</span>
                </a>

                <!-- Transaksi Baru -->
                <a href="{{ route('kasir.index') }}" class="w-full h-11 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition active:scale-[0.99] flex items-center justify-center gap-2 shadow-xs text-xs sm:text-sm font-bold">
                    <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
                    <span>Transaksi Baru (Lanjut Antrean)</span>
                </a>

                <!-- WhatsApp Nota -->
                <a href="{{ $waLink }}" target="_blank" class="w-full h-10 px-4 rounded-xl border border-emerald-300 text-emerald-800 bg-emerald-50/80 hover:bg-emerald-100 transition active:scale-[0.99] flex items-center justify-center gap-2 text-xs font-bold">
                    <span class="material-symbols-outlined text-[18px] text-emerald-700">chat</span>
                    <span>Kirim Salinan Nota via WhatsApp</span>
                </a>
            </div>
        </section>

    </div>

</div>
@endsection
