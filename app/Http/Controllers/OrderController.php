<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        // with('product') -> supaya bisa panggil $order->product->product_name di view
        // latest() -> urutkan dari pesanan paling baru di atas
        $orders = Order::with('product')->latest()->get();
        return view('pages.order.index', compact('orders'));
    }
}