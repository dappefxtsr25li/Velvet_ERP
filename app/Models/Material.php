<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'unit', 'stock', 'price_per_unit'];

    // Relasi: Satu bahan bisa dipakai di banyak resep produk
    public function productMaterials()
    {
        return $this->hasMany(ProductMaterial::class);
    }
}
