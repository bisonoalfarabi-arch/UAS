<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price_per_day',
        'stock',
        'category_id',
        'image',
    ];

    // Relationship dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship dengan Rental
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    // Accessor untuk status stok
    public function getStockStatusAttribute()
    {
        if ($this->stock > 5) {
            return 'tersedia';
        } elseif ($this->stock > 0) {
            return 'terbatas';
        } else {
            return 'habis';
        }
    }

    // Accessor untuk warna status
    public function getStockStatusColorAttribute()
    {
        if ($this->stock > 5) {
            return 'success';
        } elseif ($this->stock > 0) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    // Scope untuk peralatan tersedia
    public function scopeAvailable($query)
    {
        return $query->where('stock', '>', 0);
    }

    // Scope untuk peralatan dengan stok terbatas
    public function scopeLowStock($query)
    {
        return $query->where('stock', '>', 0)->where('stock', '<=', 5);
    }

    // Format harga
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_day, 0, ',', '.');
    }
}