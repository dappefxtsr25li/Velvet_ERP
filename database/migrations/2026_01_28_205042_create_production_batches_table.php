<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code')->unique(); // Kode Batch (ex: BATCH-001)
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Mau bikin produk apa?
            $table->integer('quantity_target'); // Mau bikin berapa pcs?

            // Status Produksi (Untuk kolom Kanban Board)
            // pending = Belum mulai
            // cutting = Potong Kain
            // sewing = Jahit
            // finishing = QC/Setrika
            // done = Selesai (Masuk Gudang)
            $table->string('status')->default('pending');

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable(); // Deadline
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_batches');
    }
};
