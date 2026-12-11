

@extends('public.layouts.app')

@section('title', 'Detail Pesanan - Kedai Jan Elon')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <div class="mb-8">
        <a href="{{ route('orders.index') }}"
           class="text-green-700 hover:text-green-900 font-medium">
            ← Kembali ke Riwayat Pesanan
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Detail Pesanan
        </h1>
        <p class="text-gray-500 mt-2">
            Informasi lengkap pesanan kamu.
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">

        <div class="flex flex-col md:flex-row md:justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500">Nomor Pesanan</p>
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $order->order_number }}
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    {{ $order->created_at->format('d F Y, H:i') }}
                </p>
            </div>

            @php
                $statusClass = match($order->status) {
                    'menunggu' => 'bg-yellow-100 text-yellow-700',
                    'diproses' => 'bg-blue-100 text-blue-700',
                    'dikirim' => 'bg-purple-100 text-purple-700',
                    'selesai' => 'bg-green-100 text-green-700',
                    'dibatalkan' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp

            <div>
                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">
                Informasi Pesanan
            </h3>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Jenis Pesanan</span>
                    <span class="font-medium text-gray-800">
                        {{ $order->order_type === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat' }}
                    </span>
                </div>

                @if($order->order_type === 'delivery')
                    <div>
                        <p class="text-gray-500 mb-1">Alamat Pengiriman</p>
                        <p class="font-medium text-gray-800">
                            {{ $order->delivery_address }}
                        </p>
                    </div>
                @endif

                @if($order->notes)
                    <div>
                        <p class="text-gray-500 mb-1">Catatan</p>
                        <p class="font-medium text-gray-800">
                            {{ $order->notes }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">
                Informasi Pelanggan
            </h3>

            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Nama Pelanggan</p>
                    <p class="font-medium text-gray-800">
                        {{ $order->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium text-gray-800">
                        {{ $order->user->email ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        <h3 class="text-xl font-bold text-gray-800 mb-5">
            Produk yang Dipesan
        </h3>

        <div class="space-y-4">
            @foreach($order->orderItems as $item)
                <div class="flex justify-between items-center gap-4 border-b border-gray-100 pb-4">

                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $item->quantity }} ×
                            Rp{{ number_format($item->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <p class="font-semibold text-gray-800 whitespace-nowrap">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>

                </div>
            @endforeach
        </div>

        <div class="border-t border-gray-200 mt-5 pt-5 flex justify-between items-center">
            <span class="text-lg font-bold text-gray-800">
                Total Pembayaran
            </span>

            <span class="text-2xl font-bold text-green-700">
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>

    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('products.index') }}"
           class="inline-block bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold">
            Belanja Lagi
        </a>
    </div>

</div>
@endsection

