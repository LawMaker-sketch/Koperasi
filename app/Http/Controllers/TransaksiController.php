<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $query = Transaksi::with(['details', 'user', 'anggota'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_nota', 'like', "%{$search}%")
                    ->orWhere('nama_pembeli', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($tanggal) {
            $query->whereDate('created_at', $tanggal);
        }

        $transaksis = $query->paginate(15)->withQueryString();

        $totalPenjualan = Transaksi::where('status', 'lunas')->sum('total_belanja');
        $totalTransaksi = Transaksi::count();

        return view('transaksi.index', compact('transaksis', 'totalPenjualan', 'totalTransaksi', 'search', 'status', 'tanggal'));
    }

    public function sukses(Transaksi $transaksi): View
    {
        $transaksi->load(['details', 'user', 'anggota']);

        $settings = [
            'nama_koperasi' => Pengaturan::get('nama_koperasi', 'Koperasi Sekolah Sejahtera'),
            'nama_sekolah' => Pengaturan::get('nama_sekolah', 'SMK Kosgoro'),
            'alamat' => Pengaturan::get('alamat', 'Jl. Pajajaran No. 219, Baranangsiang, Kota Bogor'),
            'telepon' => Pengaturan::get('telepon', '(0251) 8312345'),
            'footer_struk' => Pengaturan::get('footer_struk', 'Terima kasih sudah berbelanja di Koperasi Sekolah. Simpan nota ini sebagai bukti transaksi sah.'),
        ];

        // Format message for WhatsApp receipt
        $waText = "Halo, ini bukti nota pembelian Koperasi {$settings['nama_koperasi']} {$settings['nama_sekolah']}%0A"
            ."Nota: {$transaksi->nomor_nota}%0A"
            ."Pembeli: {$transaksi->nama_pembeli}%0A"
            .'Total: Rp '.number_format($transaksi->total_belanja, 0, ',', '.').'%0A'
            .'Uang Diterima: Rp '.number_format($transaksi->uang_diterima, 0, ',', '.').'%0A'
            .'Kembalian: Rp '.number_format($transaksi->kembalian, 0, ',', '.').'%0A'
            .'Status: '.strtoupper($transaksi->status).'%0A'
            .'Terima kasih!';

        $waLink = 'https://wa.me/?text='.$waText;

        return view('transaksi.sukses', compact('transaksi', 'settings', 'waLink'));
    }

    public function cetak(Transaksi $transaksi): View
    {
        $transaksi->load(['details', 'user', 'anggota']);

        $settings = [
            'nama_koperasi' => Pengaturan::get('nama_koperasi', 'Koperasi Sekolah Sejahtera'),
            'nama_sekolah' => Pengaturan::get('nama_sekolah', 'SMK Kosgoro'),
            'alamat' => Pengaturan::get('alamat', 'Jl. Pajajaran No. 219, Baranangsiang, Kota Bogor'),
            'telepon' => Pengaturan::get('telepon', '(0251) 8312345'),
            'footer_struk' => Pengaturan::get('footer_struk', 'Terima kasih sudah berbelanja di Koperasi Sekolah SMK Kosgoro.'),
        ];

        return view('transaksi.cetak', compact('transaksi', 'settings'));
    }
}
