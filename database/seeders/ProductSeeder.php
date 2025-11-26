<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Makanan (category_id: 1)
            ['category_id' => 1, 'name' => 'Indomie Goreng', 'barcode' => '8992388103026', 'price' => 3500, 'stock' => 100, 'min_stock' => 20],
            ['category_id' => 1, 'name' => 'Chitato Rasa Sapi Panggang', 'barcode' => '8991102100021', 'price' => 8500, 'stock' => 50, 'min_stock' => 10],
            ['category_id' => 1, 'name' => 'Oreo Original', 'barcode' => '8992760221011', 'price' => 9500, 'stock' => 40, 'min_stock' => 10],
            ['category_id' => 1, 'name' => 'Roti Tawar Sari Roti', 'barcode' => '8992753201015', 'price' => 12000, 'stock' => 30, 'min_stock' => 5],

            // Minuman (category_id: 2)
            ['category_id' => 2, 'name' => 'Aqua 600ml', 'barcode' => '8991234567890', 'price' => 3000, 'stock' => 150, 'min_stock' => 30],
            ['category_id' => 2, 'name' => 'Teh Botol Sosro', 'barcode' => '8991010111111', 'price' => 4500, 'stock' => 80, 'min_stock' => 20],
            ['category_id' => 2, 'name' => 'Coca Cola 330ml', 'barcode' => '8992761234560', 'price' => 6000, 'stock' => 60, 'min_stock' => 15],
            ['category_id' => 2, 'name' => 'Kopi Good Day Cappuccino', 'barcode' => '8992823123456', 'price' => 2500, 'stock' => 120, 'min_stock' => 25],

            // Elektronik (category_id: 3)
            ['category_id' => 3, 'name' => 'Kabel USB Type-C', 'barcode' => '8993456789012', 'price' => 25000, 'stock' => 25, 'min_stock' => 5],
            ['category_id' => 3, 'name' => 'Earphone Stereo', 'barcode' => '8994567890123', 'price' => 35000, 'stock' => 20, 'min_stock' => 5],
            ['category_id' => 3, 'name' => 'Powerbank 10000mAh', 'barcode' => '8995678901234', 'price' => 125000, 'stock' => 15, 'min_stock' => 3],

            // Pakaian (category_id: 4)
            ['category_id' => 4, 'name' => 'Kaos Polos Putih', 'barcode' => '8996789012345', 'price' => 45000, 'stock' => 30, 'min_stock' => 8],
            ['category_id' => 4, 'name' => 'Kaos Polos Hitam', 'barcode' => '8997890123456', 'price' => 45000, 'stock' => 30, 'min_stock' => 8],

            // Kesehatan (category_id: 5)
            ['category_id' => 5, 'name' => 'Masker Medis 3 Ply', 'barcode' => '8998901234567', 'price' => 15000, 'stock' => 100, 'min_stock' => 20],
            ['category_id' => 5, 'name' => 'Hand Sanitizer 100ml', 'barcode' => '8999012345678', 'price' => 12000, 'stock' => 50, 'min_stock' => 10],

            // Rumah Tangga (category_id: 6)
            ['category_id' => 6, 'name' => 'Sabun Cuci Piring 800ml', 'barcode' => '8990123456789', 'price' => 18000, 'stock' => 40, 'min_stock' => 10],
            ['category_id' => 6, 'name' => 'Tisu Paseo 250s', 'barcode' => '8991234560001', 'price' => 22000, 'stock' => 35, 'min_stock' => 8],

            // Alat Tulis (category_id: 7)
            ['category_id' => 7, 'name' => 'Pulpen Standard AE7', 'barcode' => '8992345670002', 'price' => 3000, 'stock' => 100, 'min_stock' => 20],
            ['category_id' => 7, 'name' => 'Buku Tulis 38 Lembar', 'barcode' => '8993456780003', 'price' => 5000, 'stock' => 80, 'min_stock' => 15],
            ['category_id' => 7, 'name' => 'Pensil 2B', 'barcode' => '8994567890004', 'price' => 2500, 'stock' => 150, 'min_stock' => 30],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
