<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 Akun Admin UMKM
        User::factory()->create([
            'name' => 'Admin Ayam Geprek',
            'email' => 'admin@geprek.com',
            'password' => Hash::make('password123'), // Password untuk login
        ]);

        // Memanggil Seeder Menu yang baru saja kita buat
        $this->call([
            MenuSeeder::class,
        ]);
    }
}