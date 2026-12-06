<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'nomor_anggota' => 'ANG-001',
                'nama' => 'Ahmad Fauzi',
                'jenis' => 'siswa',
                'nomor_induk' => '20261001',
                'kelas_jurusan' => 'Kelas X-A',
                'no_hp' => '081234567001',
                'saldo_simpanan' => 50000,
                'total_kasbon' => 0,
            ],
            [
                'nomor_anggota' => 'ANG-002',
                'nama' => 'Budi Santoso',
                'jenis' => 'siswa',
                'nomor_induk' => '20241042',
                'kelas_jurusan' => 'Kelas XII-IPA',
                'no_hp' => '081234567002',
                'saldo_simpanan' => 75000,
                'total_kasbon' => 0,
            ],
            [
                'nomor_anggota' => 'ANG-003',
                'nama' => 'Citra Lestari',
                'jenis' => 'siswa',
                'nomor_induk' => '20251015',
                'kelas_jurusan' => 'Kelas VIII-C',
                'no_hp' => '081234567003',
                'saldo_simpanan' => 20000,
                'total_kasbon' => 0,
            ],
            [
                'nomor_anggota' => 'ANG-004',
                'nama' => 'Pak Hendra (Guru Matematika)',
                'jenis' => 'guru',
                'nomor_induk' => '198005122005011003',
                'kelas_jurusan' => 'Guru Matematika',
                'no_hp' => '081234567004',
                'saldo_simpanan' => 250000,
                'total_kasbon' => 0,
            ],
            [
                'nomor_anggota' => 'ANG-005',
                'nama' => 'Pak Joko (Petugas Lab IPA)',
                'jenis' => 'staf',
                'nomor_induk' => '198503142010011002',
                'kelas_jurusan' => 'Laboratorium IPA',
                'no_hp' => '081234567005',
                'saldo_simpanan' => 150000,
                'total_kasbon' => 0,
            ],
        ];

        foreach ($members as $member) {
            Anggota::updateOrCreate(
                ['nomor_anggota' => $member['nomor_anggota']],
                $member
            );
        }
    }
}
