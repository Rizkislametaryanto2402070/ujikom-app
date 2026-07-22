<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'name',       // nama pembeli
        'phone',      // nomor HP pembeli
        'total_item', // jumlah barang dipesan
        'total_price',
    ];

    // Relasi: satu pesanan menunjuk ke satu produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}