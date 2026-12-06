@extends('layouts.app')

@section('title', 'Data Anggota & Kasbon - Koperasi SMK Kosgoro')

@section('content')
<div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

    <!-- HEADER & ACTION -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200/60">
                    Siswa & Guru
                </span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">Monitoring Kasbon</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Data Anggota & Kasbon</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">
                Pencatatan data anggota koperasi sekolah, nomor kontak, serta monitoring dan pembayaran kasbon.
            </p>
        </div>

        <button type="button" onclick="openAddMemberModal()" class="h-10 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl flex items-center gap-2 shadow-sm shadow-emerald-600/20 active:scale-95 transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tambah Anggota</span>
        </button>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Siswa Terdaftar -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">school</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Siswa Terdaftar</span>
                <span class="text-xl sm:text-2xl font-black text-slate-900 block mt-0.5">{{ $totalSiswa }} Siswa</span>
                <span class="text-[11px] text-emerald-600 font-medium">Anggota aktif</span>
            </div>
        </div>

        <!-- Guru & Staf -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">badge</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Guru & Staf</span>
                <span class="text-xl sm:text-2xl font-black text-slate-900 block mt-0.5">{{ $totalGuru }} Guru/Staf</span>
                <span class="text-[11px] text-teal-600 font-medium">Anggota aktif</span>
            </div>
        </div>

        <!-- Total Kasbon -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-2xl">credit_card</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-500">Total Kasbon Belum Lunas</span>
                <span class="text-xl sm:text-2xl font-black text-slate-900 block mt-0.5">Rp {{ number_format($totalKasbon, 0, ',', '.') }}</span>
                <span class="text-[11px] {{ $totalKasbon > 0 ? 'text-pink-600 font-bold' : 'text-slate-400 font-medium' }}">
                    {{ $totalKasbon > 0 ? 'Ada piutang kasbon' : 'Semua anggota lunas' }}
                </span>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <section class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form action="{{ route('anggota.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-7 relative">
                <span class="material-symbols-outlined absolute left-3.5 text-slate-400 pointer-events-none text-xl top-2.5">search</span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama anggota, NIS/NIP atau kelas..."
                    class="w-full h-10 pl-11 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600"
                >
            </div>

            <div class="sm:col-span-3">
                <select name="jenis" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium text-slate-800 outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                    <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis (Siswa & Guru)</option>
                    <option value="siswa" {{ $jenis === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru" {{ $jenis === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="staf" {{ $jenis === 'staf' ? 'selected' : '' }}>Staf / TU</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 h-10 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs transition active:scale-95 cursor-pointer">
                    Filter
                </button>
                @if($search || $jenis)
                    <a href="{{ route('anggota.index') }}" class="h-10 px-3 bg-slate-100 hover:bg-slate-200 rounded-xl font-semibold text-xs flex items-center justify-center text-slate-700 transition" title="Reset Filter">
                        <span class="material-symbols-outlined text-base">refresh</span>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- TABEL DATA ANGGOTA & KASBON -->
    <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold">
                        <th class="py-3 px-3.5">NO. ANGGOTA</th>
                        <th class="py-3 px-3.5">NAMA LENGKAP</th>
                        <th class="py-3 px-3.5">JENIS</th>
                        <th class="py-3 px-3.5">KELAS / UNIT</th>
                        <th class="py-3 px-3.5">NO. WHATSAPP</th>
                        <th class="py-3 px-3.5 text-right">TOTAL KASBON</th>
                        <th class="py-3 px-3.5 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800">
                    @forelse($anggotas as $agt)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3.5 font-mono text-emerald-700 font-bold whitespace-nowrap">
                                {{ $agt->nomor_anggota }}
                            </td>
                            <td class="py-3 px-3.5 font-bold text-slate-900">
                                {{ $agt->nama }}
                                @if($agt->nomor_induk)
                                    <span class="text-[10px] text-slate-400 font-mono block font-normal">{{ $agt->nomor_induk }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $agt->jenis === 'siswa' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ strtoupper($agt->jenis) }}
                                </span>
                            </td>
                            <td class="py-3 px-3.5 text-slate-600 font-medium">
                                {{ $agt->kelas_jurusan ?: '-' }}
                            </td>
                            <td class="py-3 px-3.5 text-slate-500 font-mono">
                                {{ $agt->no_hp ?: '-' }}
                            </td>
                            <td class="py-3 px-3.5 text-right font-bold whitespace-nowrap">
                                @if($agt->total_kasbon > 0)
                                    <span class="text-rose-600">Rp {{ number_format($agt->total_kasbon, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-emerald-600 font-semibold text-[11px] bg-emerald-50 px-2 py-0.5 rounded-md">Lunas</span>
                                @endif
                            </td>
                            <td class="py-3 px-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($agt->total_kasbon > 0)
                                        <button type="button" onclick="openBayarKasbonModal({{ $agt->id }}, '{{ addslashes($agt->nama) }}', {{ $agt->total_kasbon }})" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-semibold transition active:scale-95" title="Bayar Kasbon">
                                            Bayar
                                        </button>
                                    @endif
                                    <button type="button" onclick="openEditMemberModal({{ json_encode($agt) }})" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition" title="Ubah Data">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </button>
                                    <form action="{{ route('anggota.destroy', $agt->id) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ $agt->nama }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 flex items-center justify-center transition" title="Hapus">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <span class="material-symbols-outlined text-3xl text-slate-300">group_off</span>
                                <p class="text-xs font-semibold text-slate-600 mt-1">Tidak ada data anggota yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-slate-50/80 border-t border-slate-200 flex justify-between items-center text-xs text-slate-500">
            <span>Total Anggota: <strong>{{ $anggotas->total() }}</strong></span>
            <div>
                {{ $anggotas->links() }}
            </div>
        </div>
    </section>

</div>

<!-- MODAL TAMBAH ANGGOTA -->
<div id="modal-add-member" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md shadow-2xl p-5 space-y-4 text-xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">person_add</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tambah Anggota Baru</h3>
                    <p class="text-[11px] text-slate-500">Daftarkan siswa atau guru ke koperasi</p>
                </div>
            </div>
            <button type="button" onclick="closeAddMemberModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form action="{{ route('anggota.store') }}" method="POST" class="space-y-3">
            @csrf

            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Nomor Anggota:</span>
                    <span class="text-xs font-bold font-mono text-emerald-700">{{ $nextNomor }}</span>
                </div>
                <span class="px-2 py-0.5 bg-white text-[10px] font-bold rounded-md border border-slate-200 text-slate-600">Otomatis</span>
            </div>

            <div>
                <label for="nama" class="block font-semibold text-slate-700 mb-1">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama" name="nama" required placeholder="Contoh: Ahmad Fauzi" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:border-emerald-600 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="jenis" class="block font-semibold text-slate-700 mb-1">
                        Jenis Anggota <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenis" name="jenis" required class="w-full h-10 px-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="staf">Staf/TU</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>

                <div>
                    <label for="nomor_induk" class="block font-semibold text-slate-700 mb-1">
                        NIS / NIP (Opsional)
                    </label>
                    <input type="text" id="nomor_induk" name="nomor_induk" placeholder="Nomor induk..." class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
                </div>
            </div>

            <div>
                <label for="kelas_jurusan" class="block font-semibold text-slate-700 mb-1">
                    Kelas / Unit Tugas
                </label>
                <input type="text" id="kelas_jurusan" name="kelas_jurusan" placeholder="Contoh: Kelas X-PPLG 1 / Guru B. Inggris" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
            </div>

            <div>
                <label for="no_hp" class="block font-semibold text-slate-700 mb-1">
                    Nomor WhatsApp / HP
                </label>
                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeAddMemberModal()" class="h-9 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-sm transition active:scale-95">
                    Simpan Anggota
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL UBAH ANGGOTA -->
<div id="modal-edit-member" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md shadow-2xl p-5 space-y-4 text-xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Ubah Data Anggota</h3>
            <button type="button" onclick="closeEditMemberModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form id="form-edit-member" action="" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_nama" class="block font-semibold text-slate-700 mb-1">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="edit_nama" name="nama" required class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:border-emerald-600 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit_jenis" class="block font-semibold text-slate-700 mb-1">
                        Jenis Anggota <span class="text-rose-500">*</span>
                    </label>
                    <select id="edit_jenis" name="jenis" required class="w-full h-10 px-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600 cursor-pointer">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="staf">Staf/TU</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>

                <div>
                    <label for="edit_nomor_induk" class="block font-semibold text-slate-700 mb-1">
                        NIS / NIP
                    </label>
                    <input type="text" id="edit_nomor_induk" name="nomor_induk" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
                </div>
            </div>

            <div>
                <label for="edit_kelas_jurusan" class="block font-semibold text-slate-700 mb-1">
                    Kelas / Unit Tugas
                </label>
                <input type="text" id="edit_kelas_jurusan" name="kelas_jurusan" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
            </div>

            <div>
                <label for="edit_no_hp" class="block font-semibold text-slate-700 mb-1">
                    Nomor WhatsApp / HP
                </label>
                <input type="text" id="edit_no_hp" name="no_hp" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditMemberModal()" class="h-9 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-sm transition active:scale-95">
                    Perbarui Anggota
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL BAYAR KASBON -->
<div id="modal-bayar-kasbon" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-sm shadow-2xl p-5 space-y-4 text-xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg">payments</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pelunasan Kasbon</h3>
                    <p class="text-[11px] text-slate-500" id="bayar-nama-label">-</p>
                </div>
            </div>
            <button type="button" onclick="closeBayarKasbonModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                <span class="material-symbols-outlined text-base text-slate-600">close</span>
            </button>
        </div>

        <form id="form-bayar-kasbon" action="" method="POST" class="space-y-3">
            @csrf

            <div class="bg-rose-50 p-3 rounded-xl border border-rose-100 flex items-center justify-between">
                <span class="text-xs font-bold text-rose-800">Total Piutang Kasbon:</span>
                <span id="bayar-total-kasbon-label" class="text-sm font-extrabold text-rose-600">Rp 0</span>
            </div>

            <div>
                <label for="bayar_nominal" class="block font-semibold text-slate-700 mb-1">
                    Jumlah Pembayaran Tunai (Rp) <span class="text-rose-500">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-3 text-xs font-bold text-slate-400">Rp</span>
                    <input type="number" id="bayar_nominal" name="nominal" required min="1" class="w-full h-10 pl-9 pr-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-800 outline-none focus:bg-white focus:border-emerald-600">
                </div>
            </div>

            <div>
                <label for="bayar_catatan" class="block font-semibold text-slate-700 mb-1">
                    Catatan Kasir (Opsional)
                </label>
                <input type="text" id="bayar_catatan" name="catatan" placeholder="Contoh: Lunas kasbon minggu lalu" class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-emerald-600">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeBayarKasbonModal()" class="h-9 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs">
                    Batal
                </button>
                <button type="submit" class="h-9 px-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow-sm transition active:scale-95">
                    Terima Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddMemberModal() {
        document.getElementById('modal-add-member').classList.remove('hidden');
        document.getElementById('nama').focus();
    }

    function closeAddMemberModal() {
        document.getElementById('modal-add-member').classList.add('hidden');
    }

    function openEditMemberModal(item) {
        const form = document.getElementById('form-edit-member');
        form.action = `/anggota/${item.id}`;

        document.getElementById('edit_nama').value = item.nama;
        document.getElementById('edit_jenis').value = item.jenis;
        document.getElementById('edit_nomor_induk').value = item.nomor_induk || '';
        document.getElementById('edit_kelas_jurusan').value = item.kelas_jurusan || '';
        document.getElementById('edit_no_hp').value = item.no_hp || '';

        document.getElementById('modal-edit-member').classList.remove('hidden');
    }

    function closeEditMemberModal() {
        document.getElementById('modal-edit-member').classList.add('hidden');
    }

    function openBayarKasbonModal(id, nama, totalKasbon) {
        const form = document.getElementById('form-bayar-kasbon');
        form.action = `/anggota/${id}/bayar-kasbon`;

        document.getElementById('bayar-nama-label').textContent = nama;
        document.getElementById('bayar-total-kasbon-label').textContent = 'Rp ' + totalKasbon.toLocaleString('id-ID');
        document.getElementById('bayar_nominal').value = totalKasbon;
        document.getElementById('bayar_nominal').max = totalKasbon;

        document.getElementById('modal-bayar-kasbon').classList.remove('hidden');
    }

    function closeBayarKasbonModal() {
        document.getElementById('modal-bayar-kasbon').classList.add('hidden');
    }
</script>
@endpush
