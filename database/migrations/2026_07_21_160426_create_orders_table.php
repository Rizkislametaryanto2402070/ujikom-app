<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            // Setiap pesanan menunjuk ke satu produk yang dipesan
            $table->string('name'); // Nama pembeli (diisi manual di form, TANPA perlu login)
            $table->string('phone'); // Nomor HP pembeli -- WAJIB sesuai soal FR.IA.02
            $table->integer('total_item'); // Jumlah barang yang dipesan
            $table->integer('total_price'); // Total harga = harga produk x jumlah
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};