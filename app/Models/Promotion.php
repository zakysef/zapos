<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'rules',
        'discount_value',
        'min_purchase_amount',
        'buy_quantity',
        'get_quantity',
        'applicable_product_id',
        'start_date',
        'end_date',
        'is_active',
        'priority',
        'stackable'
    ];

    protected $casts = [
        'rules' => 'array',
        'discount_value' => 'decimal:2',
        'min_purchase_amount' => 'decimal:2',
        'buy_quantity' => 'integer',
        'get_quantity' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'priority' => 'integer',
        'stackable' => 'boolean',
    ];

    // Relationships
    public function applicableProduct()
    {
        return $this->belongsTo(Product::class, 'applicable_product_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });
    }

    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'desc');
    }

    public function scopeStackable($query)
    {
        return $query->where('stackable', true);
    }

    // Accessors
    public function getIsValidAttribute()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->start_date && Carbon::parse($this->start_date)->isFuture()) {
            return false;
        }

        if ($this->end_date && Carbon::parse($this->end_date)->isPast()) {
            return false;
        }

        return true;
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'percent_discount' => 'Diskon Persen',
            'fixed_discount' => 'Diskon Nominal',
            'buy_x_get_y' => 'Beli X Gratis Y',
            'min_purchase' => 'Minimal Belanja'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return 'Nonaktif';
        }

        if ($this->start_date && Carbon::parse($this->start_date)->isFuture()) {
            return 'Belum Dimulai';
        }

        if ($this->end_date && Carbon::parse($this->end_date)->isPast()) {
            return 'Berakhir';
        }

        return 'Aktif';
    }
}
