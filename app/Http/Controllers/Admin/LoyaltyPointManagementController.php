<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoyaltyPointManagementController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'pelanggan')
            ->withSum([
                'loyaltyPoints as total_points' => function ($query) {
                    $query->select(DB::raw(
                        'SUM(CASE
                            WHEN type = "masuk" THEN points
                            WHEN type = "keluar" THEN -points
                            ELSE 0
                        END)'
                    ));
                }
            ], 'points')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.loyalty-points.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::where('role', 'pelanggan')
            ->findOrFail($id);

        $history = LoyaltyPoint::where('user_id', $customer->id)
            ->with('order')
            ->latest()
            ->paginate(15);

        $totalPoints = LoyaltyPoint::where('user_id', $customer->id)
            ->selectRaw('COALESCE(SUM(
                CASE
                    WHEN type = "masuk" THEN points
                    WHEN type = "keluar" THEN -points
                    ELSE 0
                END
            ), 0) as total')
            ->value('total');

        return view('admin.loyalty-points.show', compact(
            'customer',
            'history',
            'totalPoints'
        ));
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1|max:1000000',
            'type' => 'required|in:masuk,keluar',
            'description' => 'nullable|string|max:1000',
        ]);

        $customer = User::where('role', 'pelanggan')
            ->findOrFail($id);

        DB::transaction(function () use ($validated, $customer) {
            $totalPoints = LoyaltyPoint::where('user_id', $customer->id)
                ->selectRaw('COALESCE(SUM(
                    CASE
                        WHEN type = "masuk" THEN points
                        WHEN type = "keluar" THEN -points
                        ELSE 0
                    END
                ), 0) as total')
                ->value('total');

            if (
                $validated['type'] === 'keluar'
                && $validated['points'] > $totalPoints
            ) {
                throw new \RuntimeException(
                    'Poin pelanggan tidak mencukupi.'
                );
            }

            LoyaltyPoint::create([
                'user_id' => $customer->id,
                'order_id' => null,
                'points' => $validated['points'],
                'type' => $validated['type'],
                'description' => $validated['description'],
            ]);
        });

        return redirect()
            ->route('admin.loyalty-points.show', $customer->id)
            ->with('success', 'Transaksi poin berhasil disimpan.');
    }
}
