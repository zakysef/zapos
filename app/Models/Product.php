<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'barcode',
        'price',
        'discount_type',
        'discount_value',
        'stock',
        'image',
        'min_stock',
        'description'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'stock' => 'integer',
        'min_stock' => 'integer',
    ];

    // Append accessors to JSON
    protected $appends = [
        'image_url',
        'is_low_stock',
        'has_discount',
        'discounted_price',
        'discount_amount',
        'discount_label'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/no-image.png');
        }

        // Check if image is a URL
        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        // Otherwise it's a local storage path
        return asset('storage/' . $this->image);
    }

    public function getIsLowStockAttribute()
    {
        return $this->stock <= $this->min_stock;
    }

    public function getHasDiscountAttribute()
    {
        return $this->discount_type !== 'none' && $this->discount_value > 0;
    }

    public function getDiscountedPriceAttribute()
    {
        if (!$this->has_discount) {
            return $this->price;
        }

        if ($this->discount_type === 'percent') {
            return $this->price * (1 - ($this->discount_value / 100));
        } elseif ($this->discount_type === 'fixed') {
            return max(0, $this->price - $this->discount_value);
        }

        return $this->price;
    }

    public function getDiscountAmountAttribute()
    {
        return $this->price - $this->discounted_price;
    }

    public function getDiscountLabelAttribute()
    {
        if (!$this->has_discount) {
            return null;
        }

        if ($this->discount_type === 'percent') {
            return '-' . number_format($this->discount_value, 0) . '%';
        } elseif ($this->discount_type === 'fixed') {
            return '-Rp' . number_format($this->discount_value, 0, ',', '.');
        }

        return null;
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeWithDiscount($query)
    {
        return $query->where('discount_type', '!=', 'none')
            ->where('discount_value', '>', 0);
    }
}
