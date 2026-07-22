<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;

class FrontController extends Controller
{
    // Menampilkan landing page/katalog, dengan dukungan pencarian & filter kategori
    public function index(Request $request)
    {
        $query = Product::with('category'); // mulai dari query dasar: semua produk + kategorinya

        // Jika pengguna mengisi kotak pencarian, tambahkan syarat WHERE nama produk mengandung kata itu
        if ($request->filled('search')) {
            // filled() -> true jika parameter ada DAN tidak kosong
            $query->where('product_name', 'like', '%' . $request->search . '%');
            // 'like' + tanda % -> mencari produk yang MENGANDUNG kata kunci, bukan harus sama persis
        }

        // Jika pengguna memilih kategori tertentu, tambahkan syarat WHERE category_id sama
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get(); // eksekusi query, ambil hasil akhirnya
        $categories = Category::all(); // untuk menampilkan pilihan filter kategori di halaman

        return view('pages.front.index', compact('products', 'categories'));
    }

    // Menyimpan pesanan baru dari form di halaman detail produk
    // CATATAN: pembeli TIDAK perlu login, data nama & HP diambil langsung dari input form
    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            // exists:products,id -> memastikan product_id yang dikirim benar-benar ada di tabel products
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'total_item' => 'required|numeric|min:1|max:' . $product->stock,
            // max: diisi dinamis dari stok produk saat ini -> mencegah pesan melebihi stok
        ], [
            'total_item.max' => 'Maaf, jumlah pesanan melebihi stok yang tersedia (sisa: ' . $product->stock . ').',
        ]);

        Order::create([
            'product_id' => $product->id,
            'name' => $request->name,
            'phone' => $request->phone,
            'total_item' => $request->total_item,
            'total_price' => $product->price * $request->total_item, // hitung otomatis total harga
        ]);

        // Kurangi stok produk sebanyak jumlah yang dipesan -- INI SYARAT WAJIB DI SOAL
        $product->decrement('stock', $request->total_item);

        return redirect()->route('home-page')->with('success', 'Pesanan berhasil dikirim! Admin akan segera memproses.');
    }
}