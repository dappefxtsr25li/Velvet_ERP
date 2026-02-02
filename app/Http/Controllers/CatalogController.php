<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        // Hanya ambil produk yang stok jadinya ada (lebih dari 0)
        $products = Product::where('stock_ready', '>', 0)
                    ->latest()
                    ->get();

        return view('catalog', compact('products'));
    }
}
