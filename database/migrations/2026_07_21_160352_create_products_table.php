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
            $table->foreignId('category_id')->constrained();
            // foreignId + constrained() -> otomatis membuat relasi ke tabel categories.id
            // Artinya: setiap produk WAJIB terhubung ke satu kategori yang benar-benar ada
            $table->string('product_name'); // Nama produk
            $table->integer('price'); // Harga dalam rupiah (bilangan bulat, tanpa desimal)
            $table->integer('stock'); // Sisa stok barang
            $table->text('product_image'); // Menyimpan PATH/lokasi file gambar, bukan gambarnya sendiri
            $table->text('product_description'); // Deskripsi produk, teks panjang
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};