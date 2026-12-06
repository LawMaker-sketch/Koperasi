<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedKategori = $request->query('kategori');

        $query = Barang::query()->where('is_active', true);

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

        $barangs = $query->orderBy('kode_barang', 'asc')->paginate(10)->withQueryString();

        // Bento Summary Stats
        $totalJenisBarang = Barang::where('is_active', true)->count();
        $totalStokMenipis = Barang::where('is_active', true)->whereRaw('stok <= stok_minimum')->count();
        $totalNilaiStok = Barang::where('is_active', true)->selectRaw('SUM(stok * harga_beli) as total')->value('total') ?? 0;

        // Categories list with counts
        $categories = Kategori::all();
        $kategoriCounts = [
            'Semua' => $totalJenisBarang,
        ];
        foreach ($categories as $cat) {
            $kategoriCounts[$cat->nama] = Barang::where('is_active', true)->where('kategori', $cat->nama)->count();
        }

        // Generate next automatic code (e.g. BRG-0013)
        $latestBarang = Barang::orderBy('id', 'desc')->first();
        $nextNumber = $latestBarang ? ($latestBarang->id + 1) : 1;
        $nextKodeBarang = 'BRG-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        return view('barang.index', compact(
            'barangs',
            'categories',
            'kategoriCounts',
            'totalJenisBarang',
            'totalStokMenipis',
            'totalNilaiStok',
            'nextKodeBarang',
            'selectedKategori',
            'search'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'gambar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif,jfif,avif', 'max:10240'],
        ]);

        // Auto-generate code if not supplied
        $latestBarang = Barang::orderBy('id', 'desc')->first();
        $nextNumber = $latestBarang ? ($latestBarang->id + 1) : 1;
        $kodeBarang = 'BRG-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        // Ensure category exists
        $kategori = Kategori::firstOrCreate(
            ['nama' => $validated['kategori']],
            ['slug' => Str::slug($validated['kategori'])]
        );

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('barangs', 'public');
        }

        Barang::create([
            'kode_barang' => $kodeBarang,
            'barcode' => $request->input('barcode') ?: null,
            'nama_barang' => $validated['nama_barang'],
            'kategori_id' => $kategori->id,
            'kategori' => $validated['kategori'],
            'harga_beli' => (int) $validated['harga_beli'],
            'harga_jual' => (int) $validated['harga_jual'],
            'stok' => (int) $validated['stok'],
            'stok_minimum' => (int) ($validated['stok_minimum'] ?? 5),
            'satuan' => $validated['satuan'] ?: 'Buah',
            'gambar' => $gambarPath,
            'keterangan' => $validated['keterangan'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('barang.index')
            ->with('success', "Barang {$kodeBarang} - {$validated['nama_barang']} berhasil ditambahkan ke inventaris!");
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'gambar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif,jfif,avif', 'max:10240'],
        ]);

        $kategori = Kategori::firstOrCreate(
            ['nama' => $validated['kategori']],
            ['slug' => Str::slug($validated['kategori'])]
        );

        $updateData = [
            'nama_barang' => $validated['nama_barang'],
            'kategori_id' => $kategori->id,
            'kategori' => $validated['kategori'],
            'harga_beli' => (int) $validated['harga_beli'],
            'harga_jual' => (int) $validated['harga_jual'],
            'stok' => (int) $validated['stok'],
            'stok_minimum' => (int) ($validated['stok_minimum'] ?? 5),
            'satuan' => $validated['satuan'] ?: 'Buah',
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $updateData['gambar'] = $request->file('gambar')->store('barangs', 'public');
        }

        $barang->update($updateData);

        return redirect()->route('barang.index')
            ->with('success', "Data barang {$barang->kode_barang} berhasil diperbarui!");
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $nama = $barang->nama_barang;
        $kode = $barang->kode_barang;

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('info', "Barang {$kode} - {$nama} telah dihapus dari inventaris.");
    }

    public function uploadFoto(Request $request, Barang $barang): RedirectResponse
    {
        $request->validate([
            'gambar' => ['required', 'file', 'mimes:jpeg,png,jpg,webp,svg,gif,jfif,avif', 'max:10240'],
        ]);

        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $path = $request->file('gambar')->store('barangs', 'public');
        $barang->update(['gambar' => $path]);

        return back()->with('success', "Foto untuk barang {$barang->nama_barang} berhasil diperbarui!");
    }
}
