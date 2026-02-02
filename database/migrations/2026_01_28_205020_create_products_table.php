<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Barang Jadi (Kaos Polos, Jaket)
            $table->integer('selling_price'); // Harga Jual ke Customer
            $table->integer('stock_ready')->default(0); // Stok Siap Jual (bertambah kalau produksi selesai)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
