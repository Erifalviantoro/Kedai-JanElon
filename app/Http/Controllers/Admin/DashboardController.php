<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik pelanggan
        $totalPelanggan = User::where('role', 'pelanggan')->count();

        // Statistik pesanan
        $totalPesanan = Order::count();

        $pesananMenunggu = Order::where('status', 'menunggu')->count();

        $pesananDiproses = Order::where('status', 'diproses')->count();

        $pesananSelesai = Order::where('status', 'selesai')->count();

        // Total penjualan dari pesanan selesai
        $totalPenjualan = Order::where('status', 'selesai')
            ->sum('total_amount');

        // Jumlah produk aktif
        $totalProduk = Product::where('is_active', true)->count();

        // Pesanan terbaru
        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Stok produk menipis
        $stokMenipis = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        // Produk terlaris berdasarkan jumlah produk terjual
        $produkTerlaris = OrderItem::selectRaw(
                'product_id, SUM(quantity) as total_terjual'
            )
            ->whereHas('order', function ($query) {
                $query->where('status', 'selesai');
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananSelesai',
            'totalPenjualan',
            'totalProduk',
            'pesananTerbaru',
            'stokMenipis',
            'produkTerlaris'
        ));
    }
}


