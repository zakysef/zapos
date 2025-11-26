<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan', 'description' => 'Produk makanan dan snack'],
            ['name' => 'Minuman', 'description' => 'Minuman dingin dan panas'],
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik dan aksesoris'],
            ['name' => 'Pakaian', 'description' => 'Pakaian dan fashion'],
            ['name' => 'Kesehatan', 'description' => 'Produk kesehatan dan kecantikan'],
            ['name' => 'Rumah Tangga', 'description' => 'Perlengkapan rumah tangga'],
            ['name' => 'Alat Tulis', 'description' => 'Alat tulis dan perlengkapan kantor'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
