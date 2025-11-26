<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promotion;
use Carbon\Carbon;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promotions = [
            [
                'name' => 'Diskon 10% Semua Produk',
                'description' => 'Dapatkan diskon 10% untuk semua pembelian',
                'type' => 'percent_discount',
                'discount_value' => 10,
                'min_purchase_amount' => null,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(30),
                'is_active' => true,
                'priority' => 5,
                'stackable' => false,
            ],
            [
                'name' => 'Diskon Rp 50.000 untuk Belanja Min Rp 500.000',
                'description' => 'Minimal belanja Rp 500.000 dapat potongan Rp 50.000',
                'type' => 'min_purchase',
                'discount_value' => 50000,
                'min_purchase_amount' => 500000,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(30),
                'is_active' => true,
                'priority' => 10,
                'stackable' => false,
            ],
            [
                'name' => 'Beli 2 Gratis 1',
                'description' => 'Beli 2 produk gratis 1 produk (untuk produk tertentu)',
                'type' => 'buy_x_get_y',
                'buy_quantity' => 2,
                'get_quantity' => 1,
                'applicable_product_id' => null, // Apply to all products
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(7),
                'is_active' => false, // Nonaktif dulu, bisa diaktifkan manual
                'priority' => 15,
                'stackable' => false,
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::create($promo);
        }
    }
}
