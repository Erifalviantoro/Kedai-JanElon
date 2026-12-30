<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\LoyaltyVoucher;
use App\Notifications\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('public.checkout.index', compact('cart', 'total'));
    }

    private function calculateDiscount($voucher, $total)
    {
        if ($voucher->discount_type === 'percentage') {
            $discount = $total * ((float) $voucher->discount_value / 100);

            return min($discount, (float) $voucher->max_discount);
        }

        if ($voucher->discount_type === 'fixed') {
            $discount = (float) $voucher->discount_value;

            if ((float) $voucher->max_discount > 0) {
                $discount = min($discount, (float) $voucher->max_discount);
            }

            return min($discount, $total);
        }

        return 0;
    }

    // Memproses checkout dan membuat pesanan.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'voucher_code' => 'nullable|string|max:100',
            'payment_method' => 'required|in:qris,transfer,cash',
        ], [
            'order_type.required' => 'Silakan pilih jenis pesanan.',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        if (
            $validated['payment_method'] === 'cash' &&
            $validated['order_type'] !== 'pickup'
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran tunai hanya tersedia untuk pesanan pickup.',
            ]);
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $order = DB::transaction(function () use ($cart, $validated) {

            $productIds = array_map('intval', array_keys($cart));

            $products = Product::whereIn('id', $productIds)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $orderItems = [];

            foreach ($cart as $id => $item) {
                $product = $products->get((int) $id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk yang sudah tidak tersedia.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity < 1 || $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . $product->name . ' tidak mencukupi.',
                    ]);
                }

                $price = (float) $product->price;
                $subtotal = $price * $quantity;

                $total += $subtotal;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            // Validasi voucher.
            $voucher = null;
            $discount = 0;

            if (!empty($validated['voucher_code'])) {
                $voucher = LoyaltyVoucher::where(
                    'code',
                    Str::upper(trim($validated['voucher_code']))
                )
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->first();

                if (!$voucher) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Kode voucher tidak ditemukan atau bukan milik Anda.',
                    ]);
                }

                if ($voucher->is_used) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Voucher sudah pernah digunakan.',
                    ]);
                }

                if ($voucher->expires_at && $voucher->expires_at->isPast()) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Voucher sudah kedaluwarsa.',
                    ]);
                }

                $discount = $this->calculateDiscount($voucher, $total);
            }

            $finalTotal = max(0, $total - $discount);

            // Membuat pesanan.
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),

                'subtotal_amount' => $total,
                'discount_amount' => $discount,
                'total_amount' => $finalTotal,

                'loyalty_voucher_id' => $voucher?->id,

                'order_type' => $validated['order_type'],
                'delivery_address' => $validated['order_type'] === 'delivery'
                    ? $validated['delivery_address']
                    : null,

                'status' => 'menunggu',
                'notes' => $validated['notes'] ?? null,

                'payment_method' => $validated['payment_method'],
                'payment_status' => 'menunggu_pembayaran',
            ]);

            // Menyimpan detail pesanan dan mengurangi stok.
            foreach ($orderItems as $item) {
                $order->orderItems()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            // Menandai voucher telah digunakan.
            if ($voucher) {
                $voucher->update([
                    'is_used' => true,
                    'used_at' => now(),
                ]);
            }

            return $order;
        });

        // Mengirim notifikasi setelah transaksi pesanan berhasil.
        auth()->user()->notify(new OrderNotification(
            'Pesanan Berhasil Dibuat',
            'Pesanan ' . $order->order_number . ' berhasil dibuat. Silakan lanjutkan pembayaran.',
            $order->id,
            $order->order_number,
            'pesanan'
        ));

        session()->forget('cart');

        return redirect()
            ->route('checkout.payment', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    // Menampilkan halaman pembayaran.
    public function payment($id)
    {
        $order = Order::with(['orderItems.product', 'loyaltyVoucher'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.checkout.payment', compact('order'));
    }

    // Mengirim bukti pembayaran.
    public function submitPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'payment_proof.required' => 'Silakan unggah bukti pembayaran.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($id);

        if (!in_array($order->payment_method, ['qris', 'transfer'])) {
            return back()->with('error', 'Metode pembayaran ini tidak memerlukan unggahan bukti.');
        }

        if (!in_array($order->payment_status, ['menunggu_pembayaran', 'ditolak'])) {
            return back()->with('error', 'Bukti pembayaran tidak dapat dikirim pada status saat ini.');
        }

        $newProof = $request->file('payment_proof')
            ->store('payment-proofs', 'public');

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->update([
            'payment_proof' => $newProof,
            'payment_status' => 'menunggu_verifikasi',
            'paid_at' => null,
            'verified_at' => null,
            'verified_by' => null,
            'payment_note' => null,
        ]);

        // Mengirim notifikasi bahwa bukti pembayaran sudah diterima.
        auth()->user()->notify(new OrderNotification(
            'Bukti Pembayaran Dikirim',
            'Bukti pembayaran pesanan ' . $order->order_number . ' berhasil dikirim dan sedang menunggu verifikasi pengelola.',
            $order->id,
            $order->order_number,
            'pembayaran'
        ));

        return redirect()
            ->route('checkout.payment', $order->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi pengelola.');
    }

    // Menampilkan halaman pesanan berhasil.
    public function success($id)
    {
        $order = Order::with(['orderItems.product', 'loyaltyVoucher'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.checkout.success', compact('order'));
    }
}