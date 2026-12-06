@extends('layouts.app')

@section('title', 'Kasir Penjualan POS - Koperasi SMK Kosgoro')

@section('content')
<div class="flex-1 flex flex-col lg:flex-row h-full overflow-hidden bg-slate-100/60 p-3 sm:p-4 gap-4">

    <!-- ================= KONTEN KIRI: KATALOG PRODUK ================= -->
    <section class="flex-1 min-w-0 flex flex-col h-full overflow-hidden gap-3">
        
        <!-- Pinned Header: Judul & Live Time -->
        <div class="bg-white px-5 py-3 rounded-2xl border border-slate-200/80 flex flex-wrap justify-between items-center gap-2 shadow-xs shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">point_of_sale</span>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">Kasir Penjualan</h1>
                    <span class="text-xs text-slate-500 font-medium">Nota Selanjutnya: <strong class="font-mono text-emerald-700">{{ $nomorNota }}</strong></span>
                </div>
            </div>
            <div class="text-right flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-600 font-mono bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200/80" id="kasir-live-clock">
                    {{ \Carbon\Carbon::now()->format('H:i') }} WIB
                </span>
            </div>
        </div>

        <!-- Pinned Filter: Pencarian & Tab Kategori (Tetap di atas saat card di-scroll) -->
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200/80 flex flex-col gap-3 shadow-xs shrink-0">
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-slate-400 pointer-events-none text-xl">
                    search
                </span>
                <input 
                    type="text" 
                    id="pos-search-input" 
                    autofocus
                    placeholder="Scan barcode scanner atau ketik nama/kode barang..." 
                    class="w-full h-11 pl-11 pr-24 bg-slate-50 rounded-xl border border-slate-200 text-xs sm:text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-none transition-all"
                >
                <button 
                    type="button" 
                    onclick="clearSearch()" 
                    class="absolute right-2 h-7 px-3 bg-slate-200/70 hover:bg-slate-300 rounded-lg text-xs font-semibold text-slate-700 cursor-pointer transition"
                >
                    Reset
                </button>
            </div>

            <!-- Tab Kategori Produk -->
            <div class="flex flex-wrap gap-1.5 pt-0.5">
                <button type="button" onclick="filterCategory('semua')" class="cat-tab-btn h-8 px-3.5 rounded-xl bg-emerald-600 text-white font-semibold text-xs shadow-xs transition-all active:scale-95 cursor-pointer" data-cat="semua">
                    Semua ({{ $totalSemuaBarang }})
                </button>
                @foreach($categories as $cat)
                    <button type="button" onclick="filterCategory('{{ $cat->nama }}')" class="cat-tab-btn h-8 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-xs transition-all active:scale-95 cursor-pointer" data-cat="{{ $cat->nama }}">
                        {{ $cat->nama }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- AREA KHUSUS CARD PRODUK YANG BERGESER/SCROLL KEBAWAH SAAT DI-SCROLL -->
        <div class="flex-1 overflow-y-auto pr-1.5 pb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-3 2xl:grid-cols-4 gap-4" id="product-grid">
                @forelse($barangs as $item)
                    @php
                        $isLow = $item->stok <= $item->stok_minimum;
                        $itemImage = $item->gambar_url;
                    @endphp
                    <article 
                        class="product-card group bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-500 hover:shadow-lg transition-all duration-200 flex flex-col overflow-hidden select-none cursor-pointer"
                        data-id="{{ $item->id }}" 
                        data-code="{{ $item->kode_barang }}" 
                        data-barcode="{{ $item->barcode }}" 
                        data-name="{{ $item->nama_barang }}" 
                        data-price="{{ $item->harga_jual }}" 
                        data-stock="{{ $item->stok }}" 
                        data-cat="{{ $item->kategori }}"
                        onclick="addToCart({{ $item->id }}, '{{ addslashes($item->nama_barang) }}', {{ $item->harga_jual }}, {{ $item->stok }})"
                    >
                        <!-- FOTO PRODUK (BESAR & JELAS) -->
                        <div class="relative w-full h-44 bg-slate-100 flex items-center justify-center overflow-hidden border-b border-slate-100">
                            @if($itemImage)
                                <img src="{{ $itemImage }}" alt="{{ $item->nama_barang }}" 
                                     onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 group-hover:text-emerald-600 transition-colors hidden">
                                    <span class="material-symbols-outlined text-4xl">inventory_2</span>
                                    <span class="text-[10px] font-medium mt-1 text-slate-400">Belum ada foto</span>
                                </div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 group-hover:text-emerald-600 transition-colors">
                                    <span class="material-symbols-outlined text-4xl">inventory_2</span>
                                    <span class="text-[10px] font-medium mt-1 text-slate-400">Belum ada foto</span>
                                </div>
                            @endif

                            <!-- Badge Kode Barang -->
                            <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md bg-white/95 backdrop-blur-xs font-mono font-bold text-[10px] text-slate-700 shadow-xs border border-slate-200/60">
                                {{ $item->kode_barang }}
                            </span>

                            <!-- Badge Stok -->
                            @if($isLow)
                                <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full bg-rose-500 text-white font-bold text-[10px] shadow-xs">
                                    Sisa {{ $item->stok }}
                                </span>
                            @else
                                <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full bg-emerald-600/90 backdrop-blur-xs text-white font-bold text-[10px] shadow-xs">
                                    Stok {{ $item->stok }}
                                </span>
                            @endif

                            <!-- Tombol Cepat Tambah/Ganti Foto Langsung dari POS -->
                            <button 
                                type="button" 
                                onclick="event.stopPropagation(); triggerDirectPhotoUpload({{ $item->id }})" 
                                class="absolute bottom-2.5 right-2.5 w-8 h-8 rounded-xl bg-white/95 hover:bg-emerald-600 text-slate-600 hover:text-white backdrop-blur-xs flex items-center justify-center shadow-sm opacity-85 hover:opacity-100 transition-all cursor-pointer z-10" 
                                title="Tambah / Ganti Foto Produk Ini"
                            >
                                <span class="material-symbols-outlined text-[17px]">photo_camera</span>
                            </button>
                        </div>

                        <!-- Rincian Produk -->
                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">
                                    {{ $item->kategori }}
                                </span>
                                <h2 class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition line-clamp-2 mt-0.5 leading-snug min-h-[38px]">
                                    {{ $item->nama_barang }}
                                </h2>
                            </div>

                            <div>
                                <div class="text-base sm:text-lg font-black text-slate-900">
                                    Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                </div>

                                <!-- Tombol Tambah Produk: (+) 1 Saja -->
                                <button 
                                    type="button" 
                                    onclick="event.stopPropagation(); addToCart({{ $item->id }}, '{{ addslashes($item->nama_barang) }}', {{ $item->harga_jual }}, {{ $item->stok }})" 
                                    class="w-full h-9 mt-3 rounded-xl bg-slate-100 group-hover:bg-emerald-600 group-hover:text-white text-slate-700 font-bold text-xs flex items-center justify-center gap-1.5 transition-all duration-200 active:scale-95 cursor-pointer shadow-xs"
                                >
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                    <span>Tambah</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-slate-200">
                        <span class="material-symbols-outlined text-4xl text-slate-300">inventory_2</span>
                        <p class="text-sm font-bold text-slate-700 mt-2">Belum ada barang di inventaris</p>
                        <p class="text-xs text-slate-400 mt-0.5">Silakan tambahkan barang baru di menu "Cek Stok & Harga".</p>
                    </div>
                @endforelse
            </div>
        </div>

    </section>

    <!-- ================= KONTEN KANAN: PANEL KERANJANG PEMBAYARAN (KOMPAK & RAMPING AGAR TIDAK TERLALU BESAR) ================= -->
    <section class="w-full lg:w-[300px] xl:w-[320px] h-full flex flex-col bg-white rounded-2xl border border-slate-200/80 shadow-xs p-3 gap-2 shrink-0 overflow-hidden">
        
        <!-- Header Keranjang (Tetap di atas) -->
        <div class="flex justify-between items-center pb-2 border-b border-slate-100 shrink-0">
            <div class="flex items-center gap-1.5 min-w-0">
                <span class="material-symbols-outlined text-emerald-600 text-lg">shopping_basket</span>
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">Keranjang Belanja</h2>
                <span class="text-[11px] font-medium text-slate-400 shrink-0" id="cart-item-count">
                    (0 item)
                </span>
            </div>
            <button 
                type="button" 
                onclick="clearCart()" 
                class="h-6 px-2 rounded-md border border-slate-200 hover:border-rose-300 text-slate-400 hover:text-rose-600 font-medium text-[10px] flex items-center gap-1 transition active:scale-95 cursor-pointer shrink-0"
                title="Kosongkan Keranjang"
            >
                <span class="material-symbols-outlined text-[13px]">delete</span>
                <span>Hapus</span>
            </button>
        </div>

        <!-- DAFTAR ITEM KERANJANG (Scrollable Mandiri di dalam keranjang) -->
        <div id="cart-items-container" class="flex-1 min-h-[90px] overflow-y-auto flex flex-col gap-1.5 py-1 pr-0.5">
            <div id="cart-empty-state" class="py-8 text-center text-slate-400 my-auto">
                <span class="material-symbols-outlined text-3xl text-slate-300 mb-1">remove_shopping_cart</span>
                <p class="text-xs font-semibold text-slate-600">Keranjang Masih Kosong</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Pilih barang di katalog kiri untuk menambahkan.</p>
            </div>
        </div>

        <!-- TOTAL BELANJA (Tetap di posisinya) -->
        <div class="bg-slate-50 p-2 sm:p-2.5 rounded-xl border border-slate-200/80 flex flex-col gap-0.5 shrink-0">
            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PEMBAYARAN:</span>
            <span id="cart-total-text" class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none">
                Rp 0
            </span>
        </div>

        <!-- FORM CHECKOUT & TOMBOL KASBON (Tetap di bagian bawah keranjang) -->
        <form id="checkoutForm" action="{{ route('kasir.checkout') }}" method="POST" class="flex flex-col gap-2 shrink-0">
            @csrf
            <input type="hidden" name="items" id="form-items-input">
            <input type="hidden" name="metode_pembayaran" id="form-metode-pembayaran" value="tunai">
            <input type="hidden" name="nama_pembeli" id="form-nama-pembeli" value="Pembeli Tunai">
            <input type="hidden" name="anggota_id" id="form-anggota-id" value="">
            <input type="hidden" name="kasbon_nama" id="form-kasbon-nama" value="">
            <input type="hidden" name="kasbon_jenis" id="form-kasbon-jenis" value="siswa">
            <input type="hidden" name="kasbon_kelas" id="form-kasbon-kelas" value="">
            <input type="hidden" name="kasbon_nohp" id="form-kasbon-nohp" value="">

            <!-- SECTION KALKULATOR TUNAI -->
            <div id="cash-calculator-section" class="bg-white p-2 rounded-xl border border-slate-200/80 flex flex-col gap-1.5">
                <div>
                    <label for="uang-tunai-input" class="block text-[11px] font-bold text-slate-700 mb-1">
                        Uang Tunai Diterima:
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-2.5 text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                        <input 
                            type="number" 
                            id="uang-tunai-input" 
                            name="uang_diterima" 
                            value="0" 
                            min="0" 
                            oninput="calculateChange()" 
                            class="w-full h-8 pl-8 pr-2.5 bg-slate-50 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 outline-none focus:bg-white focus:border-emerald-600 focus:ring-1 focus:ring-emerald-500/30"
                        >
                    </div>
                </div>

                <!-- Tombol Nominal Cepat -->
                <div class="grid grid-cols-4 gap-1">
                    <button type="button" onclick="setCashExact()" class="h-6 rounded-md text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition active:scale-95 cursor-pointer">
                        Pas
                    </button>
                    <button type="button" onclick="setCashAmount(20000)" class="h-6 rounded-md text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition active:scale-95 cursor-pointer">
                        20rb
                    </button>
                    <button type="button" onclick="setCashAmount(50000)" class="h-6 rounded-md text-[10px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition active:scale-95 cursor-pointer">
                        50rb
                    </button>
                    <button type="button" onclick="setCashAmount(100000)" class="h-6 rounded-md text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition active:scale-95 cursor-pointer">
                        100rb
                    </button>
                </div>

                <!-- Kotak Kembalian -->
                <div class="bg-emerald-50/70 px-2 py-1 rounded-lg border border-emerald-100 flex items-center justify-between">
                    <span class="text-[10px] font-bold text-emerald-800 uppercase">Kembalian:</span>
                    <span id="kembalian-text" class="text-xs sm:text-sm font-black text-emerald-700">
                        Rp 0
                    </span>
                </div>
            </div>

            <!-- TOMBOL KASBON (MERAH JAMBU / PINK) DI ATAS CETAK NOTA -->
            <button 
                type="button" 
                onclick="openKasbonModal()" 
                id="btn-open-kasbon"
                class="w-full h-9 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-2xs transition-all active:scale-[0.99] cursor-pointer"
            >
                <span class="material-symbols-outlined text-[16px]">credit_card</span>
                <span>Catat Sebagai Kasbon</span>
            </button>

            <!-- TOMBOL UTAMA CETAK NOTA (TUNAI) -->
            <button 
                type="submit" 
                id="btn-submit-checkout" 
                class="w-full h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-2xs shadow-emerald-600/20 transition-all active:scale-[0.99] cursor-pointer"
            >
                <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                <span>Selesaikan & Cetak Nota</span>
            </button>
        </form>

    </section>

</div>

<!-- ================= MODAL KHUSUS PEMBAYARAN KASBON ================= -->
<div id="modal-kasbon" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md shadow-2xl p-5 space-y-4 text-xs">
        
        <!-- Header Modal Kasbon -->
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-pink-50 text-pink-600 border border-pink-100 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">credit_card</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Catat Pembayaran Kasbon</h3>
                    <p class="text-[11px] text-slate-500">Koperasi SMK Kosgoro</p>
                </div>
            </div>
            <button type="button" onclick="closeKasbonModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <!-- Ringkasan Tagihan Kasbon -->
        <div class="bg-pink-50/70 p-3.5 rounded-xl border border-pink-100 flex justify-between items-center">
            <span class="text-xs font-bold text-pink-900">Total Yang Dikasbonkan:</span>
            <span id="kasbon-modal-total" class="text-lg font-black text-pink-600">Rp 0</span>
        </div>

        <!-- Form Identitas Peminjam Kasbon -->
        <div class="space-y-3">
            <!-- 1. Nama Lengkap -->
            <div>
                <label for="input-kasbon-nama" class="block font-semibold text-slate-700 mb-1">
                    Nama Peminjam Kasbon <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="input-kasbon-nama" 
                    placeholder="Contoh: Ahmad Fauzi / Pak Hendra" 
                    class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:bg-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30 outline-none transition"
                >
            </div>

            <!-- 2. Status / Jenis: Guru atau Murid -->
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">
                    Status Peminjam <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-white transition text-xs font-medium has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 has-[:checked]:text-pink-700 has-[:checked]:font-bold">
                        <input type="radio" name="radio_kasbon_jenis" value="siswa" checked class="text-pink-600 focus:ring-0">
                        <span>Murid (Siswa)</span>
                    </label>
                    <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-white transition text-xs font-medium has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 has-[:checked]:text-pink-700 has-[:checked]:font-bold">
                        <input type="radio" name="radio_kasbon_jenis" value="guru" class="text-pink-600 focus:ring-0">
                        <span>Guru</span>
                    </label>
                    <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-white transition text-xs font-medium has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50 has-[:checked]:text-pink-700 has-[:checked]:font-bold">
                        <input type="radio" name="radio_kasbon_jenis" value="staf" class="text-pink-600 focus:ring-0">
                        <span>Staf/TU</span>
                    </label>
                </div>
            </div>

            <!-- 3. Kelas atau Unit Jabatan -->
            <div>
                <label for="input-kasbon-kelas" class="block font-semibold text-slate-700 mb-1">
                    Kelas / Jabatan
                </label>
                <input 
                    type="text" 
                    id="input-kasbon-kelas" 
                    placeholder="Contoh: Kelas X-A / Guru Bahasa Indonesia" 
                    class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:bg-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30 outline-none transition"
                >
            </div>

            <!-- 4. Nomor HP / WhatsApp -->
            <div>
                <label for="input-kasbon-nohp" class="block font-semibold text-slate-700 mb-1">
                    Nomor WhatsApp / HP
                </label>
                <input 
                    type="text" 
                    id="input-kasbon-nohp" 
                    placeholder="Contoh: 081234567890" 
                    class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:bg-white focus:border-pink-500 focus:ring-1 focus:ring-pink-500/30 outline-none transition"
                >
            </div>
        </div>

        <!-- Tombol Aksi Modal Kasbon -->
        <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
            <button type="button" onclick="closeKasbonModal()" class="h-9 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="submitKasbonCheckout()" class="h-9 px-5 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-xs shadow-sm transition active:scale-95 cursor-pointer flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">check</span>
                <span>Simpan ke Data Kasbon</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Cart State
    let cart = [];
    let grandTotal = 0;

    // Live Clock
    setInterval(() => {
        const now = new Date();
        const clockElem = document.getElementById('kasir-live-clock');
        if (clockElem) {
            clockElem.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
        }
    }, 1000);

    // Search input
    const searchInput = document.getElementById('pos-search-input');
    searchInput.addEventListener('input', function(e) {
        filterItems(e.target.value.toLowerCase().trim());
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const query = e.target.value.trim().toLowerCase();
            if (!query) return;

            const cards = document.querySelectorAll('.product-card');
            let found = null;
            cards.forEach(card => {
                const barcode = (card.getAttribute('data-barcode') || '').toLowerCase();
                const code = (card.getAttribute('data-code') || '').toLowerCase();
                if (barcode === query || code === query) {
                    found = card;
                }
            });

            if (found) {
                const id = parseInt(found.getAttribute('data-id'));
                const name = found.getAttribute('data-name');
                const price = parseInt(found.getAttribute('data-price'));
                const stock = parseInt(found.getAttribute('data-stock'));
                addToCart(id, name, price, stock);
                e.target.value = '';
                filterItems('');
            }
        }
    });

    function clearSearch() {
        searchInput.value = '';
        filterItems('');
        searchInput.focus();
    }

    function filterCategory(cat) {
        document.querySelectorAll('.cat-tab-btn').forEach(btn => {
            if (btn.getAttribute('data-cat') === cat) {
                btn.classList.add('bg-emerald-600', 'text-white', 'shadow-xs');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
            } else {
                btn.classList.remove('bg-emerald-600', 'text-white', 'shadow-xs');
                btn.classList.add('bg-slate-100', 'text-slate-700');
            }
        });

        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            if (cat === 'semua' || card.getAttribute('data-cat') === cat) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function filterItems(query) {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            const name = (card.getAttribute('data-name') || '').toLowerCase();
            const code = (card.getAttribute('data-code') || '').toLowerCase();
            const barcode = (card.getAttribute('data-barcode') || '').toLowerCase();
            if (name.includes(query) || code.includes(query) || barcode.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Add to cart
    function addToCart(id, name, price, stock) {
        const existing = cart.find(i => i.id === id);
        if (existing) {
            if (existing.qty < stock) {
                existing.qty++;
            } else {
                alert(`Stok maksimal untuk "${name}" adalah ${stock} buah.`);
                return;
            }
        } else {
            cart.push({ id, name, price, qty: 1, stock });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (item) {
            const newQty = item.qty + delta;
            if (newQty <= 0) {
                removeFromCart(id);
            } else if (newQty > item.stock) {
                alert(`Stok maksimal untuk "${item.name}" adalah ${item.stock} buah.`);
            } else {
                item.qty = newQty;
                renderCart();
            }
        }
    }

    function removeFromCart(id) {
        cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const countText = document.getElementById('cart-item-count');

        countText.textContent = `(${cart.length} item)`;

        if (cart.length === 0) {
            container.innerHTML = `
                <div id="cart-empty-state" class="py-10 text-center text-slate-400 my-auto">
                    <span class="material-symbols-outlined text-3xl text-slate-300 mb-1">remove_shopping_cart</span>
                    <p class="text-xs font-semibold text-slate-600">Keranjang Masih Kosong</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Pilih barang di katalog kiri untuk menambahkan.</p>
                </div>
            `;
            grandTotal = 0;
            document.getElementById('cart-total-text').textContent = 'Rp 0';
            document.getElementById('uang-tunai-input').value = 0;
            document.getElementById('kembalian-text').textContent = 'Rp 0';
            document.getElementById('form-items-input').value = '';
            return;
        }

        grandTotal = 0;
        let html = '';

        cart.forEach(item => {
            const subtotal = item.qty * item.price;
            grandTotal += subtotal;

            html += `
                <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200/80 flex justify-between items-center gap-2">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-slate-800 leading-tight truncate">${item.name}</h4>
                        <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium mt-0.5">
                            <span>Rp ${item.price.toLocaleString('id-ID')}</span>
                            <span>•</span>
                            <span class="font-bold text-emerald-700">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-600 rounded-lg border border-slate-200 font-bold text-xs flex items-center justify-center transition">
                            <span class="material-symbols-outlined text-[14px]">remove</span>
                        </button>
                        <span class="w-6 text-center font-bold text-xs text-slate-800">${item.qty}</span>
                        <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 bg-emerald-600 text-white rounded-lg font-bold text-xs flex items-center justify-center hover:bg-emerald-700 transition">
                            <span class="material-symbols-outlined text-[14px]">add</span>
                        </button>
                        <button type="button" onclick="removeFromCart(${item.id})" class="w-6 h-6 text-slate-400 hover:text-rose-600 flex items-center justify-center ml-1">
                            <span class="material-symbols-outlined text-[16px]">delete</span>
                        </button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        document.getElementById('cart-total-text').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        document.getElementById('form-items-input').value = JSON.stringify(cart);

        calculateChange();
    }

    // Cash Calculator
    function calculateChange() {
        const cashInput = document.getElementById('uang-tunai-input');
        const kembalianText = document.getElementById('kembalian-text');
        const cashVal = parseInt(cashInput.value) || 0;

        const change = Math.max(0, cashVal - grandTotal);
        kembalianText.textContent = 'Rp ' + change.toLocaleString('id-ID');
    }

    function setCashExact() {
        document.getElementById('uang-tunai-input').value = grandTotal;
        calculateChange();
    }

    function setCashAmount(val) {
        document.getElementById('uang-tunai-input').value = val;
        calculateChange();
    }

    // ================= KASBON MODAL HANDLERS =================
    function openKasbonModal() {
        if (cart.length === 0) {
            alert('Keranjang belanja masih kosong! Silakan pilih barang terlebih dahulu.');
            return;
        }

        document.getElementById('kasbon-modal-total').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        document.getElementById('modal-kasbon').classList.remove('hidden');
        document.getElementById('input-kasbon-nama').focus();
    }

    function closeKasbonModal() {
        document.getElementById('modal-kasbon').classList.add('hidden');
    }

    function submitKasbonCheckout() {
        const nama = document.getElementById('input-kasbon-nama').value.trim();
        if (!nama) {
            alert('Mohon isi nama peminjam kasbon!');
            document.getElementById('input-kasbon-nama').focus();
            return;
        }

        const selectedJenis = document.querySelector('input[name="radio_kasbon_jenis"]:checked')?.value || 'siswa';
        const kelas = document.getElementById('input-kasbon-kelas').value.trim();
        const nohp = document.getElementById('input-kasbon-nohp').value.trim();

        // Populate form hidden fields
        document.getElementById('form-metode-pembayaran').value = 'kasbon';
        document.getElementById('form-nama-pembeli').value = nama;
        document.getElementById('form-kasbon-nama').value = nama;
        document.getElementById('form-kasbon-jenis').value = selectedJenis;
        document.getElementById('form-kasbon-kelas').value = kelas;
        document.getElementById('form-kasbon-nohp').value = nohp;
        document.getElementById('uang-tunai-input').value = 0;

        // Submit form
        document.getElementById('checkoutForm').submit();
    }

    // Tunai Submit Validation
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Keranjang belanja masih kosong! Silakan pilih barang terlebih dahulu.');
            return;
        }

        const metode = document.getElementById('form-metode-pembayaran').value;
        if (metode === 'tunai') {
            const cash = parseInt(document.getElementById('uang-tunai-input').value) || 0;
            if (cash < grandTotal) {
                e.preventDefault();
                alert(`Uang tunai diterima (Rp ${cash.toLocaleString('id-ID')}) kurang dari total belanja (Rp ${grandTotal.toLocaleString('id-ID')})!`);
                document.getElementById('uang-tunai-input').focus();
                return;
            }
        }
    });

    // Fitur Quick Upload Foto Langsung dari Card Kasir
    function triggerDirectPhotoUpload(barangId) {
        const input = document.getElementById('direct-photo-input');
        const form = document.getElementById('direct-photo-form');
        form.action = `/barang/${barangId}/upload-foto`;
        input.click();
    }

    function submitDirectPhoto(input) {
        if (input.files && input.files[0]) {
            document.getElementById('direct-photo-form').submit();
        }
    }
</script>

<!-- Form Hidden untuk Quick Upload Foto Langsung dari Card Kasir -->
<form id="direct-photo-form" action="" method="POST" enctype="multipart/form-data" class="hidden">
    @csrf
    <input type="file" id="direct-photo-input" name="gambar" accept="image/*" onchange="submitDirectPhoto(this)">
</form>
@endpush
