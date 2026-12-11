<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->where('is_active', true)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.products.index', compact(
            'products',
            'categories'
        ));
    }

    public function show($id)
    {
        $product = Product::with('category')
            ->where('is_active', true)
            ->findOrFail($id);

        return view('public.products.show', compact('product'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id);

        $products = Product::where('category_id', $id)
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('public.products.index', compact(
            'products',
            'categories',
            'category'
        ));
    }
}
