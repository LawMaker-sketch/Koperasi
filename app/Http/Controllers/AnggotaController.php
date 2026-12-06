<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Keuangan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $jenis = $request->query('jenis');

        $query = Anggota::query()->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('nomor_induk', 'like', "%{$search}%")
                    ->orWhere('kelas_jurusan', 'like', "%{$search}%");
            });
        }

        if ($jenis && $jenis !== 'semua') {
            $query->where('jenis', $jenis);
        }

        $anggotas = $query->orderBy('nama', 'asc')->paginate(12)->withQueryString();

        $totalSiswa = Anggota::where('is_active', true)->where('jenis', 'siswa')->count();
        $totalGuru = Anggota::where('is_active', true)->where('jenis', 'guru')->count();
        $totalKasbon = Anggota::where('is_active', true)->sum('total_kasbon');

        // Next member code (e.g. ANG-006)
        $latest = Anggota::orderBy('id', 'desc')->first();
        $nextNomor = 'ANG-'.str_pad((string) (($latest ? $latest->id : 0) + 1), 3, '0', STR_PAD_LEFT);

        return view('anggota.index', compact('anggotas', 'totalSiswa', 'totalGuru', 'totalKasbon', 'nextNomor', 'search', 'jenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:siswa,guru,staf,umum'],
            'nomor_induk' => ['nullable', 'string', 'max:50'],
            'kelas_jurusan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $latest = Anggota::orderBy('id', 'desc')->first();
        $nextNomor = 'ANG-'.str_pad((string) (($latest ? $latest->id : 0) + 1), 3, '0', STR_PAD_LEFT);

        Anggota::create([
            'nomor_anggota' => $nextNomor,
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
            'nomor_induk' => $validated['nomor_induk'] ?? null,
            'kelas_jurusan' => $validated['kelas_jurusan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'saldo_simpanan' => 0,
            'total_kasbon' => 0,
            'is_active' => true,
        ]);

        return redirect()->route('anggota.index')
            ->with('success', "Anggota {$nextNomor} - {$validated['nama']} berhasil didaftarkan!");
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:siswa,guru,staf,umum'],
            'nomor_induk' => ['nullable', 'string', 'max:50'],
            'kelas_jurusan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $anggota->update($validated);

        return redirect()->route('anggota.index')
            ->with('success', "Data anggota {$anggota->nama} berhasil diperbarui!");
    }

    public function bayarKasbon(Request $request, Anggota $anggota): RedirectResponse
    {
        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1'],
        ]);

        $nominal = (int) $validated['nominal'];
        $bayarReal = min($nominal, $anggota->total_kasbon);
        $anggota->decrement('total_kasbon', $bayarReal);

        // Record incoming cash to cash book
        Keuangan::create([
            'kode_transaksi' => 'KAS-IN-'.Carbon::now()->format('Ymd').'-ANG-'.$anggota->id.'-'.time(),
            'jenis' => 'pemasukan',
            'kategori' => 'Pelunasan Kasbon',
            'nominal' => $nominal,
            'keterangan' => "Pelunasan Kasbon oleh {$anggota->nama} ({$anggota->nomor_anggota})",
            'tanggal' => Carbon::today(),
            'user_id' => Auth::id() ?: 1,
        ]);

        return redirect()->route('anggota.index')
            ->with('success', "Pembayaran kasbon {$anggota->nama} sebesar Rp ".number_format($nominal, 0, ',', '.').' berhasil dicatat dan masuk ke Buku Kas!');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        $nama = $anggota->nama;
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('info', "Data anggota {$nama} telah dihapus.");
    }
}
