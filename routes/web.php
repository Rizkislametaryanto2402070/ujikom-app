<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;


Route::get('/', [FrontController::class, 'index'])->name('home-page');


Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'login');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('register');
    Route::post('/register', 'register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    // Admin Route
    Route::get('/', function () {
    // Menghitung jumlah baris di masing-masing tabel secara real-time dari database
    $totalProduk = \App\Models\Product::count();
    $totalKategori = \App\Models\Category::count();
    $totalPesanan = \App\Models\Order::count();

    // Mengirim ketiga angka tadi ke view pages.home
    return view('pages.home', compact('totalProduk', 'totalKategori', 'totalPesanan'));
})->name('admin.dashboard');

    Route::resource('product', ProductController::class);

    //route category
    Route::resource('category', CategoryController::class);

    //route order sisi admin
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');

    //route stock
    Route::get('/stock', [ProductController::class, 'stockIndex'])->name('admin.stock');
    Route::post('/stock/update/{id}', [ProductController::class, 'updateStock'])->name('admin.stock.update');

    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
   Route::put('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.update-role');


});

//route simpan pesanan dari front ke database
Route::post('/order/process', [FrontController::class, 'store'])->name('marketplace.order.process');


