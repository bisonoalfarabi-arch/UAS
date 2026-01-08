<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
    ];

    // Relationship dengan Equipment
    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }

    // Scope untuk kategori dengan peralatan
    public function scopeWithEquipment($query)
    {
        return $query->whereHas('equipment', function($q) {
            $q->where('stock', '>', 0);
        });
    }

    // Accessor untuk jumlah peralatan
    public function getEquipmentCountAttribute()
    {
        return $this->equipment()->count();
    }

    // Accessor untuk jumlah peralatan tersedia
    public function getAvailableEquipmentCountAttribute()
    {
        return $this->equipment()->where('stock', '>', 0)->count();
    }
}