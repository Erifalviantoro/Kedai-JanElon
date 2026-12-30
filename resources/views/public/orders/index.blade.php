
@extends('public.layouts.app')

@section('title', 'Riwayat Pesanan - Kedai Jan Elon')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Riwayat Pesanan
        </h1>
        <p class="text-gray-500 mt-2">
            Lihat semua pesanan yang pernah kamu buat di Kedai Jan Elon.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-lg mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($orders->count() > 0)

        <div class="space-y-5">

            @foreach($orders as $order)

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">

                    {{-- HEADER PESANAN --}}
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">

                        <div>
                            <p class="text-sm text-gray-500">
                                Nomor Pesanan
                            </p>

                            <h2 class="font-bold text-gray-800">
                                {{ $order->order_number }}
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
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

                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                    </div>

                    {{-- DAFTAR PRODUK --}}
                    <div class="border-t border-gray-100 pt-4">

                        @foreach($order->orderItems as $item)

                            <div class="flex justify-between items-center gap-4 py-2">

                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $item->product->name ?? 'Produk tidak tersedia' }}
                                    </p>

                                    <p class="text-sm text-gray-500">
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

                    {{-- RINCIAN PEMBAYARAN --}}
                    <div class="border-t border-gray-100 mt-3 pt-4">

                        <div class="space-y-2 text-sm">

                            <div class="flex justify-between">
                                <span class="text-gray-500">
                                    Subtotal
                                </span>

                                <span class="font-medium text-gray-800">
                                    Rp{{ number_format($order->subtotal_amount ?? $order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>

                            @if($order->loyaltyVoucher)

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">
                                        Voucher ({{ $order->loyaltyVoucher->title }})
                                    </span>

                                    <span class="font-semibold text-green-700">
                                        {{ $order->loyaltyVoucher->code }}
                                    </span>
                                </div>

                            @endif

                            @if(($order->discount_amount ?? 0) > 0)

                                <div class="flex justify-between">
                                    <span class="text-gray-500">
                                        Potongan Harga
                                    </span>

                                    <span class="font-semibold text-red-600">
                                        -Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                            @endif

                        </div>

                        {{-- TOTAL DAN TOMBOL --}}
                        <div class="border-t border-gray-100 mt-3 pt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <p class="text-sm text-gray-500">
                                    Total Pembayaran
                                </p>

                                <p class="text-xl font-bold text-green-700">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">

                                {{-- TOMBOL DETAIL --}}
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="inline-block text-center bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-lg font-semibold transition">
                                    Lihat Detail
                                </a>

                                {{-- TOMBOL BATAL --}}
                                @if(in_array($order->status, ['menunggu', 'diproses']))

                                    <form action="{{ route('orders.cancel', $order->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan {{ $order->order_number }}?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="w-full bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg font-semibold transition">
                                            Batalkan Pesanan
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="mt-8">
            {{ $orders->links() }}
        </div>

    @else

        {{-- JIKA BELUM ADA PESANAN --}}
        <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">

            <span class="material-symbols-outlined text-6xl text-gray-300">
                receipt_long
            </span>

            <h2 class="text-xl font-bold text-gray-800 mt-4">
                Belum Ada Pesanan
            </h2>

            <p class="text-gray-500 mt-2 mb-6">
                Kamu belum memiliki riwayat pesanan.
            </p>

            <a href="{{ route('products.index') }}"
               class="inline-block bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-semibold">
                Mulai Belanja
            </a>

        </div>

    @endif

</div>
@endsection
