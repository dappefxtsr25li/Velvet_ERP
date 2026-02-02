<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductMaterial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Akun Admin
        User::create([
            'name' => 'Owner Velvet',
            'email' => 'admin@velvet.com',
            'password' => bcrypt('password'), // passwordnya: password
        ]);

        // 2. Bikin Bahan Baku (Gudang)
        $kain = Material::create(['name' => 'Kain Cotton Combed 30s', 'unit' => 'Meter', 'stock' => 100, 'price_per_unit' => 35000]);
        $benang = Material::create(['name' => 'Benang Jahit Putih', 'unit' => 'Roll', 'stock' => 50, 'price_per_unit' => 15000]);
        $kancing = Material::create(['name' => 'Kancing Kemeja', 'unit' => 'Pcs', 'stock' => 500, 'price_per_unit' => 500]);

        // 3. Bikin Produk (Katalog)
        $kaos = Product::create(['name' => 'Kaos Polos Putih XL', 'selling_price' => 75000, 'stock_ready' => 0]);
        $kemeja = Product::create(['name' => 'Kemeja Kantor Slimfit', 'selling_price' => 150000, 'stock_ready' => 0]);

        // 4. Bikin Resep (Logika BOM)
        // Resep Kaos: Butuh 1.5 meter kain + 1 roll benang
        ProductMaterial::create(['product_id' => $kaos->id, 'material_id' => $kain->id, 'quantity_needed' => 1.5]);
        ProductMaterial::create(['product_id' => $kaos->id, 'material_id' => $benang->id, 'quantity_needed' => 1]);

        // Resep Kemeja: Butuh 2 meter kain + 5 kancing
        ProductMaterial::create(['product_id' => $kemeja->id, 'material_id' => $kain->id, 'quantity_needed' => 2.0]);
        ProductMaterial::create(['product_id' => $kemeja->id, 'material_id' => $kancing->id, 'quantity_needed' => 5]);
    }
}
