<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Pastikan ini ada jika menggunakan DB Facade
// atau jika menggunakan Model, pastikan di-import di sini (misal: use App\Models\Menu;)

class SushiMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'nama_menu' => 'Sushi Roll Special',
                'kategori' => 'Premium Sushi Roll',
                'deskripsi' => 'Paket hemat sushi roll dengan berbagai isian kani, mentai, dan kombinasi rasa khas Jepang.',
                'harga' => 20000,
                'gambar_url' => 'images/sushi_roll.jpg',
                'is_rekomendasi' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Tuna Nigiri Roll',
                'kategori' => 'Nigiri',
                'deskripsi' => 'Potongan daging tuna segar pilihan di atas nasi sushi cuka yang pulen nan nikmat.',
                'harga' => 19000,
                'gambar_url' => 'images/tuna_nigiri_roll.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Chicken Katsu Curry',
                'kategori' => 'Donburi',
                'deskripsi' => 'Nasi hangat dengan topping Chicken Katsu renyah berpadu kuah kari kental khas Jepang.',
                'harga' => 25000,
                'gambar_url' => 'images/chicken_katsu.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Dynamite Roll',
                'kategori' => 'Premium Sushi Roll',
                'deskripsi' => 'Sushi roll dengan sensasi rasa sedikit pedas dan gurih yang meledak di mulut.',
                'harga' => 22000,
                'gambar_url' => 'images/dynamite_roll.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Es Krim Matcha',
                'kategori' => 'Dessert',
                'deskripsi' => 'Bikin hari makin manis dengan es krim rasa teh hijau Jepang yang pekat dan segar.',
                'harga' => 12000,
                'gambar_url' => 'images/eskrim_matcha.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Gunkan Sushi',
                'kategori' => 'Nigiri',
                'deskripsi' => 'Sushi gunkan klasik dibalut nori renyah dengan berbagai pilihan topping lezat.',
                'harga' => 15000,
                'gambar_url' => 'images/gunkan.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Salmon Sashimi',
                'kategori' => 'Sashimi',
                'deskripsi' => 'irisan daging salmon mentah segar yang disajikan di atas serutan lobak putih tanpa nasi sama sekali.',
                'harga' => 19000,
                'gambar_url' => 'images/salmon.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Spicy Chicken Ramen',
                'kategori' => 'Ramen',
                'deskripsi' => 'Mie ramen dengan kuah kaldu ayam pedas yang kaya rempah dan menggugah selera.',
                'harga' => 28000,
                'gambar_url' => 'images/spicy_chicken_ramen.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Sushi Burger Roll',
                'kategori' => 'Premium Sushi Roll',
                'deskripsi' => 'Perpaduan unik gaya burger modern dengan bahan-bahan sushi autentik.',
                'harga' => 26000,
                'gambar_url' => 'images/sushi_burger_roll.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Tamago Sushi',
                'kategori' => 'Nigiri',
                'deskripsi' => 'Sushi dengan topping telur dadar manis khas Jepang yang lembut di lidah.',
                'harga' => 10000,
                'gambar_url' => 'images/tamago.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_menu' => 'Truffle Beef Roll',
                'kategori' => 'Premium Sushi Roll',
                'deskripsi' => 'Sushi roll mewah dengan isian daging sapi premium dan aroma minyak truffle yang khas.',
                'harga' => 32000,
                'gambar_url' => 'images/truffle_beef_roll.jpg',
                'is_rekomendasi' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];


        // Jalankan Query Insert ke tabel sushi_menus
        DB::table('sushi_menus')->insert($menus);
    }
}

