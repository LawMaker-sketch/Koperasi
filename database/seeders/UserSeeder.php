<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Admin / Pembina Koperasi: Ibu Hj. Suryani
        User::updateOrCreate(
            ['username' => 'guru.koperasi'],
            [
                'name' => 'Ibu Hj. Suryani, M.Pd.',
                'email' => 'suryani@koperasi.sch.id',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'phone' => '081234567802',
                'is_active' => true,
            ]
        );

        // 2. Petugas Kasir Operasional: Bapak Holidin (kasir)
        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'name' => 'Bapak Holidin',
                'email' => 'kasir@koperasi.sch.id',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567801',
                'is_active' => true,
            ]
        );

        // Alias akun kasir dengan username 'admin' agar login kasir via admin juga lancar
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Bapak Holidin',
                'email' => 'holidin@koperasi.sch.id',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567801',
                'is_active' => true,
            ]
        );
    }
}
