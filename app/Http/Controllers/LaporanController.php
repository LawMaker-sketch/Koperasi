<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Models\LaporanPengiriman;
use App\Models\Pengaturan;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->query('periode', 'harian');
        $dateParam = $request->query('tanggal');

        $tanggal = $dateParam ? Carbon::parse($dateParam) : Carbon::today();

        // Calculate based on selected period
        if ($periode === 'mingguan') {
            $startDate = (clone $tanggal)->startOfWeek();
            $endDate = (clone $tanggal)->endOfWeek();
        } elseif ($periode === 'bulanan') {
            $startDate = (clone $tanggal)->startOfMonth();
            $endDate = (clone $tanggal)->endOfMonth();
        } else {
            $startDate = (clone $tanggal)->startOfDay();
            $endDate = (clone $tanggal)->endOfDay();
        }

        // Transactions in period
        $transaksis = Transaksi::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'batal')
            ->get();

        $totalPenjualan = $transaksis->sum('total_belanja');
        $totalTransaksiCount = $transaksis->count();

        // Expenses in period
        $pengeluarans = Keuangan::where('jenis', 'pengeluaran')
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();
        $totalPengeluaran = $pengeluarans->sum('nominal');

        $saldoBersih = max(0, $totalPenjualan - $totalPengeluaran);

        // Sold items summary
        $trxIds = $transaksis->pluck('id');
        $itemSales = TransaksiDetail::whereIn('transaksi_id', $trxIds)
            ->selectRaw('kode_barang, nama_barang, SUM(jumlah) as total_qty, harga_satuan, SUM(subtotal) as total_subtotal')
            ->groupBy('kode_barang', 'nama_barang', 'harga_satuan')
            ->orderBy('total_qty', 'desc')
            ->get();

        $totalQtyTerjual = $itemSales->sum('total_qty');

        // Check if report sent for this date
        $laporanPengiriman = LaporanPengiriman::whereDate('tanggal', $tanggal->toDateString())->first();
        $isSent = $laporanPengiriman && $laporanPengiriman->status === 'sudah_dikirim';

        // History of past days reports
        $riwayatLaporan = LaporanPengiriman::orderBy('tanggal', 'desc')->take(7)->get();

        // Previous and Next date links
        $prevDate = (clone $tanggal)->subDay()->toDateString();
        $nextDate = (clone $tanggal)->addDay()->toDateString();

        $settings = [
            'nama_koperasi' => Pengaturan::get('nama_koperasi', 'Koperasi Sekolah Sejahtera'),
            'nama_sekolah' => Pengaturan::get('nama_sekolah', 'SMK Kosgoro'),
            'lapor_jam' => Pengaturan::get('lapor_jam', '15:00'),
            'wa_yayasan' => Pengaturan::get('wa_yayasan', '081234567890'),
        ];

        return view('laporan.index', compact(
            'periode',
            'tanggal',
            'prevDate',
            'nextDate',
            'totalPenjualan',
            'totalTransaksiCount',
            'totalPengeluaran',
            'saldoBersih',
            'itemSales',
            'totalQtyTerjual',
            'isSent',
            'laporanPengiriman',
            'riwayatLaporan',
            'settings'
        ));
    }

    public function kirimYayasan(Request $request): RedirectResponse
    {
        if (! Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Pengesahan dan pengiriman laporan resmi ke Yayasan hanya dapat dilakukan oleh Super Admin (Ibu Hj. Suryani).');
        }

        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal')) : Carbon::today();

        // Calculate totals
        $transaksis = Transaksi::whereDate('created_at', $tanggal)->where('status', '!=', 'batal')->get();
        $totalPenjualan = $transaksis->sum('total_belanja');

        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')
            ->whereDate('tanggal', $tanggal)
            ->sum('nominal');

        $saldoBersih = max(0, $totalPenjualan - $totalPengeluaran);

        LaporanPengiriman::updateOrCreate(
            ['tanggal' => $tanggal->toDateString()],
            [
                'status' => 'sudah_dikirim',
                'dikirim_pada' => Carbon::now(),
                'user_id' => Auth::id() ?: 1,
                'total_penjualan' => $totalPenjualan,
                'total_pengeluaran' => $totalPengeluaran,
                'saldo_bersih' => $saldoBersih,
                'catatan_petugas' => 'Fisik uang kas laci telah diverifikasi dan disetorkan ke pengurus/yayasan.',
            ]
        );

        return redirect()->route('laporan.index', ['tanggal' => $tanggal->toDateString()])
            ->with('success', 'Laporan keuangan tanggal '.$tanggal->translatedFormat('d F Y').' berhasil dikirim ke Yayasan / Pengurus!');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dateParam = $request->query('tanggal');
        $tanggal = $dateParam ? Carbon::parse($dateParam) : Carbon::today();

        $transaksis = Transaksi::whereDate('created_at', $tanggal)->with('details')->get();

        $filename = 'Laporan-Koperasi-'.$tanggal->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return Response::stream(function () use ($transaksis, $tanggal) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            fputcsv($handle, ['REKAP LAPORAN PENJUALAN KOPERASI SEKOLAH']);
            fputcsv($handle, ['Tanggal', $tanggal->format('d/m/Y')]);
            fputcsv($handle, []);
            fputcsv($handle, ['No. Nota', 'Waktu', 'Pembeli', 'Total Belanja', 'Uang Diterima', 'Kembalian', 'Status', 'Rincian Barang']);

            foreach ($transaksis as $trx) {
                $detailStr = $trx->details->map(fn ($d) => "{$d->jumlah}x {$d->nama_barang}")->join(', ');
                fputcsv($handle, [
                    $trx->nomor_nota,
                    $trx->created_at->format('H:i'),
                    $trx->nama_pembeli,
                    $trx->total_belanja,
                    $trx->uang_diterima,
                    $trx->kembalian,
                    strtoupper($trx->status),
                    $detailStr,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
