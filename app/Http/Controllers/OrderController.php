<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyVoucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Menampilkan daftar riwayat pesanan.
    public function index()
    {
        $orders = Order::with([
                'orderItems.product',
                'loyaltyVoucher',
            ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('public.orders.index', compact('orders'));
    }

    // Menampilkan detail satu pesanan.
    public function show($id)
    {
        $order = Order::with([
                'orderItems.product',
                'loyaltyVoucher',
            ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.orders.show', compact('order'));
    }

    // Membatalkan pesanan oleh pelanggan.
    public function cancel($id)
    {
        $userId = auth()->id();

        DB::transaction(function () use ($id, $userId) {

            // Mengunci pesanan agar tidak diproses bersamaan.
            $order = Order::where('user_id', $userId)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pembatalan hanya diperbolehkan saat menunggu atau diproses.
            if (!in_array($order->status, ['menunggu', 'diproses'])) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan tidak dapat dibatalkan karena sudah dikirim, selesai, atau dibatalkan.',
                ]);
            }

            // Pesanan yang sudah dibayar tidak boleh dibatalkan langsung.
            if ($order->payment_status === 'berhasil') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan sudah dibayar. Pembatalan memerlukan proses pengembalian dana oleh pengelola.',
                ]);
            }

            // Mengunci dan mengambil item pesanan.
            $orderItems = $order->orderItems()
                ->lockForUpdate()
                ->get();

            // Mengembalikan stok setiap produk.
            foreach ($orderItems as $item) {

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Mengembalikan voucher jika pesanan menggunakan voucher.
            if ($order->loyalty_voucher_id) {

                $voucher = LoyaltyVoucher::whereKey(
                    $order->loyalty_voucher_id
                )
                    ->lockForUpdate()
                    ->first();

                if ($voucher && $voucher->is_used) {

                    // Voucher yang belum kedaluwarsa dapat digunakan kembali.
                    if (
                        !$voucher->expires_at ||
                        $voucher->expires_at->isFuture()
                    ) {
                        $voucher->update([
                            'is_used' => false,
                            'used_at' => null,
                        ]);
                    } else {

                        // Jika voucher kedaluwarsa, poin penukarannya dikembalikan.
                        LoyaltyPoint::create([
                            'user_id' => $userId,
                            'order_id' => null,
                            'points' => $voucher->points_used,
                            'type' => 'masuk',
                            'description' => 'Pengembalian '
                                . $voucher->points_used
                                . ' poin karena pesanan '
                                . $order->order_number
                                . ' dibatalkan dan voucher sudah kedaluwarsa.',
                        ]);
                    }
                }
            }

            // Mengubah status pesanan menjadi dibatalkan.
            $order->update([
                'status' => 'dibatalkan',
            ]);
        });

        return redirect()
            ->route('orders.index')
            ->with(
                'success',
                'Pesanan berhasil dibatalkan. Stok dan voucher telah diproses kembali.'
            );
    }
}