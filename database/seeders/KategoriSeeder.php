<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Kopi Panas',
                'deskripsi' => 'Minuman kopi panas pilihan',
                'menus' => [
                    ['nama' => 'Espresso', 'harga' => 18000, 'deskripsi' => 'Shot espresso murni'],
                    ['nama' => 'Americano', 'harga' => 20000, 'deskripsi' => 'Espresso dengan air panas'],
                    ['nama' => 'Cappuccino', 'harga' => 25000, 'deskripsi' => 'Espresso dengan susu foam'],
                    ['nama' => 'Latte', 'harga' => 27000, 'deskripsi' => 'Espresso dengan susu steamed'],
                ],
            ],
            [
                'nama' => 'Kopi Dingin',
                'deskripsi' => 'Minuman kopi dingin segar',
                'menus' => [
                    ['nama' => 'Iced Americano', 'harga' => 22000, 'deskripsi' => 'Americano dingin dengan es'],
                    ['nama' => 'Iced Latte', 'harga' => 28000, 'deskripsi' => 'Latte dingin dengan es'],
                    ['nama' => 'Cold Brew', 'harga' => 30000, 'deskripsi' => 'Kopi seduh dingin 12 jam'],
                ],
            ],
            [
                'nama' => 'Non Kopi',
                'deskripsi' => 'Minuman tanpa kopi',
                'menus' => [
                    ['nama' => 'Matcha Latte', 'harga' => 28000, 'deskripsi' => 'Matcha Jepang dengan susu'],
                    ['nama' => 'Chocolate', 'harga' => 25000, 'deskripsi' => 'Coklat susu hangat'],
                    ['nama' => 'Teh Tarik', 'harga' => 18000, 'deskripsi' => 'Teh susu khas Malaysia'],
                ],
            ],
            [
                'nama' => 'Makanan',
                'deskripsi' => 'Cemilan dan makanan ringan',
                'menus' => [
                    ['nama' => 'Croissant', 'harga' => 22000, 'deskripsi' => 'Croissant butter panggang'],
                    ['nama' => 'Roti Bakar', 'harga' => 18000, 'deskripsi' => 'Roti bakar dengan selai'],
                    ['nama' => 'Kentang Goreng', 'harga' => 20000, 'deskripsi' => 'Kentang goreng crispy'],
                ],
            ],
        ];

        foreach ($kategoris as $k) {
            $kategori = Kategori::create([
                'nama'      => $k['nama'],
                'slug'      => Str::slug($k['nama']),
                'deskripsi' => $k['deskripsi'],
            ]);

            foreach ($k['menus'] as $m) {
                Menu::create([
                    'kategori_id' => $kategori->id,
                    'nama'        => $m['nama'],
                    'slug'        => Str::slug($m['nama']),
                    'harga'       => $m['harga'],
                    'deskripsi'   => $m['deskripsi'],
                    'tersedia'    => true,
                ]);
            }
        }
    }
}