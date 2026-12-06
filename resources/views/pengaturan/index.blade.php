@extends('layouts.app')

@section('title', 'Pengaturan Sistem Koperasi - SMK Kosgoro')

@section('content')
<div class="p-3.5 sm:p-5 max-w-[1400px] mx-auto w-full flex flex-col gap-3.5">

    <!-- PAGE HEADER -->
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="p-1.5 bg-primary/10 text-primary rounded-lg material-symbols-outlined text-xl">admin_panel_settings</span>
            <h1 class="text-base sm:text-lg font-bold text-on-surface tracking-tight">
                Pengaturan Sistem Koperasi
            </h1>
            <span class="ml-1.5 px-2 py-0.5 bg-primary-fixed text-primary text-[10px] font-bold rounded-md uppercase border border-primary">
                Sistem & Profil
            </span>
        </div>
        <p class="text-xs text-on-surface-variant max-w-4xl font-medium">
            Kelola informasi identitas koperasi sekolah, akun petugas kasir, keamanan kata sandi, dan jadwal otomatisasi laporan ke Yayasan.
        </p>
    </div>

    <!-- 4 TAB PENGATURAN -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
        <!-- Tab 1: Profil Koperasi -->
        <a href="{{ route('pengaturan.index', ['tab' => 'profil']) }}" class="h-9 px-3 rounded-lg font-bold text-xs flex items-center justify-center gap-1.5 shadow-xs transition-all {{ $tab === 'profil' ? 'bg-white border-2 border-primary text-primary' : 'bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-base text-primary">store</span>
            <span>Profil Koperasi</span>
        </a>

        <!-- Tab 2: Akun Admin & Kasir -->
        <a href="{{ route('pengaturan.index', ['tab' => 'akun']) }}" class="h-9 px-3 rounded-lg font-bold text-xs flex items-center justify-center gap-1.5 shadow-xs transition-all {{ $tab === 'akun' ? 'bg-white border-2 border-primary text-primary' : 'bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-base text-primary">badge</span>
            <span>Akun Petugas</span>
        </a>

        <!-- Tab 3: Ganti Password -->
        <a href="{{ route('pengaturan.index', ['tab' => 'password']) }}" class="h-9 px-3 rounded-lg font-bold text-xs flex items-center justify-center gap-1.5 shadow-xs transition-all {{ $tab === 'password' ? 'bg-white border-2 border-primary text-primary' : 'bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-base text-primary">lock_reset</span>
            <span>Ganti Password</span>
        </a>

        <!-- Tab 4: Pengiriman Laporan -->
        <a href="{{ route('pengaturan.index', ['tab' => 'laporan']) }}" class="h-9 px-3 rounded-lg font-bold text-xs flex items-center justify-center gap-1.5 shadow-xs transition-all {{ $tab === 'laporan' ? 'bg-white border-2 border-primary text-primary' : 'bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-base text-primary">forward_to_inbox</span>
            <span>Pengiriman Laporan</span>
        </a>
    </div>

    <!-- TAB CONTENT WORKSPACE -->
    @if($tab === 'profil')
        <!-- TAB 1: PROFIL KOPERASI -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-3.5 sm:p-5 shadow-xs space-y-3.5">
            <div class="border-b pb-2.5 border-outline-variant flex justify-between items-center">
                <div>
                    <h2 class="text-xs sm:text-sm font-bold text-on-surface">Identitas Resmi Koperasi Sekolah</h2>
                    <p class="text-[11px] text-on-surface-variant mt-0.5">Data ini dicetak pada bagian atas struk pembayaran kasir siswa & bapak/ibu guru.</p>
                </div>
                <span class="px-2 py-0.5 bg-secondary-fixed text-on-secondary-fixed text-[10px] font-bold rounded border border-secondary">
                    Struk POS
                </span>
            </div>

            <form action="{{ route('pengaturan.update-profil') }}" method="POST" class="space-y-3.5 max-w-3xl text-xs">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="nama_koperasi" class="block font-bold text-on-surface mb-1">Nama Koperasi <span class="text-error">*</span></label>
                        <input type="text" id="nama_koperasi" name="nama_koperasi" value="{{ old('nama_koperasi', $settings['nama_koperasi']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs font-bold outline-none focus:border-primary">
                    </div>

                    <div>
                        <label for="nama_sekolah" class="block font-bold text-on-surface mb-1">Nama Sekolah / Lembaga <span class="text-error">*</span></label>
                        <input type="text" id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $settings['nama_sekolah']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs font-bold outline-none focus:border-primary">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="kota" class="block font-bold text-on-surface mb-1">Kota / Kabupaten</label>
                        <input type="text" id="kota" name="kota" value="{{ old('kota', $settings['kota']) }}" class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                    </div>

                    <div>
                        <label for="telepon" class="block font-bold text-on-surface mb-1">Nomor Telepon Toko <span class="text-error">*</span></label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $settings['telepon']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block font-bold text-on-surface mb-1">Alamat Lengkap Koperasi <span class="text-error">*</span></label>
                    <textarea id="alamat" name="alamat" required rows="2" class="w-full p-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">{{ old('alamat', $settings['alamat']) }}</textarea>
                </div>

                <div>
                    <label for="bantuan_telepon" class="block font-bold text-on-surface mb-1">Kontak Pusat Bantuan Petugas</label>
                    <input type="text" id="bantuan_telepon" name="bantuan_telepon" value="{{ old('bantuan_telepon', $settings['bantuan_telepon']) }}" class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div>
                    <label for="footer_struk" class="block font-bold text-on-surface mb-1">Teks Catatan Kaki Struk Kasir <span class="text-error">*</span></label>
                    <textarea id="footer_struk" name="footer_struk" required rows="2" class="w-full p-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">{{ old('footer_struk', $settings['footer_struk']) }}</textarea>
                </div>

                <div class="pt-2 border-t border-outline-variant">
                    <button type="submit" class="h-8 px-4 bg-secondary hover:bg-secondary/90 text-white rounded-lg font-bold text-xs shadow-xs btn-tactile">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    @elseif($tab === 'akun')
        <!-- TAB 2: AKUN PETUGAS KASIR & ADMIN -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-3.5 sm:p-5 shadow-xs space-y-3.5">
            <div class="border-b pb-2.5 border-outline-variant flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <div>
                    <h2 class="text-xs sm:text-sm font-bold text-on-surface">Daftar Akun Petugas Kasir & Pengurus</h2>
                    <p class="text-[11px] text-on-surface-variant mt-0.5">Kelola siapa saja yang memiliki akses bertransaksi di kasir.</p>
                </div>
                <button type="button" onclick="openAddUserModal()" class="h-8 px-3 bg-secondary text-white rounded-lg font-bold text-xs flex items-center gap-1.5 btn-tactile">
                    <span class="material-symbols-outlined text-[16px]">person_add</span>
                    <span>Tambah Petugas</span>
                </button>
            </div>

            <div class="border border-outline-variant rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-surface-container border-b border-outline-variant text-on-surface font-bold">
                            <th class="py-2 px-3">NAMA PETUGAS</th>
                            <th class="py-2 px-3">USERNAME</th>
                            <th class="py-2 px-3">EMAIL</th>
                            <th class="py-2 px-3">PERAN</th>
                            <th class="py-2 px-3">TELEPON</th>
                            <th class="py-2 px-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach($users as $u)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-2 px-3 font-bold text-on-surface">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-primary-fixed text-primary font-bold text-[11px] flex items-center justify-center">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $u->name }}</span>
                                    </div>
                                </td>
                                <td class="py-2 px-3 font-mono text-primary font-bold">{{ $u->username }}</td>
                                <td class="py-2 px-3 text-on-surface-variant">{{ $u->email }}</td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $u->role === 'admin' ? 'bg-primary text-white' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                                        {{ strtoupper($u->role) }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 text-on-surface-variant">{{ $u->phone ?: '-' }}</td>
                                <td class="py-2 px-3 text-center">
                                    @if($u->id !== Auth::id())
                                        <form action="{{ route('pengaturan.destroy-user', $u->id) }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-error hover:bg-error-container/40 rounded" title="Hapus Akun">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[10px] text-secondary font-bold">Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'password')
        <!-- TAB 3: GANTI PASSWORD -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-3.5 sm:p-5 shadow-xs space-y-3.5 max-w-xl text-xs">
            <div class="border-b pb-2.5 border-outline-variant">
                <h2 class="text-xs sm:text-sm font-bold text-on-surface">Ganti Kata Sandi Petugas</h2>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Perbarui kata sandi login untuk keamanan akun Anda.</p>
            </div>

            <form action="{{ route('pengaturan.update-password') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label for="password_sekarang" class="block font-bold text-on-surface mb-1">Kata Sandi Saat Ini <span class="text-error">*</span></label>
                    <input type="password" id="password_sekarang" name="password_sekarang" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div>
                    <label for="password_baru" class="block font-bold text-on-surface mb-1">Kata Sandi Baru <span class="text-error">*</span></label>
                    <input type="password" id="password_baru" name="password_baru" required minlength="6" class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div>
                    <label for="password_baru_confirmation" class="block font-bold text-on-surface mb-1">Konfirmasi Kata Sandi Baru <span class="text-error">*</span></label>
                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" required minlength="6" class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div class="pt-2 border-t border-outline-variant">
                    <button type="submit" class="h-8 px-4 bg-primary text-white rounded-lg font-bold text-xs btn-tactile">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    @elseif($tab === 'laporan')
        <!-- TAB 4: PENGIRIMAN LAPORAN -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-3.5 sm:p-5 shadow-xs space-y-3.5 max-w-xl text-xs">
            <div class="border-b pb-2.5 border-outline-variant">
                <h2 class="text-xs sm:text-sm font-bold text-on-surface">Jadwal & Tujuan Pengiriman Laporan</h2>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Konfigurasi jadwal pengingat dan kontak yayasan/pengurus sekolah.</p>
            </div>

            <form action="{{ route('pengaturan.update-laporan') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label for="lapor_jam" class="block font-bold text-on-surface mb-1">Batas Jam Kirim Laporan Harian <span class="text-error">*</span></label>
                    <input type="time" id="lapor_jam" name="lapor_jam" value="{{ old('lapor_jam', $settings['lapor_jam']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs font-bold outline-none focus:border-primary">
                    <span class="text-[10px] text-on-surface-variant font-medium mt-0.5 block">Sistem akan menampilkan pengingat sebelum jam ini setiap hari kerja.</span>
                </div>

                <div>
                    <label for="wa_yayasan" class="block font-bold text-on-surface mb-1">Nomor WhatsApp Pengurus / Yayasan <span class="text-error">*</span></label>
                    <input type="text" id="wa_yayasan" name="wa_yayasan" value="{{ old('wa_yayasan', $settings['wa_yayasan']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div>
                    <label for="email_yayasan" class="block font-bold text-on-surface mb-1">Email Resmi Yayasan SMK Kosgoro <span class="text-error">*</span></label>
                    <input type="email" id="email_yayasan" name="email_yayasan" value="{{ old('email_yayasan', $settings['email_yayasan']) }}" required class="w-full h-8 px-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-xs outline-none focus:border-primary">
                </div>

                <div class="pt-2 border-t border-outline-variant">
                    <button type="submit" class="h-8 px-4 bg-secondary text-white rounded-lg font-bold text-xs btn-tactile">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>

<!-- MODAL TAMBAH PETUGAS -->
<div id="modal-add-user" class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-xs z-50 flex items-center justify-center p-3 hidden">
    <div class="bg-surface-container-lowest border-2 border-primary rounded-xl w-full max-w-md shadow-lg p-4 space-y-3 text-xs">
        <div class="flex items-center justify-between border-b border-outline-variant pb-2">
            <h3 class="text-sm font-bold text-on-surface">Tambah Petugas Kasir Baru</h3>
            <button type="button" onclick="closeAddUserModal()" class="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>

        <form action="{{ route('pengaturan.store-user') }}" method="POST" class="space-y-2.5">
            @csrf

            <div>
                <label for="new_name" class="block font-bold text-on-surface mb-0.5">Nama Lengkap Petugas *</label>
                <input type="text" id="new_name" name="name" required placeholder="Contoh: Ibu Rina Marlina" class="w-full h-8 px-2.5 border border-outline-variant rounded-lg text-xs">
            </div>

            <div>
                <label for="new_username" class="block font-bold text-on-surface mb-0.5">Nama Pengguna (Username) *</label>
                <input type="text" id="new_username" name="username" required placeholder="Contoh: rina.kasir" class="w-full h-8 px-2.5 border border-outline-variant rounded-lg text-xs">
            </div>

            <div>
                <label for="new_email" class="block font-bold text-on-surface mb-0.5">Email Petugas *</label>
                <input type="email" id="new_email" name="email" required placeholder="Contoh: rina@koperasi.sch.id" class="w-full h-8 px-2.5 border border-outline-variant rounded-lg text-xs">
            </div>

            <div>
                <label for="new_password" class="block font-bold text-on-surface mb-0.5">Kata Sandi Awal *</label>
                <input type="password" id="new_password" name="password" required minlength="6" value="password" class="w-full h-8 px-2.5 border border-outline-variant rounded-lg text-xs">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="new_role" class="block font-bold text-on-surface mb-0.5">Peran Akses *</label>
                    <select id="new_role" name="role" class="w-full h-8 px-2 border border-outline-variant rounded-lg text-xs">
                        <option value="kasir">Petugas Kasir</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div>
                    <label for="new_phone" class="block font-bold text-on-surface mb-0.5">No. WhatsApp</label>
                    <input type="text" id="new_phone" name="phone" placeholder="0812..." class="w-full h-8 px-2 border border-outline-variant rounded-lg text-xs">
                </div>
            </div>

            <div class="pt-2 border-t border-outline-variant flex justify-end gap-2">
                <button type="button" onclick="closeAddUserModal()" class="h-8 px-3.5 bg-surface-container rounded-lg font-bold text-xs">Batal</button>
                <button type="submit" class="h-8 px-4 bg-secondary text-white rounded-lg font-bold text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddUserModal() {
        document.getElementById('modal-add-user').classList.remove('hidden');
    }
    function closeAddUserModal() {
        document.getElementById('modal-add-user').classList.add('hidden');
    }
</script>
@endpush
