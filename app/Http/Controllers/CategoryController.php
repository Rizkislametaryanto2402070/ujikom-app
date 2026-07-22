<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan semua data kategori ke halaman index
    public function index()
    {
        $categories = Category::all(); // Ambil semua baris dari tabel categories
        return view('pages.category.index', compact('categories'));
        // compact('categories') -> mengirim variabel $categories ke file Blade
    }

    // Menyimpan kategori baru dari form
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            // required -> wajib diisi, string -> harus teks, max:255 -> maksimal 255 karakter
        ]);

        Category::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menghapus kategori berdasarkan id
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        // findOrFail -> cari data, kalau tidak ketemu otomatis munculkan halaman 404
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}