<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionBatch extends Model
{
    use HasFactory;

    // INI WAJIB ADA. Kalau kurang satu kata saja, data tidak akan tersimpan!
    protected $fillable = [
        'batch_code',
        'product_id',
        'quantity_target',
        'status',
        'start_date',
        'due_date'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
