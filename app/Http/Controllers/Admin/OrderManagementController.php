<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\LoyaltyPoint;
use Illuminate\Support\Facades\DB;

class OrderManagementController extends Controller
{
    // Menampilkan seluruh pesanan
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where('order_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // Memperbarui status pesanan
   
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'menunggu',
                    'diproses',
                    'dikirim',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
        ]);

        $pointsAdded = DB::transaction(function () use ($validated, $id) {

            // Kunci pesanan selama transaksi berlangsung.
            $order = Order::lockForUpdate()->findOrFail($id);

            $previousStatus = $order->status;

            // Perbarui status pesanan.
            $order->update([
                'status' => $validated['status'],
            ]);

            $earnedPoints = 0;

            // Berikan poin hanya ketika status berubah menjadi selesai.
            if (
                $validated['status'] === 'selesai'
                && $previousStatus !== 'selesai'
            ) {
                // Periksa apakah pesanan sudah pernah menghasilkan poin.
                $alreadyAwarded = LoyaltyPoint::where('order_id', $order->id)
                    ->where('type', 'masuk')
                    ->exists();

                if (!$alreadyAwarded) {

                    // Setiap Rp10.000 menghasilkan 1 poin.
                    $earnedPoints = (int) floor(
                        (float) $order->total_amount / 10000
                    );

                    if ($earnedPoints > 0) {
                        LoyaltyPoint::create([
                            'user_id' => $order->user_id,
                            'order_id' => $order->id,
                            'points' => $earnedPoints,
                            'type' => 'masuk',
                            'description' => 'Poin otomatis dari pesanan '
                                . $order->order_number,
                        ]);
                    }
                }
            }

            return $earnedPoints;
        });

        $message = 'Status pesanan berhasil diperbarui.';

        if ($pointsAdded > 0) {
            $message .= ' Pelanggan mendapatkan '
                . $pointsAdded . ' poin loyalitas.';
        }

        return back()->with('success', $message);
    }

    public function invoice($id)
    {
        $order = Order::with(['user', 'items'])
            ->findOrFail($id);

        return view('admin.orders.invoice', compact('order'));
    }
}
