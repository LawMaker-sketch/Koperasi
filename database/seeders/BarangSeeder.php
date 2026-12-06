<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriMap = Kategori::pluck('id', 'nama')->toArray();

        $items = [
            [
                'kode_barang' => 'BRG-0001',
                'barcode' => '89912340001',
                'nama_barang' => 'Buku Tulis Sinar Dunia 38 Lembar',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 3500,
                'harga_jual' => 4500,
                'stok' => 48,
                'stok_minimum' => 10,
                'satuan' => 'Buah',
                'keterangan' => 'Buku tulis garis isi 38 lembar merk Sinar Dunia.',
            ],
            [
                'kode_barang' => 'BRG-0002',
                'barcode' => '89912340002',
                'nama_barang' => 'Pensil 2B Faber-Castell',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 2000,
                'harga_jual' => 3000,
                'stok' => 4,
                'stok_minimum' => 10,
                'satuan' => 'Buah',
                'keterangan' => 'Pensil grafit standar ujian nasional Faber-Castell.',
            ],
            [
                'kode_barang' => 'BRG-0003',
                'barcode' => '89912340003',
                'nama_barang' => 'Penggaris Plastik 30 cm',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 1500,
                'harga_jual' => 2500,
                'stok' => 2,
                'stok_minimum' => 5,
                'satuan' => 'Buah',
                'keterangan' => 'Penggaris mika bening panjang 30cm presisi.',
            ],
            [
                'kode_barang' => 'BRG-0004',
                'barcode' => '89912340004',
                'nama_barang' => 'Dasi Pramuka SMA Putri',
                'kategori' => 'Seragam & Atribut',
                'harga_beli' => 10000,
                'harga_jual' => 15000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'Buah',
                'keterangan' => 'Dasi kacu pramuka bahan katun halus dengan ring.',
            ],
            [
                'kode_barang' => 'BRG-0005',
                'barcode' => '89912340005',
                'nama_barang' => 'Kaos Kaki Putih Logo Sekolah',
                'kategori' => 'Seragam & Atribut',
                'harga_beli' => 14000,
                'harga_jual' => 20000,
                'stok' => 3,
                'stok_minimum' => 5,
                'satuan' => 'Pasang',
                'keterangan' => 'Kaos kaki putih resmi bordir logo SMK Kosgoro.',
            ],
            [
                'kode_barang' => 'BRG-0006',
                'barcode' => '89912340006',
                'nama_barang' => 'Kertas HVS A4 Satu Rim (70 gsm)',
                'kategori' => 'Perlengkapan',
                'harga_beli' => 48000,
                'harga_jual' => 58000,
                'stok' => 14,
                'stok_minimum' => 5,
                'satuan' => 'Rim',
                'keterangan' => 'Kertas fotokopi & print putih cerah A4 70gsm isi 500 lembar.',
            ],
            [
                'kode_barang' => 'BRG-0007',
                'barcode' => '89912340007',
                'nama_barang' => 'Pulpen Gel Hitam 0.5 mm',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 2500,
                'harga_jual' => 3500,
                'stok' => 62,
                'stok_minimum' => 15,
                'satuan' => 'Buah',
                'keterangan' => 'Pulpen tinta gel hitam pekat anti macet 0.5mm.',
            ],
            [
                'kode_barang' => 'BRG-0008',
                'barcode' => '89912340008',
                'nama_barang' => 'Penghapus Pensil Joyko Hitam',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 600,
                'harga_jual' => 1000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'Buah',
                'keterangan' => 'Penghapus bebas debu lembut Joyko.',
            ],
            [
                'kode_barang' => 'BRG-0009',
                'barcode' => '89912340009',
                'nama_barang' => 'Spidol Whiteboard Snowman Hitam',
                'kategori' => 'Perlengkapan',
                'harga_beli' => 7500,
                'harga_jual' => 10000,
                'stok' => 20,
                'stok_minimum' => 5,
                'satuan' => 'Buah',
                'keterangan' => 'Spidol papan tulis mudah dihapus untuk guru dan kelas.',
            ],
            [
                'kode_barang' => 'BRG-0010',
                'barcode' => '89912340010',
                'nama_barang' => 'Sampul Buku Plastik Mika (Pak isi 10)',
                'kategori' => 'Alat Tulis',
                'harga_beli' => 4000,
                'harga_jual' => 6000,
                'stok' => 35,
                'stok_minimum' => 5,
                'satuan' => 'Pak',
                'keterangan' => 'Sampul mika bening tebal untuk buku tulis siswa.',
            ],
            [
                'kode_barang' => 'BRG-0011',
                'barcode' => '89912340011',
                'nama_barang' => 'Buku Modul Praktikum SMK Kosgoro',
                'kategori' => 'Buku Pelajaran',
                'harga_beli' => 25000,
                'harga_jual' => 35000,
                'stok' => 30,
                'stok_minimum' => 5,
                'satuan' => 'Buku',
                'keterangan' => 'Buku panduan praktikum kejuruan siswa SMK Kosgoro.',
            ],
            [
                'kode_barang' => 'BRG-0012',
                'barcode' => '89912340012',
                'nama_barang' => 'Air Mineral Botol 600 ml',
                'kategori' => 'Makanan/Minuman',
                'harga_beli' => 2500,
                'harga_jual' => 3500,
                'stok' => 24,
                'stok_minimum' => 10,
                'satuan' => 'Botol',
                'keterangan' => 'Air mineral higienis dingin koperasi.',
            ],
        ];

        foreach ($items as $item) {
            $kategoriId = $kategoriMap[$item['kategori']] ?? null;
            Barang::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                array_merge($item, ['kategori_id' => $kategoriId, 'is_active' => true])
            );
        }
    }
}
