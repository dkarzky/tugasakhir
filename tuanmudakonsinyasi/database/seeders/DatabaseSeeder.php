<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Pemilik (web & mobile)
        User::create([
            'name' => 'Owner Toko',
            'email' => 'owner@tuanmuda.com',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
        ]);

        // Akun Kasir (web & mobile)
        User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@tuanmuda.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        // Akun Penitip (mobile)
        User::create([
            'name' => 'Penitip Satu',
            'email' => 'penitip1@tuanmuda.com',
            'password' => Hash::make('password123'),
            'role' => 'penitip',
        ]);

        User::create([
            'name' => 'Penitip Dua',
            'email' => 'penitip2@tuanmuda.com',
            'password' => Hash::make('password123'),
            'role' => 'penitip',
        ]);

        User::create([
            'name' => 'Penitip Tiga',
            'email' => 'penitip3@tuanmuda.com',
            'password' => Hash::make('password123'),
            'role' => 'penitip',
        ]);

        $this->command->info('========================================');
        $this->command->info('Akun berhasil dibuat!');
        $this->command->info('========================================');
        $this->command->info('PEMILIK : owner@tuanmuda.com / password123');
        $this->command->info('KASIR   : kasir@tuanmuda.com / password123');
        $this->command->info('PENITIP : penitip1@tuanmuda.com / password123');
        $this->command->info('PENITIP : penitip2@tuanmuda.com / password123');
        $this->command->info('PENITIP : penitip3@tuanmuda.com / password123');
        $this->command->info('========================================');
    }
}
