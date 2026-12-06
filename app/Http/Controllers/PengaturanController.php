<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Halaman Pengaturan hanya dapat diakses oleh Super Admin (Ibu Hj. Suryani).');
        }

        $tab = $request->query('tab', 'profil');

        $users = User::all();

        $settings = [
            'nama_koperasi' => Pengaturan::get('nama_koperasi', 'Koperasi Sekolah Sejahtera'),
            'nama_sekolah' => Pengaturan::get('nama_sekolah', 'SMK Kosgoro'),
            'kota' => Pengaturan::get('kota', 'Kota Bogor'),
            'alamat' => Pengaturan::get('alamat', 'Jl. Pajajaran No. 219, Baranangsiang, Kota Bogor'),
            'telepon' => Pengaturan::get('telepon', '(0251) 8312345'),
            'bantuan_telepon' => Pengaturan::get('bantuan_telepon', 'Ext. 102 (Ruang Tata Usaha) / 0812-3456-7890'),
            'footer_struk' => Pengaturan::get('footer_struk', 'Terima kasih sudah berbelanja di Koperasi Sekolah SMK Kosgoro.'),
            'wa_yayasan' => Pengaturan::get('wa_yayasan', '081234567890'),
            'email_yayasan' => Pengaturan::get('email_yayasan', 'yayasan@smkkosgoro.sch.id'),
            'lapor_jam' => Pengaturan::get('lapor_jam', '15:00'),
        ];

        return view('pengaturan.index', compact('tab', 'users', 'settings'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_koperasi' => ['required', 'string', 'max:255'],
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'telepon' => ['required', 'string', 'max:50'],
            'bantuan_telepon' => ['nullable', 'string', 'max:100'],
            'footer_struk' => ['required', 'string', 'max:500'],
        ]);

        foreach ($validated as $key => $value) {
            Pengaturan::set($key, $value, 'profil');
        }

        return redirect()->route('pengaturan.index', ['tab' => 'profil'])
            ->with('success', 'Profil dan identitas koperasi sekolah berhasil disimpan!');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password_sekarang' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        if (! Hash::check($request->password_sekarang, $user->password)) {
            return redirect()->route('pengaturan.index', ['tab' => 'password'])
                ->withErrors(['password_sekarang' => 'Kata sandi saat ini tidak cocok!']);
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('pengaturan.index', ['tab' => 'password'])
            ->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }

    public function updateLaporan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wa_yayasan' => ['required', 'string', 'max:50'],
            'email_yayasan' => ['required', 'email', 'max:100'],
            'lapor_jam' => ['required', 'string', 'max:10'],
        ]);

        foreach ($validated as $key => $value) {
            Pengaturan::set($key, $value, 'laporan');
        }

        return redirect()->route('pengaturan.index', ['tab' => 'laporan'])
            ->with('success', 'Pengaturan pengiriman laporan ke yayasan berhasil diperbarui!');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,kasir'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('pengaturan.index', ['tab' => 'akun'])
            ->with('success', "Petugas {$validated['name']} berhasil ditambahkan!");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('pengaturan.index', ['tab' => 'akun'])
                ->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif!']);
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('pengaturan.index', ['tab' => 'akun'])
            ->with('info', "Akun petugas {$name} telah dihapus.");
    }
}
