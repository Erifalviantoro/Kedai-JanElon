<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ComplaintManagementController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('subject', 'like', '%' . $search . '%')
                        ->orWhere('category', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function show($id)
    {
        $complaint = Complaint::with('user')->findOrFail($id);

        return view('admin.complaints.show', compact('complaint'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
            'admin_response' => 'nullable|string|max:3000',
        ], [
            'status.required' => 'Status pengaduan wajib dipilih.',
            'admin_response.max' => 'Tanggapan maksimal 3000 karakter.',
        ]);

        $complaint = Complaint::findOrFail($id);

        $response = trim($validated['admin_response'] ?? '');

        $complaint->update([
            'status' => $validated['status'],
            'admin_response' => $response !== '' ? $response : null,
            'responded_at' => $response !== '' ? Carbon::now() : null,
        ]);

        return redirect()
            ->route('admin.complaints.show', $complaint->id)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}

