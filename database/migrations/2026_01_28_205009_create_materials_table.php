<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Bahan (Kain, Kancing)
            $table->string('unit'); // Satuan (Meter, Pcs, Roll)
            $table->integer('stock')->default(0); // Stok Gudang
            $table->integer('price_per_unit'); // Harga beli per satuan (untuk hitung modal)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
