
@extends('public.layouts.app')

@section('title', 'Pesanan Berhasil - Kedai Jan Elon')

@section('content')

<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">

    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-lg p-8 text-center">

        {{-- Ikon Berhasil --}}
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-5">
            <span class="material-symbols-outlined text-5xl">
                check_circle
            </span>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Pesanan Berhasil Dibuat!
        </h1>

        <p class="text-gray-500 mb-6">
            Terima kasih telah berbelanja di Kedai Jan Elon.
            Pesanan kamu sudah berhasil kami terima.
        </p>

        {{-- Informasi Pesanan --}}
        <div class="bg-gray-50 rounded-xl p-5 text-left mb-6">

            <div class="flex justify-between gap-4 mb-3">
                <span class="text-gray-500">Nomor Pesanan</span>
                <span class="font-semibold text-gray-800">
                    {{ $order->order_number }}
                </span>
            </div>

            <div class="flex justify-between gap-4 mb-3">
                <span class="text-gray-500">Jenis Pesanan</span>
                <span class="font-semibold text-gray-800">
                    {{ $order->order_type === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat' }}
                </span>
            </div>

            @if ($order->order_type === 'delivery')
                <div class="mb-3">
                    <p class="text-gray-500 mb-1">Alamat Pengiriman</p>
                    <p class="font-semibold text-gray-800">
                        {{ $order->delivery_address }}
                    </p>
                </div>
            @endif

            <div class="flex justify-between gap-4 mb-3">
                <span class="text-gray-500">Status</span>
                <span class="font-semibold text-amber-600">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            {{-- Detail Produk --}}
            <div class="border-t pt-3 mt-3">

                <p class="font-semibold text-gray-800 mb-3">
                    Detail Produk
                </p>

                @foreach ($order->orderItems as $item)
                    <div class="flex justify-between gap-4 text-sm mb-2">

                        <span class="text-gray-600">
                            {{ $item->product->name ?? 'Produk' }}
                            × {{ $item->quantity }}
                        </span>

                        <span class="font-medium text-gray-800">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>

                    </div>
                @endforeach

            </div>

            {{-- Rincian Pembayaran --}}
            <div class="border-t pt-4 mt-4 space-y-3">

                <div class="flex justify-between gap-4">
                    <span class="text-gray-600">
                        Subtotal Belanja
                    </span>

                    <span class="font-semibold text-gray-800">
                        Rp{{ number_format($order->subtotal_amount, 0, ',', '.') }}
                    </span>
                </div>

                @if ($order->loyaltyVoucher)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-left">

                        <p class="text-sm font-semibold text-green-800">
                            Voucher Berhasil Digunakan
                        </p>

                        <p class="text-sm text-green-700 mt-1">
                            {{ $order->loyaltyVoucher->title }}
                        </p>

                        <p class="text-sm text-green-700">
                            Kode: {{ $order->loyaltyVoucher->code }}
                        </p>

                    </div>
                @endif

                @if ($order->discount_amount > 0)
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-600">
                            Potongan Voucher
                        </span>

                        <span class="font-semibold text-green-700">
                            -Rp{{ number_format($order->discount_amount, 0, ',', '.') }}
                        </span>
                    </div>
                @endif

                <div class="border-t pt-3 flex justify-between gap-4">

                    <span class="font-bold text-gray-800">
                        Total Pesanan
                    </span>

                    <span class="font-bold text-green-700 text-lg">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>

                </div>

            </div>

        </div>

        {{-- Tombol Kembali --}}
        <a href="{{ route('home') }}"
           class="inline-block bg-green-700 hover:bg-green-800 text-white font-semibold px-8 py-3 rounded-lg transition">
            Kembali ke Beranda
        </a>

    </div>

</div>

@endsection
