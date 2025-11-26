<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Setting::create([
            'store_name' => 'ZA-POS Store',
            'address' => 'Jakarta, Indonesia',
            'phone' => '+62 812-3456-7890',
            'tax_rate' => 10,
            'receipt_footer' => 'Terima kasih atas kunjungan Anda!',
            'receipt_note' => 'Barang yang sudah dibeli tidak dapat dikembalikan',
        ]);
    }
}
