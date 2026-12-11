<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('public.complaints.index', compact('complaints'));
    }

    public function create()
    {
        return view('public.complaints.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:produk,pesanan,pelayanan,pembayaran,lainnya',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:3000',
        ], [
            'category.required' => 'Kategori pengaduan wajib dipilih.',
            'category.in' => 'Kategori pengaduan tidak valid.',
            'subject.required' => 'Subjek pengaduan wajib diisi.',
            'description.required' => 'Deskripsi pengaduan wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'description.max' => 'Deskripsi maksimal 3000 karakter.',
        ]);

        Complaint::create([
            'user_id' => auth()->id(),
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Pengaduan berhasil dikirim. Terima kasih atas masukan kamu.');
    }

    public function show($id)
    {
        $complaint = Complaint::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.complaints.show', compact('complaint'));
    }
}

