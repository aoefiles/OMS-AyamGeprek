<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Data Kategori
        $katAyam = Category::create(['name' => 'Menu Ayam', 'is_active' => true]);
        $katMinum = Category::create(['name' => 'Minuman', 'is_active' => true]);
        $katCemilan = Category::create(['name' => 'Cemilan', 'is_active' => false]);
        $katPromo = Category::create(['name' => 'Paket Promo', 'is_active' => false]);

        // 2. Membuat Data Menu (Main Dish)
        Menu::create([
            'category_id' => $katAyam->id,
            'name' => 'Geprek Sambal Matah',
            'price' => 13000,
            'price_without_rice' => 10000, // Harga khusus tanpa nasi
            'available_parts' => json_encode(['Dada', 'Paha atas', 'Paha bawah', 'Sayap']), // Data JSON bagian ayam
            'image_url' => 'matah.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $katAyam->id,
            'name' => 'Geprek Sambal Bawang',
            'price' => 13000,
            'price_without_rice' => 10000,
            'available_parts' => json_encode(['Dada', 'Paha atas', 'Paha bawah', 'Sayap']),
            'image_url' => 'bawang.jpg',
            'is_available' => true,
        ]);

        // 3. Membuat Data Menu Biasa (Minuman)
        Menu::create([
            'category_id' => $katMinum->id,
            'name' => 'Es Teh',
            'price' => 4000,
            'price_without_rice' => null, // Dikosongkan karena bukan main dish
            'available_parts' => null, // Dikosongkan
            'image_url' => 'esteh.jpg',
            'is_available' => true,
        ]);
    }
}