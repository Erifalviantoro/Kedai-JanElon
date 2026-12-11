<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar riwayat pesanan
    public function index()
    {
        $orders = Order::with('orderItems.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('public.orders.index', compact('orders'));
    }

    // Menampilkan detail satu pesanan
    public function show($id)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.orders.show', compact('order'));
    }
}

