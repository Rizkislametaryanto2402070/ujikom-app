<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan semua produk beserta nama kategorinya
    public function index()
    {
        // with('category') -> eager loading, supaya di view bisa panggil $product->category->category_name
        // TANPA ini, akan muncul error "Attempt to read property on null" kalau kategori tidak dimuat
        $products = Product::with('category')->get();
        $categories = Category::all(); // untuk dropdown pilihan kategori di form tambah/edit
        return view('pages.product.index', compact('products', 'categories'));
    }

    // Menyimpan produk baru, termasuk upload gambar
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'product_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            // image -> file harus berupa gambar, mimes -> hanya format ini yang diterima
            // max:2048 -> maksimal 2048 KB (2MB), supaya server tidak kepenuhan file besar
            'product_description' => 'required',
        ]);

        // Ambil file yang diunggah dari form
        $image = $request->file('product_image');
        // Simpan file ke folder storage/app/public/products, lalu simpan PATH-nya ke variabel
        $imagePath = $image->store('products', 'public');

        Product::create([
            'category_id' => $request->category_id,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'stock' => $request->stock,
            'product_image' => $imagePath, // yang disimpan ke DB cuma PATH, bukan file gambarnya
            'product_description' => $request->product_description,
        ]);

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan halaman form edit, sudah terisi data lama
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('pages.product.edit', compact('product', 'categories'));
    }

    // Memproses perubahan data produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            // TIDAK ada 'required' di product_image -> boleh kosong, artinya gambar lama dipertahankan
            'product_image' => 'image|mimes:jpeg,png,jpg|max:2048',
            'product_description' => 'required',
        ]);

        $data = [
            'category_id' => $request->category_id,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'stock' => $request->stock,
            'product_description' => $request->product_description,
        ];

        // Cek apakah admin mengunggah gambar baru saat edit
        if ($request->hasFile('product_image')) {
            // Hapus gambar lama dulu supaya tidak menumpuk file "sampah" di server
            if ($product->product_image) {
                Storage::disk('public')->delete($product->product_image);
            }
            $image = $request->file('product_image');
            $data['product_image'] = $image->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk beserta file gambarnya
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Storage::disk('public')->delete($product->product_image); // bersihkan file gambar juga
        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }
        // Menampilkan halaman daftar stok semua produk
    public function stockIndex()
    {
        $products = Product::all();
        return view('pages.stock.index', compact('products'));
    }

    // Memproses penambahan stok manual oleh admin
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'penambahan' => 'required|numeric|min:1',
            // min:1 -> admin tidak bisa menambah stok dengan angka 0 atau negatif
        ]);

        $product = Product::findOrFail($id);
        // increment() -> menambahkan angka ke kolom stock yang SUDAH ADA, bukan menimpanya
        $product->increment('stock', $request->penambahan);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui.');
    }
}