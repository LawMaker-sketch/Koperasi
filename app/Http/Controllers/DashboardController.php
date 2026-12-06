<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Keuangan;
use App\Models\LaporanPengiriman;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Today's transactions
        $todayTransactions = Transaksi::whereDate('created_at', $today)->where('status', '!=', 'batal')->get();
        $totalOmzetHariIni = $todayTransactions->sum('total_belanja');
        $jumlahTransaksiHariIni = $todayTransactions->count();

        // Items sold today
        $todayTrxIds = $todayTransactions->pluck('id');
        $totalItemTerjualHariIni = TransaksiDetail::whereIn('transaksi_id', $todayTrxIds)->sum('jumlah');

        // Total cash balance in cash register / book
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('nominal');
        $saldoKasTunai = max(0, $totalPemasukan - $totalPengeluaran);

        // Daily expenses
        $pengeluaranHariIni = Keuangan::whereDate('tanggal', $today)->where('jenis', 'pengeluaran')->sum('nominal');

        // Low stock items count
        $barangStokMenipis = Barang::where('is_active', true)
            ->whereRaw('stok <= stok_minimum')
            ->count();

        // Status of today's report submission to Yayasan
        $laporanHariIni = LaporanPengiriman::whereDate('tanggal', $today)->first();
        $isLaporanTerkirim = $laporanHariIni && $laporanHariIni->status === 'sudah_dikirim';

        // 5 latest transactions
        $recentTransactions = Transaksi::with(['details', 'anggota'])
            ->latest()
            ->take(5)
            ->get();

        // Saldo Kas Laci Kasir Hari Ini
        $saldoKasLaciHariIni = max(0, $totalOmzetHariIni - $pengeluaranHariIni);

        return view('dashboard.kasir', compact(
            'totalOmzetHariIni',
            'jumlahTransaksiHariIni',
            'totalItemTerjualHariIni',
            'saldoKasTunai',
            'pengeluaranHariIni',
            'saldoKasLaciHariIni',
            'barangStokMenipis',
            'recentTransactions'
        ));
    }

    public function liveStatus(): JsonResponse
    {
        $today = Carbon::today();
        $latestTrx = Transaksi::latest()->first();
        $todayTransactions = Transaksi::whereDate('created_at', $today)->where('status', '!=', 'batal')->get();
        $totalOmzetHariIni = $todayTransactions->sum('total_belanja');
        $jumlahTransaksiHariIni = $todayTransactions->count();

        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('nominal');
        $saldoKasTunai = max(0, $totalPemasukan - $totalPengeluaran);

        return response()->json([
            'last_transaction_id' => $latestTrx ? $latestTrx->id : 0,
            'last_transaction_nota' => $latestTrx ? $latestTrx->nomor_nota : null,
            'last_transaction_time' => $latestTrx ? $latestTrx->created_at->format('H:i') : null,
            'total_omzet' => $totalOmzetHariIni,
            'jumlah_transaksi' => $jumlahTransaksiHariIni,
            'saldo_kas' => $saldoKasTunai,
            'timestamp' => Carbon::now()->format('H:i:s'),
        ]);
    }
}
