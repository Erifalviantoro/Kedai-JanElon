<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionManagementController extends Controller
{
    public function index(Request $request)
    {
        $promotions = Promotion::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->status === 'aktif') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'nonaktif') {
                    $query->where('is_active', false);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:3000',
            'discount_type' => 'required|in:persen,nominal',
            'discount_value' => 'required|numeric|gt:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
        ]);

        if (
            $validated['discount_type'] === 'persen'
            && $validated['discount_value'] > 100
        ) {
            return back()
                ->withErrors(['discount_value' => 'Diskon persentase maksimal 100%.'])
                ->withInput();
        }

        Promotion::create($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);

        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:3000',
            'discount_type' => 'required|in:persen,nominal',
            'discount_value' => 'required|numeric|gt:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
        ]);

        if (
            $validated['discount_type'] === 'persen'
            && $validated['discount_value'] > 100
        ) {
            return back()
                ->withErrors(['discount_value' => 'Diskon persentase maksimal 100%.'])
                ->withInput();
        }

        $promotion->update($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil dihapus.');
    }
}
