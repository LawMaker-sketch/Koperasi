@extends('layouts.app')

@section('title', 'Cek Stok & Harga Barang - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

    <!-- HEADLINE & SUBJUDUL & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200/60">
                    Katalog & Inventaris
                </span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">Stok & Harga Jual</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Cek Stok & Harga</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                Kelola inventaris barang koperasi, foto produk, harga jual tunai, dan pantau stok minimum.
            </p>
        </div>

        <!-- Tombol Tambah Barang Baru: (+) Satu Saja -->
        <button type="button" onclick="openAddModal()" class="h-10 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-xl flex items-center justify-center gap-2 shadow-sm shadow-emerald-600/20 active:scale-95 transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Barang Baru</span>
        </button>
    </div>

    <!-- 3 KARTU RINGKASAN CEPAT -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Total Jenis Barang -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                <span class="material-symbols-outlined text-2xl">category</span>
            </div>
            <div>
                <div class="text-xs text-slate-500 font-semibold">Total Jenis Barang</div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{{ $totalJenisBarang }} Jenis</div>
                <div class="text-[11px] text-emerald-600 font-medium mt-0.5">Semua aktif di toko</div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4 {{ $totalStokMenipis > 0 ? 'bg-amber-50/40 border-amber-200' : '' }}">
            <div class="w-12 h-12 rounded-xl {{ $totalStokMenipis > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">warning</span>
            </div>
            <div>
                <div class="text-xs {{ $totalStokMenipis > 0 ? 'text-amber-800' : 'text-slate-500' }} font-semibold">Stok Menipis / Kritis</div>
                <div class="text-xl sm:text-2xl font-black {{ $totalStokMenipis > 0 ? 'text-amber-900' : 'text-slate-900' }} mt-0.5">{{ $totalStokMenipis }} Barang</div>
                <div class="text-[11px] {{ $totalStokMenipis > 0 ? 'text-amber-700 font-semibold' : 'text-slate-400' }} mt-0.5">
                    {{ $totalStokMenipis > 0 ? 'Perlu dipesan ulang segera' : 'Semua stok aman' }}
                </div>
            </div>
        </div>

        <!-- Total Nilai Modal Stok -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600 shrink-0">
                <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-xs text-slate-500 font-semibold">Estimasi Modal Stok</div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-0.5">
                    Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-400 font-medium mt-0.5">Total aset barang fisik</div>
            </div>
        </div>
    </section>

    <!-- BAR PENCARIAN & FILTER KATEGORI -->
    <section class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <!-- Pencarian -->
        <form action="{{ route('barang.index') }}" method="GET" class="flex-1 relative flex items-center">
            @if($selectedKategori)
                <input type="hidden" name="kategori" value="{{ $selectedKategori }}">
            @endif
            <span class="absolute left-3.5 text-slate-400 pointer-events-none">
                <span class="material-symbols-outlined text-xl">search</span>
            </span>
            <input 
                type="text" 
                name="search" 
                value="{{ $search }}" 
                placeholder="Cari nama barang, barcode atau kode barang..." 
                class="w-full h-10 pl-11 pr-20 text-xs sm:text-sm font-medium bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-600 focus:ring-1 focus:ring-emerald-500/20 rounded-xl text-slate-800 outline-none transition shadow-xs"
            >
            @if($search)
                <a href="{{ route('barang.index', ['kategori' => $selectedKategori]) }}" class="absolute right-2 px-2.5 py-1 bg-slate-200/70 hover:bg-slate-300 text-xs font-semibold text-slate-700 rounded-lg">
                    Reset
                </a>
            @endif
        </form>

        <!-- Filter Tab Kategori -->
        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('barang.index', ['search' => $search]) }}" class="h-9 px-3.5 rounded-xl font-semibold text-xs border flex items-center justify-center transition {{ empty($selectedKategori) || $selectedKategori === 'Semua' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200' }}">
                Semua ({{ $kategoriCounts['Semua'] ?? 0 }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('barang.index', ['kategori' => $cat->nama, 'search' => $search]) }}" class="h-9 px-3.5 rounded-xl font-medium text-xs border flex items-center justify-center transition {{ $selectedKategori === $cat->nama ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200' }}">
                    {{ $cat->nama }} ({{ $kategoriCounts[$cat->nama] ?? 0 }})
                </a>
            @endforeach
        </div>
    </section>

    <!-- TABEL DATA BARANG (LENGKAP DENGAN FOTO) -->
    <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold">
                        <th class="py-3 px-3.5">FOTO</th>
                        <th class="py-3 px-3.5">KODE & NAMA BARANG</th>
                        <th class="py-3 px-3.5">KATEGORI</th>
                        <th class="py-3 px-3.5 text-right">HARGA BELI</th>
                        <th class="py-3 px-3.5 text-right">HARGA JUAL</th>
                        <th class="py-3 px-3.5 text-center">STOK</th>
                        <th class="py-3 px-3.5 text-center">STATUS</th>
                        <th class="py-3 px-3.5 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse($barangs as $b)
                        @php
                            $isLow = $b->stok <= $b->stok_minimum;
                            $thumbImage = $b->gambar_url;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Thumbnail Foto Barang -->
                            <td class="py-2.5 px-3.5 whitespace-nowrap">
                                @if($thumbImage)
                                    <img src="{{ $thumbImage }}" alt="{{ $b->nama_barang }}" 
                                         onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');" 
                                         class="w-11 h-11 rounded-xl object-cover border border-slate-200 shadow-xs">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center hidden">
                                        <span class="material-symbols-outlined text-lg">image</span>
                                    </div>
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-lg">image</span>
                                    </div>
                                @endif
                            </td>

                            <td class="py-2.5 px-3.5">
                                <span class="font-bold text-slate-900 text-xs sm:text-sm block">{{ $b->nama_barang }}</span>
                                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-400">
                                    <span class="font-mono text-emerald-700 font-bold">{{ $b->kode_barang }}</span>
                                    @if($b->barcode)
                                        <span>•</span>
                                        <span class="font-mono">{{ $b->barcode }}</span>
                                    @endif
                                </div>
                            </td>

                            <td class="py-2.5 px-3.5">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-medium text-[11px]">
                                    {{ $b->kategori }}
                                </span>
                            </td>

                            <td class="py-2.5 px-3.5 text-right text-slate-500 font-medium whitespace-nowrap">
                                Rp {{ number_format($b->harga_beli, 0, ',', '.') }}
                            </td>

                            <td class="py-2.5 px-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                            </td>

                            <td class="py-2.5 px-3.5 text-center whitespace-nowrap">
                                <span class="font-bold text-xs {{ $isLow ? 'text-rose-600' : 'text-slate-800' }}">
                                    {{ $b->stok }} {{ $b->satuan }}
                                </span>
                            </td>

                            <td class="py-2.5 px-3.5 text-center whitespace-nowrap">
                                @if($isLow)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="py-2.5 px-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    <button 
                                        type="button" 
                                        onclick="openEditModal({{ json_encode($b) }})" 
                                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 flex items-center justify-center transition"
                                        title="Ubah Barang"
                                    >
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus barang {{ $b->nama_barang }} dari inventaris?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition" title="Hapus">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <span class="material-symbols-outlined text-3xl text-slate-300">inventory_2</span>
                                <p class="text-xs font-semibold text-slate-600 mt-1">Tidak ada data barang yang cocok.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-slate-50/80 border-t border-slate-200 flex justify-between items-center text-xs text-slate-500">
            <span>Total Barang: <strong>{{ $barangs->total() }}</strong></span>
            <div>
                {{ $barangs->links() }}
            </div>
        </div>
    </section>

</div>

<!-- ================= MODAL TAMBAH BARANG BARU (DENGAN UPLOAD FOTO) ================= -->
<div id="modal-add-barang" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden overflow-y-auto">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-lg shadow-2xl p-5 sm:p-6 space-y-4 text-xs my-8">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">add_box</span>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Tambah Barang Baru</h2>
                    <p class="text-[11px] text-slate-500">Daftarkan item barang baru ke sistem kasir & inventaris.</p>
                </div>
            </div>
            <button type="button" onclick="closeAddModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf

            <!-- Kode Otomatis Info -->
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">KODE BARANG (OTOMATIS):</span>
                    <span class="text-sm font-extrabold font-mono text-emerald-700">{{ $nextKodeBarang }}</span>
                </div>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold rounded-lg border border-slate-200 text-slate-600">Sistem</span>
            </div>

            <!-- Nama Barang -->
            <div>
                <label for="nama_barang" class="block font-semibold text-slate-700 mb-1">
                    NAMA BARANG <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_barang" name="nama_barang" required placeholder="Contoh: Buku Tulis Sinar Dunia 38 Lembar" class="w-full h-10 px-3 text-xs sm:text-sm font-medium bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-emerald-600 focus:ring-1 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <!-- FITUR UPLOAD FOTO BARANG (DENGAN LIVE PREVIEW JELAS) -->
            <div>
                <label class="block font-semibold text-slate-700 mb-1">
                    FOTO PRODUK <span class="text-slate-400 font-normal">(Muncul di Kasir POS & Inventaris)</span>
                </label>
                <div class="flex items-center gap-3.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <!-- Box Preview (Bisa diklik untuk pilih file) -->
                    <div onclick="document.getElementById('gambar').click()" class="relative w-20 h-20 rounded-xl bg-white border-2 border-dashed border-emerald-300 hover:border-emerald-500 flex flex-col items-center justify-center overflow-hidden shrink-0 cursor-pointer group transition shadow-2xs">
                        <span class="material-symbols-outlined text-2xl text-emerald-600 group-hover:scale-110 transition-transform" id="add-preview-icon">add_photo_alternate</span>
                        <span class="text-[9px] font-semibold text-slate-400 mt-0.5 group-hover:text-emerald-700" id="add-preview-label">Pilih Foto</span>
                        <img id="add-preview-img" src="" alt="Preview Foto" class="absolute inset-0 w-full h-full object-cover hidden">
                    </div>

                    <div class="flex-1 min-w-0">
                        <input 
                            type="file" 
                            id="gambar" 
                            name="gambar" 
                            accept="image/*" 
                            onchange="previewImage(this, 'add-preview-img', 'add-preview-icon', 'add-preview-label')"
                            class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer"
                        >
                        <p class="text-[10px] text-slate-500 mt-1.5">
                            Mendukung JPG, PNG, WEBP, GIF (hingga 10 MB). Foto langsung muncul di kasir POS.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Barcode & Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="barcode" class="block font-semibold text-slate-700 mb-1">
                        BARCODE (Opsional)
                    </label>
                    <input type="text" id="barcode" name="barcode" placeholder="Scan barcode barang..." class="w-full h-10 px-3 font-mono bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
                </div>

                <div>
                    <label for="kategori" class="block font-semibold text-slate-700 mb-1">
                        KATEGORI <span class="text-rose-500">*</span>
                    </label>
                    <select id="kategori" name="kategori" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->nama }}">{{ $cat->nama }}</option>
                        @endforeach
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <!-- Harga Beli vs Harga Jual -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="harga_beli" class="block font-semibold text-slate-700 mb-1">
                        HARGA BELI (MODAL) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" id="harga_beli" name="harga_beli" required min="0" placeholder="3500" class="w-full h-10 pl-9 pr-3 font-bold bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
                    </div>
                </div>

                <div>
                    <label for="harga_jual" class="block font-semibold text-emerald-700 mb-1">
                        HARGA JUAL TUNAI <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-xs font-bold text-emerald-600 pointer-events-none">Rp</span>
                        <input type="number" id="harga_jual" name="harga_jual" required min="0" placeholder="5000" class="w-full h-10 pl-9 pr-3 font-bold bg-emerald-50/50 border border-emerald-200 rounded-xl text-xs text-emerald-800 outline-none focus:bg-white focus:border-emerald-600">
                    </div>
                </div>
            </div>

            <!-- Stok Awal & Satuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="stok" class="block font-semibold text-slate-700 mb-1">
                        STOK AWAL <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="stok" name="stok" value="50" min="0" required class="w-full h-10 px-3 text-center text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl outline-none focus:bg-white focus:border-emerald-600">
                </div>

                <div>
                    <label for="satuan" class="block font-semibold text-slate-700 mb-1">
                        SATUAN
                    </label>
                    <select id="satuan" name="satuan" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                        <option value="Buah">Buah</option>
                        <option value="Pak">Pak</option>
                        <option value="Rim">Rim</option>
                        <option value="Pasang">Pasang</option>
                        <option value="Buku">Buku</option>
                        <option value="Botol">Botol</option>
                        <option value="Lembar">Lembar</option>
                    </select>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeAddModal()" class="h-9 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition active:scale-95 cursor-pointer flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    <span>Simpan Barang</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL UBAH BARANG (DENGAN GANTI FOTO) ================= -->
<div id="modal-edit-barang" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden overflow-y-auto">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-lg shadow-2xl p-5 sm:p-6 space-y-4 text-xs my-8">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">edit_note</span>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Ubah Data Barang</h2>
                    <p class="text-[11px] text-slate-500">Perbarui rincian harga, foto, kategori, dan stok barang.</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form id="form-edit-barang" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')

            <!-- Kode Barang Info -->
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">KODE BARANG:</span>
                    <span id="edit-kode-barang-label" class="text-sm font-extrabold font-mono text-emerald-700">-</span>
                </div>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold rounded-lg border border-slate-200 text-slate-600">Tetap</span>
            </div>

            <!-- Nama Barang -->
            <div>
                <label for="edit_nama_barang" class="block font-semibold text-slate-700 mb-1">
                    NAMA BARANG <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="edit_nama_barang" name="nama_barang" required class="w-full h-10 px-3 text-xs sm:text-sm font-medium bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-emerald-600 focus:ring-1 focus:ring-emerald-500/20 outline-none transition">
            </div>

            <!-- UPLOAD / GANTI FOTO BARANG (DENGAN LIVE PREVIEW JELAS) -->
            <div>
                <label class="block font-semibold text-slate-700 mb-1">
                    FOTO PRODUK <span class="text-slate-400 font-normal">(Perbarui foto barang ini)</span>
                </label>
                <div class="flex items-center gap-3.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <!-- Box Preview (Bisa diklik untuk pilih file) -->
                    <div onclick="document.getElementById('edit_gambar').click()" class="relative w-20 h-20 rounded-xl bg-white border-2 border-dashed border-emerald-300 hover:border-emerald-500 flex flex-col items-center justify-center overflow-hidden shrink-0 cursor-pointer group transition shadow-2xs">
                        <span class="material-symbols-outlined text-2xl text-emerald-600 group-hover:scale-110 transition-transform" id="edit-preview-icon">add_photo_alternate</span>
                        <span class="text-[9px] font-semibold text-slate-400 mt-0.5 group-hover:text-emerald-700" id="edit-preview-label">Pilih Foto</span>
                        <img id="edit-preview-img" src="" alt="Preview Foto" class="absolute inset-0 w-full h-full object-cover hidden">
                    </div>

                    <div class="flex-1 min-w-0">
                        <input 
                            type="file" 
                            id="edit_gambar" 
                            name="gambar" 
                            accept="image/*" 
                            onchange="previewImage(this, 'edit-preview-img', 'edit-preview-icon', 'edit-preview-label')"
                            class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer"
                        >
                        <p class="text-[10px] text-slate-500 mt-1.5">
                            Pilih gambar baru untuk mengganti foto lama (hingga 10 MB).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kategori -->
            <div>
                <label for="edit_kategori" class="block font-semibold text-slate-700 mb-1">
                    KATEGORI <span class="text-rose-500">*</span>
                </label>
                <select id="edit_kategori" name="kategori" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->nama }}">{{ $cat->nama }}</option>
                    @endforeach
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Harga Beli vs Harga Jual -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_harga_beli" class="block font-semibold text-slate-700 mb-1">
                        HARGA BELI (MODAL) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" id="edit_harga_beli" name="harga_beli" required min="0" class="w-full h-10 pl-9 pr-3 font-bold bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
                    </div>
                </div>

                <div>
                    <label for="edit_harga_jual" class="block font-semibold text-emerald-700 mb-1">
                        HARGA JUAL TUNAI <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-xs font-bold text-emerald-600 pointer-events-none">Rp</span>
                        <input type="number" id="edit_harga_jual" name="harga_jual" required min="0" class="w-full h-10 pl-9 pr-3 font-bold bg-emerald-50/50 border border-emerald-200 rounded-xl text-xs text-emerald-800 outline-none focus:bg-white focus:border-emerald-600">
                    </div>
                </div>
            </div>

            <!-- Stok & Satuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_stok" class="block font-semibold text-slate-700 mb-1">
                        STOK <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="edit_stok" name="stok" min="0" required class="w-full h-10 px-3 text-center text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl outline-none focus:bg-white focus:border-emerald-600">
                </div>

                <div>
                    <label for="edit_satuan" class="block font-semibold text-slate-700 mb-1">
                        SATUAN
                    </label>
                    <select id="edit_satuan" name="satuan" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                        <option value="Buah">Buah</option>
                        <option value="Pak">Pak</option>
                        <option value="Rim">Rim</option>
                        <option value="Pasang">Pasang</option>
                        <option value="Buku">Buku</option>
                        <option value="Botol">Botol</option>
                        <option value="Lembar">Lembar</option>
                    </select>
                </div>
            </div>

            <!-- Tombol Update -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="h-9 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition active:scale-95 cursor-pointer flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    <span>Perbarui Barang</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddModal() {
        // Reset preview dan input
        document.getElementById('gambar').value = '';
        const previewImg = document.getElementById('add-preview-img');
        const previewIcon = document.getElementById('add-preview-icon');
        const previewLabel = document.getElementById('add-preview-label');
        previewImg.src = '';
        previewImg.classList.add('hidden');
        if (previewIcon) previewIcon.classList.remove('hidden');
        if (previewLabel) previewLabel.classList.remove('hidden');

        document.getElementById('modal-add-barang').classList.remove('hidden');
        document.getElementById('nama_barang').focus();
    }

    function closeAddModal() {
        document.getElementById('modal-add-barang').classList.add('hidden');
    }

    function openEditModal(item) {
        const form = document.getElementById('form-edit-barang');
        form.action = `/barang/${item.id}`;

        document.getElementById('edit-kode-barang-label').textContent = item.kode_barang;
        document.getElementById('edit_nama_barang').value = item.nama_barang;
        document.getElementById('edit_kategori').value = item.kategori;
        document.getElementById('edit_harga_beli').value = item.harga_beli;
        document.getElementById('edit_harga_jual').value = item.harga_jual;
        document.getElementById('edit_stok').value = item.stok;
        document.getElementById('edit_satuan').value = item.satuan || 'Buah';

        const previewImg = document.getElementById('edit-preview-img');
        const previewIcon = document.getElementById('edit-preview-icon');
        const previewLabel = document.getElementById('edit-preview-label');

        // Reset input file
        document.getElementById('edit_gambar').value = '';

        if (item.gambar) {
            const imgSrc = item.gambar.startsWith('http') ? item.gambar : `/storage/${item.gambar.replace(/^\//, '')}`;
            previewImg.src = imgSrc;
            previewImg.classList.remove('hidden');
            if (previewIcon) previewIcon.classList.add('hidden');
            if (previewLabel) previewLabel.classList.add('hidden');
        } else {
            previewImg.src = '';
            previewImg.classList.add('hidden');
            if (previewIcon) previewIcon.classList.remove('hidden');
            if (previewLabel) previewLabel.classList.remove('hidden');
        }

        document.getElementById('modal-edit-barang').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modal-edit-barang').classList.add('hidden');
    }

    // Image preview helper
    function previewImage(input, imgId, iconId, labelId) {
        const img = document.getElementById(imgId);
        const icon = document.getElementById(iconId);
        const label = labelId ? document.getElementById(labelId) : null;

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                if (icon) icon.classList.add('hidden');
                if (label) label.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
