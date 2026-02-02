<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Menampilkan daftar semua bahan baku (Gudang).
     */
    public function index()
    {
        // Ambil semua data bahan, urutkan dari yang terbaru
        $materials = Material::latest()->get();
        return view('materials.index', compact('materials'));
    }

    /**
     * Menampilkan formulir untuk menambah bahan baru.
     */
    public function create()
    {
        return view('materials.create');
    }

    /**
     * Menyimpan data bahan baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Mencegah data kosong/salah)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'price_per_unit' => 'required|integer|min:0',
        ]);

        // 2. Simpan ke Database
        Material::create($validated);

        // 3. Kembali ke halaman index dengan pesan sukses
        return redirect()->route('materials.index')->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir edit untuk bahan tertentu.
     * (BARU DITAMBAHKAN)
     */
    public function edit($id)
    {
        // Cari bahan berdasarkan ID, kalau tidak ketemu tampilkan 404
        $material = Material::findOrFail($id);
        return view('materials.edit', compact('material'));
    }

    /**
     * Memperbarui data bahan di database.
     * (BARU DITAMBAHKAN)
     */
    public function update(Request $request, $id)
    {
        // Validasi input edit (sama dengan validasi store)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'price_per_unit' => 'required|integer|min:0',
        ]);

        // Cari data dan update
        $material = Material::findOrFail($id);
        $material->update($validated);

        return redirect()->route('materials.index')->with('success', 'Data bahan berhasil diperbarui!');
    }

    /**
     * Menghapus data bahan dari database.
     * (BARU DITAMBAHKAN)
     */
    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Bahan baku berhasil dihapus!');
    }
}
