<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Keuangan;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedKategori = $request->query('kategori');

        $query = Barang::query()->where('is_active', true)->where('stok', '>', 0);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($selectedKategori && $selectedKategori !== 'Semua') {
            $query->where('kategori', $selectedKategori);
        }

        $barangs = $query->orderBy('kode_barang', 'asc')->get();
        $categories = Kategori::all();
        $totalSemuaBarang = Barang::where('is_active', true)->where('stok', '>', 0)->count();

        // Members list for buyer dropdown
        $anggotas = Anggota::where('is_active', true)->orderBy('nama', 'asc')->get();

        // Next Transaction Number (e.g. #TRX-1050)
        $latestTrx = Transaksi::orderBy('id', 'desc')->first();
        $nextTrxId = $latestTrx ? ($latestTrx->id + 1001) : 1001;
        $nomorNota = '#TRX-'.$nextTrxId;

        return view('kasir.index', compact(
            'barangs',
            'categories',
            'totalSemuaBarang',
            'selectedKategori',
            'search',
            'anggotas',
            'nomorNota'
        ));
    }

    public function checkout(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'string'], // JSON string of items: [{id, qty, harga}]
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
            'anggota_id' => ['nullable', 'exists:anggotas,id'],
            'nama_pembeli' => ['nullable', 'string', 'max:255'],
            'metode_pembayaran' => ['nullable', 'string', 'in:tunai,kasbon'],
            'catatan' => ['nullable', 'string'],
            'kasbon_nama' => ['nullable', 'string', 'max:255'],
            'kasbon_jenis' => ['nullable', 'string', 'in:siswa,guru,staf,umum'],
            'kasbon_kelas' => ['nullable', 'string', 'max:100'],
            'kasbon_nohp' => ['nullable', 'string', 'max:30'],
        ]);

        $items = json_decode($validated['items'], true);

        if (empty($items) || ! is_array($items)) {
            return back()->withErrors(['items' => 'Keranjang belanja masih kosong! Silakan pilih barang terlebih dahulu.']);
        }

        return DB::transaction(function () use ($items, $validated, $request) {
            $totalBelanja = 0;
            $itemsToSave = [];

            foreach ($items as $itemData) {
                $barang = Barang::lockForUpdate()->find($itemData['id']);
                if (! $barang) {
                    continue;
                }

                $qty = max(1, (int) ($itemData['qty'] ?? 1));
                if ($barang->stok < $qty) {
                    return back()->withErrors(['stok' => "Stok untuk {$barang->nama_barang} tidak mencukupi (sisa {$barang->stok} buah)."]);
                }

                $subtotal = $barang->harga_jual * $qty;
                $totalBelanja += $subtotal;

                $itemsToSave[] = [
                    'barang' => $barang,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($itemsToSave)) {
                return back()->withErrors(['items' => 'Barang yang dipilih tidak valid.']);
            }

            $metodePembayaran = $validated['metode_pembayaran'] ?? 'tunai';
            $uangDiterima = (int) ($validated['uang_diterima'] ?? 0);

            if ($metodePembayaran === 'tunai' && $uangDiterima < $totalBelanja) {
                return back()->withErrors(['uang_diterima' => 'Nominal uang tunai yang diterima kurang dari total belanja!']);
            }

            $kembalian = $metodePembayaran === 'tunai' ? max(0, $uangDiterima - $totalBelanja) : 0;

            // Determine buyer info
            $anggota = null;
            if (! empty($validated['anggota_id'])) {
                $anggota = Anggota::find($validated['anggota_id']);
            }

            if ($metodePembayaran === 'kasbon') {
                $kasbonNama = trim($request->input('kasbon_nama') ?? $request->input('nama_pembeli') ?? '');
                $kasbonJenis = $request->input('kasbon_jenis') ?: 'siswa';
                $kasbonKelas = $request->input('kasbon_kelas') ?: null;
                $kasbonNoHp = $request->input('kasbon_nohp') ?: null;

                if (! $anggota && ! empty($kasbonNama)) {
                    $anggota = Anggota::where('nama', $kasbonNama)->first();
                    if (! $anggota) {
                        $latest = Anggota::orderBy('id', 'desc')->first();
                        $nextNomor = 'ANG-'.str_pad((string) (($latest ? $latest->id : 0) + 1), 3, '0', STR_PAD_LEFT);
                        $anggota = Anggota::create([
                            'nomor_anggota' => $nextNomor,
                            'nama' => $kasbonNama,
                            'jenis' => $kasbonJenis,
                            'kelas_jurusan' => $kasbonKelas,
                            'no_hp' => $kasbonNoHp,
                            'saldo_simpanan' => 0,
                            'total_kasbon' => 0,
                            'is_active' => true,
                        ]);
                    } else {
                        $updates = [];
                        if ($kasbonKelas && empty($anggota->kelas_jurusan)) {
                            $updates['kelas_jurusan'] = $kasbonKelas;
                        }
                        if ($kasbonNoHp && empty($anggota->no_hp)) {
                            $updates['no_hp'] = $kasbonNoHp;
                        }
                        if (! empty($updates)) {
                            $anggota->update($updates);
                        }
                    }
                } elseif ($anggota) {
                    $updates = [];
                    if ($kasbonKelas && empty($anggota->kelas_jurusan)) {
                        $updates['kelas_jurusan'] = $kasbonKelas;
                    }
                    if ($kasbonNoHp && empty($anggota->no_hp)) {
                        $updates['no_hp'] = $kasbonNoHp;
                    }
                    if (! empty($updates)) {
                        $anggota->update($updates);
                    }
                }

                $namaPembeli = $anggota
                    ? $anggota->nama.($anggota->kelas_jurusan ? ' ('.$anggota->kelas_jurusan.')' : ' ('.ucfirst($anggota->jenis).')')
                    : ($kasbonNama ?: 'Kasbon');
                $jenisPembeli = $anggota ? $anggota->jenis : $kasbonJenis;
            } else {
                // Tunai
                $namaPembeli = ! empty($validated['nama_pembeli']) && $validated['nama_pembeli'] !== 'Siswa Umum'
                    ? $validated['nama_pembeli']
                    : 'Pembeli Tunai';
                $jenisPembeli = 'umum';
            }

            // Generate Next Nota
            $latestTrx = Transaksi::orderBy('id', 'desc')->first();
            $nextTrxId = $latestTrx ? ($latestTrx->id + 1001) : 1001;
            $nomorNota = '#TRX-'.$nextTrxId;

            $status = $metodePembayaran === 'kasbon' ? 'kasbon' : 'lunas';

            // Create Transaksi
            $transaksi = Transaksi::create([
                'nomor_nota' => $nomorNota,
                'user_id' => Auth::id() ?: 1,
                'anggota_id' => $anggota?->id,
                'nama_pembeli' => $namaPembeli,
                'jenis_pembeli' => $jenisPembeli,
                'total_belanja' => $totalBelanja,
                'uang_diterima' => $metodePembayaran === 'tunai' ? $uangDiterima : 0,
                'kembalian' => $kembalian,
                'metode_pembayaran' => $metodePembayaran,
                'status' => $status,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Save details & decrement stock
            foreach ($itemsToSave as $entry) {
                $barang = $entry['barang'];
                $qty = $entry['qty'];
                $subtotal = $entry['subtotal'];

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $barang->id,
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $barang->nama_barang,
                    'harga_beli' => $barang->harga_beli,
                    'harga_satuan' => $barang->harga_jual,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                ]);

                $barang->decrement('stok', $qty);
            }

            // If Kasbon, update member kasbon
            if ($metodePembayaran === 'kasbon' && $anggota) {
                $anggota->increment('total_kasbon', $totalBelanja);
            }

            // Record into Keuangan (Cash inflow)
            if ($metodePembayaran === 'tunai') {
                Keuangan::create([
                    'kode_transaksi' => 'KAS-IN-'.Carbon::now()->format('Ymd').'-'.str_pad((string) $transaksi->id, 4, '0', STR_PAD_LEFT),
                    'jenis' => 'pemasukan',
                    'kategori' => 'Penjualan Kasir POS',
                    'nominal' => $totalBelanja,
                    'tanggal' => Carbon::today(),
                    'keterangan' => "Penjualan tunai nota {$nomorNota} ({$namaPembeli})",
                    'user_id' => Auth::id() ?: 1,
                    'transaksi_id' => $transaksi->id,
                ]);
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect_url' => route('transaksi.sukses', $transaksi->id),
                    'transaksi' => $transaksi,
                ]);
            }

            return redirect()->route('transaksi.sukses', $transaksi->id)
                ->with('success', "Transaksi {$nomorNota} berhasil diselesaikan!");
        });
    }
}
