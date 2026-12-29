<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Bengkel
        User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@bengkel.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun User / Pelanggan Contoh
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'user@bengkel.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 3. Data Awal Layanan Cat Mobil
        Layanan::insert([
            [
                'nama' => 'Cat per panel',
                'harga' => 500000,
                'lama_hari' => 2,
                'deskripsi' => 'Pengecatan ulang per bagian panel bodi (pintu, bumper, kap mesin, atau fender).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Cat full body',
                'harga' => 5000000,
                'lama_hari' => 7,
                'deskripsi' => 'Pengecatan menyeluruh seluruh bodi eksterior mobil termasuk clear coat.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Poles dan coating',
                'harga' => 800000,
                'lama_hari' => 1,
                'deskripsi' => 'Detailing poles bodi untuk menghilangkan baret halus dan lapisan pelindung kilap.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
