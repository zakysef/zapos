<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'address',
        'phone',
        'logo',
        'tax_rate',
        'receipt_footer',
        'receipt_note',
        'bank_name_1',
        'bank_account_1',
        'bank_holder_1',
        'bank_name_2',
        'bank_account_2',
        'bank_holder_2',
        'ewallet_name',
        'ewallet_number',
        'ewallet_holder',
        'qr_code_image'
    ];

    protected $casts = [
        'tax_rate' => 'decimal:2',
    ];

    // Get single setting instance
    public static function getSettings()
    {
        return self::first() ?? self::create([
            'store_name' => 'ZA-POS',
            'address' => 'Jakarta, Indonesia',
            'phone' => '+62 812-3456-7890',
            'tax_rate' => 10,
            'receipt_footer' => 'Terima kasih atas kunjungan Anda!',
        ]);
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : asset('images/ZA-POS.png');
    }

    public function getQrCodeUrlAttribute()
    {
        return $this->qr_code_image ? asset('storage/' . $this->qr_code_image) : null;
    }
}
