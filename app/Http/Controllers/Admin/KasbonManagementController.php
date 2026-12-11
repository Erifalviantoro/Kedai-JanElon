<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kasbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\KasbonPayment;

class KasbonManagementController extends Controller
{
    // Menampilkan seluruh kasbon.
    public function index(Request $request)
    {
        $kasbons = Kasbon::with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalKasbon = Kasbon::sum('amount');

        $totalTerbayar = Kasbon::sum('paid_amount');

        $totalSisa = max(0, $totalKasbon - $totalTerbayar);

        return view('admin.kasbons.index', compact(
            'kasbons',
            'totalKasbon',
            'totalTerbayar',
            'totalSisa'
        ));
    }

    // Menampilkan formulir tambah kasbon.
    public function create()
    {
        $customers = User::where('role', 'pelanggan')
            ->orderBy('name')
            ->get();

        return view('admin.kasbons.create', compact('customers'));
    }

    // Menyimpan kasbon baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:1|max:9999999999.99',
            'due_date' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ]);

        $customer = User::where('role', 'pelanggan')
            ->findOrFail($validated['user_id']);

        if (!empty($validated['order_id'])) {
            $order = \App\Models\Order::findOrFail($validated['order_id']);

            if ((int) $order->user_id !== (int) $customer->id) {
                throw ValidationException::withMessages([
                    'order_id' => 'Pesanan tidak dimiliki oleh pelanggan tersebut.',
                ]);
            }
        }

        Kasbon::create([
            'user_id' => $customer->id,
            'order_id' => $validated['order_id'] ?? null,
            'amount' => $validated['amount'],
            'paid_amount' => 0,
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'belum_lunas',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.kasbons.index')
            ->with('success', 'Kasbon berhasil ditambahkan.');
    }

    // Menampilkan detail kasbon.

public function show($id)
{
    $kasbon = Kasbon::with([
        'user',
        'order',
        'payments.receiver',
    ])->findOrFail($id);

    return view('admin.kasbons.show', compact('kasbon'));
}


    // Mencatat pembayaran kasbon.

public function pay(Request $request, $id)
{
    $validated = $request->validate([
        'paid_amount' => 'required|numeric|min:0.01|max:9999999999.99',
        'notes' => 'nullable|string|max:1000',
    ]);

    DB::transaction(function () use ($validated, $id) {

        $kasbon = Kasbon::lockForUpdate()->findOrFail($id);

        $remaining = (float) $kasbon->amount
            - (float) $kasbon->paid_amount;

        if ($remaining <= 0) {
            throw ValidationException::withMessages([
                'paid_amount' => 'Kasbon ini sudah lunas.',
            ]);
        }

        $paymentAmount = (float) $validated['paid_amount'];

        if ($paymentAmount > $remaining) {
            throw ValidationException::withMessages([
                'paid_amount' => 'Pembayaran melebihi sisa kasbon.',
            ]);
        }

        // Simpan transaksi pembayaran.
        KasbonPayment::create([
            'kasbon_id' => $kasbon->id,
            'received_by' => auth()->id(),
            'amount' => $paymentAmount,
            'paid_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        // Perbarui total pembayaran kasbon.
        $newPaidAmount = (float) $kasbon->paid_amount
            + $paymentAmount;

        $kasbon->update([
            'paid_amount' => $newPaidAmount,
            'status' => $newPaidAmount >= (float) $kasbon->amount
                ? 'lunas'
                : 'belum_lunas',
        ]);
    });
   
        return redirect()
            ->route('admin.kasbons.show', $id)
            ->with('success', 'Pembayaran kasbon berhasil dicatat.');
    }
}

