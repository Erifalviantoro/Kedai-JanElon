<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Promotion;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')
            ->get();

        $products = Product::where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $testimonials = Testimonial::with(['user', 'product'])
            ->where('status', 'disetujui')
            ->latest()
            ->take(6)
            ->get();

        $promotions = Promotion::where('is_active', true)
            ->whereDate('start_date', '<=', now()->toDateString())
            ->whereDate('end_date', '>=', now()->toDateString())
            ->latest()
            ->get();

        return view('public.home', compact(
            'products',
            'categories',
            'testimonials',
            'promotions'
        ));
    }
}
