<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyVoucher;
use App\Notifications\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderManagementController extends Controller
{
    // Mengirim notifikasi kepada pelanggan setelah transaksi berhasil.
    private function sendOrderNotification(
        Order $order,
        string $title,
        string $message,
        string $type = 'pesanan'
    ): void {
        $user = User::find($order->user_id);

        if ($user && $user->role === 'pelanggan') {
            $user->notify(new OrderNotification(
                $title,
                $message,
                $order->id,
                $order->order_number,
                $type
            ));
        }
    }

    // Menampilkan seluruh pesanan.
    public function index(Request $request)
    {
        $orders = Order::with([
            'user',
            'loyaltyVoucher',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->payment_status, function ($query, $status) {
                $query->where('payment_status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // Menampilkan detail pesanan.
    public function show($id)
    {
        $order = Order::with([
            'user',
            'orderItems.product',
            'loyaltyVoucher',
            'verifier',
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    // Memverifikasi pembayaran QRIS atau transfer.
    public function verifyPayment($id)
    {
        $order = DB::transaction(function () use ($id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if (!in_array($order->payment_method, ['qris', 'transfer'])) {
                throw ValidationException::withMessages([
                    'payment' => 'Metode pembayaran ini tidak menggunakan verifikasi bukti transfer.',
                ]);
            }

            if ($order->payment_status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran belum menunggu verifikasi atau sudah diproses.',
                ]);
            }

            if (!$order->payment_proof) {
                throw ValidationException::withMessages([
                    'payment' => 'Bukti pembayaran belum tersedia.',
                ]);
            }

            $order->update([
                'payment_status' => 'berhasil',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'payment_note' => 'Pembayaran berhasil diverifikasi.',
            ]);

            return $order;
        });

        $this->sendOrderNotification(
            $order,
            'Pembayaran Berhasil',
            'Pembayaran untuk pesanan ' . $order->order_number .
            ' telah berhasil diverifikasi oleh pengelola. Pesanan akan segera diproses.',
            'pembayaran'
        );

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    // Menolak pembayaran.
    public function rejectPayment(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_note' => 'required|string|max:1000',
        ], [
            'payment_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $order = DB::transaction(function () use ($validated, $id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if ($order->payment_status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran tidak dapat ditolak pada status saat ini.',
                ]);
            }

            $order->update([
                'payment_status' => 'ditolak',
                'paid_at' => null,
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'payment_note' => $validated['payment_note'],
            ]);

            return $order;
        });

        $this->sendOrderNotification(
            $order,
            'Pembayaran Ditolak',
            'Pembayaran pesanan ' . $order->order_number .
            ' ditolak. Alasan: ' . $validated['payment_note'] .
            ' Silakan periksa catatan dan kirim ulang bukti pembayaran.',
            'pembayaran'
        );

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak. Pelanggan dapat mengirim bukti pembayaran kembali.'
        );
    }

    // Mengonfirmasi pembayaran tunai.
    public function confirmCashPayment($id)
    {
        $order = DB::transaction(function () use ($id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if ($order->payment_method !== 'cash') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini bukan menggunakan pembayaran tunai.',
                ]);
            }

            if ($order->payment_status !== 'menunggu_pembayaran') {
                throw ValidationException::withMessages([
                    'payment' => 'Status pembayaran tidak dapat dikonfirmasi.',
                ]);
            }

            $order->update([
                'payment_status' => 'berhasil',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'payment_note' => 'Pembayaran tunai telah diterima.',
            ]);

            return $order;
        });

        $this->sendOrderNotification(
            $order,
            'Pembayaran Tunai Berhasil',
            'Pembayaran tunai untuk pesanan ' . $order->order_number .
            ' telah diterima dan dikonfirmasi oleh pengelola.',
            'pembayaran'
        );

        return back()->with('success', 'Pembayaran tunai berhasil dikonfirmasi.');
    }

    // Memperbarui status pesanan.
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

        $result = DB::transaction(function () use ($validated, $id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            $previousStatus = $order->status;
            $newStatus = $validated['status'];

            // Tidak perlu mengirim notifikasi jika status tidak berubah.
            if ($previousStatus === $newStatus) {
                return [
                    'points' => 0,
                    'changed' => false,
                    'order' => $order,
                ];
            }

            // Pesanan selesai atau dibatalkan tidak boleh diaktifkan kembali.
            if (in_array($previousStatus, ['selesai', 'dibatalkan'])) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah kembali.',
                ]);
            }

            // Pesanan harus sudah dibayar sebelum diproses.
            if (
                in_array($newStatus, ['diproses', 'dikirim', 'selesai'])
                && $order->payment_status !== 'berhasil'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan hanya dapat diproses setelah pembayaran berhasil dikonfirmasi.',
                ]);
            }

            // Pembatalan hanya diperbolehkan sebelum pesanan dikirim.
            if (
                $newStatus === 'dibatalkan'
                && !in_array($previousStatus, ['menunggu', 'diproses'])
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan hanya dapat dibatalkan ketika masih menunggu atau sedang diproses.',
                ]);
            }

            // Pesanan yang sudah dibayar memerlukan penanganan pengembalian dana.
            if (
                $newStatus === 'dibatalkan'
                && $order->payment_status === 'berhasil'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan sudah dibayar. Pengembalian dana harus ditangani terlebih dahulu.',
                ]);
            }

            $order->update([
                'status' => $newStatus,
            ]);

            $earnedPoints = 0;

            // Mengembalikan stok jika pesanan dibatalkan.
            if ($newStatus === 'dibatalkan') {
                $orderItems = $order->orderItems()->get();

                foreach ($orderItems as $item) {
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            // Mengembalikan voucher jika pesanan dibatalkan.
            if ($newStatus === 'dibatalkan' && $order->loyalty_voucher_id) {
                $voucher = LoyaltyVoucher::whereKey($order->loyalty_voucher_id)
                    ->lockForUpdate()
                    ->first();

                if ($voucher && $voucher->is_used) {
                    if (
                        !$voucher->expires_at
                        || $voucher->expires_at->isFuture()
                    ) {
                        $voucher->update([
                            'is_used' => false,
                            'used_at' => null,
                        ]);
                    } else {
                        LoyaltyPoint::create([
                            'user_id' => $order->user_id,
                            'order_id' => null,
                            'points' => $voucher->points_used,
                            'type' => 'masuk',
                            'description' => 'Pengembalian ' .
                                $voucher->points_used .
                                ' poin karena pesanan ' .
                                $order->order_number .
                                ' dibatalkan dan voucher sudah kedaluwarsa.',
                        ]);
                    }
                }
            }

            // Memberikan poin ketika pesanan selesai.
            if ($newStatus === 'selesai') {
                User::whereKey($order->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $alreadyAwarded = LoyaltyPoint::where('order_id', $order->id)
                    ->where('type', 'masuk')
                    ->exists();

                if (!$alreadyAwarded) {
                    $earnedPoints = (int) floor(
                        (float) $order->total_amount / 10000
                    );

                    $previousCompletedOrder = Order::where(
                        'user_id',
                        $order->user_id
                    )
                        ->where('status', 'selesai')
                        ->where('id', '!=', $order->id)
                        ->exists();

                    $firstPurchaseBonus = $previousCompletedOrder ? 0 : 10;

                    $totalEarnedPoints = $earnedPoints + $firstPurchaseBonus;

                    if ($totalEarnedPoints > 0) {
                        $description = 'Poin belanja dari pesanan ' .
                            $order->order_number .
                            ' (' . $earnedPoints . ' poin).';

                        if ($firstPurchaseBonus > 0) {
                            $description .= ' Bonus pembelian pertama ' .
                                $firstPurchaseBonus . ' poin.';
                        }

                        LoyaltyPoint::create([
                            'user_id' => $order->user_id,
                            'order_id' => $order->id,
                            'points' => $totalEarnedPoints,
                            'type' => 'masuk',
                            'description' => $description,
                        ]);
                    }

                    $earnedPoints = $totalEarnedPoints;
                }
            }

            return [
                'points' => $earnedPoints,
                'changed' => true,
                'order' => $order,
            ];
        });

        $pointsAdded = $result['points'];

        if ($result['changed']) {
            $order = $result['order'];

            $statusMessages = [
                'diproses' => [
                    'Pesanan Sedang Diproses',
                    'Pesanan ' . $order->order_number .
                    ' sedang dipersiapkan oleh pengelola.',
                ],
                'dikirim' => [
                    'Pesanan Sedang Dikirim',
                    'Pesanan ' . $order->order_number .
                    ' telah dikirim oleh pengelola.',
                ],
                'selesai' => [
                    'Pesanan Selesai',
                    'Pesanan ' . $order->order_number .
                    ' telah selesai. Terima kasih telah berbelanja di Kedai Jan Elon.',
                ],
                'dibatalkan' => [
                    'Pesanan Dibatalkan',
                    'Pesanan ' . $order->order_number .
                    ' telah dibatalkan oleh pengelola. Stok dan voucher telah diperiksa untuk pengembalian.',
                ],
            ];

            if (isset($statusMessages[$validated['status']])) {
                [$title, $notificationMessage] = $statusMessages[$validated['status']];

                $this->sendOrderNotification(
                    $order,
                    $title,
                    $notificationMessage,
                    'pesanan'
                );
            }
        }

        $message = $result['changed']
            ? 'Status pesanan berhasil diperbarui.'
            : 'Status pesanan tidak berubah.';

        if ($result['changed'] && $validated['status'] === 'dibatalkan') {
            $message .= ' Stok produk dan voucher telah diperiksa untuk pengembalian.';
        }

        if ($pointsAdded > 0) {
            $message .= ' Pelanggan mendapatkan ' .
                $pointsAdded . ' poin loyalitas.';
        }

        return back()->with('success', $message);
    }

    // Menampilkan invoice.
    public function invoice($id)
    {
        $order = Order::with([
            'user',
            'orderItems.product',
            'loyaltyVoucher',
        ])->findOrFail($id);

        return view('admin.orders.invoice', compact('order'));
    }
}