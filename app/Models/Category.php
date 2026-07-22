<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    // $fillable -> daftar kolom yang BOLEH diisi lewat Category::create([...])
    // Ini pengaman supaya orang tidak bisa menyuntik kolom lain secara sembarangan (mass assignment protection)
    protected $fillable = [
        'category_name'
    ];

    // Relasi: satu kategori PUNYA BANYAK produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}