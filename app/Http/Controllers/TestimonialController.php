<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.testimonials.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5|max:2000',
        ], [
            'rating.required' => 'Silakan berikan rating.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'review.required' => 'Testimoni wajib diisi.',
            'review.min' => 'Testimoni minimal 5 karakter.',
            'review.max' => 'Testimoni maksimal 2000 karakter.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
        ]);

        Testimonial::create([
            'user_id' => auth()->id(),
            'product_id' => $validated['product_id'] ?? null,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('testimonials.create')
            ->with('success', 'Testimoni berhasil dikirim. Terima kasih atas ulasan kamu!');
    }
}

