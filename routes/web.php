<?php

use Illuminate\Support\Facades\Route;

// --- CONTROLLERS ---
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\CatalogController;

// --- MODELS (Untuk Dashboard) ---
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductionBatch;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// -----------------------------------------------------------------------------
// 1. HALAMAN DEPAN (PUBLIC CATALOG)
// -----------------------------------------------------------------------------
// Halaman utama menampilkan Katalog Produk untuk Customer
Route::get('/', [CatalogController::class, 'index'])->name('home');


// -----------------------------------------------------------------------------
// 2. REDIRECTS
// -----------------------------------------------------------------------------
Route::redirect('/home', '/dashboard');


// -----------------------------------------------------------------------------
// 3. DASHBOARD (ADMIN ONLY) - Logic Statistik & Grafik
// -----------------------------------------------------------------------------
Route::get('/dashboard', function () {
    // A. Statistik Ringkas
    $totalMaterials = Material::count();
    $totalProducts  = Product::count();
    $totalProduksi  = ProductionBatch::where('status', '!=', 'done')->count();
    $lowStockMaterials = Material::where('stock', '<', 20)->get();

    // B. Grafik Produksi (Logic SQLite)
    $chartCategories = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $chartData = array_fill(0, 12, 0);

    // Ambil data per bulan tahun ini
    $produksiPerBulan = ProductionBatch::selectRaw("strftime('%m', created_at) as bulan, COUNT(*) as total")
        ->whereYear('created_at', date('Y'))
        ->groupBy('bulan')
        ->get();

    // Mapping data ke array chart
    foreach ($produksiPerBulan as $data) {
        $chartData[(int)$data->bulan - 1] = $data->total;
    }

    return view('dashboard', compact(
        'totalMaterials', 'totalProducts', 'totalProduksi',
        'lowStockMaterials', 'chartData', 'chartCategories'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');


// -----------------------------------------------------------------------------
// 4. FITUR UTAMA (BACK-OFFICE / DAPUR) - Wajib Login
// -----------------------------------------------------------------------------
Route::middleware('auth')->group(function () {

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Gudang Bahan Baku
    Route::resource('materials', MaterialController::class);

    // 2. Katalog Produk (Resep & Harga)
    Route::resource('products', ProductController::class);

    // RUTE BARU: Catat Penjualan Cepat (Kurangi Stok Ready) 💰
    Route::post('/products/{id}/sell', [ProductController::class, 'sell'])
        ->name('products.sell');

    // 3. Manajemen Produksi (Kanban Board)
    Route::resource('production', ProductionController::class);

    // Aksi Khusus Produksi (Update Status & Cetak PDF)
    Route::post('/production/{id}/update-status', [ProductionController::class, 'updateStatus'])
        ->name('production.update-status');

    Route::get('/production/{id}/print', [ProductionController::class, 'print'])
        ->name('production.print');
});

// require __DIR__.'/auth.php';
