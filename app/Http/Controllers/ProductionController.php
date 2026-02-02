<?php

namespace App\Http\Controllers;

use App\Models\ProductionBatch;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductionController extends Controller
{
    public function index()
    {
        $pending = ProductionBatch::with('product')
            ->where('status', 'pending')
            ->latest()
            ->get();

        // Mengurutkan proses secara logika: Cutting -> Sewing -> Finishing
        $process = ProductionBatch::with('product')
            ->whereIn('status', ['cutting', 'sewing', 'finishing'])
            ->get()
            ->sortBy(fn($batch) => match ($batch->status) {
                'cutting' => 1,
                'sewing' => 2,
                'finishing' => 3,
                default => 4,
            });

        // Pagination diset ke 5 agar rapi
        $done = ProductionBatch::with('product')
            ->where('status', 'done')
            ->latest()
            ->paginate(5);

        $products = Product::all();

        return view('production.index', compact('pending', 'process', 'done', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_target' => 'required|integer|min:1',
            'due_date' => 'required|date',
        ]);

        try {
            // Gunakan Transaction untuk menjamin konsistensi data stok
            DB::transaction(function () use ($validated) {
                $product = Product::with('materials')->findOrFail($validated['product_id']);
                $qtyTarget = $validated['quantity_target'];

                // 1. Cek & Potong Stok Bahan Baku di Awal
                foreach ($product->materials as $material) {
                    $totalNeeded = $material->pivot->quantity_needed * $qtyTarget;

                    if ($material->stock < $totalNeeded) {
                        throw new \Exception("Stok {$material->name} tidak cukup. Butuh: {$totalNeeded} {$material->unit}, Tersedia: {$material->stock}");
                    }

                    $material->decrement('stock', $totalNeeded);
                }

                // 2. Buat Kartu Produksi
                ProductionBatch::create([
                    'batch_code' => 'BATCH-' . now()->format('ymd') . '-' . rand(100, 999),
                    'product_id' => $validated['product_id'],
                    'quantity_target' => $qtyTarget,
                    'status' => 'pending',
                    'due_date' => $validated['due_date'],
                ]);
            });

            return back()->with('success', 'Produksi dimulai! Stok bahan baku berhasil dikurangi.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,cutting,sewing,finishing,done',
        ]);

        $batch = ProductionBatch::findOrFail($id);
        $oldStatus = $batch->status;
        $newStatus = $validated['status'];

        // Jika status tidak berubah, kembalikan respon sukses tanpa update database
        if ($oldStatus === $newStatus) {
            return $request->wantsJson()
                ? response()->json(['message' => 'No changes'])
                : back();
        }

        try {
            DB::transaction(function () use ($batch, $oldStatus, $newStatus) {

                // Logic: Barang Selesai -> Tambah Stok Ready
                if ($newStatus === 'done' && $oldStatus !== 'done') {
                    $batch->product->increment('stock_ready', $batch->quantity_target);
                }

                // Logic: Batal Selesai (Revert) -> Kurangi Stok Ready
                if ($oldStatus === 'done' && $newStatus !== 'done') {
                    $batch->product->decrement('stock_ready', $batch->quantity_target);
                }

                $batch->update(['status' => $newStatus]);
            });

            // Respon JSON untuk Drag & Drop
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status berhasil diperbarui',
                    'new_status' => $newStatus
                ]);
            }

            return back()->with('success', 'Status produksi diperbarui!');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Gagal update database'], 500);
            }
            return back()->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    public function print($id)
    {
        $batch = ProductionBatch::with(['product.materials'])->findOrFail($id);

        $pdf = Pdf::loadView('production.pdf', compact('batch'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('SPK-' . $batch->batch_code . '.pdf');
    }
}
