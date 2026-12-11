<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Pencarian nama produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filter kondisi stok
        if ($request->stock_status === 'menipis') {
            $query->where('stock', '<=', 5);
        } elseif ($request->stock_status === 'habis') {
            $query->where('stock', 0);
        } elseif ($request->stock_status === 'tersedia') {
            $query->where('stock', '>', 5);
        }

        $products = $query
            ->orderBy('stock')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan stok
        $totalProduk = Product::count();

        $stokMenipis = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->count();

        $stokHabis = Product::where('stock', 0)->count();

        $totalStok = Product::sum('stock');

        return view('admin.stock-reports.index', compact(
            'products',
            'totalProduk',
            'stokMenipis',
            'stokHabis',
            'totalStok'
        ));
    }
    public function print()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $totalProduk = Product::count();
        $totalStok = Product::sum('stock');

        $stokMenipis = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->count();

        $stokHabis = Product::where('stock', 0)->count();

        return view('admin.stock-reports.print', compact(
            'products',
            'totalProduk',
            'totalStok',
            'stokMenipis',
            'stokHabis'
        ));
    }
}
