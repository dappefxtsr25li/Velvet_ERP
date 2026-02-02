<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Material;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk beserta resepnya.
     */
    public function index()
    {
        $products = Product::with('materials')->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Form tambah produk baru.
     */
    public function create()
    {
        $materials = Material::all();
        return view('products.create', compact('materials'));
    }

    /**
     * Simpan produk & resep ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'selling_price' => 'required|integer|min:0',
            'materials' => 'required|array|min:1',
            'materials.*.material_id' => 'required|exists:materials,id',
            'materials.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'selling_price' => $request->selling_price,
            'stock_ready' => 0,
        ]);

        foreach ($request->materials as $item) {
            $product->materials()->attach($item['material_id'], [
                'quantity_needed' => $item['quantity']
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dibuat!');
    }

    /**
     * Form edit produk.
     */
    public function edit($id)
    {
        $product = Product::with('materials')->findOrFail($id);
        $materials = Material::all();

        return view('products.edit', compact('product', 'materials'));
    }

    /**
     * Update produk & resep (Sync).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'selling_price' => 'required|integer|min:0',
            'materials' => 'required|array|min:1',
            'materials.*.material_id' => 'required|exists:materials,id',
            'materials.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $product = Product::findOrFail($id);

        // 1. Update Info Produk
        $product->update([
            'name' => $request->name,
            'selling_price' => $request->selling_price,
        ]);

        // 2. Update Resep (Sync otomatis hapus lama & simpan baru)
        $syncData = [];
        foreach ($request->materials as $item) {
            $syncData[$item['material_id']] = ['quantity_needed' => $item['quantity']];
        }

        $product->materials()->sync($syncData);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // Cascade delete akan menghapus relasi di pivot table

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * FITUR BARU: Catat Penjualan (Kurangi Stok Ready).
     * Digunakan setelah Admin menerima order via WhatsApp.
     */
    public function sell($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock_ready > 0) {
            $product->decrement('stock_ready', 1);
            return back()->with('success', 'Penjualan dicatat! Stok ' . $product->name . ' berkurang 1.');
        }

        return back()->with('error', 'Gagal! Stok barang ini sudah habis.');
    }
}
