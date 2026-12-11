<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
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

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:pickup,delivery',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ], [
            'order_type.required' => 'Silakan pilih jenis pesanan.',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi.',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $order = DB::transaction(function () use ($cart, $request) {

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

                // Gunakan harga terbaru dari database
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

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
                'total_amount' => $total,
                'order_type' => $request->order_type,
                'delivery_address' => $request->order_type === 'delivery'
                    ? $request->delivery_address
                    : null,
                'status' => 'menunggu',
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                $order->orderItems()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        // Kosongkan keranjang setelah pesanan berhasil disimpan
        session()->forget('cart');

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan konfirmasi pesanan
    public function success($id)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('public.checkout.success', compact('order'));
    }
}
