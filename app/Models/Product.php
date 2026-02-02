<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'selling_price', 'stock_ready'];

    // Relasi: Ambil semua bahan baku untuk produk ini
    // Kita pakai 'withPivot' supaya kolom 'quantity_needed' juga ikut terambil
    public function materials()
    {
        return $this->belongsToMany(Material::class, 'product_materials')
                    ->withPivot('quantity_needed')
                    ->withTimestamps();
    }

    // Relasi ke Batch Produksi
    public function productionBatches()
    {
        return $this->hasMany(ProductionBatch::class);
    }
}
