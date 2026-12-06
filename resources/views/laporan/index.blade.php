@extends('layouts.app')

@section('title', 'Laporan Keuangan & Penjualan Koperasi - SMK Kosgoro')

@section('content')
<div class="p-3.5 sm:p-5 max-w-[1400px] mx-auto w-full flex flex-col gap-3.5">

    <!-- HEADER LAPORAN & FILTER PERIODE -->
    <div class="bg-surface-container-lowest rounded-xl p-3.5 sm:p-4 border border-outline-variant shadow-xs flex flex-col xl:flex-row justify-between items-start xl:items-center gap-3">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-base sm:text-lg font-bold text-on-surface">Laporan Koperasi Sekolah</h1>
                <span class="bg-surface-container text-primary font-bold px-2 py-0.5 rounded text-[10px] border border-outline-variant uppercase">
                    Tunai Murni
                </span>
            </div>
            <p class="text-xs text-on-surface-variant mt-0.5">
                Rekapitulasi penjualan tunai dan arus kas harian pertanggungjawaban ke Yayasan SMK Kosgoro.
            </p>
        </div>

        <!-- Tab Periode & Navigasi Tanggal -->
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full xl:w-auto">
            <!-- Tab Harian/Mingguan/Bulanan -->
            <div class="flex bg-surface-container-low p-1 rounded-lg border border-outline-variant w-full sm:w-auto justify-center">
                <a href="{{ route('laporan.index', ['periode' => 'harian', 'tanggal' => $tanggal->toDateString()]) }}" class="h-8 px-3 rounded-md font-bold text-xs flex items-center justify-center transition-all {{ $periode === 'harian' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Harian
                </a>
                <a href="{{ route('laporan.index', ['periode' => 'mingguan', 'tanggal' => $tanggal->toDateString()]) }}" class="h-8 px-3 rounded-md font-bold text-xs flex items-center justify-center transition-all {{ $periode === 'mingguan' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Mingguan
                </a>
                <a href="{{ route('laporan.index', ['periode' => 'bulanan', 'tanggal' => $tanggal->toDateString()]) }}" class="h-8 px-3 rounded-md font-bold text-xs flex items-center justify-center transition-all {{ $periode === 'bulanan' ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Bulanan
                </a>
            </div>

            <!-- Pemilih Tanggal -->
            <div class="flex items-center bg-surface-container-lowest border border-primary rounded-lg overflow-hidden w-full sm:w-auto shadow-xs">
                <a href="{{ route('laporan.index', ['periode' => $periode, 'tanggal' => $prevDate]) }}" aria-label="Hari Sebelumnya" class="h-8 px-2.5 bg-surface-container text-primary hover:bg-surface-container-high border-r border-outline-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">chevron_left</span>
                </a>
                <div class="px-3 py-1 flex items-center gap-1.5 text-on-surface font-bold text-xs">
                    <span class="material-symbols-outlined text-primary text-base">calendar_month</span>
                    <span>{{ $tanggal->locale('id')->translatedFormat('d M Y') }}</span>
                </div>
                <a href="{{ route('laporan.index', ['periode' => $periode, 'tanggal' => $nextDate]) }}" aria-label="Hari Berikutnya" class="h-8 px-2.5 bg-surface-container text-primary hover:bg-surface-container-high border-l border-outline-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">chevron_right</span>
                </a>
            </div>
        </div>
    </div>

    <!-- BANNER STATUS PENGIRIMAN KE YAYASAN -->
    @if(! $isSent)
        <section class="bg-amber-50 rounded-xl p-3.5 border border-amber-300 shadow-xs">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3">
                <div>
                    <div class="inline-flex items-center gap-1.5 bg-amber-600 text-white px-2.5 py-1 rounded-md text-xs font-bold">
                        <span class="material-symbols-outlined text-[16px]">warning</span>
                        <span>STATUS: BELUM DIKIRIM KE YAYASAN</span>
                    </div>
                    <p class="text-xs text-amber-950 font-medium mt-1">
                        Laporan harian wajib dikirimkan setiap hari kerja sebelum pukul {{ $settings['lapor_jam'] }} WIB setelah pemeriksaan fisik kas di laci kasir selesai.
                    </p>
                </div>

                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full lg:w-auto">
                    <form action="{{ route('laporan.kirim-yayasan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                        <button type="submit" class="h-8 px-3.5 bg-secondary text-on-secondary rounded-lg font-bold text-xs hover:bg-opacity-95 active:scale-95 transition-transform flex items-center justify-center gap-1.5 shadow-xs whitespace-nowrap btn-tactile cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">send</span>
                            <span>Kirim ke Yayasan</span>
                        </button>
                    </form>

                    <button type="button" onclick="window.print()" class="h-8 px-3 bg-surface-container-lowest text-primary border border-primary rounded-lg font-bold text-xs hover:bg-surface-container active:scale-95 flex items-center justify-center gap-1 whitespace-nowrap cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">print</span>
                        <span>Cetak</span>
                    </button>

                    <a href="{{ route('laporan.export-csv', ['tanggal' => $tanggal->toDateString()]) }}" class="h-8 px-3 bg-surface-container-lowest text-primary border border-primary rounded-lg font-bold text-xs hover:bg-surface-container active:scale-95 flex items-center justify-center gap-1 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[16px]">download</span>
                        <span>CSV</span>
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="bg-emerald-50 rounded-xl p-3.5 border border-emerald-300 shadow-xs">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3">
                <div>
                    <div class="inline-flex items-center gap-1.5 bg-emerald-600 text-white px-2.5 py-1 rounded-md text-xs font-bold">
                        <span class="material-symbols-outlined text-[16px] fill-icon">check_circle</span>
                        <span>STATUS: SUDAH DIKIRIMKAN KE YAYASAN</span>
                    </div>
                    <p class="text-xs text-emerald-950 font-medium mt-1">
                        Laporan telah terverifikasi pada {{ $laporanPengiriman->dikirim_pada ? $laporanPengiriman->dikirim_pada->format('d/m/Y H:i') : '-' }} WIB oleh {{ $laporanPengiriman->user?->name ?: 'Petugas' }}.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="h-8 px-3 bg-white text-primary border border-primary rounded-lg font-bold text-xs hover:bg-surface-container flex items-center gap-1 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">print</span>
                        <span>Cetak</span>
                    </button>
                    <a href="{{ route('laporan.export-csv', ['tanggal' => $tanggal->toDateString()]) }}" class="h-8 px-3 bg-white text-primary border border-primary rounded-lg font-bold text-xs hover:bg-surface-container flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">download</span>
                        <span>CSV</span>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- KARTU UTAMA: LEMBAR LAPORAN -->
    <section class="bg-surface-container-lowest rounded-xl p-3.5 sm:p-5 border border-outline-variant shadow-xs space-y-3.5">
        <!-- Header Lembar Laporan -->
        <div class="border-b border-outline-variant pb-3 flex flex-col md:flex-row justify-between items-start md:items-center gap-2">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-on-surface">
                    Lembar Rekapitulasi: {{ $tanggal->locale('id')->translatedFormat('l, d F Y') }}
                </h2>
                <p class="text-xs text-on-surface-variant font-medium mt-0.5">
                    Petugas: {{ Auth::user()->name }} | Laci Kasir Utama #01 • SMK Kosgoro
                </p>
            </div>
            <div class="bg-surface-container px-2.5 py-1 rounded-md text-primary font-bold text-xs border border-outline-variant">
                💵 Uang Tunai Dihitung Fisik
            </div>
        </div>

        <!-- 3 CARDS: RINGKASAN KEUANGAN -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <!-- Card 1: Total Penjualan -->
            <div class="bg-surface-container-low rounded-xl p-3.5 border border-outline-variant flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-secondary font-bold text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-lg">payments</span>
                        <span>Penjualan Tunai</span>
                    </div>
                    <div class="mt-1.5 text-lg sm:text-xl font-extrabold text-secondary">
                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-outline-variant text-xs text-on-surface-variant">
                    {{ $totalTransaksiCount }} Transaksi Tunai Lunas
                </div>
            </div>

            <!-- Card 2: Total Pengeluaran -->
            <div class="bg-surface-container-low rounded-xl p-3.5 border border-outline-variant flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-error font-bold text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-lg">shopping_bag</span>
                        <span>Pengeluaran Kas</span>
                    </div>
                    <div class="mt-1.5 text-lg sm:text-xl font-extrabold text-error">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-outline-variant text-xs text-on-surface-variant">
                    Kulakan ATK, Konsumsi & Operasional
                </div>
            </div>

            <!-- Card 3: Saldo Bersih Tunai -->
            <div class="bg-secondary-container rounded-xl p-3.5 border border-secondary flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-on-secondary-fixed font-bold text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-lg">account_balance</span>
                        <span>Saldo Bersih Kas</span>
                    </div>
                    <div class="mt-1.5 text-lg sm:text-xl font-extrabold text-on-secondary-fixed">
                        Rp {{ number_format($saldoBersih, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-secondary text-xs font-bold text-on-secondary-fixed-variant">
                    ✅ Sesuai Fisik di Laci Kasir
                </div>
            </div>
        </div>

        <!-- TABEL RINCIAN BARANG TERJUAL -->
        <div class="space-y-2 pt-1">
            <div class="flex justify-between items-center">
                <h3 class="text-xs sm:text-sm font-bold text-on-surface">Rincian Barang Terjual</h3>
                <span class="text-xs text-on-surface-variant font-medium">{{ $itemSales->count() }} Item Terdata</span>
            </div>

            <div class="border border-outline-variant rounded-xl overflow-hidden bg-surface-container-lowest">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-surface-container border-b border-outline-variant text-on-surface font-bold">
                            <th class="py-2 px-3 text-center w-12">No</th>
                            <th class="py-2 px-3">Kode & Nama Barang</th>
                            <th class="py-2 px-3 text-center">Jumlah</th>
                            <th class="py-2 px-3 text-right">Harga Satuan</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($itemSales as $index => $item)
                            <tr class="hover:bg-surface-container-low transition-colors {{ $index % 2 == 1 ? 'bg-surface-container-low/40' : '' }}">
                                <td class="py-2 px-3 text-center font-bold text-on-surface-variant">{{ $index + 1 }}</td>
                                <td class="py-2 px-3">
                                    <div class="font-bold text-on-surface">{{ $item->nama_barang }}</div>
                                    <div class="text-[10px] font-mono text-on-surface-variant">{{ $item->kode_barang }}</div>
                                </td>
                                <td class="py-2 px-3 text-center font-bold text-primary">
                                    {{ $item->total_qty }} Buah
                                </td>
                                <td class="py-2 px-3 text-right font-medium">
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>
                                <td class="py-2 px-3 text-right font-extrabold text-secondary">
                                    Rp {{ number_format($item->total_subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-on-surface-variant font-medium">
                                    Belum ada data barang terjual pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-surface-container border-t-2 border-outline-variant font-bold text-xs">
                            <td colspan="2" class="py-2 px-3 text-right">Total Rekapitulasi:</td>
                            <td class="py-2 px-3 text-center text-primary">{{ $totalQtyTerjual }} Buah</td>
                            <td class="py-2 px-3 text-right">Total Penjualan:</td>
                            <td class="py-2 px-3 text-right text-secondary text-sm font-extrabold">
                                Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    <!-- RIWAYAT LAPORAN SEBELUMNYA -->
    <section class="bg-surface-container-lowest rounded-xl p-3.5 sm:p-5 border border-outline-variant shadow-xs space-y-3">
        <div class="flex justify-between items-center border-b border-outline-variant pb-2.5">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-xl text-primary">history</span>
                <h3 class="text-xs sm:text-sm font-bold text-on-surface">Riwayat Pengiriman Laporan ke Yayasan</h3>
            </div>
            <span class="bg-surface-container text-on-surface px-2 py-0.5 rounded text-[10px] font-bold border border-outline-variant">
                Arsip Terkini
            </span>
        </div>

        <div class="space-y-2">
            @forelse($riwayatLaporan as $hist)
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-3 bg-surface-container-low rounded-xl border border-outline-variant hover:border-primary transition-colors gap-2.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary font-bold">
                            <span class="material-symbols-outlined text-xl">event_available</span>
                        </div>
                        <div>
                            <div class="text-xs sm:text-sm font-bold text-on-surface">
                                {{ $hist->tanggal->locale('id')->translatedFormat('l, d F Y') }}
                            </div>
                            <div class="text-[11px] text-on-surface-variant font-medium">
                                Penjualan: <strong class="text-on-surface">Rp {{ number_format($hist->total_penjualan, 0, ',', '.') }}</strong> • 
                                Saldo: <strong class="text-secondary">Rp {{ number_format($hist->saldo_bersih, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-between md:justify-end">
                        <div class="flex items-center gap-1.5 bg-secondary-container px-2.5 py-1 rounded-md text-on-secondary-fixed text-xs font-bold">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span>Disetor ({{ $hist->dikirim_pada ? $hist->dikirim_pada->format('H:i') : '-' }} WIB)</span>
                        </div>
                        <a href="{{ route('laporan.index', ['tanggal' => $hist->tanggal->toDateString()]) }}" class="h-7 px-3 bg-white text-primary border border-primary rounded-lg font-bold text-xs hover:bg-surface-container flex items-center justify-center">
                            Buka Lembar
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-on-surface-variant text-center py-4 text-xs">Belum ada arsip pengiriman laporan sebelumnya.</p>
            @endforelse
        </div>
    </section>

</div>
@endsection
