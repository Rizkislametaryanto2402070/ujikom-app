<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Primary key otomatis, auto increment
            $table->string('category_name'); // Nama kategori, contoh: "Elektronik"
            $table->timestamps(); // Otomatis membuat kolom created_at & updated_at
            $table->softDeletes(); // Kolom deleted_at -> hapus "halus", data tidak benar-benar hilang
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};