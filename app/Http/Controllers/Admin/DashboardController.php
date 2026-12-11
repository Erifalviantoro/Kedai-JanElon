<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPesanan = Order::count();

        $pesananMenunggu = Order::where('status', 'menunggu')->count();

        $pesananDiproses = Order::where('status', 'diproses')->count();

        $pesananSelesai = Order::where('status', 'selesai')->count();

        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(5)
            ->get();
        $stokMenipis = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();
        return view('admin.dashboard', compact(
            'totalPesanan',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananSelesai',
            'pesananTerbaru',
            'stokMenipis'
        ));
    }
}

