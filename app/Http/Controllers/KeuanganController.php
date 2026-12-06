<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KeuanganController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $jenis = $request->query('jenis');
        $bulan = $request->query('bulan');

        $query = Keuangan::with('user')->orderBy('tanggal', 'desc')->orderBy('id', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('kode_transaksi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($jenis && $jenis !== 'semua') {
            $query->where('jenis', $jenis);
        }

        if ($bulan) {
            $date = Carbon::parse($bulan);
            $query->whereYear('tanggal', $date->year)->whereMonth('tanggal', $date->month);
        }

        $keuangans = $query->paginate(12)->withQueryString();

        // Arus Kas Stats
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('nominal');
        $saldoKasTunai = max(0, $totalPemasukan - $totalPengeluaran);

        // Count of transactions today
        $jumlahTransaksiHariIni = Keuangan::whereDate('tanggal', Carbon::today())->count();

        // Generate next code
        $nextCode = 'KAS-OUT-'.Carbon::today()->format('Ymd').'-'.str_pad((string) (Keuangan::count() + 1), 3, '0', STR_PAD_LEFT);

        $saldoKas = $saldoKasTunai;

        return view('keuangan.index', compact(
            'keuangans',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKasTunai',
            'saldoKas',
            'jumlahTransaksiHariIni',
            'nextCode',
            'search',
            'jenis',
            'bulan'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:500'],
        ]);

        $prefix = $validated['jenis'] === 'pemasukan' ? 'KAS-IN-' : 'KAS-OUT-';
        $todayDate = Carbon::parse($validated['tanggal'])->format('Ymd');
        $kodeTransaksi = $prefix.$todayDate.'-'.str_pad((string) (Keuangan::count() + 1), 3, '0', STR_PAD_LEFT);

        Keuangan::create([
            'kode_transaksi' => $kodeTransaksi,
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'nominal' => (int) $validated['nominal'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'],
            'user_id' => Auth::id() ?: 1,
        ]);

        $label = $validated['jenis'] === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran';

        return redirect()->route('keuangan.index')
            ->with('success', "Catatan {$label} sebesar Rp ".number_format($validated['nominal'], 0, ',', '.').' berhasil disimpan ke buku kas!');
    }

    public function destroy(Keuangan $keuangan): RedirectResponse
    {
        $kode = $keuangan->kode_transaksi;
        $keuangan->delete();

        return redirect()->route('keuangan.index')
            ->with('info', "Catatan kas {$kode} berhasil dihapus.");
    }
}
