<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['kunci' => 'nama_koperasi', 'nilai' => 'Koperasi Sekolah Sejahtera', 'grup' => 'profil'],
            ['kunci' => 'nama_sekolah', 'nilai' => 'SMK Kosgoro', 'grup' => 'profil'],
            ['kunci' => 'kota', 'nilai' => 'Kota Bogor', 'grup' => 'profil'],
            ['kunci' => 'alamat', 'nilai' => 'Jl. Pajajaran No. 219, Baranangsiang, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16143', 'grup' => 'profil'],
            ['kunci' => 'telepon', 'nilai' => '(0251) 8312345', 'grup' => 'profil'],
            ['kunci' => 'bantuan_telepon', 'nilai' => 'Ext. 102 (Ruang Tata Usaha) / 0812-3456-7890', 'grup' => 'profil'],
            ['kunci' => 'footer_struk', 'nilai' => 'Terima kasih sudah berbelanja di Koperasi Sekolah SMK Kosgoro. Simpan nota ini sebagai bukti transaksi sah.', 'grup' => 'profil'],
            ['kunci' => 'wa_yayasan', 'nilai' => '081234567890', 'grup' => 'laporan'],
            ['kunci' => 'email_yayasan', 'nilai' => 'yayasan@smkkosgoro.sch.id', 'grup' => 'laporan'],
            ['kunci' => 'lapor_jam', 'nilai' => '15:00', 'grup' => 'laporan'],
            ['kunci' => 'mode_kontras_default', 'nilai' => 'normal', 'grup' => 'tampilan'],
        ];

        foreach ($settings as $s) {
            Pengaturan::updateOrCreate(
                ['kunci' => $s['kunci']],
                ['nilai' => $s['nilai'], 'grup' => $s['grup']]
            );
        }
    }
}
