<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Ambil pesanan yang sudah selesai
        $query = Order::with('user')
            ->where('status', 'selesai')
            ->when($request->filled('start_date'), function ($q) use ($validated) {
                $q->whereDate('created_at', '>=', $validated['start_date']);
            })
            ->when($request->filled('end_date'), function ($q) use ($validated) {
                $q->whereDate('created_at', '<=', $validated['end_date']);
            });

        // Ringkasan penjualan
        $totalPendapatan = (clone $query)->sum('total_amount');

        $jumlahTransaksi = (clone $query)->count();

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? $totalPendapatan / $jumlahTransaksi
            : 0;

        // Daftar transaksi
        $orders = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $produkTerlaris = \Illuminate\Support\Facades\DB::table('order_items')
    ->join('orders', 'order_items.order_id', '=', 'orders.id')
    ->join('products', 'order_items.product_id', '=', 'products.id')
    ->where('orders.status', 'selesai')
    ->when($request->filled('start_date'), function ($q) use ($validated) {
        $q->whereDate('orders.created_at', '>=', $validated['start_date']);
        $grafikPenjualan = (clone $query)
    ->selectRaw('DATE(created_at) as tanggal, SUM(total_amount) as total')
    ->groupByRaw('DATE(created_at)')
    ->orderBy('tanggal')
    ->get();

$labelGrafik = $grafikPenjualan->pluck('tanggal');
$dataGrafik = $grafikPenjualan->pluck('total');
    })
    
    ->when($request->filled('end_date'), function ($q) use ($validated) {
        $q->whereDate('orders.created_at', '<=', $validated['end_date']);
    })
    ->select(
        'products.id',
        'products.name',
        \Illuminate\Support\Facades\DB::raw('SUM(order_items.quantity) as total_terjual'),
        \Illuminate\Support\Facades\DB::raw('SUM(order_items.subtotal) as total_pendapatan')
    )
    ->groupBy('products.id', 'products.name')
    ->orderByDesc('total_terjual')
    ->limit(10)
    ->get();
        
        return view('admin.reports.sales', compact(
            'totalPendapatan',
            'jumlahTransaksi',
            'rataRataTransaksi',
            'orders',
            'produkTerlaris',
            'labelGrafik',
            'dataGrafik'
        ));
    }
}

