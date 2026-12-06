<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama' => 'Alat Tulis', 'keterangan' => 'Buku, pulpen, pensil, penggaris, dan alat tulis lainnya.'],
            ['nama' => 'Seragam & Atribut', 'keterangan' => 'Dasi, kaos kaki, sabuk, topi, dan seragam sekolah.'],
            ['nama' => 'Buku Pelajaran', 'keterangan' => 'Buku paket, modul praktikum, dan LKS.'],
            ['nama' => 'Perlengkapan', 'keterangan' => 'Kertas HVS, map folio, spidol whiteboard, dan perlengkapan kelas.'],
            ['nama' => 'Makanan/Minuman', 'keterangan' => 'Makanan ringan dan minuman sehat koperasi.'],
        ];

        foreach ($categories as $cat) {
            Kategori::updateOrCreate(
                ['slug' => Str::slug($cat['nama'])],
                ['nama' => $cat['nama'], 'keterangan' => $cat['keterangan']]
            );
        }
    }
}
